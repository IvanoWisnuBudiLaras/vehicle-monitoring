@extends('layout')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Daftar Persetujuan Pesanan</span>
        <span class="badge bg-primary">Total: {{ $bookings->count() }}</span>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Detail Kendaraan</th>
                    <th>Penyetuju 1 (Manager)</th>
                    <th>Penyetuju 2 (Direktur)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $b->vehicle->name }}</div>
                        <div class="small text-muted">Driver: {{ $b->driver->name }}</div>
                        <div class="small text-muted">Tgl: {{ date('d M Y H:i', strtotime($b->start_date)) }}</div>
                    </td>
                    
                    <td>
                        @if($b->status_1 == 'pending')
                            <form action="/approve/{{ $b->id }}/1" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-sm btn-success">Setuju</button>
                            </form>
                            <form action="/approve/{{ $b->id }}/1" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                        @else
                            <span class="badge {{ $b->status_1 == 'approved' ? 'bg-success' : 'bg-danger' }}">
                                {{ strtoupper($b->status_1) }}
                            </span>
                        @endif
                    </td>

                    <td>
                        @if($b->status_2 == 'pending')
                            {{-- KUNCI: Tombol Level 2 HANYA muncul jika Level 1 sudah Approved DAN yang login adalah Direktur (opsional) --}}
                            @if($b->status_1 == 'approved')
                                <form action="/approve/{{ $b->id }}/2" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-sm btn-primary">Setuju (Lvl 2)</button>
                                </form>
                            @else
                                <span class="text-muted small"><i class="bi bi-hourglass"></i> Menunggu Lvl 1</span>
                            @endif
                        @else
                            <span class="badge {{ $b->status_2 == 'approved' ? 'bg-success' : 'bg-danger' }}">
                                {{ strtoupper($b->status_2) }}
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection