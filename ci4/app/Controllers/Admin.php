<?php

namespace App\Controllers;

use App\Models\OrganisasiModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        return view('admin/dashboard');
    }

 public function organisasi()
{
    $model = new OrganisasiModel();
    $data['organisasi'] = $model->getOrganisasi();

    return view('admin/organisasi/index', $data);
}


    public function tambahOrganisasi()
    {
        return view('admin/organisasi/tambah');
    }

public function simpanOrganisasi()
{
    $model = new OrganisasiModel();

    $model->save([
        'username' => $this->request->getPost('username'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'role'     => 'organisasi'
    ]);

    return redirect()->to('admin/organisasi')->with('msg', 'Organisasi berhasil ditambahkan');
}


public function editOrganisasi($id)
{
    $db = \Config\Database::connect();

    $data['row'] = $db->table('users')->where('id', $id)->get()->getRowArray();

    return view('admin/organisasi/edit', $data);
}


public function updateOrganisasi($id)
{
    $model = new OrganisasiModel();

    $data = [
        'username' => $this->request->getPost('username'),
    ];

    $password = $this->request->getPost('password');
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $model->update($id, $data);

    return redirect()->to('admin/organisasi')->with('msg', 'Data berhasil diupdate');
}



    public function hapusOrganisasi($id)
    {
        $model = new OrganisasiModel();
        $model->delete($id);

        return redirect()->to('/admin/organisasi')->with('msg', 'Berhasil dihapus');
    }
}
