<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Address;
use App\Models\User;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        // On récupère un utilisateur pour associer les adresses
        $user = User::first(); // On suppose qu’un utilisateur existe déjà

        if (!$user) {
            $this->command->info("Aucun utilisateur trouvé, créez-en un avant de lancer le seeder.");
            return;
        }

        // Exemple de données d'adresses
        $addresses = [
            [
                'house_number' => '125',
                'street_name' => 'Rue Niger',
                'quartier' => 'Kobaya',
                'commune' => 'Lambanyi',
                'prefecture' => 'Conakry',
                'landmark' => 'Mosquée centrale',
                'address_type' => 'résidentielle',
                'building_type' => 'Maison',
                'photo' => null,
                'latitude' => 9.6210000,
                'longitude' => -13.5790000,
            ],
            [
                'house_number' => '45',
                'street_name' => 'Avenue de la République',
                'quartier' => 'Matam',
                'commune' => 'Matoto',
                'prefecture' => 'Conakry',
                'landmark' => 'Centre commercial',
                'address_type' => 'commerciale',
                'building_type' => 'Bureau',
                'photo' => null,
                'latitude' => 9.6030000,
                'longitude' => -13.5785000,
            ],
            [
                'house_number' => '7',
                'street_name' => 'Rue Soguipah',
                'quartier' => 'Touloun',
                'commune' => 'Dixinn',
                'prefecture' => 'Conakry',
                'landmark' => 'Ecole primaire',
                'address_type' => 'institutionnelle',
                'building_type' => 'Bâtiment public',
                'photo' => null,
                'latitude' => 9.6205000,
                'longitude' => -13.5530000,
            ],
        ];

        // Création des adresses
        foreach ($addresses as $data) {
            $user->addresses()->create($data);
        }

        $this->command->info("Seeder d'adresses exécuté avec succès !");
    }
}
