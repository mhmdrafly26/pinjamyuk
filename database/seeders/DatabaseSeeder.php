<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\SystemSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin & Peminjam Demo
        User::updateOrCreate(
            ['email' => 'admin@pinjamyuk.test'],
            [
                'name' => 'Administrator Pinjamyuk',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'address' => 'Studio Utama Pinjamyuk',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'peminjam@pinjamyuk.test'],
            [
                'name' => 'Peminjam Teladan',
                'password' => Hash::make('password123'),
                'phone' => '089876543210',
                'address' => 'Jl. Fotografi No. 45, Bandung',
                'role' => 'peminjam',
            ]
        );

        // 2. Buat Kategori dan Sub-Kategori Peralatan Fotografi
        $categories = [
            [
                'name' => 'Kamera',
                'slug' => 'kamera',
                'description' => 'Berbagai jenis kamera profesional dan semi-pro',
                'sub' => ['Mirrorless', 'DSLR', 'Kamera Compact', 'Action Camera']
            ],
            [
                'name' => 'Lensa',
                'slug' => 'lensa',
                'description' => 'Lensa prime, zoom, dan makro berkualitas tinggi',
                'sub' => ['Kit Lens', 'Fix Lens 35mm', 'Fix Lens 50mm', 'Fix Lens 85mm', 'Wide Angle', 'Tele Zoom', 'Macro']
            ],
            [
                'name' => 'iPhone',
                'slug' => 'iphone',
                'description' => 'Unit iPhone khusus untuk kebutuhan videografi/fotografi mobile',
                'sub' => ['iPhone Pro Series', 'iPhone Standard Series']
            ],
            [
                'name' => 'Penyangga dan Stabilizer',
                'slug' => 'penyangga-dan-stabilizer',
                'description' => 'Tripod, monopod, gimbal, dan alat pendukung kestabilan',
                'sub' => ['Tripod', 'Monopod', 'Light Stand', 'Gimbal', 'Slider']
            ],
        ];

        foreach ($categories as $catData) {
            $category = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description']
                ]
            );

            foreach ($catData['sub'] as $subName) {
                $subSlug = \Illuminate\Support\Str::slug($subName);
                SubCategory::updateOrCreate(
                    ['category_id' => $category->id, 'slug' => $subSlug],
                    ['name' => $subName]
                );
            }
        }

        // 3. Konfigurasi Sistem Awal (Durasi Maksimal & Aturan)
        $settings = [
            ['key' => 'max_duration_tinggi', 'value' => '3', 'description' => 'Durasi maksimal peminjaman golongan nilai tinggi (Kamera, Lensa, iPhone) dalam hari'],
            ['key' => 'max_duration_menengah', 'value' => '7', 'description' => 'Durasi maksimal peminjaman golongan nilai menengah (Lighting, Gimbal) dalam hari'],
            ['key' => 'max_duration_rendah', 'value' => '7', 'description' => 'Durasi maksimal peminjaman golongan nilai rendah (Aksesori) dalam hari'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'description' => $setting['description']
                ]
            );
        }
    }
}
