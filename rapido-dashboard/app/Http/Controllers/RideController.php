<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RideController extends Controller
{
    /**
     * Display a listing of rides with filters.
     */
    public function index(Request $request): View
    {
        $query = Ride::with(['user', 'driver']);

        // Search by keyword
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ride_code', 'like', "%{$search}%")
                  ->orWhere('pickup_address', 'like', "%{$search}%")
                  ->orWhere('dropoff_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('driver', function ($d) use ($search) {
                      $d->where('name', 'like', "%{$search}%")->orWhere('vehicle_number', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            if (in_array($status, ['pending', 'accepted', 'in_progress', 'completed', 'cancelled'])) {
                $query->where('status', $status);
            }
        }

        // Filter by vehicle type
        if ($vehicleType = $request->input('vehicle_type')) {
            if (in_array($vehicleType, ['Bike', 'Auto', 'Car', 'Taxi'])) {
                $query->where('vehicle_type', $vehicleType);
            }
        }

        // Filter by payment method
        if ($payment = $request->input('payment_method')) {
            if (in_array($payment, ['Telebirr', 'CBE Birr', 'Cash'])) {
                $query->where('payment_method', $payment);
            }
        }

        $rides = $query->latest()->paginate(10)->withQueryString();

        // Metrics for top status pills
        $counts = [
            'total' => Ride::count(),
            'completed' => Ride::where('status', 'completed')->count(),
            'in_progress' => Ride::where('status', 'in_progress')->count(),
            'pending' => Ride::where('status', 'pending')->count(),
            'cancelled' => Ride::where('status', 'cancelled')->count(),
            'total_revenue' => Ride::where('status', 'completed')->sum('fare_amount'),
        ];

        return view('rides.index', compact('rides', 'counts'));
    }

    /**
     * Show form for creating a new ride booking.
     */
    public function create(): View
    {
        $users = User::where('role', 'user')->where('status', 'active')->get();
        $drivers = Driver::where('status', 'active')->get();

        return view('rides.create', compact('users', 'drivers'));
    }

    /**
     * Store a newly created ride.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'dropoff_address' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['required', 'in:Bike,Auto,Car,Taxi'],
            'distance_km' => ['required', 'numeric', 'min:0.1'],
            'fare_amount' => ['required', 'numeric', 'min:1'],
            'status' => ['required', 'in:pending,accepted,in_progress,completed,cancelled'],
            'payment_method' => ['required', 'in:Telebirr,CBE Birr,Cash'],
            'payment_status' => ['required', 'in:pending,paid'],
        ]);

        $validated['ride_code'] = 'RAP-' . strtoupper(Str::random(6));

        $ride = Ride::create($validated);

        \App\Models\AppNotification::notify(
            title: "New Ride {$ride->ride_code} Dispatched",
            message: "Trip from {$ride->pickup_address} to {$ride->dropoff_address} ({$ride->vehicle_type}).",
            type: 'ride',
            link: route('rides.show', $ride)
        );

        return redirect()->route('rides.index')
            ->with('success', 'Ride booking created successfully with code ' . $validated['ride_code']);
    }

    /**
     * Display ride details.
     */
    public function show(Ride $ride): View
    {
        $ride->load(['user', 'driver']);

        return view('rides.show', compact('ride'));
    }

    /**
     * Update ride status.
     */
    public function updateStatus(Request $request, Ride $ride): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,accepted,in_progress,completed,cancelled'],
            'cancellation_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['status'] === 'completed') {
            $validated['payment_status'] = 'paid';
        }

        $ride->update($validated);

        return back()->with('success', "Ride #{$ride->ride_code} status updated to {$ride->status}.");
    }

    /**
     * Delete a ride.
     */
    public function destroy(Ride $ride): RedirectResponse
    {
        $ride->delete();

        return redirect()->route('rides.index')
            ->with('success', 'Ride record removed.');
    }

    /**
     * Export rides to CSV.
     */
    public function exportCsv(): StreamedResponse
    {
        $fileName = 'etiop_rapido_rides_' . date('Y-m-d_His') . '.csv';
        $rides = Ride::with(['user', 'driver'])->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($rides) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Ride Code',
                'Passenger Name',
                'Passenger Phone',
                'Captain Name',
                'Captain Plate #',
                'Vehicle Type',
                'Pickup Location',
                'Dropoff Location',
                'Distance (KM)',
                'Fare (ETB)',
                'Status',
                'Payment Method',
                'Payment Status',
                'Booking Date',
            ], ',', '"', '\\');

            foreach ($rides as $ride) {
                fputcsv($file, [
                    $ride->ride_code,
                    $ride->user->name ?? 'N/A',
                    $ride->user->phone ?? 'N/A',
                    $ride->driver->name ?? 'Unassigned',
                    $ride->driver->vehicle_number ?? 'N/A',
                    $ride->vehicle_type,
                    $ride->pickup_address,
                    $ride->dropoff_address,
                    $ride->distance_km,
                    $ride->fare_amount,
                    ucfirst(str_replace('_', ' ', $ride->status)),
                    $ride->payment_method,
                    ucfirst($ride->payment_status),
                    $ride->created_at ? $ride->created_at->format('Y-m-d H:i:s') : '',
                ], ',', '"', '\\');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

