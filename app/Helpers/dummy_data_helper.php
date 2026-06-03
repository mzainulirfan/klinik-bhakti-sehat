<?php

if (! function_exists('kliniku_roles')) {
    function kliniku_roles(): array
    {
        return [
            'admin' => ['label' => 'Admin / Front Office', 'badge' => 'bg-blue-100 text-blue-800 border-blue-200'],
            'dokter' => ['label' => 'Dokter', 'badge' => 'bg-green-100 text-green-800 border-green-200'],
            'apotek' => ['label' => 'Petugas Apotek', 'badge' => 'bg-violet-100 text-violet-800 border-violet-200'],
            'kasir' => ['label' => 'Kasir', 'badge' => 'bg-orange-100 text-orange-800 border-orange-200'],
            'owner' => ['label' => 'Owner / Manajemen', 'badge' => 'bg-gray-100 text-gray-800 border-gray-200'],
        ];
    }
}

if (! function_exists('dummy_patients')) {
    function dummy_patients(): array
    {
        return [
            ['id' => 1, 'no_rm' => 'RM-2026-001', 'nama' => 'Budi Santoso', 'tgl_lahir' => '1990-05-15', 'jenis_kelamin' => 'L', 'no_telp' => '081234567890', 'alamat' => 'Jl. Mawar No. 5, Bandung', 'gol_darah' => 'O', 'alergi' => '-', 'status' => 'returning'],
            ['id' => 2, 'no_rm' => 'RM-2026-002', 'nama' => 'Siti Aminah', 'tgl_lahir' => '1988-11-02', 'jenis_kelamin' => 'P', 'no_telp' => '082233445566', 'alamat' => 'Jl. Melati No. 12, Bandung', 'gol_darah' => 'A', 'alergi' => 'Amoxicillin', 'status' => 'active'],
            ['id' => 3, 'no_rm' => 'RM-2026-003', 'nama' => 'Rizky Pratama', 'tgl_lahir' => '2001-07-22', 'jenis_kelamin' => 'L', 'no_telp' => '083112223333', 'alamat' => 'Jl. Kenanga No. 8, Cimahi', 'gol_darah' => 'B', 'alergi' => '-', 'status' => 'new'],
            ['id' => 4, 'no_rm' => 'RM-2026-004', 'nama' => 'Dewi Lestari', 'tgl_lahir' => '1995-02-09', 'jenis_kelamin' => 'P', 'no_telp' => '081998887777', 'alamat' => 'Jl. Anggrek No. 4, Bandung', 'gol_darah' => 'AB', 'alergi' => 'Debu', 'status' => 'returning'],
            ['id' => 5, 'no_rm' => 'RM-2026-005', 'nama' => 'Agus Hermawan', 'tgl_lahir' => '1979-09-30', 'jenis_kelamin' => 'L', 'no_telp' => '085711223344', 'alamat' => 'Jl. Cempaka No. 16, Bandung', 'gol_darah' => 'O', 'alergi' => '-', 'status' => 'active'],
            ['id' => 6, 'no_rm' => 'RM-2026-006', 'nama' => 'Maya Kartika', 'tgl_lahir' => '1992-12-12', 'jenis_kelamin' => 'P', 'no_telp' => '087788990011', 'alamat' => 'Jl. Sakura No. 2, Bandung', 'gol_darah' => 'A', 'alergi' => 'Seafood', 'status' => 'returning'],
            ['id' => 7, 'no_rm' => 'RM-2026-007', 'nama' => 'Fajar Nugroho', 'tgl_lahir' => '1985-03-18', 'jenis_kelamin' => 'L', 'no_telp' => '089677665544', 'alamat' => 'Jl. Teratai No. 10, Bandung', 'gol_darah' => 'B', 'alergi' => '-', 'status' => 'inactive'],
            ['id' => 8, 'no_rm' => 'RM-2026-008', 'nama' => 'Nina Permata', 'tgl_lahir' => '2004-01-25', 'jenis_kelamin' => 'P', 'no_telp' => '082299887766', 'alamat' => 'Jl. Dahlia No. 7, Bandung', 'gol_darah' => 'O', 'alergi' => '-', 'status' => 'new'],
            ['id' => 9, 'no_rm' => 'RM-2026-009', 'nama' => 'Hendra Saputra', 'tgl_lahir' => '1968-06-03', 'jenis_kelamin' => 'L', 'no_telp' => '081222333444', 'alamat' => 'Jl. Flamboyan No. 3, Bandung', 'gol_darah' => 'AB', 'alergi' => 'Ibuprofen', 'status' => 'returning'],
            ['id' => 10, 'no_rm' => 'RM-2026-010', 'nama' => 'Putri Wulandari', 'tgl_lahir' => '1999-10-20', 'jenis_kelamin' => 'P', 'no_telp' => '088811223355', 'alamat' => 'Jl. Bougenville No. 1, Bandung', 'gol_darah' => 'A', 'alergi' => '-', 'status' => 'active'],
        ];
    }
}

if (! function_exists('dummy_doctors')) {
    function dummy_doctors(): array
    {
        return [
            ['id' => 1, 'nama' => 'dr. Ahmad Fauzi', 'spesialisasi' => 'Umum', 'no_telp' => '082111222333', 'jadwal' => 'Senin-Jumat 08:00-14:00', 'status' => 'aktif'],
            ['id' => 2, 'nama' => 'drg. Sari Dewi', 'spesialisasi' => 'Gigi', 'no_telp' => '082444555666', 'jadwal' => 'Selasa-Sabtu 09:00-15:00', 'status' => 'aktif'],
            ['id' => 3, 'nama' => 'dr. Rendra Wijaya, Sp.A', 'spesialisasi' => 'Anak', 'no_telp' => '081777888999', 'jadwal' => 'Senin, Rabu, Jumat 15:00-20:00', 'status' => 'aktif'],
        ];
    }
}

if (! function_exists('dummy_medicines')) {
    function dummy_medicines(): array
    {
        return [
            ['id' => 1, 'nama' => 'Paracetamol 500 mg', 'satuan' => 'tablet', 'harga' => 1500, 'stok' => 80, 'stok_minimum' => 20, 'keterangan' => 'Penurun demam dan nyeri ringan'],
            ['id' => 2, 'nama' => 'Amoxicillin 500 mg', 'satuan' => 'kapsul', 'harga' => 2500, 'stok' => 14, 'stok_minimum' => 20, 'keterangan' => 'Antibiotik sesuai resep dokter'],
            ['id' => 3, 'nama' => 'Cetirizine 10 mg', 'satuan' => 'tablet', 'harga' => 1800, 'stok' => 0, 'stok_minimum' => 15, 'keterangan' => 'Alergi'],
            ['id' => 4, 'nama' => 'OBH Sirup', 'satuan' => 'botol', 'harga' => 18000, 'stok' => 22, 'stok_minimum' => 10, 'keterangan' => 'Batuk berdahak'],
            ['id' => 5, 'nama' => 'Vitamin C', 'satuan' => 'tablet', 'harga' => 1200, 'stok' => 100, 'stok_minimum' => 20, 'keterangan' => 'Suplemen'],
            ['id' => 6, 'nama' => 'Antasida Doen', 'satuan' => 'tablet', 'harga' => 1000, 'stok' => 9, 'stok_minimum' => 20, 'keterangan' => 'Keluhan lambung'],
            ['id' => 7, 'nama' => 'Salbutamol 2 mg', 'satuan' => 'tablet', 'harga' => 1300, 'stok' => 18, 'stok_minimum' => 20, 'keterangan' => 'Sesak napas sesuai resep'],
            ['id' => 8, 'nama' => 'Povidone Iodine', 'satuan' => 'botol', 'harga' => 14000, 'stok' => 30, 'stok_minimum' => 10, 'keterangan' => 'Antiseptik'],
            ['id' => 9, 'nama' => 'Oralit', 'satuan' => 'sachet', 'harga' => 2000, 'stok' => 0, 'stok_minimum' => 15, 'keterangan' => 'Rehidrasi'],
            ['id' => 10, 'nama' => 'Loratadine 10 mg', 'satuan' => 'tablet', 'harga' => 2200, 'stok' => 45, 'stok_minimum' => 20, 'keterangan' => 'Alergi'],
        ];
    }
}

if (! function_exists('dummy_visits')) {
    function dummy_visits(): array
    {
        return [
            ['id' => 1, 'patient_id' => 1, 'doctor_id' => 1, 'no_antrean' => 'A001', 'layanan' => 'Umum', 'keluhan_awal' => 'Demam dan batuk', 'status' => 'waiting_exam', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 08:05:00')],
            ['id' => 2, 'patient_id' => 2, 'doctor_id' => 2, 'no_antrean' => 'A002', 'layanan' => 'Gigi', 'keluhan_awal' => 'Gigi berlubang', 'status' => 'called', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 08:20:00')],
            ['id' => 3, 'patient_id' => 3, 'doctor_id' => 1, 'no_antrean' => 'A003', 'layanan' => 'Umum', 'keluhan_awal' => 'Pusing', 'status' => 'in_examination', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 08:45:00')],
            ['id' => 4, 'patient_id' => 4, 'doctor_id' => 1, 'no_antrean' => 'A004', 'layanan' => 'Umum', 'keluhan_awal' => 'Flu', 'status' => 'waiting_pharmacy', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 09:10:00')],
            ['id' => 5, 'patient_id' => 5, 'doctor_id' => 3, 'no_antrean' => 'A005', 'layanan' => 'Anak', 'keluhan_awal' => 'Kontrol anak', 'status' => 'waiting_payment', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 09:30:00')],
            ['id' => 6, 'patient_id' => 6, 'doctor_id' => 1, 'no_antrean' => 'A006', 'layanan' => 'Umum', 'keluhan_awal' => 'Nyeri lambung', 'status' => 'completed', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 07:50:00')],
            ['id' => 7, 'patient_id' => 7, 'doctor_id' => 2, 'no_antrean' => 'A007', 'layanan' => 'Gigi', 'keluhan_awal' => 'Kontrol tambal gigi', 'status' => 'cancelled', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 10:00:00')],
            ['id' => 8, 'patient_id' => 8, 'doctor_id' => 1, 'no_antrean' => 'A008', 'layanan' => 'Umum', 'keluhan_awal' => 'Pemeriksaan awal', 'status' => 'registered', 'tgl_kunjungan' => date('Y-m-d'), 'created_at' => date('Y-m-d 10:15:00')],
            ['id' => 9, 'patient_id' => 9, 'doctor_id' => 1, 'no_antrean' => 'A009', 'layanan' => 'Umum', 'keluhan_awal' => 'Kontrol tekanan darah', 'status' => 'completed', 'tgl_kunjungan' => date('Y-m-d', strtotime('-1 day')), 'created_at' => date('Y-m-d 13:30:00', strtotime('-1 day'))],
        ];
    }
}

if (! function_exists('dummy_examinations')) {
    function dummy_examinations(): array
    {
        return [
            ['id' => 1, 'visit_id' => 4, 'keluhan' => 'Flu dan batuk ringan', 'tekanan_darah' => '118/78', 'suhu' => 37.2, 'berat_badan' => 54, 'tinggi_badan' => 160, 'diagnosis' => 'ISPA ringan', 'tindakan' => 'Edukasi istirahat dan cairan', 'catatan_dokter' => 'Kontrol jika demam lebih dari 3 hari'],
            ['id' => 2, 'visit_id' => 5, 'keluhan' => 'Kontrol rutin', 'tekanan_darah' => '110/70', 'suhu' => 36.7, 'berat_badan' => 22, 'tinggi_badan' => 118, 'diagnosis' => 'Kondisi stabil', 'tindakan' => 'Observasi', 'catatan_dokter' => 'Lanjutkan pola makan baik'],
            ['id' => 3, 'visit_id' => 6, 'keluhan' => 'Nyeri ulu hati', 'tekanan_darah' => '120/80', 'suhu' => 36.5, 'berat_badan' => 61, 'tinggi_badan' => 166, 'diagnosis' => 'Dispepsia', 'tindakan' => 'Pemberian obat lambung', 'catatan_dokter' => 'Hindari makan pedas'],
        ];
    }
}

if (! function_exists('dummy_prescriptions')) {
    function dummy_prescriptions(): array
    {
        return [
            ['id' => 1, 'visit_id' => 4, 'status' => 'pending', 'created_at' => date('Y-m-d 09:45:00')],
            ['id' => 2, 'visit_id' => 6, 'status' => 'completed', 'created_at' => date('Y-m-d 08:40:00')],
            ['id' => 3, 'visit_id' => 9, 'status' => 'preparing', 'created_at' => date('Y-m-d 14:00:00', strtotime('-1 day'))],
        ];
    }
}

if (! function_exists('dummy_prescription_items')) {
    function dummy_prescription_items(): array
    {
        return [
            ['id' => 1, 'prescription_id' => 1, 'medicine_id' => 1, 'nama_obat' => 'Paracetamol 500 mg', 'dosis' => '500 mg', 'aturan_pakai' => '3x1 sesudah makan', 'jumlah' => 10, 'harga_satuan' => 1500],
            ['id' => 2, 'prescription_id' => 1, 'medicine_id' => 4, 'nama_obat' => 'OBH Sirup', 'dosis' => '1 sendok makan', 'aturan_pakai' => '3x sehari', 'jumlah' => 1, 'harga_satuan' => 18000],
            ['id' => 3, 'prescription_id' => 2, 'medicine_id' => 6, 'nama_obat' => 'Antasida Doen', 'dosis' => '1 tablet', 'aturan_pakai' => '3x1 sebelum makan', 'jumlah' => 12, 'harga_satuan' => 1000],
            ['id' => 4, 'prescription_id' => 3, 'medicine_id' => 10, 'nama_obat' => 'Loratadine 10 mg', 'dosis' => '10 mg', 'aturan_pakai' => '1x1 malam', 'jumlah' => 6, 'harga_satuan' => 2200],
        ];
    }
}

if (! function_exists('dummy_payments')) {
    function dummy_payments(): array
    {
        return [
            ['id' => 1, 'visit_id' => 5, 'biaya_konsultasi' => 50000, 'biaya_tindakan' => 25000, 'biaya_obat' => 0, 'diskon' => 0, 'total_amount' => 75000, 'metode_pembayaran' => null, 'status' => 'unpaid', 'paid_at' => null, 'created_at' => date('Y-m-d 10:00:00')],
            ['id' => 2, 'visit_id' => 6, 'biaya_konsultasi' => 50000, 'biaya_tindakan' => 30000, 'biaya_obat' => 12000, 'diskon' => 0, 'total_amount' => 92000, 'metode_pembayaran' => 'cash', 'status' => 'paid', 'paid_at' => date('Y-m-d 09:15:00'), 'created_at' => date('Y-m-d 09:00:00')],
            ['id' => 3, 'visit_id' => 7, 'biaya_konsultasi' => 0, 'biaya_tindakan' => 0, 'biaya_obat' => 0, 'diskon' => 0, 'total_amount' => 0, 'metode_pembayaran' => null, 'status' => 'cancelled', 'paid_at' => null, 'created_at' => date('Y-m-d 10:10:00')],
        ];
    }
}

if (! function_exists('find_by_id')) {
    function find_by_id(array $items, int $id): ?array
    {
        foreach ($items as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }
}

if (! function_exists('enrich_visits')) {
    function enrich_visits(): array
    {
        $patients = dummy_patients();
        $doctors = dummy_doctors();
        $visits = dummy_visits();

        return array_map(static function (array $visit) use ($patients, $doctors): array {
            $visit['patient'] = find_by_id($patients, (int) $visit['patient_id']);
            $visit['doctor'] = find_by_id($doctors, (int) $visit['doctor_id']);
            return $visit;
        }, $visits);
    }
}

if (! function_exists('enrich_prescriptions')) {
    function enrich_prescriptions(): array
    {
        $prescriptions = dummy_prescriptions();
        $visits = enrich_visits();
        $items = dummy_prescription_items();

        return array_map(static function (array $prescription) use ($visits, $items): array {
            $prescription['visit'] = find_by_id($visits, (int) $prescription['visit_id']);
            $prescription['items'] = array_values(array_filter($items, static fn ($item) => (int) $item['prescription_id'] === (int) $prescription['id']));
            return $prescription;
        }, $prescriptions);
    }
}

if (! function_exists('format_rupiah')) {
    function format_rupiah(?int $amount): string
    {
        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }
}

if (! function_exists('format_tanggal')) {
    function format_tanggal(?string $date, bool $withTime = false): string
    {
        if (! $date) {
            return '-';
        }

        $timestamp = strtotime($date);
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $result = date('d', $timestamp) . ' ' . $months[(int) date('m', $timestamp) - 1] . ' ' . date('Y', $timestamp);

        return $withTime ? $result . ', ' . date('H:i', $timestamp) : $result;
    }
}

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        $labels = [
            'registered' => 'Terdaftar',
            'waiting_exam' => 'Menunggu Pemeriksaan',
            'called' => 'Dipanggil',
            'in_examination' => 'Sedang Diperiksa',
            'waiting_pharmacy' => 'Menunggu Obat',
            'waiting_payment' => 'Menunggu Pembayaran',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'pending' => 'Menunggu',
            'preparing' => 'Disiapkan',
            'unpaid' => 'Belum Bayar',
            'paid' => 'Lunas',
            'new' => 'Baru',
            'returning' => 'Lama',
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif',
            'aktif' => 'Aktif',
            'tidak_aktif' => 'Tidak Aktif',
            'nonaktif' => 'Nonaktif',
        ];

        return $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}

if (! function_exists('badge_class')) {
    function badge_class(string $status): string
    {
        $base = 'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium';
        $map = [
            'registered' => 'border-gray-200 bg-gray-100 text-gray-800',
            'waiting_exam' => 'border-yellow-200 bg-yellow-100 text-yellow-800',
            'called' => 'border-blue-200 bg-blue-100 text-blue-800',
            'in_examination' => 'border-blue-300 bg-blue-100 text-blue-900',
            'waiting_pharmacy' => 'border-violet-200 bg-violet-100 text-violet-800',
            'waiting_payment' => 'border-orange-200 bg-orange-100 text-orange-800',
            'completed' => 'border-green-200 bg-green-100 text-green-800',
            'cancelled' => 'border-red-200 bg-red-100 text-red-800',
            'pending' => 'border-yellow-200 bg-yellow-100 text-yellow-800',
            'preparing' => 'border-blue-200 bg-blue-100 text-blue-800',
            'unpaid' => 'border-red-200 bg-red-100 text-red-800',
            'paid' => 'border-green-200 bg-green-100 text-green-800',
            'new' => 'border-blue-200 bg-blue-100 text-blue-800',
            'returning' => 'border-gray-200 bg-gray-100 text-gray-800',
            'active' => 'border-green-200 bg-green-100 text-green-800',
            'inactive' => 'border-gray-200 bg-gray-100 text-gray-800',
            'aktif' => 'border-green-200 bg-green-100 text-green-800',
            'tidak_aktif' => 'border-gray-200 bg-gray-100 text-gray-800',
            'nonaktif' => 'border-red-200 bg-red-100 text-red-800',
        ];

        return $base . ' ' . ($map[$status] ?? 'border-gray-200 bg-gray-100 text-gray-800');
    }
}

if (! function_exists('medicine_stock_status')) {
    function medicine_stock_status(array $medicine): array
    {
        if ((int) $medicine['stok'] === 0) {
            return ['label' => 'Habis', 'status' => 'cancelled'];
        }

        if ((int) $medicine['stok'] <= 20) {
            return ['label' => 'Hampir Habis', 'status' => 'pending'];
        }

        return ['label' => 'Stok Normal', 'status' => 'completed'];
    }
}

