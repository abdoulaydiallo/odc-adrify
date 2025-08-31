<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Address;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class AddressGuestController extends Controller
{
    // -------------------------
    // Guest : voir une adresse partagée
    // -------------------------
    public function show($share_code)
    {
        $address = Address::where('share_code', $share_code)
            ->where('status', 'shared')
            ->firstOrFail();

        return response()->json([
            'address' => $address
        ]);
    }

    // -------------------------
    // Itinéraire Mapbox
    // -------------------------
    public function route(Request $request, $share_code)
    {
        $address = Address::where('share_code', $share_code)
            ->where('status', 'shared')
            ->firstOrFail();

        $startLat = $request->input('latitude');
        $startLng = $request->input('longitude');

        if (!$startLat || !$startLng) {
            return response()->json([
                'message' => 'Coordonnées de départ manquantes'
            ], 422);
        }

        $endLat = $address->latitude;
        $endLng = $address->longitude;

        $client = new \GuzzleHttp\Client();

        $url = "https://api.mapbox.com/directions/v5/mapbox/driving/{$startLng},{$startLat};{$endLng},{$endLat}?geometries=geojson&access_token=" . env('MAPBOX_API_KEY');

        try {
            $response = $client->get($url);
            $data = json_decode($response->getBody(), true);

            if (empty($data['routes'])) {
                return response()->json([
                    'message' => 'Impossible de générer l’itinéraire'
                ], 404);
            }

            return response()->json([
                'message' => 'Itinéraire généré avec succès',
                'route' => $data['routes'][0],
                'address' => $address
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la génération de l\'itinéraire',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
