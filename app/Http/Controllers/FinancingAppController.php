<?php

namespace App\Http\Controllers;

use App\Models\financing_application;
use Illuminate\Http\Request;

class FinancingAppController extends Controller
{
    public function index()
    {
        $datas = financing_application::all();

        return response()->json([
            'success' => true,
            'message' => 'data berhasil diambil dari database',
            'data' => $datas
        ]);
    }
}
