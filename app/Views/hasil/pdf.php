<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        .header h2 { margin: 0 0 5px 0; color: #2c3e50; }
        .header p { margin: 0; color: #7f8c8d; font-size: 10px; }
        
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #bdc3c7;
            padding: 8px 10px;
            text-align: left;
        }
        table.data-table th {
            background-color: #34495e;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bg-light { background-color: #f9f9f9; }
        
        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #7f8c8d;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>HASIL SELEKSI PENERIMA BEASISWA</h2>
        <p>Program: <?= esc($settings['nama_beasiswa'] ?? 'Beasiswa Berprestasi') ?> (Metode SAW)</p>
        <p>Dicetak pada: <?= date('d M Y H:i:s') ?></p>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="8%">Rank</th>
                <th width="15%">NIM</th>
                <th width="40%">Nama Lengkap Mahasiswa</th>
                <th width="20%">Nilai Preferensi</th>
                <th width="17%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $mode = $settings['mode_seleksi'] ?? 'top_n';
                $topN = (int)($settings['top_n'] ?? 5);
                $thresh = (float)($settings['threshold'] ?? 0.75);
                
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
            ?>
            <?php foreach ($ranking as $r): ?>
                <?php $isLolos = in_array($r['mahasiswa_id'], $lolosIds); ?>
                <tr class="<?= $isLolos ? 'bg-light' : '' ?>">
                    <td class="text-center"><b><?= $r['ranking'] ?></b></td>
                    <td class="text-center"><?= esc($r['nim']) ?></td>
                    <td><?= esc($r['nama']) ?></td>
                    <td class="text-center"><?= number_format($r['nilai_preferensi'], 4) ?></td>
                    <td class="text-center" style="<?= $isLolos ? 'color:green; font-weight:bold;' : 'color:gray;' ?>">
                        <?= $isLolos ? 'DITERIMA' : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 50px;">
        <tr>
            <td width="60%"></td>
            <td width="40%" class="text-center">
                <p>Mengetahui,</p>
                <p style="margin-top: 60px;"><b>Tim Penyeleksi Beasiswa</b></p>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini digenerate secara otomatis oleh Sistem Pendukung Keputusan.
    </div>

</body>
</html>
