<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Isi data destinasi wisata nyata di Indonesia.
     * Aman dijalankan ulang karena memakai updateOrCreate berdasarkan nama.
     */
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Pantai Kuta',
                'location' => 'Badung, Bali',
                'ticket_price' => 0,
            ],
            [
                'name' => 'Candi Borobudur',
                'location' => 'Magelang, Jawa Tengah',
                'ticket_price' => 50000,
            ],
            [
                'name' => 'Danau Toba',
                'location' => 'Sumatera Utara',
                'ticket_price' => 25000,
            ],
            [
                'name' => 'Raja Ampat',
                'location' => 'Papua Barat Daya',
                'ticket_price' => 100000,
            ],
            [
                'name' => 'Gunung Bromo',
                'location' => 'Jawa Timur',
                'ticket_price' => 35000,
            ],
            [
                'name' => 'Candi Muaro Jambi',
                'location' => 'Muaro Jambi, Jambi',
                'ticket_price' => 10000,
            ],
        ];

        foreach ($destinations as $destination) {
            Destination::updateOrCreate(
                ['name' => $destination['name']],
                $destination,
            );
        }
    }
}
