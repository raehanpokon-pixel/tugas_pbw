<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LingkaranController extends Controller
{
    public function hitung(Request $request)
    {
        // Ambil jari dari query string atau body JSON
        $jari = $request->get('jari') ?? $request->input('jari');

        // Validasi parameter
        if ($jari === null) {
            return response()->json([
                'error' => "Parameter 'jari' diperlukan. Contoh: /test?jari=10"
            ], 400);
        }

        if (!is_numeric($jari)) {
            return response()->json([
                'error' => "Parameter 'jari' harus berupa angka."
            ], 400);
        }

        $r = floatval($jari);

        if ($r < 0) {
            return response()->json([
                'error' => "Parameter 'jari' tidak boleh negatif."
            ], 400);
        }

        // Hitung luas lingkaran: π × r²
        $luas = pi() * pow($r, 2);

        // Bulatkan biar sama seperti contoh (314)
        $hasil = round($luas);

        return response()->json([
            "Luas Lingkaran" => $hasil
        ]);
    }
}
