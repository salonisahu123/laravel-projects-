<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Driver;
use App\Models\Parcel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ParcelController extends Controller
{
    /**
     * Display a listing of parcel consignments with search and filters.
     */
    public function index(Request $request): View
    {
        $query = Parcel::with(['user', 'driver']);

        // Search by keyword
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('consignment_code', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%")
                  ->orWhere('sender_phone', 'like', "%{$search}%")
                  ->orWhere('receiver_name', 'like', "%{$search}%")
                  ->orWhere('receiver_phone', 'like', "%{$search}%")
                  ->orWhere('pickup_address', 'like', "%{$search}%")
                  ->orWhere('dropoff_address', 'like', "%{$search}%")
                  ->orWhereHas('driver', function ($d) use ($search) {
                      $d->where('name', 'like', "%{$search}%")->orWhere('vehicle_number', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            if (in_array($status, ['order_created', 'in_transit', 'delivered', 'cancelled'])) {
                $query->where('status', $status);
            }
        }

        // Filter by vehicle type
        if ($vehicleType = $request->input('vehicle_type')) {
            $query->where('vehicle_type', $vehicleType);
        }

        // Filter by package category
        if ($category = $request->input('package_category')) {
            $query->where('package_category', $category);
        }

        // Filter by payment mode
        if ($payment = $request->input('payment_mode')) {
            $query->where('payment_mode', $payment);
        }

        $parcels = $query->latest()->paginate(10)->withQueryString();

        // Metrics for top status cards
        $counts = [
            'total' => Parcel::count(),
            'delivered' => Parcel::where('status', 'delivered')->count(),
            'in_transit' => Parcel::where('status', 'in_transit')->count(),
            'order_created' => Parcel::where('status', 'order_created')->count(),
            'cancelled' => Parcel::where('status', 'cancelled')->count(),
            'total_revenue' => Parcel::where('status', 'delivered')->sum('price_quote'),
        ];

        return view('parcels.index', compact('parcels', 'counts'));
    }

    /**
     * Show form to manually dispatch/create a parcel consignment.
     */
    public function create(): View
    {
        $users = User::where('role', 'user')->where('status', 'active')->get();
        $drivers = Driver::where('status', 'active')->get();

        return view('parcels.create', compact('users', 'drivers'));
    }

    /**
     * Store a newly created parcel consignment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_phone' => ['required', 'string', 'max:30'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_phone' => ['required', 'string', 'max:30'],
            'package_category' => ['required', 'string', 'max:100'],
            'vehicle_type' => ['required', 'string', 'max:50'],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:200'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'dropoff_address' => ['required', 'string', 'max:255'],
            'price_quote' => ['required', 'numeric', 'min:1'],
            'payment_mode' => ['required', 'string', 'max:50'],
            'payment_status' => ['required', 'in:pending,paid'],
            'status' => ['required', 'in:order_created,in_transit,delivered,cancelled'],
            'package_notes' => ['nullable', 'string', 'max:500'],
            'insurance_opted' => ['nullable', 'boolean'],
        ]);

        $validated['consignment_code'] = 'ETP-' . strtoupper(Str::random(6));
        $validated['pickup_otp'] = (string) random_int(1000, 9999);
        $validated['delivery_otp'] = (string) random_int(1000, 9999);
        $validated['share_token'] = Str::random(32);
        $validated['insurance_opted'] = $request->boolean('insurance_opted');

        $parcel = Parcel::create($validated);

        AppNotification::notify(
            title: "New Parcel {$parcel->consignment_code} Booked",
            message: "Courier dispatch from {$parcel->pickup_address} to {$parcel->dropoff_address}.",
            type: 'parcel',
            link: route('parcels.show', $parcel)
        );

        return redirect()->route('parcels.index')
            ->with('success', "Parcel consignment created successfully with Code {$parcel->consignment_code}");
    }

    /**
     * Display parcel consignment details.
     */
    public function show(Parcel $parcel): View
    {
        $parcel->load(['user', 'driver', 'insuranceClaims']);

        return view('parcels.show', compact('parcel'));
    }

    /**
     * Update parcel status or assign captain.
     */
    public function updateStatus(Request $request, Parcel $parcel): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:order_created,in_transit,delivered,cancelled'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'cancellation_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['status'] === 'in_transit' && ! $parcel->picked_up_at) {
            $validated['picked_up_at'] = now();
        }

        if ($validated['status'] === 'delivered') {
            $validated['delivered_at'] = now();
            $validated['payment_status'] = 'paid';
        }

        if ($validated['status'] === 'cancelled') {
            $validated['cancelled_at'] = now();
        } else {
            $validated['cancellation_reason'] = null;
            $validated['cancelled_at'] = null;
        }

        $parcel->update($validated);

        return back()->with('success', "Parcel #{$parcel->consignment_code} status updated to " . str_replace('_', ' ', strtoupper($parcel->status)) . '.');
    }

    /**
     * Delete a parcel record.
     */
    public function destroy(Parcel $parcel): RedirectResponse
    {
        $code = $parcel->consignment_code;
        $parcel->delete();

        return redirect()->route('parcels.index')
            ->with('success', "Parcel consignment #{$code} record deleted successfully.");
    }

    /**
     * Stream parcel deliveries data as CSV report.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $fileName = 'etiop_parcel_deliveries_' . now()->format('Y-m-d_His') . '.csv';

        $query = Parcel::with(['user', 'driver']);

        if ($status = $request->input('status')) {
            if (in_array($status, ['order_created', 'in_transit', 'delivered', 'cancelled'])) {
                $query->where('status', $status);
            }
        }

        if ($vehicleType = $request->input('vehicle_type')) {
            $query->where('vehicle_type', $vehicleType);
        }

        return new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Consignment Code',
                'Status',
                'Sender Name',
                'Sender Phone',
                'Receiver Name',
                'Receiver Phone',
                'Vehicle Type',
                'Package Category',
                'Weight (kg)',
                'Pickup Address',
                'Dropoff Address',
                'Price Quote (ETB)',
                'Payment Mode',
                'Payment Status',
                'Pickup OTP',
                'Delivery OTP',
                'Captain Name',
                'Captain Phone',
                'Booked At',
                'Delivered At',
            ]);

            $query->latest()->chunk(100, function ($parcels) use ($handle) {
                foreach ($parcels as $p) {
                    fputcsv($handle, [
                        $p->consignment_code,
                        strtoupper(str_replace('_', ' ', $p->status)),
                        $p->sender_name,
                        $p->sender_phone,
                        $p->receiver_name,
                        $p->receiver_phone,
                        $p->vehicle_type,
                        $p->package_category,
                        $p->weight_kg,
                        $p->pickup_address,
                        $p->dropoff_address,
                        $p->price_quote,
                        $p->payment_mode,
                        strtoupper($p->payment_status),
                        $p->pickup_otp,
                        $p->delivery_otp,
                        $p->driver ? $p->driver->name : 'Unassigned',
                        $p->driver ? $p->driver->phone : 'N/A',
                        $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : 'N/A',
                        $p->delivered_at ? $p->delivered_at->format('Y-m-d H:i:s') : 'N/A',
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }
}
