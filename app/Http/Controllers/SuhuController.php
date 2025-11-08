<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 

class SuhuController extends Controller
{
    public function showForm()
    {
        return view('konversi');
    }


    public function calculate(Request $request) // <-- Gunakan Request untuk mengambil data input
    {
        // 1. Validasi input (opsional tapi sangat direkomendasikan)
        $request->validate([
            'suhu' => 'required|numeric', // Wajib diisi dan harus angka
            'jenis' => 'required|in:celcius,fahrenheit,reamur,kelvin', // Wajib diisi dan nilainya harus salah satu dari ini
        ]);

        // 2. Ambil data dari form
        $namaSuhu = $request->input('jenis');
        $besarSuhu = (float) $request->input('suhu');
        $hasil = [];

        if ($namaSuhu == 'celcius') {
            $hasil['Suhu Reamur'] = $besarSuhu * (4/5);
            $hasil['Suhu Kelvin'] = $besarSuhu + 273;
            $hasil['Suhu Fahrenheit'] = ($besarSuhu * 9/5) + 32;
        }
        else if ($namaSuhu == 'fahrenheit') {
            $hasil['Suhu Celcius'] = ($besarSuhu - 32) * 5/9;
            $hasil['Suhu Reamur'] = ($besarSuhu - 32) * 4/9;
            $hasil['Suhu Kelvin'] = (($besarSuhu - 32) * 5/9) + 273;
        }
        else if ($namaSuhu == 'reamur') {
            $hasil['Suhu Celcius'] = $besarSuhu * (5/4);
            $hasil['Suhu Fahrenheit'] = ($besarSuhu * 9/4) + 32;
            $hasil['Suhu Kelvin'] = ($besarSuhu * 5/4) + 273;
        }
        else if ($namaSuhu == 'kelvin') {
            $hasil['Suhu Celcius'] = $besarSuhu - 273;
            $hasil['Suhu Reamur'] = ($besarSuhu - 273) * 4/5;
            $hasil['Suhu Fahrenheit'] = (($besarSuhu - 273) * 9/5) + 32;
        }

        return redirect()->route('konversi.form')
            ->with([
                'namaSuhu' => $namaSuhu,
                'besarSuhu' => $besarSuhu,
                'hasilKonversi' => $hasil,
            ])
            ->withInput();
    }
}