<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'KlinikKu') ?> - KlinikKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="flex h-screen overflow-hidden bg-gray-50">
        <?= $this->include('layouts/sidebar') ?>

        <div class="flex flex-1 flex-col overflow-hidden">
            <?= $this->include('layouts/header') ?>

            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="mb-6 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        <i class="bx bx-check-circle text-lg"></i>
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="mb-6 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <i class="bx bx-error-circle text-lg"></i>
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>
    <script src="/assets/js/app.js"></script>

    <?php
    // Capture all flashdata at once to avoid consumption issues
    $printVisitId = session()->getFlashdata('print_visit_id');
    $printPrescId = session()->getFlashdata('print_presc_id');
    $printPaymentVisitId = session()->getFlashdata('print_payment_visit_id');
    ?>

    <!-- Global Modal Cetak Struk (Pendaftaran) -->
    <?php if ($printVisitId): ?>
    <div id="modal-print-queue" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-500/75 transition-opacity backdrop-blur-sm"></div>
        <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <div class="bg-white p-6 pb-4">
                <div class="flex items-center gap-4 border-b border-gray-100 pb-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                        <i class="bx bx-check-circle text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 leading-none">Pendaftaran Berhasil</h3>
                        <p class="mt-1.5 text-sm text-gray-500">Antrean telah dibuat.</p>
                    </div>
                </div>

                <!-- Preview Area -->
                <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-gray-100 p-4">
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 text-center">Preview Kertas Struk (80mm)</p>
                    <div class="relative h-[300px] w-full overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm flex justify-center">
                        <iframe id="print-iframe" src="/pendaftaran/cetak/<?= $printVisitId ?>?preview=1" 
                            class="w-[302px] h-[500px] origin-top border-none"
                            style="transform: scale(0.85); image-rendering: pixelated;"></iframe>
                        <!-- Blocking Overlay -->
                        <div class="absolute inset-0 z-10"></div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-6 py-4 flex flex-col gap-2">
                <button type="button" onclick="printQueueSlip()" class="inline-flex w-full justify-center rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-gray-800 transition">
                    <i class="bx bx-printer mr-2 text-lg"></i>
                    Cetak Sekarang
                </button>
                <div class="flex gap-2">
                    <a href="/pendaftaran/cetak/<?= $printVisitId ?>" target="_blank" class="inline-flex flex-1 justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Buka Penuh
                    </a>
                    <button type="button" onclick="document.getElementById('modal-print-queue').remove()" class="inline-flex flex-1 justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function printQueueSlip() {
            const iframe = document.getElementById('print-iframe');
            iframe.contentWindow.print();
            setTimeout(() => {
                document.getElementById('modal-print-queue').remove();
            }, 1000);
        }
    </script>
    <?php endif; ?>

    <!-- Global Modal Cetak Resep (Apotek) -->
    <?php if ($printPrescId && !$printPaymentVisitId): ?>
    <div id="modal-print-presc" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-500/75 transition-opacity backdrop-blur-sm"></div>
        <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <div class="bg-white p-6 pb-4">
                <div class="flex items-center gap-4 border-b border-gray-100 pb-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-700">
                        <i class="bx bx-capsule text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 leading-none">Resep Selesai</h3>
                        <p class="mt-1.5 text-sm text-gray-500">Obat telah disiapkan.</p>
                    </div>
                </div>

                <!-- Preview Area -->
                <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-gray-100 p-4">
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500 text-center">Preview Salinan Resep (80mm)</p>
                    <div class="relative h-[300px] w-full overflow-hidden rounded-md border border-gray-200 bg-white shadow-sm flex justify-center">
                        <iframe id="presc-iframe" src="/apotek/cetak/<?= $printPrescId ?>?preview=1" 
                            class="w-[302px] h-[600px] origin-top border-none"
                            style="transform: scale(0.85); image-rendering: pixelated;"></iframe>
                        <!-- Blocking Overlay -->
                        <div class="absolute inset-0 z-10"></div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-6 py-4 flex flex-col gap-2">
                <button type="button" onclick="printPrescription()" class="inline-flex w-full justify-center rounded-lg bg-gray-950 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-gray-800 transition">
                    <i class="bx bx-printer mr-2 text-lg"></i>
                    Cetak Salinan Resep
                </button>
                <div class="flex gap-2">
                    <a href="/apotek/cetak/<?= $printPrescId ?>?preview=1" target="_blank" class="inline-flex flex-1 justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Buka Penuh
                    </a>
                    <button type="button" onclick="document.getElementById('modal-print-presc').remove()" class="inline-flex flex-1 justify-center rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function printPrescription() {
            const iframe = document.getElementById('presc-iframe');
            iframe.contentWindow.print();
            setTimeout(() => {
                document.getElementById('modal-print-presc').remove();
            }, 1000);
        }
    </script>
    <?php endif; ?>

    <!-- Global Modal Konfirmasi Pembayaran (Kasir) -->
    <?php if ($printPaymentVisitId): ?>
    <div id="modal-payment-success" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-500/75 transition-opacity backdrop-blur-sm"></div>
        <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl">
            <div class="bg-white p-6 pb-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600 shadow-inner">
                            <i class="bx bx-check-shield text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 tracking-tight">Pembayaran Berhasil</h3>
                            <p class="mt-1 text-sm text-gray-500 font-medium italic">Transaksi telah lunas dan tercatat di sistem.</p>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-payment-success').remove()" class="text-gray-400 hover:text-gray-950 transition">
                        <i class="bx bx-x text-3xl"></i>
                    </button>
                </div>

                <div class="mt-6 flex flex-col items-center">
                    <!-- Combined Preview -->
                    <div class="w-full flex flex-col rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden group">
                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500">Kwitansi & Salinan Resep</span>
                            <i class="bx bx-receipt text-gray-400"></i>
                        </div>
                        <div class="relative h-[400px] w-full overflow-hidden bg-gray-100 p-4 flex justify-center border-b border-gray-100">
                            <div class="relative w-[302px] bg-white shadow-lg origin-top" style="transform: scale(0.75);">
                                <iframe id="payment-iframe" src="/pembayaran/cetak/<?= $printPaymentVisitId ?>?preview=1" 
                                    class="w-full h-[800px] border-none"
                                    style="image-rendering: pixelated;"></iframe>
                                <div class="absolute inset-0 z-10"></div>
                            </div>
                        </div>
                        <div class="p-4 bg-white">
                            <button type="button" onclick="printDoc('payment-iframe')" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-950 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-gray-200 transition hover:bg-gray-800 active:scale-[0.98]">
                                <i class="bx bx-printer text-xl"></i>
                                Cetak Kwitansi & Resep
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-6 py-5 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="document.getElementById('modal-payment-success').remove()" class="inline-flex min-w-[120px] justify-center rounded-lg border border-gray-300 bg-white px-6 py-2.5 text-sm font-bold text-gray-700 hover:bg-gray-50 hover:text-gray-950 transition shadow-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <script>
        function printDoc(id) {
            const iframe = document.getElementById(id);
            iframe.contentWindow.print();
        }
    </script>
    <?php endif; ?>
</body>
</html>
