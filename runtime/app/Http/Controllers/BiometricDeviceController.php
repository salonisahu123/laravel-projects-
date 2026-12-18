<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiometricDeviceController extends Controller
{
    public function index()
    {
        $devices = \App\Models\BiometricDevice::where('business_id', \Illuminate\Support\Facades\Auth::user()->active_business_id)->get();
        return view('admin.setup.integrations.biometric.index', compact('devices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'device_name' => 'required|string|max:255',
            'timezone_offset' => 'required|string',
        ]);

        $device = new \App\Models\BiometricDevice();
        $device->business_id = \Illuminate\Support\Facades\Auth::user()->active_business_id;
        $device->device_name = $request->device_name;
        $device->timezone_offset = $request->timezone_offset;
        $device->sync_code = strtoupper(\Illuminate\Support\Str::random(10));
        $device->sync_pin = rand(100000, 999999);
        $device->save();

        return redirect()->back()->with('success', 'Biometric device added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'device_name' => 'required|string|max:255',
            'timezone_offset' => 'required|string',
        ]);

        $device = \App\Models\BiometricDevice::where('business_id', \Illuminate\Support\Facades\Auth::user()->active_business_id)->findOrFail($id);
        $device->device_name = $request->device_name;
        $device->timezone_offset = $request->timezone_offset;
        $device->save();

        return redirect()->back()->with('success', 'Biometric device updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $device = \App\Models\BiometricDevice::where('business_id', \Illuminate\Support\Facades\Auth::user()->active_business_id)->findOrFail($id);
            $device->delete();

            return redirect()->back()->with('success', 'Biometric device deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Cannot delete this Biometric Device because related attendance logs depend on it.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete Biometric device: ' . $e->getMessage());
        }
    }

    public function resetRegistration($id)
    {
        $device = \App\Models\BiometricDevice::where('business_id', \Illuminate\Support\Facades\Auth::user()->active_business_id)->findOrFail($id);
        $device->sync_code = strtoupper(\Illuminate\Support\Str::random(10));
        $device->sync_pin = rand(100000, 999999);
        $device->save();

        return redirect()->back()->with('success', 'Device registration reset successfully. New code and PIN generated.');
    }
}
