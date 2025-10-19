<?php
// app/Http/Livewire/Dashboard.php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Customer;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $stats = [];

    public function mount()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            $this->stats = $this->getAdminStats();
        } elseif ($user->isPegawai()) {
            $this->stats = $this->getPegawaiStats();
        } elseif ($user->isCustomer()) {
            $this->stats = $this->getCustomerStats($user);
        }
    }

    private function getAdminStats()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        return [
            'total_users' => User::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_pegawai'   => User::where('role', 'pegawai')->count(),
            'pendapatan_bulan_ini' => Pembayaran::where('status_verifikasi', 'verified')
                ->whereMonth('tanggal_bayar', $currentMonth)
                ->whereYear('tanggal_bayar', $currentYear)
                ->sum('jumlah_bayar'),
            'tagihan_bulan_ini' => Tagihan::whereMonth('periode_tagihan', $currentMonth)
                ->whereYear('periode_tagihan', $currentYear)
                ->count(),
            'belum_bayar' => Tagihan::where('status_pembayaran', 'belum_bayar')
                ->whereMonth('periode_tagihan', $currentMonth)
                ->whereYear('periode_tagihan', $currentYear)
                ->count(),
        ];
    }

    private function getPegawaiStats()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        return [
            'pelanggan_aktif' => Customer::count(),
            'tagihan_bulan_ini' => Tagihan::whereMonth('periode_tagihan', $currentMonth)
                ->whereYear('periode_tagihan', $currentYear)
                ->count(),
            'belum_bayar' => Tagihan::where('status_pembayaran', 'belum_bayar')
                ->whereMonth('periode_tagihan', $currentMonth)
                ->whereYear('periode_tagihan', $currentYear)
                ->count(),
            'pemakaian_bulan_ini' => DB::table('pemakaian')
                ->whereMonth('periode_bulan', $currentMonth)
                ->whereYear('periode_bulan', $currentYear)
                ->count(),
        ];
    }

    private function getCustomerStats($user)
    {
        $customer = $user->customer;
        
        if (!$customer) {
            return [
                'tagihan_terakhir' => 0,
                'status_pembayaran' => 'Tidak ada tagihan',
                'tagihan_belum_bayar' => 0,
                'total_tagihan_lunas' => 0,
            ];
        }

        $tagihanTerakhir = Tagihan::where('customer_id', $customer->id)
            ->latest('periode_tagihan')
            ->first();

        return [
            'tagihan_terakhir' => $tagihanTerakhir ? $tagihanTerakhir->total_tagihan : 0,
            'status_pembayaran' => $tagihanTerakhir ? $this->getStatusPembayaran($tagihanTerakhir->status_pembayaran) : 'Tidak ada tagihan',
            'tagihan_belum_bayar' => Tagihan::where('customer_id', $customer->id)
                ->where('status_pembayaran', 'belum_bayar')
                ->count(),
            'total_tagihan_lunas' => Tagihan::where('customer_id', $customer->id)
                ->where('status_pembayaran', 'lunas')
                ->count(),
        ];
    }

    private function getStatusPembayaran($status)
    {
        $statusMap = [
            'belum_bayar' => 'Belum Bayar',
            'lunas' => 'Lunas',
            'telat' => 'Telat Bayar'
        ];

        return $statusMap[$status] ?? $status;
    }

    public function render()
    {
        return view('livewire.dashboard')
         ->layout('layouts.app');
           
    }
}