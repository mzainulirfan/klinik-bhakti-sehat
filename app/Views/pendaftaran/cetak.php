<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Antrean - <?= esc($visit['no_antrean']) ?></title>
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
            text-align: center;
        }
        .queue-number {
            font-size: 48px;
            font-weight: bold;
            margin: 10px 0;
        }
        .details {
            text-align: left;
            font-size: 12px;
            margin-top: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        .details table {
            width: 100%;
        }
        .details td {
            padding: 2px 0;
            vertical-align: top;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        @media print {
            @page {
                margin: 0;
            }
            body {
                margin: 5mm;
            }
            .no-print {
                display: none;
            }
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
    <style>
        .preview-mode {
            background: white;
            margin: 0;
            width: 80mm;
        }
        @media print {
            .preview-mode { width: auto; }
        }
    </style>
    <div class="header">
        <h1>KlinikKu</h1>
        <p>Manajemen Klinik Pratama</p>
        <p><?= date('d M Y, H:i', strtotime($visit['created_at'])) ?></p>
    </div>

    <div class="content">
        <p style="margin: 0; font-size: 14px;">NOMOR ANTREAN</p>
        <div class="queue-number"><?= esc($visit['no_antrean']) ?></div>
        <p style="margin: 0; font-size: 12px; font-weight: bold;"><?= esc($visit['layanan']) ?></p>
    </div>

    <div class="details">
        <table>
            <tr>
                <td style="width: 35%;">Pasien</td>
                <td style="width: 5%;">:</td>
                <td><?= esc($visit['patient_name']) ?></td>
            </tr>
            <tr>
                <td>No. RM</td>
                <td>:</td>
                <td><?= esc($visit['no_rm']) ?></td>
            </tr>
            <tr>
                <td>Dokter</td>
                <td>:</td>
                <td><?= esc($visit['doctor_name']) ?></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda</p>
        <p>Semoga lekas sembuh</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">Cetak Ulang</button>
    </div>
</body>
</html>
