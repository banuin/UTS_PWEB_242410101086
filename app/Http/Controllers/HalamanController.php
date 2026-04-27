<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class HalamanController extends Controller
{
    public function index()
    {
        return view('login');
    }
    public function dashboard (request $_request)
    {
        $username = $_request->input('username');
        return view ('dashboard', compact('username'));
    }
    public function pengelolaan (request $_request)
    {
        $username = $_request->query('username');
        $antrian = [
            [
                'no_antrian' => 'A1',
                'nama' => 'Rafi Ahmad',
                'kendaraan' => 'Honda Vario',
                'tipe' => 'Motor',
                'status' => 'Selesai',
                'harga' => 15000
            ],
            [
                'no_antrian' => 'A2',
                'nama' => 'Bang Rusdi',
                'kendaraan' => 'Toyota Avanza',
                'tipe' => 'Mobil',
                'status' => 'Proses',
                'harga' => 50000
            ],
            [
                'no_antrian' => 'A3',
                'nama' => 'Ucup Rispek',
                'kendaraan' => 'Yamaha NMAX',
                'tipe' => 'Motor',
                'status' => 'Menunggu',
                'harga' => 20000
            ],
            [
                'no_antrian' => 'A4',
                'nama' => 'Angela ML',
                'kendaraan' => 'Mitsubishi Pajero',
                'tipe' => 'Mobil',
                'status' => 'Menunggu',
                'harga' => 60000
            ],
        ];

        return view('pengelolaan', compact('username', 'antrian'));
    }
public function profil(Request $request)
{

    $username = $request->query('username', 'Guest');
    $user_info = [
        'nama_lengkap' => $username,
        'email'        => strtolower(str_replace(' ', '', $username)) . '@cukil.com',
        'member_sejak' => date('d F Y'),
        'jenis_kelamin' => 'Laki-laki',
        'role'         => 'Premium Member'
    ];
    return view('profil', compact('username', 'user_info'));
}

    public function booking(Request $request)
    {
    $username = $request->query('username',);
    $jasa = $request->query('jasa', 'belum memilih');
    $harga = $request->query('harga', '0');
    
    return view('booking', compact('username','jasa','harga'));
    }

    public function katalog(Request $request)
    {
        $username = $request->query('username');
        return view('katalog', compact('username'));
    }
}
