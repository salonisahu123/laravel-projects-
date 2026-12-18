<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Label;
use App\Models\PropertyCategory;
use App\Models\PropertyDealModel;
use App\Models\PropertyListing;
use App\Models\PropertyRegistration;
use App\Models\PropertyTheme;
use App\Models\State;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class PropertyListingController extends Controller
{
    private function checkPropertyAccess(): void
    {
        $user = auth()->user();
        abort_unless($user, 401, 'Unauthenticated.');

        $hasAccess = $user->roles()
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->whereIn('roles.slug', [
                    'super-admin',
                    'property-owner',
                    'property-broker',
                    'property-consultant',
                    'hotel-operator',
                    'hotel-developer',
                    'investor',
                    'landowner',
                    'property-buyer',
                    'vendor',
                    'asset-buyer',
                ])
                ->orWhereHas('roleCategory', function ($q) {
                    $q->where('slug', 'hotel-property');
                });
            })->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage property listings.'
        );
    }

    private function isSuperAdmin(): bool
    {
        $user = auth()->user();

        return $user
            ? $user->roles()
                ->where('roles.status', true)
                ->where('roles.slug', 'super-admin')
                ->exists()
            : false;
    }

    private function getLoggedInListingRole(): ?string
    {
        $user = auth()->user();

        if (!$user) {
            return null;
        }

        $activeRole = $user->roles()
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->whereIn('roles.slug', [
                    'super-admin',
                    'property-owner',
                    'property-broker',
                    'property-consultant',
                    'hotel-operator',
                    'hotel-developer',
                    'investor',
                    'landowner',
                    'property-buyer',
                    'vendor',
                    'asset-buyer',
                ])
                ->orWhereHas('roleCategory', function ($q) {
                    $q->where('slug', 'hotel-property');
                });
            })->first();

        $slug = $activeRole?->slug;

        return match ($slug) {
            'property-owner' => 'Owner',
            'property-buyer' => 'Buyer',
            'property-broker' => 'Broker',
            'property-consultant' => 'Consultant',
            'hotel-operator' => 'Operator',
            'hotel-developer' => 'Developer',
            'investor' => 'Investor',
            'landowner' => 'Landowner',
            'vendor', 'asset-buyer' => 'Vendor',
            'super-admin' => 'Owner',
            default => 'Owner',
        };
    }

    private function authorizeProperty(PropertyListing $propertyListing): void
    {
        if ($this->isSuperAdmin()) {
            return;
        }

        abort_unless(
            (int) $propertyListing->auth_id === (int) auth()->id(),
            403,
            'You cannot manage another owner\'s property.'
        );
    }

    public function index()
    {
        $this->checkPropertyAccess();

        $query = PropertyListing::with([
            'user',
            'category',
            'theme',
            'state',
            'district',
            'labels',
        ])->withCount(['documents', 'enquiries']);

        if (!$this->isSuperAdmin()) {
            $query->where('auth_id', auth()->id());
        }

        $propertyListings = $query->latest()->get();

        return view(
            'admin.hotel-property.property-listings.index',
            compact('propertyListings')
        );
    }

    public function create()
    {
        $this->checkPropertyAccess();

        return view(
            'admin.hotel-property.property-listings.create',
            $this->getFormData()
        );
    }

    public function store(Request $request)
    {
        $this->checkPropertyAccess();

        $validated = $this->validatePropertyRequest($request);
        $listingRole = $this->getLoggedInListingRole();

        if (!$listingRole) {
            return back()
                ->withInput()
                ->with('error', 'Your account does not have an active property listing role.');
        }

        $imagePath = null;

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                $imagePath = $this->uploadPublicFile(
                    $request->file('image'),
                    'admin/uploads/property-listings'
                );
            }

            $listing = PropertyListing::create(
                $this->listingData(
                    $validated,
                    $request,
                    $listingRole,
                    $imagePath
                ) + [
                    'auth_id' => auth()->id(),
                    'property_consultant_id' => null,
                    'listing_type' => 'To be classified',
                    'access_note' => null,
                    'status' => $this->isSuperAdmin(),
                ]
            );

            if (!empty($validated['property_label_id'])) {
                $listing->labels()->sync([
                    $validated['property_label_id'],
                ]);
            }

            DB::commit();

            if (
                $request->header('referer') &&
                str_contains($request->header('referer'), 'properties')
            ) {
                return redirect()
                    ->route('frontend.property.marketplace')
                    ->with('success', 'Your listing has been submitted successfully and is pending admin approval.');
            }

            return redirect()
                ->route('hotel-property.property-listings.index')
                ->with('success', 'Property listing added successfully.');
        } catch (Throwable $exception) {
            DB::rollBack();

            if ($imagePath) {
                $this->deletePublicFile($imagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Property listing could not be saved. Please try again.');
        }
    }

    public function show(PropertyListing $propertyListing)
    {
        $this->checkPropertyAccess();
        $this->authorizeProperty($propertyListing);

        $propertyListing->load([
            'user',
            'category',
            'theme',
            'state',
            'district',
            'labels',
            'documents.verifiedBy',
            'enquiries',
            'accessRequests' => function ($query) {
                $query->latest();
            },
        ]);

        $isSuperAdmin = $this->isSuperAdmin();

        return view(
            'admin.hotel-property.property-listings.show',
            compact('propertyListing', 'isSuperAdmin')
        );
    }

    public function edit(PropertyListing $propertyListing)
    {
        $this->checkPropertyAccess();
        $this->authorizeProperty($propertyListing);

        $propertyListing->load('labels');

        return view(
            'admin.hotel-property.property-listings.edit',
            $this->getFormData($propertyListing) + [
                'propertyListing' => $propertyListing,
            ]
        );
    }

    public function update(
        Request $request,
        PropertyListing $propertyListing
    ) {
        $this->checkPropertyAccess();
        $this->authorizeProperty($propertyListing);

        $validated = $this->validatePropertyRequest($request);
        $listingRole = $this->getLoggedInListingRole();

        if (!$listingRole) {
            return back()
                ->withInput()
                ->with('error', 'Your account does not have an active property listing role.');
        }

        $oldImagePath = $propertyListing->image;
        $newImagePath = $oldImagePath;

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                $newImagePath = $this->uploadPublicFile(
                    $request->file('image'),
                    'admin/uploads/property-listings'
                );
            }

            $propertyListing->update(
                $this->listingData(
                    $validated,
                    $request,
                    $listingRole,
                    $newImagePath
                ) + [
                    'listing_type' => $propertyListing->listing_type
                        ?: 'To be classified',
                    'status' => $propertyListing->status,
                ]
            );

            $propertyListing->labels()->sync([
                $validated['property_label_id'],
            ]);

            DB::commit();

            if (
                $request->hasFile('image') &&
                $oldImagePath &&
                $oldImagePath !== $newImagePath
            ) {
                $this->deletePublicFile($oldImagePath);
            }

            return redirect()
                ->route('hotel-property.property-listings.index')
                ->with('success', 'Property listing updated successfully.');
        } catch (Throwable $exception) {
            DB::rollBack();

            if (
                $request->hasFile('image') &&
                $newImagePath &&
                $newImagePath !== $oldImagePath
            ) {
                $this->deletePublicFile($newImagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Property listing could not be updated. Please try again.');
        }
    }

    public function destroy(PropertyListing $propertyListing)
    {
        $this->checkPropertyAccess();
        $this->authorizeProperty($propertyListing);

        $imagePath = $propertyListing->image;

        try {
            DB::transaction(function () use ($propertyListing) {
                $propertyListing->labels()->detach();
                $propertyListing->delete();
            });

            $this->deletePublicFile($imagePath);

            return redirect()
                ->route('hotel-property.property-listings.index')
                ->with('success', 'Property listing deleted successfully.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Property listing could not be deleted.'
            );
        }
    }
    
    public function updateStatus(
    Request $request,
    PropertyListing $propertyListing
) {
    $validated = $request->validate([
        'status' => ['required', Rule::in(['0', '1', '2'])],
    ]);

    $propertyListing->update([
        'status' => (int) $validated['status'],
    ]);

    return redirect()
        ->route('hotel-property.property-listings.index')
        ->with('success', 'Property listing status updated successfully.');
}

    public function districtsByState(State $state)
    {
        $this->checkPropertyAccess();

        return response()->json([
            'status' => true,
            'districts' => $state->districts()
                ->where('status', true)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    private function getFormData(
        ?PropertyListing $propertyListing = null
    ): array {
        $propertyCategories = PropertyCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $propertyThemes = PropertyTheme::where('status', true)
            ->orderBy('name')
            ->get();

        $propertyDealModels = PropertyDealModel::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $states = State::where('status', true)
            ->whereNotNull('lgd_code')
            ->orderBy('name')
            ->get();
            
            $propertyRegistration = PropertyRegistration::where(
    'auth_id',
    auth()->id()
)
    ->where('review_status', 'approved')
    ->where('status', true)
    ->latest()
    ->first();

        $selectedStateId = old(
    'state_id',
    $propertyListing?->state_id
        ?? $propertyRegistration?->state_id
);

        $districts = $selectedStateId
            ? District::where('state_id', $selectedStateId)
                ->where('status', true)
                ->orderBy('name')
                ->get()
            : collect();

        $labels = Label::where('status', true)
            ->whereIn('applies_to', ['property', 'both'])
            ->orderBy('name')
            ->get();

        $propertyLabels = $labels;
        $listingRole = $this->getLoggedInListingRole();
        $isSuperAdmin = $this->isSuperAdmin();

        return compact(
            'propertyCategories',
            'propertyThemes',
            'propertyDealModels',
            'states',
            'districts',
            'labels',
            'propertyLabels',
            'listingRole',
            'isSuperAdmin',
            'propertyRegistration'
        );
    }

    private function validatePropertyRequest(Request $request): array
    {
        return $request->validate([
            'property_category_id' => [
                'required',
                'integer',
                'exists:property_categories,id',
            ],
            'property_label_id' => [
                'nullable',
                'integer',
                Rule::exists('labels', 'id')->where(
                    fn (Builder $query) =>
                        $query->where('status', true)
                            ->whereIn('applies_to', ['property', 'both'])
                ),
            ],
            'property_title' => ['required', 'string', 'max:200'],
            'property_theme_id' => [
                'nullable',
                'integer',
                'exists:property_themes,id',
            ],
            'state_id' => [
                'required',
                'integer',
                Rule::exists('states', 'id')->where(
                    fn (Builder $query) =>
                        $query->where('status', true)
                            ->whereNotNull('lgd_code')
                ),
            ],
            'district_id' => [
                'required',
                'integer',
                Rule::exists('districts', 'id')->where(
                    fn (Builder $query) =>
                        $query->where(
                            'state_id',
                            $request->input('state_id')
                        )->where('status', true)
                ),
            ],
            'city' => ['required', 'string', 'max:150'],
            'deal_model' => ['required', 'string', 'max:150'],
            'keys_or_land_area' => ['required', 'string', 'max:150'],
            'indicative_deal_band' => ['nullable', 'string', 'max:150'],
            'confidentiality_level' => ['required', 'string', 'max:100'],
            'public_teaser' => ['required', 'string', 'max:500'],
            'contact_name' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:200'],
            'mobile' => ['required', 'string', 'max:25'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:150'],
            'owner_involved' => [
                'required',
                Rule::in(['self', 'owner_involved', 'no']),
            ],
            'broker_involved' => ['required', 'boolean'],
            'documents_available' => [
                'required',
                Rule::in(['yes', 'partial', 'not_yet']),
            ],
            'financials_available' => [
                'required',
                Rule::in(['yes', 'partial', 'not_yet']),
            ],
            'is_nda_required' => ['required', 'boolean'],
            'public_preview_allowed' => ['required', 'boolean'],
            'allow_direct_contact' => ['required', 'boolean'],
            'advisor_support_required' => [
                'required',
                Rule::in(['yes', 'maybe_later', 'no']),
            ],
            'listing_notes' => ['nullable', 'string', 'max:3000'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'is_document_verified' => ['nullable', 'boolean'],
            'is_owner_verified' => ['nullable', 'boolean'],
            'is_insight_verified' => ['nullable', 'boolean'],
            'price' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],
        ]);
    }

    private function listingData(
        array $validated,
        Request $request,
        string $listingRole,
        ?string $imagePath
    ): array {
        return [
            'property_category_id' => $validated['property_category_id'],
            'property_theme_id' => $validated['property_theme_id'] ?? null,
            'property_title' => trim($validated['property_title']),
            'listing_role' => $listingRole,
            'state_id' => $validated['state_id'],
            'district_id' => $validated['district_id'],
            'city' => trim($validated['city']),
            'deal_model' => trim($validated['deal_model']),
            'keys_or_land_area' => trim($validated['keys_or_land_area']),
            'indicative_deal_band' => $this->nullableTrim(
                $validated['indicative_deal_band'] ?? null
            ),
            'price' => $this->nullableTrim(
                $validated['price'] ?? null
            ),
            'pincode' => $this->nullableTrim(
                $validated['pincode'] ?? null
            ),
            'confidentiality_level' => trim(
                $validated['confidentiality_level']
            ),
            'public_teaser' => trim($validated['public_teaser']),
            'contact_name' => trim($validated['contact_name']),
            'company_name' => $this->nullableTrim(
                $validated['company_name'] ?? null
            ),
            'mobile' => trim($validated['mobile']),
            'whatsapp' => $this->nullableTrim(
                $validated['whatsapp'] ?? null
            ),
            'email' => strtolower(trim($validated['email'])),
            'owner_involved' => $validated['owner_involved'],
            'broker_involved' => $request->boolean('broker_involved'),
            'documents_available' => $validated['documents_available'],
            'financials_available' => $validated['financials_available'],
            'is_nda_required' => $request->boolean('is_nda_required'),
            'public_preview_allowed' => $request->boolean(
                'public_preview_allowed'
            ),
            'allow_direct_contact' => $request->boolean(
                'allow_direct_contact'
            ),
            'advisor_support_required' =>
                $validated['advisor_support_required'],
            'listing_notes' => $this->nullableTrim(
                $validated['listing_notes'] ?? null
            ),
            'description' => $this->nullableTrim(
                $validated['listing_notes'] ?? null
            ),
            'image' => $imagePath,
            'is_document_verified' => $request->boolean('is_document_verified'),
            'is_owner_verified' => $request->boolean('is_owner_verified'),
            'is_insight_verified' => $request->boolean('is_insight_verified'),
            'access_type' => $request->boolean('public_preview_allowed')
                ? 'public'
                : 'private',
        ];
    }

    private function uploadPublicFile(
        $file,
        string $directory
    ): string {
        $directory = trim($directory, '/');
        $absoluteDirectory = public_path($directory);

        if (!File::exists($absoluteDirectory)) {
            File::makeDirectory($absoluteDirectory, 0755, true);
        }

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $fileName = Str::uuid()->toString()
            . ($extension ? '.' . $extension : '');

        $file->move($absoluteDirectory, $fileName);

        return $directory . '/' . $fileName;
    }

    private function deletePublicFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalizedPath = ltrim(
            str_replace('\\', '/', $path),
            '/'
        );

        if (
            !str_starts_with(
                $normalizedPath,
                'admin/uploads/property-listings/'
            )
        ) {
            return;
        }

        $absolutePath = public_path($normalizedPath);

        if (File::exists($absolutePath) && File::isFile($absolutePath)) {
            File::delete($absolutePath);
        }
    }

    private function nullableTrim(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
