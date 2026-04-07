<?php

namespace App\Http\Controllers;

use App\Models\financing_application;
use Illuminate\Http\Request;

class FinancingApplication extends Controller
{
    public function index() 
    {
        $datas = financing_application::all();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil di ambil dari database',
            'data' => $datas
        ]);
    }
}
