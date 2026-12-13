<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Database\Seeder;

class YasinNailiSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@coba.test'],
            [
                'name' => 'Admin Coba',
                'password' => bcrypt('password'),
            ]
        );

        $invitation = Invitation::updateOrCreate(
            ['user_id' => $user->id],
            [
                'slug' => 'yasin-naili',
                'groom_nickname' => 'Yasin',
                'groom_name' => 'Muhammad Yasin',
                'groom_title' => 'S.Kom.',
                'groom_child_order' => 'Pertama',
                'groom_ig_username' => 'yasin',
                'groom_link' => 'https://instagram.com/yasin',
                'bride_nickname' => 'Naili',
                'bride_name' => 'Naili Rahmah',
                'bride_title' => 'S.Pd.',
                'bride_child_order' => 'Kedua',
                'bride_ig_username' => 'naili',
                'bride_link' => 'https://instagram.com/naili',
                'event_date' => '2027-01-17',
            ]
        );

        // Families
        $families = [
            'groom_father' => 'Bapak H. Ahmad',
            'groom_mother' => 'Ibu Hj. Fatimah',
            'bride_father' => 'Bapak H. Sulaiman',
            'bride_mother' => 'Ibu Hj. Aminah',
        ];
        foreach ($families as $role => $name) {
            $invitation->family()->updateOrCreate(
                ['role' => $role],
                ['name' => $name, 'is_deceased' => false]
            );
        }

        // Events
        if ($invitation->event()->count() === 0) {
            $invitation->event()->createMany([
                [
                    'name' => 'Akad Nikah',
                    'event_date' => '2027-01-17',
                    'waktu' => '08:00:00',
                    'location' => 'Masjid Agung Al-Falah',
                    'gmap_link' => 'https://maps.google.com',
                ],
                [
                    'name' => 'Resepsi Pernikahan',
                    'event_date' => '2027-01-17',
                    'waktu' => '11:00:00',
                    'location' => 'Gedung Serbaguna Nusantara',
                    'gmap_link' => 'https://maps.google.com',
                ],
            ]);
        }

        // Stories
        if ($invitation->story()->count() === 0) {
            $invitation->story()->createMany([
                [
                    'title' => 'Awal Bertemu',
                    'cerita' => 'Pertama kali dipertemukan dalam sebuah kegiatan kampus dan mulai saling mengenal.',
                    'urutan' => 1,
                ],
                [
                    'title' => 'Lamaran',
                    'cerita' => 'Dengan restu kedua orang tua, kami melangkah ke jenjang yang lebih serius.',
                    'urutan' => 2,
                ],
            ]);
        }

        // Rekenings
        if ($invitation->rekening()->count() === 0) {
            $bca = Bank::firstOrCreate(['name' => 'BCA']);
            $bri = Bank::firstOrCreate(['name' => 'BRI']);

            $invitation->rekening()->createMany([
                [
                    'role' => 'groom',
                    'bank_id' => $bca->id,
                    'nama' => 'Muhammad Yasin',
                    'nomor_rekening' => '1234567890',
                ],
                [
                    'role' => 'bride',
                    'bank_id' => $bri->id,
                    'nama' => 'Naili Rahmah',
                    'nomor_rekening' => '0987654321',
                ],
            ]);
        }

        // Sample Guests
        $guests = [
            ['guests_name' => 'Budi Santoso', 'slug' => 'budi-santoso', 'wa' => '6281234567890', 'role' => 'groom_guest'],
            ['guests_name' => 'Siti Aisyah', 'slug' => 'siti-aisyah', 'wa' => '6281298765432', 'role' => 'bride_guest'],
        ];
        foreach ($guests as $guest) {
            $invitation->guest()->firstOrCreate(
                ['slug' => $guest['slug']],
                $guest
            );
        }

        // Media from public/image/yasin/
        $basePath = public_path('image/yasin');
        $addMedia = function (string $filename, string $collection) use ($invitation, $basePath): void {
            $path = $basePath . DIRECTORY_SEPARATOR . $filename;
            if (file_exists($path)) {
                $invitation->addMedia($path)
                    ->preservingOriginal()
                    ->toMediaCollection($collection, 'foto');
            }
        };

        if ($invitation->getMedia('cover_image')->isEmpty()) {
            $addMedia('Naili 24 Yasin (1).jpg', 'cover_image');
        }
        if ($invitation->getMedia('bride_image')->isEmpty()) {
            $addMedia('Naili 24 Yasin (2).jpg', 'bride_image');
        }
        if ($invitation->getMedia('groom_image')->isEmpty()) {
            $addMedia('Naili 24 Yasin (3).jpg', 'groom_image');
        }
        if ($invitation->getMedia('hero')->isEmpty()) {
            foreach ([4, 5, 6, 7] as $num) {
                $addMedia("Naili 24 Yasin ({$num}).jpg", 'hero');
            }
        }
        if ($invitation->getMedia('foto_gallery')->isEmpty()) {
            foreach ([8, 9, 10, 11] as $num) {
                $addMedia("Naili 24 Yasin ({$num}).jpg", 'foto_gallery');
            }
        }
    }
}
