<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Employee;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        $positions = Position::withCount('employees')->get();

        // Data grafik jumlah karyawan per posisi
        $labels = $positions->pluck('name');
        $counts = $positions->pluck('employees_count');

        // Data grafik jumlah karyawan berdasarkan kelompok umur
        $ageLabels = ['20-29', '30-39', '40-50'];

        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $labels,
            'counts' => $counts,
            'ageLabels' => $ageLabels,
            'ageCounts' => $ageCounts,
        ]);
    }
}
