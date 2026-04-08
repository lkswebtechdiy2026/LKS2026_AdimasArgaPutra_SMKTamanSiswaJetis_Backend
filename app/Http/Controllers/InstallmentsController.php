<?php

namespace App\Http\Controllers;

use App\Models\installments;
use Illuminate\Http\Request;

class InstallmentsController extends Controller
{
    public function index()
    {
        $datas = installments::all();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil dari database',
            'jumlah_data' => count($datas),
            'data' => $datas
        ]);
    }
}
