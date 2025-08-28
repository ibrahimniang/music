<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Song;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        // Supprime les anciens enregistrements
        Song::truncate();

        // Ajoute les nouvelles chansons avec les liens Google Drive
        Song::create([
            'title' => 'Kalaajo',
            'filename' => 'https://drive.google.com/uc?export=download&id=13vPaxMpGhL5Z9iN9P2HWvewq2bM1YTlM'
        ]);
         Song::create([
            'title' => 'Bouyel',
            'filename' => 'https://drive.google.com/uc?export=download&id=1YBT2c0EHC03yKibMeKxuCqU0Jaa4WWC8'
        ]);
        
         Song::create([
            'title' => 'Sakambewdo',
            'filename' => 'https://drive.google.com/uc?export=download&id=1KNWzi0AGoC43RSsr1z77T7hwu3AhoJgh'
        ]);
       
         Song::create([
            'title' => 'Diofnde Fouta',
            'filename' => 'https://drive.google.com/uc?export=download&id=1pfe_J5HPteGSK37UdXsUdmCs2xB6HocD'
        ]);

         Song::create([
            'title' => 'Bambado',
            'filename' => 'https://drive.google.com/uc?export=download&id=1GCPSwh-yrn8YylkjFH_FOMDq6ZYVb_YY'
        ]);
          
          
        /*Song::create([
            'title' => 'Chanson 2',
            'filename' => 'https://drive.google.com/uc?export=download&id=TON_ID2'
        ]);*/
    }
}