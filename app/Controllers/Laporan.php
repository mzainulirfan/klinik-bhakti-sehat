<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\VisitModel;
use App\Models\PatientModel;

class Laporan extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $paymentModel = new PaymentModel();
        $visitModel = new VisitModel();
        $patientModel = new PatientModel();

        $periode = (string) ($this->request->getGet('periode') ?: 'today');
        $validPeriode = ['today', '7days', '30days', 'custom'];
        if (!in_array($periode, $validPeriode, true)) {
            $periode = 'today';
        }

        if ($periode === '7days') {
            $dari = date('Y-m-d', strtotime('-6 days'));
            $sampai = date('Y-m-d');
        } elseif ($periode === '30days') {
            $dari = date('Y-m-d', strtotime('-29 days'));
            $sampai = date('Y-m-d');
        } elseif ($periode === 'custom') {
            $dari = $this->request->getGet('dari') ?: date('Y-m-d');
            $sampai = $this->request->getGet('sampai') ?: date('Y-m-d');
        } else {
            $dari = date('Y-m-d');
            $sampai = date('Y-m-d');
        }

        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $basePaymentQuery = static function () use ($dari, $sampai) {
            return (new PaymentModel())
                ->where('payments.created_at >=', $dari . ' 00:00:00')
                ->where('payments.created_at <=', $sampai . ' 23:59:59');
        };

        $payments = $paymentModel->select('payments.id, payments.visit_id, payments.total_amount, payments.metode_pembayaran, payments.status, payments.created_at, visits.no_antrean, patients.nama as patient_name')
            ->join('visits', 'visits.id = payments.visit_id')
            ->join('patients', 'patients.id = visits.patient_id')
            ->where('payments.created_at >=', $dari . ' 00:00:00')
            ->where('payments.created_at <=', $sampai . ' 23:59:59')
            ->orderBy('payments.created_at', 'DESC')
            ->paginate(10, 'payments');

        $totalRevenueRow = $basePaymentQuery()
            ->selectSum('total_amount')
            ->where('status', 'paid')
            ->first();
        $totalRevenue = (int) ($totalRevenueRow['total_amount'] ?? 0);

        $paidCount = $basePaymentQuery()->where('status', 'paid')->countAllResults();
        $unpaidCount = $basePaymentQuery()->where('status', 'unpaid')->countAllResults();
        $cashCount = $basePaymentQuery()->where('status', 'paid')->where('metode_pembayaran', 'cash')->countAllResults();
        $qrisCount = $basePaymentQuery()->where('status', 'paid')->where('metode_pembayaran', 'qris')->countAllResults();
        $transferCount = $basePaymentQuery()->where('status', 'paid')->where('metode_pembayaran', 'transfer')->countAllResults();
        
        $start = new \DateTimeImmutable($dari);
        $end = new \DateTimeImmutable($sampai);
        $days = $start->diff($end)->days + 1;
        $average = $days > 0 ? $totalRevenue / $days : $totalRevenue;

        $formattedPayments = array_map(function ($p) {
            return [
                'id' => $p['id'],
                'visit_id' => $p['visit_id'],
                'total_amount' => $p['total_amount'],
                'metode_pembayaran' => $p['metode_pembayaran'],
                'status' => $p['status'],
                'created_at' => $p['created_at'],
                'patient' => ['nama' => $p['patient_name']],
                'no_antrean' => $p['no_antrean']
            ];
        }, $payments);

        return view('laporan/index', [
            'title' => 'Laporan',
            'payments' => $formattedPayments,
            'pager' => $paymentModel->pager,
            'summary' => [
                'patients' => $patientModel->countAllResults(),
                'visits' => $visitModel->where('tgl_kunjungan >=', $dari)->where('tgl_kunjungan <=', $sampai)->countAllResults(),
                'revenue' => $totalRevenue,
                'average' => $average,
                'transactions' => $basePaymentQuery()->countAllResults(),
                'paid' => $paidCount,
                'unpaid' => $unpaidCount,
                'cash' => $cashCount,
                'qris' => $qrisCount,
                'transfer' => $transferCount,
            ],
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai
        ]);
    }
}
