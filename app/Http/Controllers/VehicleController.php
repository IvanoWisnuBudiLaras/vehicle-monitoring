<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; 


class VehicleController extends Controller
{
    public function switchRole($role)
    {
        session(['user_role' => $role]);
        return redirect('/')->with('success', "Sekarang Anda login sebagai $role");
    }

    public function index() 
    {
        if (!session()->has('user_role')) {
            session(['user_role' => 'admin']);
        }

        $bookings = \App\Models\Booking::with(['vehicle', 'driver'])->latest()->get();
        $chartData = \App\Models\Vehicle::withCount('bookings')->get();
        
        return view('pages.dashboard', compact('bookings', 'chartData'));
    }

    public function create() 
    {
        $vehicles = Vehicle::all();
        $users = User::all();
        return view('pages.booking', compact('vehicles', 'users'));
    }
    public function store(Request $request) 
    {
        // Validasi sederhana
        $request->validate([
            'vehicle_id' => 'required',
            'driver_id' => 'required',
            'approver_1_id' => 'required',
            'approver_2_id' => 'required',
            'start_date' => 'required',
        ]);

        // Simpan ke database
        \App\Models\Booking::create([
            'admin_id' => 1, 
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'approver_1_id' => $request->approver_1_id,
            'approver_2_id' => $request->approver_2_id,
            'start_date' => $request->start_date,
            'status_1' => 'pending',
            'status_2' => 'pending',
        ]);

        \Log::info("TRANSAKSI: [" . session('user_role') . "] membuat pesanan baru.", [
            'admin' => 'Admin Sekawan',
            'mobil_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'lokasi_tambang' => \App\Models\Vehicle::find($request->vehicle_id)->office->name ?? 'N/A'
        ]);

        return redirect('/')->with('success', 'Pesanan berhasil dibuat!');
    }
    // Halaman daftar persetujuan
    public function approval()
    {
        // Mengambil semua booking yang statusnya masih pending
        $bookings = \App\Models\Booking::with(['vehicle', 'driver'])->latest()->get();
        return view('pages.approval', compact('bookings'));

        \Log::info("APPROVAL: [" . session('user_role') . "] memperbarui status Level $level menjadi $request->status.", [
            'booking_id' => $id,
            'user_eksekutor' => session('user_role')
        ]);
    }

    // Proses update status
    public function approve(Request $request, $id, $level)
    {
        $booking = \App\Models\Booking::findOrFail($id);
        $user = Auth::user();

        // 1. Validasi: Hanya 'approver' yang boleh masuk sini
        if ($user->role !== 'approver') {
            return redirect()->back()->with('error', 'Hanya penyetuju yang boleh melakukan aksi ini.');
        }

        // 2. Validasi Berjenjang:
        if ($level == 1) {
            // Asumsi: Manager adalah orang pertama yang setuju
            $booking->update(['status_1' => $request->status]);
            \Log::info("APPROVAL: [" . $user->name . "] menyetujui Level 1 untuk Booking ID: $id");
        } 
        
        if ($level == 2) {
            // PROTEKSI: Level 2 hanya bisa diproses jika Level 1 sudah 'approved'
            if ($booking->status_1 !== 'approved') {
                return redirect()->back()->with('error', 'Persetujuan Level 1 harus selesai terlebih dahulu!');
            }

            $booking->update(['status_2' => $request->status]);
            \Log::info("APPROVAL: [" . $user->name . "] menyetujui Level 2 untuk Booking ID: $id");
        }

        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }
    public function export()
    {
        // Mengambil semua data booking beserta relasinya untuk laporan
        $bookings = \App\Models\Booking::with(['vehicle', 'driver'])->latest()->get();
        
        return view('pages.export_excel', compact('bookings'));
    }
    
}