
@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4 mb-5">
        <div class="border rounded-3 p-3 bg-white mb-4">
            <h5>Jumlah Karyawan per Posisi</h5>
            <canvas id="employeeChart"></canvas>
        </div>

        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan berdasarkan Kelompok Umur</h5>
            <canvas id="ageChart"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        // Grafik batang jumlah karyawan per posisi
        new Chart(document.getElementById('employeeChart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($counts),
                }],
            },
        });

        // Grafik doughnut jumlah karyawan berdasarkan kelompok umur
        new Chart(document.getElementById('ageChart'), {
            type: 'doughnut',
            data: {
                labels: @json($ageLabels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($ageCounts),
                }],
            },
        });
    </script>
@endpush
