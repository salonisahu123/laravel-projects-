<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class AbhaController extends Controller
{
    /**
     * Create ABHA number using biometric capture data.
     * This is an integration endpoint connecting to ABDM / eRaktKosh API.
     */
    public function createAbha(Request $request)
    {
        $request->validate([
            'aadhaar_no' => 'required|string',
            'mobile_no' => 'required|string',
            'pid_data' => 'required|string', // Biometric XML block captured from RD service
        ]);

        $aadhaarNo = $request->input('aadhaar_no');
        $mobileNo = $request->input('mobile_no');
        $pidData = $request->input('pid_data');

        try {
            // TODO: Implement the actual ABDM or eRaktKosh integration here.
            // Example structure of making an external API call:
            /*
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->getAbhaToken(),
                'Content-Type'  => 'application/json'
            ])->post('https://healthidsbx.abdm.gov.in/api/v1/registration/aadhaar/createHealthIdWithPreVerified', [
                'aadhaar' => $aadhaarNo,
                'mobile' => $mobileNo,
                'pid' => $pidData
            ]);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'abha_number' => $response->json('healthIdNumber'),
                    'message' => 'ABHA created successfully.'
                ]);
            }
            */

            // For now, we simulate a successful ABHA generation.
            $simulatedAbha = rand(10, 99) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999);

            Log::info("Simulated ABHA Creation for Aadhaar: " . substr($aadhaarNo, 0, 4) . "******** with PID data length: " . strlen($pidData));

            return response()->json([
                'success' => true,
                'abha_number' => $simulatedAbha,
                'message' => 'ABHA created successfully (Simulated).'
            ]);

        } catch (\Exception $e) {
            Log::error("Error creating ABHA: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ABHA: ' . $e->getMessage()
            ], 500);
        }
    }
}
