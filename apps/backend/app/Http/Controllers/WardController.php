<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\Request;

class WardController extends Controller
{
    public function index()
    {
        $wards = Ward::all();
        return response()->json(['data' => $wards]);
    }

    public function show($id)
    {
        $ward = Ward::with(['reports' => function($query) {
            $query->latest()->limit(10);
        }])->findOrFail($id);

        return response()->json(['data' => $ward]);
    }
}
