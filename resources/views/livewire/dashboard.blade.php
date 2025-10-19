<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-4">Selamat Datang, {{ auth()->user()->name }}!</h2>
                    
                    @if(auth()->user()->isAdmin())
                        <!-- Admin Dashboard -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="bg-blue-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Total Pengguna</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['total_users']) }}</p>
                                <p class="text-sm text-gray-600">User terdaftar</p>
                            </div>
                            <div class="bg-green-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Total Pelanggan</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['total_customers']) }}</p>
                                <p class="text-sm text-gray-600">Pelanggan aktif</p>
                            </div>
                            <div class="bg-purple-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Total Pegawai</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['total_pegawai']) }}</p>
                                <p class="text-sm text-gray-600">Staff aktif</p>
                            </div>
                            <div class="bg-yellow-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Pendapatan Bulan Ini</h3>
                                <p class="text-3xl font-bold">Rp {{ number_format($stats['pendapatan_bulan_ini'], 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-600">Total pendapatan</p>
                            </div>
                        </div>
                    @elseif(auth()->user()->isPegawai())
                        <!-- Pegawai Dashboard -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="bg-blue-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Pelanggan Aktif</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['pelanggan_aktif']) }}</p>
                                <p class="text-sm text-gray-600">Total pelanggan</p>
                            </div>
                            <div class="bg-green-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Tagihan Bulan Ini</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['tagihan_bulan_ini']) }}</p>
                                <p class="text-sm text-gray-600">Tagihan dibuat</p>
                            </div>
                            <div class="bg-red-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Belum Bayar</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['belum_bayar']) }}</p>
                                <p class="text-sm text-gray-600">Menunggu pembayaran</p>
                            </div>
                            <div class="bg-orange-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Pemakaian Bulan Ini</h3>
                                <p class="text-3xl font-bold">{{ number_format($stats['pemakaian_bulan_ini']) }}</p>
                                <p class="text-sm text-gray-600">Data meteran</p>
                            </div>
                        </div>
                    @else
                        <!-- Customer Dashboard -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div class="bg-blue-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Tagihan Terakhir</h3>
                                <p class="text-3xl font-bold">Rp {{ number_format($stats['tagihan_terakhir'], 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-600">Jumlah tagihan</p>
                            </div>
                            <div class="bg-green-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Status Pembayaran</h3>
                                <p class="text-3xl font-bold {{ $stats['status_pembayaran'] == 'Lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $stats['status_pembayaran'] }}
                                </p>
                                <p class="text-sm text-gray-600">Pembayaran terakhir</p>
                            </div>
                            <div class="bg-red-100 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Tagihan Belum Bayar</h3>
                                <p class="text-3xl font-bold">{{ $stats['tagihan_belum_bayar'] }}</p>
                                <p class="text-sm text-gray-600">Perlu pembayaran</p>
                            </div>
                            <div class="bg-green-200 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold mb-2">Tagihan Lunas</h3>
                                <p class="text-3xl font-bold">{{ $stats['total_tagihan_lunas'] }}</p>
                                <p class="text-sm text-gray-600">Riwayat pembayaran</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>