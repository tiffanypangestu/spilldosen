<?php

namespace Database\Factories;

use App\Models\Badge;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Badge>
 */
class BadgeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Badge::class;

    /**
     * A static counter fallback.
     */
    private static int $order = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $badges = [
            ['nama' => 'Spiller Pertama', 'desc' => 'Menulis review pertama di aplikasi', 'icon' => 'first-review.svg', 'syarat' => 'Kirim 1 review'],
            ['nama' => 'Reviewer Aktif', 'desc' => 'Menulis minimal 5 review dosen', 'icon' => 'active-reviewer.svg', 'syarat' => 'Kirim 5 review'],
            ['nama' => 'Dosen Analyzer', 'desc' => 'Menulis minimal 10 review dosen', 'icon' => 'expert-reviewer.svg', 'syarat' => 'Kirim 10 review'],
            ['nama' => 'Starter Diskusi', 'desc' => 'Memulai diskusi pertama di forum', 'icon' => 'first-discussion.svg', 'syarat' => 'Buat 1 thread diskusi'],
            ['nama' => 'Sosok Populer', 'desc' => 'Mendapatkan 50 kali dilihat pada diskusi', 'icon' => 'popular.svg', 'syarat' => 'Thread diskusi dilihat 50 kali'],
            ['nama' => 'Pemberi Solusi', 'desc' => 'Menjawab 5 diskusi mahasiswa lain', 'icon' => 'helper.svg', 'syarat' => 'Kirim 5 balasan diskusi'],
            ['nama' => 'Reviewer Tepercaya', 'desc' => 'Mendapatkan 10 vote Helpful pada review', 'icon' => 'trusted.svg', 'syarat' => '10 review ditandai helpful'],
            ['nama' => 'Pembaca Setia', 'desc' => 'Menyimpan 10 bookmark dosen/matkul', 'icon' => 'bookmark-master.svg', 'syarat' => 'Simpan 10 bookmark'],
            ['nama' => 'Pionir Kampus', 'desc' => 'Pengguna awal aplikasi SpillDosen AI', 'icon' => 'pioneer.svg', 'syarat' => 'Bergabung di masa awal aplikasi'],
            ['nama' => 'Akademisi Sejati', 'desc' => 'Membuat perencanaan semester lengkap', 'icon' => 'academic.svg', 'syarat' => 'Buat 1 Rencana Semester']
        ];

        try {
            $badge = fake()->unique()->randomElement($badges);
            $nama = $badge['nama'];
            $deskripsi = $badge['desc'];
            $icon = $badge['icon'];
            $syarat = $badge['syarat'];
        } catch (\OverflowException $e) {
            $nama = 'Badge ' . ucfirst(fake()->word()) . ' ' . self::$order++;
            $deskripsi = fake()->sentence();
            $icon = 'default.svg';
            $syarat = 'Syarat khusus';
        }

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'deskripsi' => $deskripsi,
            'icon' => $icon,
            'syarat' => $syarat,
        ];
    }
}
