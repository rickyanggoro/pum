<?php
namespace App\Controllers;
use App\Models\EventModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new EventModel();

        $data['events'] = $model
            ->where('status', 'approved')
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        return view('index', $data);
    }
    public function tentang()
{
    return view('tentang');
}

}
