<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.index');
    }

    public function lingkaran($jariJari)
    {
        $pi = 3.14159;
        
        // Rumus Luas Lingkaran = π × r²
        $luas = $pi * ($jariJari * $jariJari);
        
        // Rumus Keliling Lingkaran = 2 × π × r
        $keliling = 2 * $pi * $jariJari;
        
        return [
            'jari_jari' => $jariJari,
            'luas' => round($luas, 2),
            'keliling' => round($keliling, 2)
        ];
    }
}
