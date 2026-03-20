@php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Monitoring_Kendaraan.xls");
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th colspan="8" style="font-size: 18px; font-weight: bold; text-align: center;">
                    LAPORAN PERIODIK PEMESANAN & MONITORING KENDARAAN
                </th>
            </tr>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>Tanggal Pinjam</th>
                <th>Nama Kendaraan</th>
                <th>Plat Nomor</th>
                <th>Konsumsi BBM (L/Km)</th>
                <th>Jadwal Service</th>
                <th>Driver</th>
                <th>Status Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $index => $b)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ date('d-m-Y H:i', strtotime($b->start_date)) }}</td>
                <td>{{ $b->vehicle->name }}</td>
                <td>{{ $b->vehicle->license_plate }}</td>
                <td>{{ $b->vehicle->fuel_consumption }}</td>
                <td>{{ date('d-m-Y', strtotime($b->vehicle->service_date)) }}</td>
                <td>{{ $b->driver->name }}</td>
                <td>
                    @if($b->status_1 == 'approved' && $b->status_2 == 'approved')
                        APPROVED
                    @elseif($b->status_1 == 'rejected' || $b->status_2 == 'rejected')
                        REJECTED
                    @else
                        PENDING
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>