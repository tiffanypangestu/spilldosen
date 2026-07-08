<?php

namespace App\Console\Commands;

use App\Models\Fakultas;
use Illuminate\Console\Command;

class BackfillUniversitasData extends Command
{
    protected $signature = 'fakultas:backfill-universitas';
    protected $description = 'Backfill universitas, kota, pulau data to existing fakultas records';

    public function handle()
    {
        $updates = [
            'sekolah-teknik-elektro-dan-informatika-itb' => ['universitas' => 'Institut Teknologi Bandung', 'kota' => 'Bandung', 'pulau' => 'Jawa'],
            'sekolah-teknik-sipil-dan-perencanaan-itb' => ['universitas' => 'Institut Teknologi Bandung', 'kota' => 'Bandung', 'pulau' => 'Jawa'],
            'sekolah-ilmu-dan-teknologi-hayati-itb' => ['universitas' => 'Institut Teknologi Bandung', 'kota' => 'Bandung', 'pulau' => 'Jawa'],
            'fakultas-teknologi-pertanian-ipb' => ['universitas' => 'IPB University', 'kota' => 'Bogor', 'pulau' => 'Jawa'],
            'fakultas-peternakan-ipb' => ['universitas' => 'IPB University', 'kota' => 'Bogor', 'pulau' => 'Jawa'],
            'fakultas-matematika-dan-ilmu-pengetahuan-alam-ipb' => ['universitas' => 'IPB University', 'kota' => 'Bogor', 'pulau' => 'Jawa'],
            'fakultas-kedokteran-universitas-airlangga' => ['universitas' => 'Universitas Airlangga', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-farmasi-universitas-airlangga' => ['universitas' => 'Universitas Airlangga', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-kesehatan-masyarakat-universitas-airlangga' => ['universitas' => 'Universitas Airlangga', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-sepuluh-nopember' => ['universitas' => 'Institut Teknologi Sepuluh Nopember', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-teknologi-kelautan-universitas-sepuluh-nopember' => ['universitas' => 'Institut Teknologi Sepuluh Nopember', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-industri-kreatif-universitas-sepuluh-nopember' => ['universitas' => 'Institut Teknologi Sepuluh Nopember', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-diponegoro' => ['universitas' => 'Universitas Diponegoro', 'kota' => 'Semarang', 'pulau' => 'Jawa'],
            'fakultas-ekonomika-dan-bisnis-universitas-diponegoro' => ['universitas' => 'Universitas Diponegoro', 'kota' => 'Semarang', 'pulau' => 'Jawa'],
            'fakultas-hukum-universitas-diponegoro' => ['universitas' => 'Universitas Diponegoro', 'kota' => 'Semarang', 'pulau' => 'Jawa'],
            'fakultas-teknologi-informasi-telkom-university' => ['universitas' => 'Telkom University', 'kota' => 'Bandung', 'pulau' => 'Jawa'],
            'fakultas-ilmu-komputer-universitas-brawijaya' => ['universitas' => 'Universitas Brawijaya', 'kota' => 'Malang', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-sebelas-maret' => ['universitas' => 'Universitas Sebelas Maret', 'kota' => 'Solo', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-negeri-yogyakarta' => ['universitas' => 'Universitas Negeri Yogyakarta', 'kota' => 'Yogyakarta', 'pulau' => 'Jawa'],
            'fakultas-ilmu-pendidikan-universitas-negeri-semarang' => ['universitas' => 'Universitas Negeri Semarang', 'kota' => 'Semarang', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-jember' => ['universitas' => 'Universitas Jember', 'kota' => 'Jember', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-gadjah-mada' => ['universitas' => 'Universitas Gadjah Mada', 'kota' => 'Yogyakarta', 'pulau' => 'Jawa'],
            'fakultas-teknologi-informasi-universitas-kristen-petra' => ['universitas' => 'Universitas Kristen Petra', 'kota' => 'Surabaya', 'pulau' => 'Jawa'],
            'fakultas-teknik-universitas-katolik-parahyangan' => ['universitas' => 'Universitas Katolik Parahyangan', 'kota' => 'Bandung', 'pulau' => 'Jawa'],
            'fakultas-teknologi-informasi-universitas-atma-jaya-yogyakarta' => ['universitas' => 'Universitas Atma Jaya Yogyakarta', 'kota' => 'Yogyakarta', 'pulau' => 'Jawa'],
            'fakultas-teknologi-industri-universitas-islam-indonesia' => ['universitas' => 'Universitas Islam Indonesia', 'kota' => 'Yogyakarta', 'pulau' => 'Jawa'],
            // Universitas Indonesia faculties (generic slugs)
            'fakultas-ilmu-komputer' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-teknik' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-kedokteran' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-ekonomi-dan-bisnis' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-hukum' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-matematika-dan-ilmu-pengetahuan-alam' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-ilmu-sosial-dan-ilmu-politik' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-psikologi' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
            'fakultas-ilmu-budaya' => ['universitas' => 'Universitas Indonesia', 'kota' => 'Depok', 'pulau' => 'Jawa'],
        ];

        $count = 0;
        foreach ($updates as $slug => $data) {
            $affected = Fakultas::where('slug', $slug)->update($data);
            $count += $affected;
        }

        $this->info("Updated {$count} fakultas records with universitas data.");
        $this->info("Total with universitas: " . Fakultas::whereNotNull('universitas')->count());
        $this->info("Total without universitas: " . Fakultas::whereNull('universitas')->count());

        Fakultas::whereNull('universitas')->select('id', 'slug')->get()->each(function($f) {
            $this->warn("  Missing: [{$f->id}] {$f->slug}");
        });
    }
}
