@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Form Pemesanan Kendaraan</div>
            <div class="card-body p-4">
                
                <form action="/booking" method="POST">
                    @csrf <div class="mb-3">
                        <label class="form-label">Pilih Kendaraan</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->license_plate }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Driver</label>
                        <select name="driver_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($users->where('role', 'driver') as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penyetuju 1 (Manager)</label>
                            <select name="approver_1_id" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach($users->where('role', 'approver') as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penyetuju 2 (Direktur)</label>
                            <select name="approver_2_id" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach($users->where('role', 'approver') as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Tanggal Mulai Pemakaian</label>
                        <input type="datetime-local" name="start_date" class="form-control" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection