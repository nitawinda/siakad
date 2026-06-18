<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;

class MahasiswaController extends Controller
{
    public function index()
    {
       $mahasiswa = DB::table('mahasiswa')
       //  nama tabel program studi 
        ->join('program_studi', 'mahasiswa.id_programstudi', '=', 'program_studi.id')

        ->select(
            'mahasiswa.*',
            'program_studi.nama_prodi',
        )
        ->get();

      return view('mahasiswa', ['mahasiswa' => $mahasiswa]);
 
    
    }

    public function tambah()
    {
    
        $program_studi = DB::table('program_studi')->get();

        return view('tambahmahasiswa', ['program_studi' => $program_studi]);
        
    
    }


    public function store(Request $request)
{

    try {
    DB::table('mahasiswa')->insert([
        
        'nama' => $request->nama,
        'nim' => $request->nim,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
        'id_programstudi' => $request->id_programstudi
    ]);

    return redirect('/mahasiswa')
        ->with('success', 'Data mahasiswa dengan Nama '.$request->nama.' berhasil ditambahkan');
    }
    
    catch (\Exception $e) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data mahasiswa dengan Nama '.$request->nama.' gagal ditambahkan.');
    }
}


     public function edit($id)
        {
            
             $mahasiswa = DB::table('mahasiswa')->where('id', $id)->get();

             $program_studi = DB::table('program_studi')->get();

            return view('editmahasiswa', ['mahasiswa' => $mahasiswa,'program_studi' => $program_studi
            ]);
        
        }


     public function update(Request $request)
    {
            try {
        DB::table('mahasiswa')->where('id', $request->id) ->update([
                'nama' => $request->nama,
                'nim' => $request->nim,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'id_programstudi' => $request->id_programstudi
            ]);

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa dengan Nama '.$request->nama.' berhasil diupdate');
            }
            catch (\Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Data mahasiswa dengan Nama '.$request->nama.' gagal diupdate');
        }
    }


    public function hapus($id)
        {
           

            try {

                DB::table('mahasiswa')->where('id', $id)->delete();
                return redirect('/mahasiswa')
                    ->with('success', 'Data mahasisw dengan ID '.$id.' berhasil dihapus.');

            } catch (\Exception $e) {

                return redirect('/mahasiswa')
                    ->with('error', 'Data mahasiswa dengan ID '.$id.' gagal dihapus.');
            }

        }




        
}
