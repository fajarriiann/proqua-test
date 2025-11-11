<?php

namespace App\Controllers;

use App\Models\DistrictModel;
use App\Models\MahasiswaModel;
use App\Models\ProvinceModel;
use App\Models\RegencyModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Mahasiswa extends ResourceController
{
    protected $mahasiswaModel;
    protected $provinceModel;
    protected $regencyModel;
    protected $districtModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->provinceModel = new ProvinceModel();
        $this->regencyModel = new RegencyModel();
        $this->districtModel = new DistrictModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->getBiodata()
        ];
        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Mahasiswa',
            'provinces' => $this->provinceModel->findAll()
        ];
        return view('mahasiswa/create', $data);
    }

    public function store()
    {
        $this->mahasiswaModel->save([
            'nis' => $this->request->getVar('nis'),
            'nama' => $this->request->getVar('nama'),
            'tanggal_lahir' => $this->request->getVar('tanggal_lahir'),
            'province_id' => $this->request->getVar('province_id'),
            'regency_id' => $this->request->getVar('regency_id'),
            'district_id' => $this->request->getVar('district_id'),
            'alamat_detail' => $this->request->getVar('alamat_detail'),
        ]);

        session()->setFlashdata('success', 'Data berhasil ditambahkan.');
        return redirect()->to('/mahasiswa');
    }

    public function edit($id = null)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        $data = [
            'title' => 'Edit Data Mahasiswa',
            'mahasiswa' => $mahasiswa,
            'provinces' => $this->provinceModel->findAll(),
            'regencies' => $this->regencyModel->where('province_id', $mahasiswa['province_id'])->findAll(),
            'districts' => $this->districtModel->where('regency_id', $mahasiswa['regency_id'])->findAll(),
        ];
        return view('mahasiswa/edit', $data);
    }

    public function update($id = null)
    {
        $this->mahasiswaModel->update($id, [
            'nis' => $this->request->getVar('nis'),
            'nama' => $this->request->getVar('nama'),
            'tanggal_lahir' => $this->request->getVar('tanggal_lahir'),
            'province_id' => $this->request->getVar('province_id'),
            'regency_id' => $this->request->getVar('regency_id'),
            'district_id' => $this->request->getVar('district_id'),
            'alamat_detail' => $this->request->getVar('alamat_detail'),
        ]);

        session()->setFlashdata('success', 'Data berhasil diupdate.');
        return redirect()->to('/mahasiswa');
    }

    public function delete($id = null)
    {
        $this->mahasiswaModel->delete($id);
        session()->setFlashdata('success', 'Data berhasil dihapus.');
        return redirect()->to('/mahasiswa');
    }

    public function getKabupaten()
    {
        $province_id = $this->request->getVar('province_id');
        $data = $this->regencyModel->where('province_id', $province_id)->findAll();
        return $this->response->setJSON($data);
    }

    public function getKecamatan()
    {
        $regency_id = $this->request->getVar('regency_id');
        $data = $this->districtModel->where('regency_id', $regency_id)->findAll();
        return $this->response->setJSON($data);
    }
}
