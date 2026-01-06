<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index()
    {
        $data = Sensor::orderBy('created_at', 'DESC')->get();

        return view('index2', compact('data'));
    }

    public function store(Request $request)
    {
        Sensor::create([
            'logam' => $request->logam ?? 0,
            'jarak' => $request->jarak ?? null,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function chartData()
    {
        $data = Sensor::orderBy('created_at', 'ASC')->get();

        return response()->json([
            'labels' => $data->pluck('created_at')->map(fn($t) => $t->format('H:i:s')),
            'logam' => $data->pluck('logam'),
            'jarak' => $data->pluck('jarak'),
        ]);
    }
}
