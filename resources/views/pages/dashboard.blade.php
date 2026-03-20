@extends('layout') 
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold m-0">Daftar Monitoring Terkini</h5>
        <a href="/export-excel" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
    </div>
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="fw-bold mb-3">Grafik Pemakaian Kendaraan (Poin E)</h5>
                <div style="height: 300px;">
                    <canvas id="usageChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('usageChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData->pluck('name')) !!},
                datasets: [{
                    label: 'Jumlah Pemakaian',
                    data: {!! json_encode($chartData->pluck('bookings_count')) !!},
                    backgroundColor: 'rgba(13, 110, 253, 0.5)',
                    borderColor: 'rgb(13, 110, 253)',
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    </script>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h3 class="mb-4">Dashboard Monitoring</h3>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kendaraan</th>
                        <th>Driver</th>
                        <th>Kendaraan</th>
                        <th>Konsumsi BBM</th>
                        <th>Jadwal Service</th>
                        <th>Status 1</th>
                        <th>Status 2</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                    <tr>
                        <td>{{ $b->vehicle->name }}</td>
                        <td>{{ $b->driver->name }}</td>
                        <td>
                            <strong>{{ $b->vehicle->name }}</strong><br>
                            <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $b->vehicle->ownership)) }}</small>
                        </td>
                        <td>{{ $b->vehicle->fuel_consumption }} L/km</td>
                        <td>
                            <span class="text-{{ \Carbon\Carbon::parse($b->vehicle->service_date)->isPast() ? 'danger' : 'success' }}">
                                {{ date('d M Y', strtotime($b->vehicle->service_date)) }}
                            </span>
                        </td>
                        <td><span class="badge bg-info">{{ $b->status_1 }}</span></td>
                        <td><span class="badge bg-info">{{ $b->status_2 }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection