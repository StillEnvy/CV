<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PredictionController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function predict(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        // Simpan gambar sementara
        $path = $request->file('image')->store('uploads', 'public');

        $fullPath = storage_path('app/public/' . $path);

        try {

            $response = Http::timeout(60)
                ->attach(
                    'image',
                    file_get_contents($fullPath),
                    basename($fullPath)
                )
                ->post('http://127.0.0.1:5000/predict');

            if (!$response->successful()) {
                throw new \Exception("Flask API Error");
            }

            $result = $response->json();

            return view('index', [
                'result' => $result,
                'image'  => $path
            ]);
        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }
}
