<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganisasiModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    protected $allowedFields = ['username', 'password', 'role'];

    // Hanya ambil akun yang role = organisasi
    public function getOrganisasi()
    {
        return $this->where('role', 'organisasi')->findAll();
    }

    public function getById($id)
    {
        return $this->where('role', 'organisasi')->find($id);
    }
}
