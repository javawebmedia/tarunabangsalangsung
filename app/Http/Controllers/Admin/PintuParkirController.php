<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// panggil model
use App\Models\PintuParkir;

class PintuParkirController extends Controller
{
    // index
    public function index(Request $request)
    {
        // check form pencarian
        if(isset($_GET['keywords'])) {
            $keywords   = $request->keywords;
            
            $pintuParkir       = PintuParkir::where('nama_pintu_parkir', 'LIKE', "%{$keywords}%")
                                ->orWhere('jenis_pintu_parkir', 'LIKE', "%{$keywords}%")
                                ->orWhere('keterangan', 'LIKE', "%{$keywords}%")
                                ->orderBy('id_pintu_parkir','DESC')->get();
        }else{
            $pintuParkir       = PintuParkir::orderBy('id_pintu_parkir','DESC')->get();
        }
        // end form pencarian

        $data = [   'title'     => 'Data Pintu Parkir',
                    'pintuParkir'      => $pintuParkir,
                    'content'   => 'admin/pintu-parkir/index'
                ];
        return view('admin/layout/wrapper', $data);
    }

    // edit
    public function edit($id_user)
    {
        $pintuParkir   = PintuParkir::where('id_user',$id_user)->first();

        $data = [   'title'     => 'Edit Data Pintu Parkir: '.$pintuParkir->nama,
                    'pintuParkir'      => $pintuParkir,
                    'content'   => 'admin/pintu-parkir/edit'
                ];
        return view('admin/layout/wrapper', $data);
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'nama'           => 'required',
            'username'       => 'required|unique:users',
            'password'       => 'required',
            'email'          => 'required|email|unique:users',
        ]);

        // Simpan ke Database
        PintuParkir::create([
            'nama'              => $request->nama,
            'email'             => $request->email,
            'username'          => $request->username,
            'password'          => sha1($request->password),
            'akses_level'       => $request->akses_level,
            'created_by'        => session()->get('id_user') ?? 1,
            'updated_by'        => session()->get('id_user') ?? 1,
            'created_at'        => now()
        ]);

        return redirect('admin/pintu-parkir')->with('sukses', 'Data berhasil ditambahkan');
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'nama'           => 'required',
            'username'       => 'required',
            'password'       => 'required',
            'email'          => 'required|email',
        ]);

        // Simpan ke Database
        $password = $request->password;
        if(strlen($password) >= 6 && strlen($password) <= 32) {
            PintuParkir::where(   'id_user',$request->id_user)->update([
                            'nama'              => $request->nama,
                            'email'             => $request->email,
                            'username'          => $request->username,
                            'password'          => sha1($request->password),
                            'akses_level'       => $request->akses_level,
                            'updated_by'        => session()->get('id_user') ?? 1,
                            'updated_at'        => now()
                        ]);
        }else{
            PintuParkir::where(   'id_user',$request->id_user)->update([
                            'nama'              => $request->nama,
                            'email'             => $request->email,
                            'username'          => $request->username,
                            'akses_level'       => $request->akses_level,
                            'updated_by'        => session()->get('id_user') ?? 1,
                            'updated_at'        => now()
                        ]);
        }
        return redirect('admin/pintu-parkir')->with('sukses', 'Data berhasil diupdate');
    }

    // delete
    public function delete($id_user)
    {
        PintuParkir::where(   'id_user',$id_user)->delete();
        return redirect('admin/pintu-parkir')->with('sukses', 'Data berhasil dihapus');
    }
}
