<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - <?= esc($visit['no_antrean']) ?></title>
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
        .info {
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
        }
        .total-row {
            border-top: 1px dashed #000;
            font-weight: bold;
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
        <p>Bukti Pembayaran Resmi</p>
        <p><?= date('d M Y, H:i', strtotime($payment['paid_at'])) ?></p>
    </div>

    <div class="content">
        <div class="title">Kwitansi Pembayaran</div>
        
        <div class="info">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 30%;">Antrean</td>
                    <td style="width: 5%;">:</td>
                    <td style="font-weight: bold;"><?= esc($visit['no_antrean']) ?></td>
                </tr>
                <tr>
                    <td>Pasien</td>
                    <td>:</td>
                    <td><?= esc($visit['patient_name']) ?></td>
                </tr>
                <tr>
                    <td>RM</td>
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

        <div style="border-top: 1px dashed #000; margin: 10px 0;"></div>

        <!-- Rincian Biaya -->
        <p style="font-size: 11px; font-weight: bold; margin-bottom: 5px;">RINCIAN BIAYA:</p>
        <table class="items">
            <tr>
                <td>Biaya Konsultasi</td>
                <td style="text-align: right;"><?= format_rupiah($payment['biaya_konsultasi']) ?></td>
            </tr>
            <tr>
                <td>Biaya Tindakan</td>
                <td style="text-align: right;"><?= format_rupiah($payment['biaya_tindakan']) ?></td>
            </tr>
            <tr>
                <td>Biaya Obat</td>
                <td style="text-align: right;"><?= format_rupiah($payment['biaya_obat']) ?></td>
            </tr>
            <?php if (!empty($prescription_items)): ?>
                <?php foreach ($prescription_items as $item): ?>
                <tr>
                    <td style="padding-left: 10px; font-size: 10px; color: #444; line-height: 1.2;">
                        - <?= esc($item['nama_obat']) ?><br>
                        &nbsp;&nbsp;<?= esc($item['jumlah']) ?> x <?= format_rupiah($item['harga_satuan']) ?>
                    </td>
                    <td style="text-align: right; font-size: 10px; color: #444; vertical-align: bottom;">
                        <?= format_rupiah($item['jumlah'] * $item['harga_satuan']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if ($payment['diskon'] > 0): ?>
            <tr>
                <td>Diskon</td>
                <td style="text-align: right;">-<?= format_rupiah($payment['diskon']) ?></td>
            </tr>
            <?php endif; ?>
            <tr class="total-row">
                <td style="padding-top: 5px;">TOTAL BAYAR</td>
                <td style="text-align: right; padding-top: 5px; font-size: 14px;"><?= format_rupiah($payment['total_amount']) ?></td>
            </tr>
        </table>
        <p style="font-size: 10px; margin-top: 5px;">Metode: <?= strtoupper(esc($payment['metode_pembayaran'])) ?></p>
    </div>

    <div class="footer">
        <p>Lunas / Paid</p>
        <p>Terima kasih telah mempercayakan kesehatan Anda pada kami.</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">Cetak Ulang</button>
    </div>
</body>
</html>
