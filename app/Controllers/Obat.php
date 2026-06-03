<?php

namespace App\Controllers;

use App\Models\MedicineModel;

class Obat extends BaseController
{
    public function index(): string
    {
        helper('dummy_data');

        $medicineModel = new MedicineModel();
        $filter = (string) $this->request->getGet('filter');

        if ($filter === 'normal') {
            $medicineModel->where('stok > stok_minimum', null, false);
        } elseif ($filter === 'low') {
            $medicineModel->where('stok >', 0)->where('stok <= stok_minimum', null, false);
        } elseif ($filter === 'empty') {
            $medicineModel->where('stok', 0);
        }

        $total = (new MedicineModel())->countAllResults();
        $normal = (new MedicineModel())->where('stok > stok_minimum', null, false)->countAllResults();
        $low = (new MedicineModel())->where('stok >', 0)->where('stok <= stok_minimum', null, false)->countAllResults();
        $empty = (new MedicineModel())->where('stok', 0)->countAllResults();

        return view('obat/index', [
            'title' => 'Manajemen Obat',
            'medicines' => $medicineModel->orderBy('id', 'DESC')->paginate(10, 'medicines'),
            'pager' => $medicineModel->pager,
            'summary' => [
                'total' => $total,
                'normal' => $normal,
                'low' => $low,
                'empty' => $empty,
            ],
            'filter' => $filter,
            'validation' => session('validation')
        ]);
    }

    public function store()
    {
        $medicineModel = new MedicineModel();

        $rules = [
            'nama' => 'required|min_length[2]',
            'harga' => 'required|numeric|greater_than_equal_to[0]',
            'stok' => 'required|numeric|greater_than_equal_to[0]',
            'stok_minimum' => 'required|numeric|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/obat')->withInput()->with('validation', $this->validator)->with('openModal', true);
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'satuan' => $this->request->getPost('satuan'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        $medicineModel->insert($data);

        return redirect()->to('/obat')->with('success', 'Obat baru berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $medicineModel = new MedicineModel();

        $rules = [
            'nama' => 'required|min_length[2]',
            'harga' => 'required|numeric|greater_than_equal_to[0]',
            'stok' => 'required|numeric|greater_than_equal_to[0]',
            'stok_minimum' => 'required|numeric|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/obat')->withInput()->with('validation', $this->validator)->with('openModal', $id);
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'satuan' => $this->request->getPost('satuan'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];

        $medicineModel->update($id, $data);

        return redirect()->to('/obat')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $medicineModel = new MedicineModel();
        $medicineModel->delete($id);

        return redirect()->to('/obat')->with('success', 'Obat berhasil dihapus.');
    }
}
