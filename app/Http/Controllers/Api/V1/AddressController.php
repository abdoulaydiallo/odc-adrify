<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function search(Request $request)
    {
        $query = Address::query();

        // L'utilisateur ne voit que ses adresses
        $query->where('user_id', $request->user()->id);

        // Filtrage dynamique
        if ($request->filled('house_number')) {
            $query->where('house_number', $request->house_number);
        }

        if ($request->filled('street_name')) {
            $query->where('street_name', 'like', '%' . $request->street_name . '%');
        }

        if ($request->filled('quartier')) {
            $query->where('quartier', 'like', '%' . $request->quartier . '%');
        }

        if ($request->filled('commune')) {
            $query->where('commune', 'like', '%' . $request->commune . '%');
        }

        if ($request->filled('prefecture')) {
            $query->where('prefecture', 'like', '%' . $request->prefecture . '%');
        }

        if ($request->filled('building_type')) {
            $query->where('building_type', $request->building_type);
        }

        // Pagination
        $perPage = $request->input('per_page', 15);
        $addresses = $query->paginate($perPage);

        return response()->json($addresses);
    }

    // Liste des adresses de l'utilisateur
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->get();
        return response()->json($addresses);
    }

    // Créer une adresse
    public function store(Request $request)
    {
        $request->validate([
            'house_number' => 'nullable|string|max:50',
            'street_name' => 'nullable|string|max:255',
            'quartier' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'prefecture' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'address_type' => 'nullable|string|max:100',
            'building_type' => 'nullable|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo'); // On prend tous les champs sauf la photo

        // Upload photo si existe
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('addresses', $filename, 'public');
            $data['photo'] = $path;
        }

        $address = $request->user()->addresses()->create($data);


        return response()->json([
            'message' => 'Adresse créée avec succès',
            'address' => $address
        ], 201);
    }

    // Voir une adresse spécifique
    public function show(Request $request, $id)
    {
        $address = Address::where('user_id', $request->user()->id)->findOrFail($id);
        return response()->json($address);
    }

    // Modifier une adresse
    public function update(Request $request, $id)
    {
        $address = Address::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'house_number' => 'nullable|string|max:50',
            'street_name' => 'nullable|string|max:255',
            'quartier' => 'sometimes|string|max:255',
            'commune' => 'sometimes|string|max:255',
            'prefecture' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'address_type' => 'nullable|string|max:100',
            'building_type' => 'nullable|string|max:100',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');

        // Upload nouvelle photo si existante
        if ($request->hasFile('photo')) {
            // Supprimer ancienne photo si existante
            if ($address->photo && Storage::disk('public')->exists($address->photo)) {
                Storage::disk('public')->delete($address->photo);
            }

            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('addresses', $filename, 'public');
            $data['photo'] = $path;
        }

        $address->update($data);

        return response()->json([
            'message' => 'Adresse mise à jour avec succès',
            'address' => $address
        ]);
    }

    // Supprimer une adresse
    public function destroy(Request $request, $id)
    {
        $address = Address::where('user_id', $request->user()->id)->findOrFail($id);
        $address->delete();

        return response()->json(['message' => 'Adresse supprimée avec succès']);
    }
}
