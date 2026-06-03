<?php

namespace App\Controllers;

use App\Models\PrescriptionModel;
use App\Models\PrescriptionItemModel;
use App\Models\VisitModel;
use App\Models\QueueModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Apotek extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $prescModel = new PrescriptionModel();
        $status = (string) $this->request->getGet('status');

        $query = $prescModel->select('prescriptions.id, prescriptions.status, prescriptions.visit_id, visits.no_antrean, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('visits', 'visits.id = prescriptions.visit_id')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id');

        if ($status !== '') {
            $query->where('prescriptions.status', $status);
        }

        $prescriptions = $query->findAll();

        $itemModel = new PrescriptionItemModel();
        $prescriptionIds = array_column($prescriptions, 'id');
        $itemsByPrescription = [];

        if ($prescriptionIds !== []) {
            $items = $itemModel->whereIn('prescription_id', $prescriptionIds)->findAll();
            foreach ($items as $item) {
                $itemsByPrescription[$item['prescription_id']][] = $item;
            }
        }

        $formattedPrescriptions = array_map(function ($p) use ($itemsByPrescription) {
            return [
                'id' => $p['id'],
                'status' => $p['status'],
                'items' => $itemsByPrescription[$p['id']] ?? [],
                'visit' => [
                    'no_antrean' => $p['no_antrean'],
                    'patient' => ['nama' => $p['patient_name'], 'no_rm' => $p['no_rm']],
                    'doctor' => ['nama' => $p['doctor_name']]
                ]
            ];
        }, $prescriptions);

        return view('apotek/index', [
            'title' => 'Apotek',
            'prescriptions' => $formattedPrescriptions,
            'status' => $status,
        ]);
    }

    public function detail(int $id): string
    {
        helper('dummy_data');

        $prescModel = new PrescriptionModel();
        $itemModel = new PrescriptionItemModel();

        $p = $prescModel->select('prescriptions.id, prescriptions.status, prescriptions.visit_id, visits.no_antrean, visits.layanan, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('visits', 'visits.id = prescriptions.visit_id')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->find($id);

        if (!$p) {
            throw PageNotFoundException::forPageNotFound('Resep tidak ditemukan.');
        }

        $prescription = [
            'id' => $p['id'],
            'status' => $p['status'],
            'items' => $itemModel->where('prescription_id', $p['id'])->findAll(),
            'visit' => [
                'no_antrean' => $p['no_antrean'],
                'jenis_layanan' => $p['layanan'],
                'patient' => ['nama' => $p['patient_name'], 'no_rm' => $p['no_rm']],
                'doctor' => ['nama' => $p['doctor_name']]
            ]
        ];

        return view('apotek/detail', [
            'title' => 'Detail Resep',
            'prescription' => $prescription,
        ]);
    }

    public function siapkan(int $id)
    {
        $prescModel = new PrescriptionModel();
        $prescModel->update($id, ['status' => 'preparing']);

        return redirect()->to('/apotek/detail/' . $id)->with('success', 'Resep ditandai sedang disiapkan.');
    }

    public function selesai(int $id)
    {
        $prescModel = new PrescriptionModel();
        $visitModel = new VisitModel();
        $queueModel = new QueueModel();

        $prescription = $prescModel->find($id);
        $visitId = $prescription['visit_id'];

        $prescModel->update($id, ['status' => 'completed']);
        $visitModel->update($visitId, ['status' => 'waiting_payment']);
        $queueModel->where('visit_id', $visitId)->update(null, ['status' => 'waiting_payment']);

        return redirect()->to('/apotek')->with('success', 'Resep selesai. Pasien masuk antrean pembayaran.')->with('print_presc_id', $id);
    }

    public function cetak(int $id)
    {
        $prescModel = new PrescriptionModel();
        $itemModel = new PrescriptionItemModel();

        $p = $prescModel->select('prescriptions.id, prescriptions.status, prescriptions.visit_id, prescriptions.created_at, visits.no_antrean, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('visits', 'visits.id = prescriptions.visit_id')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->find($id);

        if (!$p) {
            return "Data resep tidak ditemukan.";
        }

        return view('apotek/cetak', [
            'prescription' => $p,
            'items' => $itemModel->where('prescription_id', $id)->findAll()
        ]);
    }
}
