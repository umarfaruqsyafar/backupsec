<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patroli;
use App\Models\SubWilayah;

class PatroliController extends Controller
{
    public function data_sub_wilayah($id_wilayah)
    {
        $data = SubWilayah::with('titik_patroli')
            ->where('id_wilayah', $id_wilayah)->get();
        return response()->json($data);
    }
}
