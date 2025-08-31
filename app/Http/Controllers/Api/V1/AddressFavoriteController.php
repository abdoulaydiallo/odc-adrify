<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Address;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AddressFavoriteController extends Controller
{
    // Ajouter une adresse aux favoris
    public function store(Request $request, $id)
    {
        $address = Address::findOrFail($id);
        $request->user()->favoriteAddresses()->syncWithoutDetaching([$address->id]);

        return response()->json([
            'message' => 'Adresse ajoutée aux favoris',
            'address' => $address
        ]);
    }

    // Retirer une adresse des favoris
    public function destroy(Request $request, $id)
    {
        $address = Address::findOrFail($id);
        $request->user()->favoriteAddresses()->detach($address->id);

        return response()->json([
            'message' => 'Adresse retirée des favoris',
        ]);
    }

    // Lister toutes les adresses favorites
    public function index(Request $request)
    {
        $favorites = $request->user()->favoriteAddresses()->get();
        return response()->json($favorites);
    }
}
