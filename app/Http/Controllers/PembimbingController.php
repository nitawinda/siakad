<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PembimbingController extends Controller
{
    
    public function index()
    {
       $pembimbing_akademik = DB::table('pembimbing-akademik')
 
        ->join('mahasiswa', 'pembimbing-akademik.id_mahasiswa', '=', 'mahasiswa.id')
        ->join('program_studi', 'pembimbing-akademik.id_programstudi', '=', 'program_studi.id')
        ->join('dosen', 'pembimbing-akademik.id_dosen', '=', 'dosen.id')

        ->select(
            'pembimbing-akademik.*',
            'mahasiswa.nama',
            'mahasiswa.nim',
            'mahasiswa.email',
            'program_studi.nama_prodi',
            'dosen.nama_dosen',
        )
        ->get();

      return view('pembimbing-akademik', ['pembimbing_akademik' => $pembimbing_akademik]);
 
    
    }


    /*

    tabel pA
    id
    id_mahasiswa
    id_programstudi
    kelas
    id_dosen

    tabel Rekap nilai
    id
    id_mahasiswa
    id_matakuliah
    id_programstudi
    kelas
    nilai_kat
    nilai_uts
    nilai_uas

    */

    public function tambah()
    {
    
        $mahasiswa = DB::table('mahasiswa')->get();
        $program_studi = DB::table('program_studi')->get();
        $dosen = DB::table('dosen')->get();

        return view('tambahdospem', ['mahasiswa' => $mahasiswa, 'program_studi' => $program_studi, 'dosen' => $dosen, ]);
        
    
    }


    public function store(Request $request)
{

    try {
    DB::table('pembimbing-akademik')->insert([
        
        'id_mahasiswa' => $request->id_mahasiswa,
        'id_programstudi' => $request->id_programstudi,
        'kelas' => $request->kelas,
        'id_dosen' => $request->id_dosen,
    ]);

    return redirect('/pembimbing-akademik')
        ->with('success', 'Data PA dengan ID mahasiswa '.$request->id_mahasiswa.' berhasil ditambahkan');
    }
    
    catch (\Exception $e) {

        return redirect()->back()
            ->withInput()
            ->with('error', 'Data mahasiswa dengan ID mahasiswa '.$request->id_mahasiswa.' gagal ditambahkan.');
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
