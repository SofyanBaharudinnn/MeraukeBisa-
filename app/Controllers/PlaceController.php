<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Controllers\BaseController;

class PlaceController extends BaseController
{
    /**
     * Menampilkan halaman dashboard, lengkap dengan fitur pencarian dan paginasi.
     */
    public function index()
    {
        $placeModel = new PlaceModel();
        $keyword = $this->request->getVar('keyword');

        // Mulai query dengan klausa WHERE yang wajib untuk user yang login
        $query = $placeModel->where('user_id', session()->get('user_id'));

        // Jika ada kata kunci pencarian, tambahkan klausa LIKE
        if ($keyword) {
            $query->like('nama_tempat', $keyword);
        }

        $data = [
            'title'  => 'Dashboard Kontributor',
            'places' => $query->paginate(5, 'places'), // Tampilkan 5 data per halaman
            'pager'  => $placeModel->pager,
            'keyword' => $keyword
        ];
        
        return view('place/dashboard', $data);
    }

    /**
     * Menampilkan halaman formulir untuk menambah data baru.
     */
    public function create()
    {
        $data = [
            'title' => 'Form Tambah Tempat'
        ];
        return view('place/create', $data);
    }

    /**
     * Menyimpan data baru dari formulir ke database.
     */
    public function store()
    {
        $placeModel = new PlaceModel();
        
        // Kelola unggahan gambar
        $gambarFile = $this->request->getFile('gambar');
        $namaGambar = 'default.jpg'; // Gambar default jika tidak ada yang diunggah
        if ($gambarFile->isValid() && !$gambarFile->hasMoved()) {
            $namaGambar = $gambarFile->getRandomName();
            $gambarFile->move('uploads', $namaGambar); // Pindahkan ke folder public/uploads
        }

        // Simpan data ke database
        $placeModel->save([
            'user_id'     => session()->get('user_id'),
            'nama_tempat' => $this->request->getVar('nama_tempat'),
            'kategori'    => $this->request->getVar('kategori'),
            'deskripsi'   => $this->request->getVar('deskripsi'),
            'alamat'      => $this->request->getVar('alamat'),
            'gambar'      => $namaGambar,
        ]);

        // Redirect kembali ke dashboard dengan pesan sukses
        return redirect()->to('/dashboard')->with('success', 'Data tempat berhasil ditambahkan!');
    }

    /**
     * Menghapus data berdasarkan ID.
     */
    public function delete($id)
    {
        $placeModel = new PlaceModel();
        
        // Nanti kita bisa tambahkan verifikasi kepemilikan data di sini
        
        $placeModel->delete($id);
        
        return redirect()->to('/dashboard')->with('success', 'Data tempat berhasil dihapus!');
    }
}