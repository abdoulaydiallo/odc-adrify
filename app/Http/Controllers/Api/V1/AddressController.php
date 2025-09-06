<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Address;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Illuminate\Support\Str;
use Endroid\QrCode\Writer\PngWriter;

class AddressController extends Controller
{
    public function validateAddress(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:validated,rejected',
        ]);

        $address = Address::findOrFail($id);

        $address->validated_status = $request->status;
        $address->validated_at = $request->status === 'validated' ? now() : null;
        $address->save();

        return response()->json([
            'message' => 'Address validation updated successfully',
            'address' => $address
        ]);
    }

    // -------------------------
    // Feature : Récupérer toutes les adresses
    // -------------------------
    public function getUserAddresses(Request $request)
    {
        $userId = $request->user()->id;

        $query = Address::where('user_id', $userId)
            ->orWhereHas('users', fn($q) => $q->where('user_id', $userId));

        // Filtres
        if ($request->filled('address_type')) {
            $query->where('address_type', $request->address_type);
        }

        if ($request->filled('building_type')) {
            $query->where('building_type', $request->building_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('is_validated')) {
            $query->where('is_validated', filter_var($request->is_validated, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('commune')) {
            $query->where('commune', 'like', '%' . $request->commune . '%');
        }

        if ($request->filled('prefecture')) {
            $query->where('prefecture', 'like', '%' . $request->prefecture . '%');
        }

        // Recherche
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('street_name', 'like', "%{$search}%")
                    ->orWhere('quartier', 'like', "%{$search}%")
                    ->orWhere('commune', 'like', "%{$search}%")
                    ->orWhere('landmark', 'like', "%{$search}%")
                    ->orWhere('house_number', 'like', "%{$search}%")
                    ->orWhere('prefecture', 'like', "%{$search}%");
            });
        }

        $addresses = $query->get();

        $data = $addresses->map(fn($address) => [
            'id' => $address->id,
            'house_number' => $address->house_number,
            'street_name' => $address->street_name,
            'quartier' => $address->quartier,
            'landmark' => $address->landmark,
            'commune' => $address->commune,
            'prefecture' => $address->prefecture,
            'latitude' => $address->latitude,
            'longitude' => $address->longitude,
            'photo' => $address->photo,
            'address_type' => $address->address_type,
            'building_type' => $address->building_type,
            'status' => $address->status,
            'is_validated' => $address->is_validated,
            'share_link' => url('/s/' . $address->share_code),
            'qr_code' => $address->qr_code ?? $this->generateQrCode($address->share_code),
            'created_at' => $address->created_at?->toDateTimeString(),
            'updated_at' => $address->updated_at?->toDateTimeString(),
        ]);

        return response()->json($data);
    }

    // -------------------------
    // Feature : Cartographie
    // -------------------------
    public function map(Request $request)
    {
        $query = Address::where('user_id', $request->user()->id)
            ->orWhereHas('users', fn($q) => $q->where('user_id', $request->user()->id));

        if ($request->filled('address_type')) {
            $query->where('address_type', $request->address_type);
        }

        $addresses = $query->get();

        $data = $addresses->map(fn($address) => [
            'id' => $address->id,
            'house_number' => $address->house_number,
            'street_name' => $address->street_name,
            'quartier' => $address->quartier,
            'landmark' => $address->landmark,
            'commune' => $address->commune,
            'prefecture' => $address->prefecture,
            'latitude' => $address->latitude,
            'longitude' => $address->longitude,
            'photo' => $address->photo,
            'address_type' => $address->address_type,
            'building_type' => $address->building_type,
            'status' => $address->status,
            'is_validated' => $address->is_validated,
            'share_link' => url('/s/' . $address->share_code),
            'qr_code' => $this->generateQrCode($address->share_code)
        ]);

        return response()->json($data);
    }

    // -------------------------
    // Fonctionnalité : share
    // -------------------------
    public function share(Request $request, $id)
    {
        $userId = $request->user()->id;

        // Seul le créateur peut partager
        $address = Address::where('user_id', $userId)
            ->where('id', $id)
            ->firstOrFail();

        // Générer un share_code unique si inexistant
        if (!$address->share_code) {
            $address->share_code = Str::upper(Str::random(10));
        }

        // Mettre à jour le status pour indiquer que l'adresse est partagée
        $address->status = 'shared';
        $address->save();

        return response()->json([
            'share_link' => url('/s/' . $address->share_code),
            'address' => $address,
        ]);
    }

    // -------------------------
    // Recherche dynamique
    // -------------------------
    public function search(Request $request)
    {
        $userId = $request->user()->id;
        $query  = $request->input('q');

        $addresses = Address::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->orWhereHas('users', fn($sub) => $sub->where('user_id', $userId));
        })
            ->when($query, function ($q) use ($query) {
                $q->where('street', 'like', "%{$query}%")
                    ->orWhere('quartier', 'like', "%{$query}%")
                    ->orWhere('commune', 'like', "%{$query}%")
                    ->orWhere('landmark', 'like', "%{$query}%");
            })
            ->get();

        return response()->json($addresses);
    }

    // -------------------------
    // INDEX : liste des adresses accessibles à l'utilisateur
    // -------------------------
    public function index(Request $request)
    {
        $addresses = Address::where('user_id', $request->user()->id)
            ->orWhereHas('users', fn($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return response()->json($addresses);
    }

    // -------------------------
    // CRUD : store
    // -------------------------
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $address = $request->user()->addresses()->create($data);

        return response()->json([
            'message' => 'Adresse créée avec succès',
            'address' => $address,
            'share_link' => url('/s/' . $address->share_code)
        ], 201);
    }

    // -------------------------
    // CRUD : show
    // -------------------------
    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;

        $address = Address::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)                     // propriétaire
                ->orWhereHas('users', function ($q) use ($userId) {
                    $q->where('user_id', $userId);              // collaborateur
                });
        })
            ->where('id', $id)                                    // id exact demandé
            ->firstOrFail();

        return response()->json($address);
    }

    // -------------------------
    // CRUD : update
    // -------------------------
    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;

        $address = Address::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->orWhereHas('users', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
        })
            ->where('id', $id)
            ->firstOrFail();

        $address->update($request->all());

        return response()->json($address);
    }

    // -------------------------
    // CRUD : destroy
    // -------------------------
    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;

        $address = Address::where('user_id', $userId) // seul le propriétaire peut supprimer
            ->where('id', $id)
            ->firstOrFail();

        $address->delete();

        return response()->json(['message' => 'Adresse supprimée avec succès']);
    }

    // -------------------------
    // Helpers
    // -------------------------
    private function generateQrCode($shareCode)
    {
        $qr = Builder::create()
            ->writer(new PngWriter())
            ->data(url('/s/' . $shareCode))
            ->encoding(new Encoding('UTF-8'))
            ->size(150)
            ->margin(5)
            ->build();

        return 'data:image/png;base64,' . base64_encode($qr->getString());
    }

    private function uploadPhoto($file)
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        return $file->storeAs('addresses', $filename, 'public');
    }

    private function validateData(Request $request, $isUpdate = false)
    {
        $rules = [
            'house_number' => 'nullable|string|max:50',
            'street_name' => 'nullable|string|max:255',
            'quartier' => ($isUpdate ? 'sometimes|' : 'required|') . 'string|max:255',
            'commune' => ($isUpdate ? 'sometimes|' : 'required|') . 'string|max:255',
            'prefecture' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'address_type' => 'nullable|string|max:100',
            'building_type' => 'nullable|string|max:100',
            'latitude' => ($isUpdate ? 'sometimes|' : 'required|') . 'numeric|between:-90,90',
            'longitude' => ($isUpdate ? 'sometimes|' : 'required|') . 'numeric|between:-180,180',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        return $request->validate($rules);
    }
}
