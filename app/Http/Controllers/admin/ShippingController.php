<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShippingController extends Controller
{
    public function postRates(Request $request)
    {
        $validated = $request->validate([
            'to_address.name' => 'required|string',
            'to_address.address1' => 'required|string',
            'to_address.city' => 'required|string',
            'to_address.postal_code' => 'nullable|string',
            'to_address.country_code' => 'required|string',
            'to_address.province_code' => 'nullable|string',
            'weight' => 'required|numeric',
            'weight_unit' => 'required|string',
            'length' => 'required|numeric|min:0.01',
            'width' => 'required|numeric|min:0.01',
            'height' => 'required|numeric|min:0.01',
            'size_unit' => 'nullable|string|in:cm,in',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.value' => 'nullable|numeric|min:0',
            'items.*.currency' => 'nullable|string|in:USD,CAD',
        ]);

        // ✅ Build payload for Stallion
        $payload = [
            'weight_unit' => 'lbs',
            'weight' => (float) $validated['weight'],
            'length' => (float) $validated['length'],
            'width' => (float) $validated['width'],
            'height' => (float) $validated['height'],
            'size_unit' => $validated['size_unit'] ?? 'cm',

            // ✅ use array for to_address (not curly braces)
            'to_address' => [
                'city' => $validated['to_address']['city'],
                'province_code' => $validated['to_address']['province_code'] ?? null,
                'postal_code' => $validated['to_address']['postal_code'] ?? null,
                'country_code' => $validated['to_address']['country_code'],
            ],
            'items' => $validated['items'],
        ];
        // dd($payload);
        $base = 'https://ship.stallionexpress.ca/api/v4';
        $token = env('STALLION_API_TOKEN');
        try {
             $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->retry(3, 5000) 
        ->post($base . '/rates', $payload);

            $resp = $response;
            $data = $response->json();
            if (!$resp->successful()) {
                return response()->json([
                    'success' => false,
                    'errors' => $data['errors'] ?? ['Failed to call Stallion API'],
                ], $resp->status());
            }

            return response()->json([
                'success' => true,
                'rates' => $data['rates'] ?? [],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }
}
