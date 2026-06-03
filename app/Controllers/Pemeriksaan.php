<?php

namespace App\Controllers;

use App\Models\VisitModel;
use App\Models\MedicineModel;
use App\Models\ExaminationModel;
use App\Models\PrescriptionModel;
use App\Models\PrescriptionItemModel;
use App\Models\PaymentModel;
use App\Models\QueueModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pemeriksaan extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $visitModel = new VisitModel();
        $query = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->whereIn('visits.status', ['called', 'in_examination']);

        // Filter by doctor if role is dokter
        if (session('user_role') === 'dokter' && session('doctor_id')) {
            $query->where('visits.doctor_id', session('doctor_id'));
        }

        $visits = $query->findAll();

        $formattedVisits = array_map(function ($visit) {
            return [
                'id' => $visit['id'],
                'no_antrean' => $visit['no_antrean'],
                'status' => $visit['status'],
                'layanan' => $visit['layanan'],
                'keluhan_awal' => $visit['keluhan_awal'],
                'patient' => ['nama' => $visit['patient_name'], 'no_rm' => $visit['no_rm']],
                'doctor' => ['nama' => $visit['doctor_name']]
            ];
        }, $visits);

        return view('pemeriksaan/index', [
            'title' => 'Pemeriksaan',
            'visits' => $formattedVisits,
        ]);
    }

    public function detail(int $id): string
    {
        helper('dummy_data');

        $visitModel = new VisitModel();
        $medicineModel = new MedicineModel();

        $visit = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->find($id);

        if (!$visit) {
            throw PageNotFoundException::forPageNotFound('Kunjungan tidak ditemukan.');
        }

        $formattedVisit = [
            'id' => $visit['id'],
            'no_antrean' => $visit['no_antrean'],
            'status' => $visit['status'],
            'layanan' => $visit['layanan'],
            'keluhan_awal' => $visit['keluhan_awal'],
            'patient' => ['nama' => $visit['patient_name'], 'no_rm' => $visit['no_rm']],
            'doctor' => ['nama' => $visit['doctor_name']]
        ];

        return view('pemeriksaan/detail', [
            'title' => 'Form Pemeriksaan',
            'visit' => $formattedVisit,
            'medicines' => $medicineModel->findAll(),
            'validation' => session('validation')
        ]);
    }

    public function simpan(int $id)
    {
        $visitModel = new VisitModel();
        $examModel = new ExaminationModel();
        $prescModel = new PrescriptionModel();
        $itemModel = new PrescriptionItemModel();
        $paymentModel = new PaymentModel();
        $queueModel = new QueueModel();
        $medicineModel = new MedicineModel();

        // Validation Rules
        $rules = [
            'keluhan' => 'required',
            'diagnosis' => 'required',
            'suhu' => 'permit_empty|numeric',
            'berat_badan' => 'permit_empty|numeric',
            'tinggi_badan' => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/pemeriksaan/detail/' . $id)->withInput()->with('validation', $this->validator);
        }

        $namaObatArray = $this->request->getPost('nama_obat');
        $hasPrescription = !empty($namaObatArray) && trim((string) $namaObatArray[0]) !== '';

        // 1. Update status kunjungan
        $newStatus = $hasPrescription ? 'waiting_pharmacy' : 'waiting_payment';
        $visitModel->update($id, ['status' => $newStatus]);
        $queueModel->where('visit_id', $id)->update(null, [
            'status' => $newStatus,
            'done_at' => date('Y-m-d H:i:s')
        ]);

        // 2. Simpan hasil pemeriksaan
        $examModel->insert([
            'visit_id' => $id,
            'keluhan' => $this->request->getPost('keluhan'),
            'tekanan_darah' => $this->request->getPost('tekanan_darah'),
            'suhu' => $this->request->getPost('suhu'),
            'berat_badan' => $this->request->getPost('berat_badan'),
            'tinggi_badan' => $this->request->getPost('tinggi_badan'),
            'diagnosis' => $this->request->getPost('diagnosis'),
            'tindakan' => $this->request->getPost('tindakan'),
            'catatan_dokter' => $this->request->getPost('catatan_dokter'),
        ]);

        $biayaObat = 0;

        // 3. Simpan resep jika ada
        if ($hasPrescription) {
            $prescId = $prescModel->insert(['visit_id' => $id, 'status' => 'pending']);
            
            $dosisArray = $this->request->getPost('dosis');
            $aturanArray = $this->request->getPost('aturan');
            $jumlahArray = $this->request->getPost('jumlah');

            $selectedMedicines = [];
            foreach ($namaObatArray as $i => $namaObat) {
                $namaObat = trim((string) $namaObat);
                if ($namaObat === '' || isset($selectedMedicines[$namaObat])) continue;
                $selectedMedicines[$namaObat] = true;

                $medicine = $medicineModel->where('nama', $namaObat)->first();
                $jumlah = (int) ($jumlahArray[$i] ?? 1);
                $harga = (int) ($medicine['harga'] ?? 0);
                
                $itemModel->insert([
                    'prescription_id' => $prescId,
                    'medicine_id' => $medicine['id'] ?? null,
                    'nama_obat' => $namaObat,
                    'dosis' => $dosisArray[$i] ?? '',
                    'aturan_pakai' => $aturanArray[$i] ?? '',
                    'jumlah' => $jumlah,
                    'harga_satuan' => $harga,
                ]);

                $biayaObat += ($jumlah * $harga);
            }
        }

        // 4. Buat entry pembayaran (unpaid)
        $paymentModel->insert([
            'visit_id' => $id,
            'biaya_konsultasi' => 50000, 
            'biaya_tindakan' => 25000,   
            'biaya_obat' => $biayaObat,
            'total_amount' => 75000 + $biayaObat,
            'status' => 'unpaid',
        ]);

        $target = $hasPrescription ? '/apotek' : '/pembayaran';
        $message = $hasPrescription
            ? 'Pemeriksaan disimpan. Pasien diarahkan ke apotek.'
            : 'Pemeriksaan disimpan. Pasien diarahkan ke kasir.';

        return redirect()->to($target)->with('success', $message);
    }
}
