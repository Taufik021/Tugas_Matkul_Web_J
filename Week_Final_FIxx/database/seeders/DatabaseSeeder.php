<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Program;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin BangunSewa',
                'password' => 'password',
                'role' => 'admin',
                'phone' => '081200000001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Demo User',
                'password' => 'password',
                'role' => 'user',
                'phone' => '081234567890',
            ]
        );

        $categories = [
            'alat-listrik' => Category::updateOrCreate(
                ['slug' => 'alat-listrik'],
                ['name' => 'Alat Listrik']
            ),
            'alat-akses' => Category::updateOrCreate(
                ['slug' => 'alat-akses'],
                ['name' => 'Alat Akses']
            ),
            'alat-konstruksi' => Category::updateOrCreate(
                ['slug' => 'alat-konstruksi'],
                ['name' => 'Alat Konstruksi']
            ),
            'alat-potong' => Category::updateOrCreate(
                ['slug' => 'alat-potong'],
                ['name' => 'Alat Potong']
            ),
        ];

        $items = [
            [
                'nama' => 'Bor Tangan',
                'deskripsi' => 'Bor listrik cordless bertenaga tinggi untuk membuat lubang pada kayu, logam, dan dinding dengan praktis tanpa ribet kabel.',
                'image' => 'programs/bor-tangan.jpg',
                'category' => 'alat-listrik',
                'price_per_day' => 50000,
                'stock' => 3,
            ],
            [
                'nama' => 'Gerinda Tangan',
                'deskripsi' => 'Gerinda tangan serbaguna untuk memotong, merapikan, dan menghaluskan material besi, keramik, maupun beton pada pekerjaan renovasi.',
                'image' => 'programs/gerinda-tangan.jpg',
                'category' => 'alat-listrik',
                'price_per_day' => 45000,
                'stock' => 2,
            ],
            [
                'nama' => 'Tangga Aluminium',
                'deskripsi' => 'Tangga lipat aluminium ringan dan kokoh untuk pekerjaan pengecatan, pemasangan instalasi, maupun perbaikan di area yang lebih tinggi.',
                'image' => 'programs/tangga-aluminium.jpg',
                'category' => 'alat-akses',
                'price_per_day' => 35000,
                'stock' => 2,
            ],
            [
                'nama' => 'Mesin Molen Beton',
                'deskripsi' => 'Mesin pengaduk semen, pasir, kerikil, dan air untuk menghasilkan adukan beton merata serta menghemat waktu dan tenaga proyek.',
                'image' => 'programs/molen-beton.jpg',
                'category' => 'alat-konstruksi',
                'price_per_day' => 250000,
                'stock' => 1,
            ],
            [
                'nama' => 'Jack Hammer',
                'deskripsi' => 'Mesin penghancur beton bertenaga besar untuk pekerjaan pembongkaran dinding, lantai cor, maupun renovasi bangunan berat.',
                'image' => 'programs/jack-hammer.jpg',
                'category' => 'alat-listrik',
                'price_per_day' => 200000,
                'stock' => 1,
            ],
            [
                'nama' => 'Mesin Pemotong Keramik',
                'deskripsi' => 'Alat pemotong keramik manual dengan rel presisi untuk menghasilkan potongan rapi sesuai ukuran pemasangan lantai dan dinding.',
                'image' => 'programs/pemotong-keramik.jpg',
                'category' => 'alat-potong',
                'price_per_day' => 75000,
                'stock' => 2,
            ],
        ];

        foreach ($items as $item) {
            Program::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'image' => $item['image'],
                ]
            );

            Tool::updateOrCreate(
                ['name' => $item['nama']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'image_url' => '/storage/' . $item['image'],
                    'image_source' => 'BangunSewa Studio',
                    'description' => $item['deskripsi'],
                    'price_per_day' => $item['price_per_day'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}
