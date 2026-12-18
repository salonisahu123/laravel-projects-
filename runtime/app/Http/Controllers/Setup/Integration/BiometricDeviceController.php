<?php

namespace App\Http\Controllers\Setup\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BiometricDevice;
use Illuminate\Support\Facades\Auth;

class BiometricDeviceController extends Controller
{
    public function index(Request $request)
    {
        $business_id = Auth::user()->active_business_id;
        $activeBusiness = \App\Models\Business::find($business_id);
        $allBusinesses = \App\Models\Business::all();

        $query = BiometricDevice::withoutGlobalScope('active_business');

        $selectedBiz = $request->query('business_id', 'all');
        if ($selectedBiz !== 'all' && is_numeric($selectedBiz)) {
            $query->where('business_id', $selectedBiz);
        }

        $devices = $query->with('business')->orderBy('id', 'desc')->get();
        return view('admin.setup.integrations.biometric.index', compact('devices', 'activeBusiness', 'allBusinesses', 'selectedBiz'));
    }

    public function create()
    {
        return view('admin.setup.integrations.biometric.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'device_name' => 'required|string|max:255',
            'sync_code' => 'required|string|max:100|unique:biometric_devices,sync_code',
            'ip_address' => 'nullable|string|max:100',
            'port' => 'nullable|integer',
            'business_id' => 'nullable|integer|exists:businesses,id',
        ]);

        BiometricDevice::create([
            'business_id' => $request->business_id ?? Auth::user()->active_business_id,
            'device_name' => $request->device_name,
            'ip_address' => $request->ip_address ?? null,
            'port' => $request->port ?? 4370,
            'sync_code' => $request->sync_code,
            'sync_pin' => $request->sync_pin ?? null,
            'timezone_offset' => $request->timezone_offset ?? '+05:30',
            'status' => 'active',
        ]);

        return redirect()->route('setup.integrations.biometric.index')->with('success', 'Biometric Device added successfully.');
    }

    public function edit($id)
    {
        $device = BiometricDevice::withoutGlobalScope('active_business')->findOrFail($id);
        return view('admin.setup.integrations.biometric.edit', compact('device'));
    }

    public function update(Request $request, $id)
    {
        $device = BiometricDevice::withoutGlobalScope('active_business')->findOrFail($id);

        $request->validate([
            'device_name' => 'required|string|max:255',
            'sync_code' => 'required|string|max:100|unique:biometric_devices,sync_code,' . $device->id,
            'ip_address' => 'nullable|string|max:100',
            'port' => 'nullable|integer',
            'business_id' => 'nullable|integer|exists:businesses,id',
        ]);

        $device->update([
            'business_id' => $request->business_id ?? $device->business_id,
            'device_name' => $request->device_name,
            'ip_address' => $request->ip_address ?? $device->ip_address,
            'port' => $request->port ?? $device->port ?? 4370,
            'sync_code' => $request->sync_code,
            'sync_pin' => $request->sync_pin ?? null,
            'timezone_offset' => $request->timezone_offset ?? $device->timezone_offset ?? '+05:30',
        ]);

        return redirect()->route('setup.integrations.biometric.index')->with('success', 'Biometric Device updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $device = BiometricDevice::withoutGlobalScope('active_business')->findOrFail($id);
            $device->delete();

            return redirect()->route('setup.integrations.biometric.index')->with('success', 'Biometric Device deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('setup.integrations.biometric.index')->with('error', 'Cannot delete this Biometric Device because related attendance logs depend on it.');
        } catch (\Exception $e) {
            return redirect()->route('setup.integrations.biometric.index')->with('error', 'Failed to delete Biometric Device: ' . $e->getMessage());
        }
    }

    public function resetRegistration($id)
    {
        $device = BiometricDevice::withoutGlobalScope('active_business')->findOrFail($id);
        $device->sync_code = strtoupper(\Illuminate\Support\Str::random(10));
        $device->sync_pin = rand(100000, 999999);
        $device->save();

        return redirect()->route('setup.integrations.biometric.index')->with('success', 'Device registration reset successfully. New code and PIN generated.');
    }

    public function testConnection($id)
    {
        $device = BiometricDevice::withoutGlobalScope('active_business')->findOrFail($id);

        if (empty($device->ip_address)) {
            return response()->json([
                'success' => false,
                'message' => 'No IP address configured for this device.'
            ]);
        }

        $ip = trim($device->ip_address);
        $port = $device->port ?: 4370;

        $t1 = microtime(true);
        $fp = @fsockopen($ip, $port, $errno, $errstr, 3);
        $timeTaken = round((microtime(true) - $t1) * 1000, 2);

        if ($fp) {
            fclose($fp);
            return response()->json([
                'success' => true,
                'message' => "Success! Device at {$ip}:{$port} is online and responding ({$timeTaken} ms)."
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "Could not reach {$ip}:{$port} (Timeout: {$timeTaken} ms). Please verify that Port {$port} is open/forwarded in your router and the machine is powered on."
        ]);
    }
}
