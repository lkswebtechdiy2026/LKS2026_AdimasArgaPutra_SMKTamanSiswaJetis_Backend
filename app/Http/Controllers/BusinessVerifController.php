<?php

namespace App\Http\Controllers;

use App\Models\business_verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessVerifController extends Controller
{
    public function index()
    {
        $datas = business_verification::with('user')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Telah Sukses Diambil Dari Database',
            'jumlah_data' => $datas->count(),
            'data' => $datas
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'nib' => 'required|string',
            'npwp' => 'required|string',
            'omzet_bulanan' => 'required|numeric',
            'jumlah_karyawan' => 'required|numeric',
            'lama_usaha_tahun' => 'required|numeric',
            'rejected_reason' => 'nullable|string'
        ]);

        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak terautentikasi'
            ], 401);
        }

        $validated['user_id'] = $request->user()->id;

        $data = business_verification::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan Berhasil!!',
            'data' => $data
        ]);
    }

    public function show($id)
    {
        $data = business_verification::with('user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = business_verification::findOrFail($id);

        $validated = $request->validate([
            'nama_usaha' => 'sometimes|string|max:255',
            'nib' => 'sometimes|string',
            'npwp' => 'sometimes|string',
            'omzet_bulanan' => 'sometimes|numeric',
            'jumlah_karyawan' => 'sometimes|numeric',
            'lama_usaha_tahun' => 'sometimes|numeric',
            'status' => 'sometimes|in:pending,approved,rejected',
            'rejected_reason' => 'nullable|string'
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Diupdate',
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        $data = business_verification::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Dihapus'
        ]);
    }
}