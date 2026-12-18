<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PropertyListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class FrontendPropertyListingController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Please login before submitting a listing.');
        }

        $validated = $request->validate([
            'property_category_id' => [
                'required',
                'integer',
                'exists:property_categories,id',
            ],
            
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            
            'property_label_id' => [
                'nullable',
                'integer',
                'exists:labels,id',
            ],
            
            'property_title' => [
                'required',
                'string',
                'max:255',
            ],

            'property_theme_id' => [
                'nullable',
                'integer',
                'exists:property_themes,id',
            ],

            'state_id' => [
                'required',
                'integer',
                'exists:states,id',
            ],

            'district_id' => [
                'required',
                'integer',
                'exists:districts,id',
            ],

            'city' => [
                'required',
                'string',
                'max:150',
            ],

            'deal_model' => [
                'required',
                'string',
                'max:150',
            ],

            'keys_or_land_area' => [
                'required',
                'string',
                'max:150',
            ],

            'indicative_deal_band' => [
                'nullable',
                'string',
                'max:150',
            ],

            'confidentiality_level' => [
                'required',
                'string',
                'max:100',
            ],

            'public_teaser' => [
                'required',
                'string',
                'max:500',
            ],

            'price' => [
                'nullable',
                'string',
                'max:100',
            ],

            'pincode' => [
                'nullable',
                'string',
                'max:10',
            ],

            'contact_name' => [
                'required',
                'string',
                'max:150',
            ],

            'company_name' => [
                'nullable',
                'string',
                'max:200',
            ],

            'mobile' => [
                'required',
                'string',
                'max:25',
            ],

            'whatsapp' => [
                'nullable',
                'string',
                'max:25',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
            ],

           'owner_involved' => 'required|in:self,owner_involved,no',

            'broker_involved' => [
                'nullable',
                'boolean',
            ],

         'documents_available' => 'required|in:yes,partial,not_yet',
         'financials_available' => 'required|in:yes,partial,not_yet',

            'is_nda_required' => [
                'nullable',
                'boolean',
            ],

            'public_preview_allowed' => [
                'nullable',
                'boolean',
            ],

            'allow_direct_contact' => [
                'nullable',
                'boolean',
            ],

            'advisor_support_required' => 'required|in:yes,maybe_later,no',

            'listing_notes' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'is_document_verified' => ['nullable', 'boolean'],
            'is_owner_verified' => ['nullable', 'boolean'],
            'is_insight_verified' => ['nullable', 'boolean'],
        ]);

        try {
            DB::beginTransaction();

            $listingRole = $this->getLoggedInListingRole();

            if (!$listingRole) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Your account does not have an active property listing role.'
                    );
            }

            $imagePath = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');

                $fileName = time()
                    . '-'
                    . Str::random(10)
                    . '.'
                    . $image->getClientOriginalExtension();

                $uploadPath = public_path(
                    'admin/uploads/property-listings'
                );

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $image->move($uploadPath, $fileName);

                $imagePath = 'admin/uploads/property-listings/'
                    . $fileName;
            }

            $listing = PropertyListing::create([
                'auth_id' => auth()->id(),

                'property_category_id' =>
                    $validated['property_category_id'] ?? null,

                'property_theme_id' =>
                    $validated['property_theme_id'] ?? null,

                'property_consultant_id' => null,

                'property_title' => trim($validated['property_title']),

                'listing_type' => 'To be classified',

                'listing_role' => $listingRole,

                'state_id' => $validated['state_id'],

                'district_id' => $validated['district_id'],

                'city' => trim($validated['city']),

                'deal_model' => trim($validated['deal_model']),

                'keys_or_land_area' =>
                    trim($validated['keys_or_land_area']),

                'indicative_deal_band' =>
                    isset($validated['indicative_deal_band'])
                        ? trim($validated['indicative_deal_band'])
                        : null,

                'confidentiality_level' =>
                    trim($validated['confidentiality_level']),

                'public_teaser' =>
                    trim($validated['public_teaser']),

                'price' =>
                    isset($validated['price'])
                        ? trim($validated['price'])
                        : null,

                'pincode' =>
                    isset($validated['pincode'])
                        ? trim($validated['pincode'])
                        : null,

                'contact_name' =>
                    trim($validated['contact_name']),

                'company_name' =>
                    isset($validated['company_name'])
                        ? trim($validated['company_name'])
                        : null,

                'mobile' => trim($validated['mobile']),

                'whatsapp' =>
                    isset($validated['whatsapp'])
                        ? trim($validated['whatsapp'])
                        : null,

                'email' => strtolower(
                    trim($validated['email'])
                ),

                'owner_involved' => $request->owner_involved,

                'broker_involved' =>
                    $request->boolean('broker_involved'),

                'documents_available' => $request->documents_available,
                'financials_available' => $request->financials_available,

                'is_nda_required' =>
                    $request->boolean('is_nda_required'),

                'public_preview_allowed' =>
                    $request->boolean('public_preview_allowed'),

                'allow_direct_contact' =>
                    $request->boolean('allow_direct_contact'),

                'advisor_support_required' => $request->advisor_support_required,

                'listing_notes' =>
                    isset($validated['listing_notes'])
                        ? trim($validated['listing_notes'])
                        : null,

                'description' =>
                    isset($validated['listing_notes'])
                        ? trim($validated['listing_notes'])
                        : null,

                'image' => $imagePath,

                'is_document_verified' => $request->boolean('is_document_verified'),
                'is_owner_verified' => $request->boolean('is_owner_verified'),
                'is_insight_verified' => $request->boolean('is_insight_verified'),

                'access_type' => 'private',
                'access_note' => null,

                'status' => false,
            ]);
            
            if (!empty($validated['property_label_id'])) {
                $listing->labels()->sync([
                    $validated['property_label_id']
                ]);
            }

            DB::commit();

            return redirect()
                ->route('frontend.property.marketplace')
                ->with(
                    'success',
                    'Your listing has been submitted successfully and is pending admin approval.'
                );
        } catch (Throwable $exception) {
            DB::rollBack();

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Listing could not be submitted. Please try again.'
                );
        }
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

        $roleSlug = $activeRole?->slug;

        return match ($roleSlug) {
            'property-owner' => 'Owner',
            'property-buyer' => 'Buyer',
            'property-broker' => 'Broker',
            'property-consultant' => 'Consultant',
            'hotel-operator' => 'Operator',
            'hotel-developer' => 'Developer',
            'investor' => 'Investor',
            'landowner' => 'Landowner',
            'vendor', 'asset-buyer' => 'Vendor',
            'super-admin' => request('listing_role', 'Owner'),
            default => 'Owner',
        };
    }
}