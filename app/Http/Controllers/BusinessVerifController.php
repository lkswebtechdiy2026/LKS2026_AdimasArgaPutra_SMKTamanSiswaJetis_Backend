<?php

namespace App\Http\Controllers;

use App\Models\business_verification;
use App\Models\User;
use Illuminate\Http\Request;

class BusinessVerifController extends Controller
{
    public function index()
    {
        $datas = business_verification::all();

        return response()->json([
            'success' => true,
            'message' => 'Data Telah Sukses Diambil Dari Database',
            'jumlah_data' => count($datas),
            'data' => $datas
        ]);
    }

    public function store(Request $request)
    {
        $datas = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'nib' => 'required|string',
            'npwp' => 'required|string',
            'omzet_bulanan' => 'required|numeric|',
            'jumlah_karyawan' => 'required|numeric',
            'lama_usaha_tahun' => 'required|numeric',
            'rejected_reason' => 'nullable'
        ]);

        $user = User::where('id')->create($datas);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan Berhasil!!',
            'data' => $user
        ]);
    }
}
