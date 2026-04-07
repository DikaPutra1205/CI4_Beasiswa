<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed admin user
        $this->db->table('users')->insert([
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'nama'       => 'Administrator',
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // 2. Seed kriteria (total bobot = 1.0)
        $kriteria = [
            ['kode_kriteria' => 'C1', 'nama_kriteria' => 'IPK',                    'bobot' => 0.3500, 'tipe' => 'benefit'],
            ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Penghasilan Orang Tua',  'bobot' => 0.2500, 'tipe' => 'cost'],
            ['kode_kriteria' => 'C3', 'nama_kriteria' => 'Jumlah Tanggungan',      'bobot' => 0.2000, 'tipe' => 'benefit'],
            ['kode_kriteria' => 'C4', 'nama_kriteria' => 'Prestasi',               'bobot' => 0.2000, 'tipe' => 'benefit'],
        ];
        foreach ($kriteria as &$k) {
            $k['created_at'] = date('Y-m-d H:i:s');
            $k['updated_at'] = date('Y-m-d H:i:s');
        }
        $this->db->table('kriteria')->insertBatch($kriteria);

        // 3. Seed mahasiswa data sample
        $mahasiswaData = [
            ['nama' => 'Ahmad Fauzi',      'nim' => '2021001', 'ipk' => 3.85, 'penghasilan_orangtua' => 2500000,  'jumlah_tanggungan' => 4, 'prestasi' => 3],
            ['nama' => 'Budi Santoso',     'nim' => '2021002', 'ipk' => 3.20, 'penghasilan_orangtua' => 5000000,  'jumlah_tanggungan' => 2, 'prestasi' => 1],
            ['nama' => 'Citra Dewi',       'nim' => '2021003', 'ipk' => 3.75, 'penghasilan_orangtua' => 1500000,  'jumlah_tanggungan' => 5, 'prestasi' => 4],
            ['nama' => 'Doni Prasetyo',    'nim' => '2021004', 'ipk' => 2.90, 'penghasilan_orangtua' => 3000000,  'jumlah_tanggungan' => 3, 'prestasi' => 2],
            ['nama' => 'Eva Rahayu',       'nim' => '2021005', 'ipk' => 3.95, 'penghasilan_orangtua' => 1000000,  'jumlah_tanggungan' => 6, 'prestasi' => 5],
            ['nama' => 'Fajar Hidayat',    'nim' => '2021006', 'ipk' => 3.40, 'penghasilan_orangtua' => 4500000,  'jumlah_tanggungan' => 2, 'prestasi' => 2],
            ['nama' => 'Gina Puspita',     'nim' => '2021007', 'ipk' => 3.60, 'penghasilan_orangtua' => 2000000,  'jumlah_tanggungan' => 4, 'prestasi' => 3],
            ['nama' => 'Hendra Wijaya',    'nim' => '2021008', 'ipk' => 3.10, 'penghasilan_orangtua' => 6000000,  'jumlah_tanggungan' => 1, 'prestasi' => 1],
            ['nama' => 'Indah Permata',    'nim' => '2021009', 'ipk' => 3.88, 'penghasilan_orangtua' => 1200000,  'jumlah_tanggungan' => 5, 'prestasi' => 4],
            ['nama' => 'Joko Susilo',      'nim' => '2021010', 'ipk' => 2.75, 'penghasilan_orangtua' => 3500000,  'jumlah_tanggungan' => 3, 'prestasi' => 1],
        ];
        $now = date('Y-m-d H:i:s');
        foreach ($mahasiswaData as &$m) {
            $m['created_at'] = $now;
            $m['updated_at'] = $now;
        }
        $this->db->table('mahasiswa')->insertBatch($mahasiswaData);

        // 4. Seed penilaian (nilai sesuai field mahasiswa)
        // C1=IPK, C2=Penghasilan, C3=Jumlah Tanggungan, C4=Prestasi
        $mahasiswaRows = $this->db->table('mahasiswa')->orderBy('id', 'ASC')->get()->getResultArray();
        $kriteriaRows  = $this->db->table('kriteria')->orderBy('id', 'ASC')->get()->getResultArray();

        $nilaiMap = [
            // C1(IPK), C2(Penghasilan), C3(Tanggungan), C4(Prestasi)
            '2021001' => [3.85, 2500000, 4, 3],
            '2021002' => [3.20, 5000000, 2, 1],
            '2021003' => [3.75, 1500000, 5, 4],
            '2021004' => [2.90, 3000000, 3, 2],
            '2021005' => [3.95, 1000000, 6, 5],
            '2021006' => [3.40, 4500000, 2, 2],
            '2021007' => [3.60, 2000000, 4, 3],
            '2021008' => [3.10, 6000000, 1, 1],
            '2021009' => [3.88, 1200000, 5, 4],
            '2021010' => [2.75, 3500000, 3, 1],
        ];

        $penilaianBatch = [];
        foreach ($mahasiswaRows as $mhs) {
            $nilaiArr = $nilaiMap[$mhs['nim']] ?? [];
            foreach ($kriteriaRows as $idx => $krit) {
                $penilaianBatch[] = [
                    'mahasiswa_id' => $mhs['id'],
                    'kriteria_id'  => $krit['id'],
                    'nilai'        => $nilaiArr[$idx] ?? 0,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }
        $this->db->table('penilaian')->insertBatch($penilaianBatch);

        // 5. Seed default settings
        $settings = [
            ['key' => 'mode_seleksi',   'value' => 'top_n',  'description' => 'Mode seleksi: top_n atau threshold'],
            ['key' => 'top_n',          'value' => '5',      'description' => 'Jumlah penerima beasiswa (mode top_n)'],
            ['key' => 'threshold',      'value' => '0.75',   'description' => 'Nilai minimum preferensi (mode threshold)'],
            ['key' => 'nama_beasiswa',  'value' => 'Beasiswa Prestasi Akademik', 'description' => 'Nama program beasiswa'],
        ];
        foreach ($settings as &$s) {
            $s['created_at'] = $now;
            $s['updated_at'] = $now;
        }
        $this->db->table('settings')->insertBatch($settings);
    }
}
