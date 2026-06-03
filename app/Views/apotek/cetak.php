<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salinan Resep - <?= esc($prescription['no_antrean']) ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            color: #000;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
        }
        .content {
            margin-top: 10px;
        }
        .title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .patient-info {
            font-size: 12px;
            margin-bottom: 10px;
        }
        .items {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .items td {
            padding: 5px 0;
            vertical-align: top;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        .preview-mode {
            background: white;
            margin: 0;
            width: 80mm;
        }
        @media print {
            @page { margin: 0; }
            body { margin: 5mm; }
            .no-print { display: none; }
            .preview-mode { width: auto; }
        }
        .no-print {
            margin-top: 20px;
            text-align: center;
        }
        .btn-print {
            padding: 10px 20px;
            background: #000;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
    </style>
</head>
<body class="<?= isset($_GET['preview']) ? 'preview-mode' : '' ?>" onload="<?= isset($_GET['preview']) ? '' : 'window.print(); setTimeout(() => { window.close(); }, 500);' ?>">
    <div class="header">
        <h1>KlinikKu</h1>
        <p>Instalasi Farmasi</p>
        <p><?= date('d M Y, H:i', strtotime($prescription['created_at'])) ?></p>
    </div>

    <div class="content">
        <div class="title">Salinan Resep</div>
        
        <div class="patient-info">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 30%;">Antrean</td>
                    <td style="width: 5%;">:</td>
                    <td style="font-weight: bold;"><?= esc($prescription['no_antrean']) ?></td>
                </tr>
                <tr>
                    <td>Pasien</td>
                    <td>:</td>
                    <td><?= esc($prescription['patient_name']) ?></td>
                </tr>
                <tr>
                    <td>RM</td>
                    <td>:</td>
                    <td><?= esc($prescription['no_rm']) ?></td>
                </tr>
                <tr>
                    <td>Dokter</td>
                    <td>:</td>
                    <td><?= esc($prescription['doctor_name']) ?></td>
                </tr>
            </table>
        </div>

        <div style="border-top: 1px dashed #000; margin: 10px 0;"></div>

        <table class="items">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td colspan="2" style="font-weight: bold;"><?= esc($item['nama_obat']) ?></td>
                    <td style="text-align: right;">x<?= esc($item['jumlah']) ?></td>
                </tr>
                <tr>
                    <td style="width: 10%;"></td>
                    <td colspan="2" style="font-style: italic; font-size: 11px;">
                        <?= esc($item['dosis']) ?> - <?= esc($item['aturan_pakai']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="footer">
        <p>Semoga lekas sembuh</p>
        <p>KlinikKu - Melayani dengan Sepenuh Hati</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">Cetak Ulang</button>
    </div>
</body>
</html>
