<?php

namespace App\Controllers;

use App\Models\EventModel;

class Organisasi extends BaseController
{
    public function upload()
    {
        return view('organisasi/upload_event');
    }

    public function save()
    {
        $event = new EventModel();

        $poster = $this->request->getFile('poster');
        $posterName = $poster->getRandomName();
        $poster->move('uploads', $posterName);


        $event->save([
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'poster' => $posterName,
            'status' => 'pending',
            'id_organisasi' => session()->get('id_organisasi')
        ]);

        return redirect()->to('/organisasi/upload')
                         ->with('success', 'Event berhasil disimpan.');
    }
}
