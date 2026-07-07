<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'SpillDosen AI',
                'keterangan' => 'Nama situs/aplikasi utama.',
            ],
            [
                'key' => 'site_description',
                'value' => 'Platform analisis review dosen dan mata kuliah berbasis kecerdasan buatan untuk mahasiswa Indonesia.',
                'keterangan' => 'Deskripsi singkat platform.',
            ],
            [
                'key' => 'contact_email',
                'value' => 'support@spilldosen.ac.id',
                'keterangan' => 'Email kontak resmi untuk bantuan dan laporan.',
            ],
            [
                'key' => 'maintenance_mode',
                'value' => 'false',
                'keterangan' => 'Status pemeliharaan situs (true/false).',
            ],
            [
                'key' => 'enable_ai_summary',
                'value' => 'true',
                'keterangan' => 'Aktifkan fitur ringkasan sentimen ulasan menggunakan AI.',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
