<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $customersData = [
            [
                'name' => 'Budi Santoso',
                'username' => 'budisantoso',
                'email' => 'budi@example.com',
                'phone' => '081234567891',
            ],
            [
                'name' => 'Siti Rahmawati',
                'username' => 'sitirahma',
                'email' => 'siti@example.com',
                'phone' => '081234567892',
            ],
            [
                'name' => 'Rudi Hermawan',
                'username' => 'rudihermawan',
                'email' => 'rudi@example.com',
                'phone' => '081234567893',
            ],
            [
                'name' => 'Dewi Lestari',
                'username' => 'dewilestari',
                'email' => 'dewi@example.com',
                'phone' => '081234567894',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'username' => 'ahmadfauzi',
                'email' => 'ahmad@example.com',
                'phone' => '081234567895',
            ],
        ];

        $customerUsers = [];
        foreach ($customersData as $c) {
            $customerUsers[] = User::firstOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'username' => $c['username'],
                    'phone' => $c['phone'],
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                ]
            );
        }

        $reviews = [
            [
                'customer_id' => $customerUsers[0]->id,
                'rating' => 5,
                'comment' => 'Hasil pembuatan Kitchen Set dari NAKA Home Dekor luar biasa bagus! Pengerjaannya rapi, material anti-rayapnya berkualitas tinggi, dan pemasangan soft-close engselnya sangat presisi. Sangat recommended!',
                'is_approved' => true,
            ],
            [
                'customer_id' => $customerUsers[1]->id,
                'rating' => 5,
                'comment' => 'Interior kamar tidur utama kami jadi seperti hotel bintang 5. Tim desainer sangat komunikatif dan responsif dalam menyesuaikan keinginan kami. Terima kasih NAKA Home Dekor!',
                'is_approved' => true,
            ],
            [
                'customer_id' => $customerUsers[2]->id,
                'rating' => 5,
                'comment' => 'Backdrop TV dan kisi-kisi kayu di ruang tamu pengerjaannya tepat waktu sesuai jadwal. Hasilnya persis seperti 3D visualisasi awal. Puas sekali!',
                'is_approved' => true,
            ],
            [
                'customer_id' => $customerUsers[3]->id,
                'rating' => 4,
                'comment' => 'Custom wardrobe di rumah kami dikerjakan dengan sangat teliti. Kompartemen dalamnya lega dan fungsional. Pelayanannya ramah dan profesional.',
                'is_approved' => true,
            ],
            [
                'customer_id' => $customerUsers[4]->id,
                'rating' => 5,
                'comment' => 'Renovasi interior cafe kami membuat pengunjung betah dan tempat jadi sangat instagrammable. Kualitas finishing cat duco dan kayu mewahnya juara!',
                'is_approved' => true,
            ],
        ];

        foreach ($reviews as $data) {
            Review::updateOrCreate(
                [
                    'customer_id' => $data['customer_id'],
                    'comment' => $data['comment'],
                ],
                $data
            );
        }
    }
}
