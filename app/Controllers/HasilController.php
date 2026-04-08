<?php

namespace App\Controllers;

use App\Models\HasilModel;
use App\Models\SettingsModel;
use App\Models\MahasiswaModel;
use App\Libraries\SawService;

class HasilController extends BaseController
{
    public function index()
    {
        // LOGIKA PENENTUAN KELULUSAN (HALAMAN HASIL):
        // Fungsi ini bertugas memuat hasil akhir ranking dan memfilter siapa saja 
        // mahasiswa yang statusnya "Lolos" berdasarkan pengaturan sistem. 
        // Lolos dapat berbasis kuota / Top N (misal: ambil 5 terbaik) atau berbasis batas angka / Threshold.
        $hasilModel    = new HasilModel();
        $settingsModel = new SettingsModel();
        
        $ranking = $hasilModel->getRanking();
        
        $mode    = $settingsModel->getValue('mode_seleksi', 'top_n');
        $topN    = (int) $settingsModel->getValue('top_n', 5);
        $thresh  = (float) $settingsModel->getValue('threshold', 0.75);

        // Cari tahu list mahasiswa mana yang "Lolos" berdasarkan pengaturan
        $lolosIds = [];
        if ($mode === 'top_n') {
            $lolos = array_slice($ranking, 0, $topN);
            $lolosIds = array_column($lolos, 'mahasiswa_id');
        } else {
            foreach ($ranking as $r) {
                if ($r['nilai_preferensi'] >= $thresh) {
                    $lolosIds[] = $r['mahasiswa_id'];
                }
            }
        }

        $data = [
            'title'    => 'Hasil Perhitungan SAW',
            'ranking'  => $ranking,
            'lolosIds' => $lolosIds,
            'mode'     => $mode,
            'topN'     => $topN,
            'thresh'   => $thresh
        ];

        return view('hasil/index', $data);
    }

    public function calculate()
    {
        // CSRF Check is automatic by filter (Post only)
        $sawService = new SawService();
        $result = $sawService->calculate();

        if ($result['status'] === true) {
            return redirect()->to('/hasil')->with('success', $result['message']);
        } else {
            return redirect()->back()->with('error', $result['message']);
        }
    }

    public function detail($mahasiswaId)
    {
        $hasilModel = new HasilModel();
        $detail = $hasilModel->getDetailByMahasiswa($mahasiswaId);

        if (empty($detail)) {
            return redirect()->to('/hasil')->with('error', 'Detail hasil tidak ditemukan.');
        }

        $data = [
            'title'  => 'Detail Perhitungan',
            'detail' => $detail
        ];

        return view('hasil/detail', $data);
    }

    public function updateSettings()
    {
        $settingsModel = new SettingsModel();
        
        $mode = $this->request->getPost('mode_seleksi');
        $topN = $this->request->getPost('top_n');
        $thresh = $this->request->getPost('threshold');

        if (in_array($mode, ['top_n', 'threshold'])) {
            $settingsModel->setValue('mode_seleksi', $mode);
        }
        if (is_numeric($topN)) {
            $settingsModel->setValue('top_n', (int)$topN);
        }
        if (is_numeric($thresh)) {
            $settingsModel->setValue('threshold', (float)$thresh);
        }

        return redirect()->back()->with('success', 'Pengaturan seleksi berhasil diperbarui.');
    }

    public function exportPdf()
    {
        // FITUR EKSPOR KE PDF (Pembuatan Laporan):
        // Menggunakan library pihak ketiga (DomPDF) untuk mengkonversi tampilan tabel HTML
        // menjadi cetakan dokumen file PDF secara langsung (on-the-fly) agar dapat diarsip oleh panitia.
        // This will be mapped to DomPDF generation view
        $hasilModel    = new HasilModel();
        $settingsModel = new SettingsModel();
        
        $ranking = $hasilModel->getRanking();
        
        if (empty($ranking)) {
            return redirect()->to('/hasil')->with('error', 'Data hasil masih kosong, lakukan perhitungan terlebih dahulu.');
        }

        $data = [
            'title'   => 'Laporan Penerima Beasiswa',
            'ranking' => $ranking,
            'settings' => $settingsModel->getAllAsMap()
        ];

        // Ensure dompdf is loaded. We'll handle this logic assuming it's installed via composer.
        try {
            $html = view('hasil/pdf', $data);
            
            $options = new \Dompdf\Options();
            $options->set('defaultFont', 'sans-serif');
            $options->set('isRemoteEnabled', true);

            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Laporan_Beasiswa_" . date('Ymd_His') . ".pdf", array("Attachment" => true));
            die(); // prevent CI from outputting anything else
        } catch (\Exception $e) {
            return redirect()->to('/hasil')->with('error', 'Gagal memanggil DomPDF. Pastikan package sudah diinstall. Pesan: ' . $e->getMessage());
        }
    }

    public function exportExcel()
    {
        // We'll use PhpSpreadsheet to export
        $hasilModel = new HasilModel();
        $ranking = $hasilModel->getRanking();

        if (empty($ranking)) {
            return redirect()->to('/hasil')->with('error', 'Data hasil masih kosong, lakukan perhitungan terlebih dahulu.');
        }

        try {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'Ranking');
            $sheet->setCellValue('B1', 'NIM');
            $sheet->setCellValue('C1', 'Nama Mahasiswa');
            $sheet->setCellValue('D1', 'Nilai Preferensi');

            $row = 2;
            foreach ($ranking as $r) {
                $sheet->setCellValue('A' . $row, $r['ranking']);
                $sheet->setCellValueExplicit('B' . $row, $r['nim'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue('C' . $row, rtrim(strip_tags($r['nama'])));
                $sheet->setCellValue('D' . $row, $r['nilai_preferensi']);
                $row++;
            }

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Hasil_SAW_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            die();
        } catch (\Exception $e) {
            return redirect()->to('/hasil')->with('error', 'Gagal memanggil PhpSpreadsheet. Pastikan package sudah diinstall. Pesan: ' . $e->getMessage());
        }
    }
}
