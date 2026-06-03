<?php

namespace App\Controllers;

use App\Models\VisitModel;
use App\Models\PaymentModel;
use App\Models\QueueModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pembayaran extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $visitModel = new VisitModel();
        
        $visits = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name, payments.total_amount, payments.status as payment_status')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->join('payments', 'payments.visit_id = visits.id', 'left')
            ->where('visits.status', 'waiting_payment')
            ->findAll();

        $formattedVisits = array_map(function ($v) {
            return [
                'id' => $v['id'],
                'no_antrean' => $v['no_antrean'],
                'status' => $v['status'],
                'layanan' => $v['layanan'],
                'total_amount' => $v['total_amount'],
                'patient' => ['nama' => $v['patient_name'], 'no_rm' => $v['no_rm']],
                'doctor' => ['nama' => $v['doctor_name']]
            ];
        }, $visits);

        return view('pembayaran/index', [
            'title' => 'Pembayaran',
            'visits' => $formattedVisits,
            'payments' => (new PaymentModel())->findAll(), // For summary logic in view
        ]);
    }

    public function detail(int $id): string
    {
        helper('dummy_data');

        $visitModel = new VisitModel();
        $paymentModel = new PaymentModel();

        $v = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->find($id);

        if (!$v) {
            throw PageNotFoundException::forPageNotFound('Kunjungan tidak ditemukan.');
        }

        $visit = [
            'id' => $v['id'],
            'no_antrean' => $v['no_antrean'],
            'status' => $v['status'],
            'layanan' => $v['layanan'],
            'tgl_kunjungan' => $v['tgl_kunjungan'],
            'patient' => ['nama' => $v['patient_name'], 'no_rm' => $v['no_rm']],
            'doctor' => ['nama' => $v['doctor_name']]
        ];

        $payment = $paymentModel->where('visit_id', $id)->first();
        $payment ??= [
            'biaya_konsultasi' => 50000, 
            'biaya_tindakan' => 30000, 
            'biaya_obat' => 0, 
            'diskon' => 0, 
            'total_amount' => 80000, 
            'status' => 'unpaid'
        ];

        return view('pembayaran/detail', [
            'title' => 'Detail Pembayaran',
            'visit' => $visit,
            'payment' => $payment,
        ]);
    }

    public function konfirmasi(int $id)
    {
        $visitModel = new VisitModel();
        $paymentModel = new PaymentModel();
        $queueModel = new QueueModel();
        $prescModel = new \App\Models\PrescriptionModel();

        $metode = $this->request->getPost('metode_pembayaran');

        $paymentModel->where('visit_id', $id)->update(null, [
            'status' => 'paid',
            'metode_pembayaran' => $metode,
            'paid_at' => date('Y-m-d H:i:s')
        ]);

        $visitModel->update($id, ['status' => 'completed']);
        $queueModel->where('visit_id', $id)->update(null, ['status' => 'completed']);

        // Check if there is a prescription to print
        $prescription = $prescModel->where('visit_id', $id)->first();
        $prescId = $prescription ? $prescription['id'] : null;

        return redirect()->to('/pembayaran')->with('success', 'Pembayaran berhasil dikonfirmasi. Kunjungan selesai.')
            ->with('print_payment_visit_id', $id)
            ->with('print_presc_id', $prescId);
    }

    public function cetak(int $id)
    {
        helper('dummy_data');
        $visitModel = new VisitModel();
        $paymentModel = new PaymentModel();
        $prescModel = new \App\Models\PrescriptionModel();
        $itemModel = new \App\Models\PrescriptionItemModel();

        $v = $visitModel->select('visits.*, patients.nama as patient_name, patients.no_rm, doctors.nama as doctor_name')
            ->join('patients', 'patients.id = visits.patient_id')
            ->join('doctors', 'doctors.id = visits.doctor_id')
            ->find($id);

        if (!$v) {
            return "Data kunjungan tidak ditemukan.";
        }

        $payment = $paymentModel->where('visit_id', $id)->first();

        // Optional prescription data
        $prescription = $prescModel->where('visit_id', $id)->first();
        $items = $prescription ? $itemModel->where('prescription_id', $prescription['id'])->findAll() : [];

        return view('pembayaran/cetak', [
            'visit' => $v,
            'payment' => $payment,
            'prescription' => $prescription,
            'prescription_items' => $items
        ]);
    }
}
