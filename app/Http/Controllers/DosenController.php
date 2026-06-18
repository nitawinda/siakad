<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    
    public function index()
    {
       $dosen = DB::table('dosen')->get();
       return view('dosen', ['dosen' => $dosen]);
 
    
    }


    public function tambah()
    {
    
     
        return view('tambahdosen');
        
    
    }


    public function store(Request $request)
{

    try {
    DB::table('dosen')->insert([
        
        'nama_dosen' => $request->nama_dosen,
        'nidn' => $request->nidn,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
         'alamat' => $request->alamat,
          'jabatan' => $request->jabatan,
    ]);

    return redirect('/dosen')
        ->with('success', 'Data dosen dengan nama '.$request->nama_dosen.' berhasil ditambahkan');
    }
    
    catch (\Exception $e) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data mahasiswa dengan nama '.$request->nama_dosen.' gagal ditambahkan.');
    }
}
}
