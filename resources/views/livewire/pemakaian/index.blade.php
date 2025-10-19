<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pemakaian Air
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <!-- Header dengan Search, Filter, dan Add Button -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Data Pemakaian Air Bulanan</h3>
                        <div class="flex space-x-4">
                            <!-- Search Input -->
                            <div class="relative">
                                <input 
                                    type="text" 
                                    wire:model.live="search"
                                    placeholder="Cari customer..."
                                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Status Filter -->
                            <div class="relative">
                                <select 
                                    wire:model.live="statusFilter"
                                    class="pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white"
                                >
                                    <option value="">Semua Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Bulan Filter -->
                            <div class="relative">
                                <select 
                                    wire:model.live="bulanFilter"
                                    class="pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white"
                                >
                                    <option value="">Semua Bulan</option>
                                    <option value="01">Januari</option>
                                    <option value="02">Februari</option>
                                    <option value="03">Maret</option>
                                    <option value="04">April</option>
                                    <option value="05">Mei</option>
                                    <option value="06">Juni</option>
                                    <option value="07">Juli</option>
                                    <option value="08">Agustus</option>
                                    <option value="09">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </div>

                            <!-- Tahun Filter -->
                            <div class="relative">
                                <select 
                                    wire:model.live="tahunFilter"
                                    class="pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white"
                                >
                                    <option value="">Semua Tahun</option>
                                    @foreach($this->getTahunOptions() as $tahun)
                                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Reset Filter Button -->
                            <button 
                                wire:click="resetFilters"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Reset
                            </button>

                            <!-- Add Button -->
                            <button 
                                wire:click="create"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Input Pemakaian
                            </button>
                        </div>
                    </div>

                    <!-- Filter Status Info -->
                    <div class="mb-4 flex items-center space-x-4 text-sm">
                        @if($search || $statusFilter || $bulanFilter || $tahunFilter)
                            <span class="text-gray-600">Filter aktif:</span>
                            @if($search)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                    Pencarian: "{{ $search }}"
                                </span>
                            @endif
                            @if($statusFilter)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full">
                                    Status: {{ ucfirst($statusFilter) }}
                                </span>
                            @endif
                            @if($bulanFilter)
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">
                                    Bulan: {{ \Carbon\Carbon::create()->month((int)$bulanFilter)->monthName }}
                                </span>
                            @endif
                            @if($tahunFilter)
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full">
                                    Tahun: {{ $tahunFilter }}
                                </span>
                            @endif
                        @else
                            <span class="text-gray-500">Menampilkan semua data pemakaian</span>
                        @endif
                    </div>

                    <!-- Success Message -->
                    @if (session()->has('message'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('message') }}
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Pemakaian Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-700">
                                    <th class="py-3 px-4 text-left">Customer</th>
                                    <th class="py-3 px-4 text-left">Periode</th>
                                    <th class="py-3 px-4 text-left">Meteran</th>
                                    <th class="py-3 px-4 text-left">Pemakaian</th>
                                    <th class="py-3 px-4 text-left">Status</th>
                                    <th class="py-3 px-4 text-left">Input Oleh</th>
                                    <th class="py-3 px-4 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pemakaian as $data)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-green-500 rounded-full flex items-center justify-center text-white font-semibold">
                                                {{ strtoupper(substr($data->customer->nama_lengkap, 0, 1)) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $data->customer->nama_lengkap }}</div>
                                                <div class="text-sm text-gray-500">{{ $data->customer->nomer_pelanggan }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium">{{ $data->periode_bulan->format('M Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $data->periode_bulan->format('F Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Bulan Lalu:</span>
                                                <span class="font-mono">{{ number_format($data->meteran_bulan_lalu, 0) }} m³</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Bulan Ini:</span>
                                                <span class="font-mono">{{ number_format($data->meteran_bulan_ini, 0) }} m³</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-lg font-bold text-blue-600">
                                            {{ number_format($data->pemakaian_meter, 0) }} m³
                                        </div>
                                        <div class="text-xs text-gray-500">Pemakaian</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($data->status === 'confirmed')
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium border border-green-200">
                                                Dikonfirmasi
                                            </span>
                                        @elseif($data->status === 'pending')
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium border border-yellow-200">
                                                Pending
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium border border-red-200">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm text-gray-900">{{ $data->pegawai->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $data->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex space-x-2">
                                            @if($data->status === 'pending')
                                                <button 
                                                    wire:click="confirm({{ $data->id }})"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Konfirmasi"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Konfirmasi
                                                </button>
                                                <button 
                                                    wire:click="reject({{ $data->id }})"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Tolak"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Tolak
                                                </button>
                                            @endif
                                            
                                            <button 
                                                wire:click="edit({{ $data->id }})"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                title="Edit"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </button>
                                            
                                            <button 
                                                wire:click="delete({{ $data->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus data pemakaian ini?"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                title="Hapus"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-8 px-4 text-center text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="mt-2">Tidak ada data pemakaian.</p>
                                        @if($search || $statusFilter || $bulanFilter || $tahunFilter)
                                            <p class="text-sm">Coba ubah filter atau reset filter untuk melihat semua data.</p>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan 
                            <span class="font-medium">{{ $pemakaian->firstItem() ?? 0 }}</span>
                            sampai 
                            <span class="font-medium">{{ $pemakaian->lastItem() ?? 0 }}</span>
                            dari 
                            <span class="font-medium">{{ $pemakaian->total() }}</span>
                            hasil
                        </div>
                        <div>
                            {{ $pemakaian->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create/Edit -->
    @if ($isOpen)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    {{ $isEdit ? 'Edit Data Pemakaian' : 'Input Data Pemakaian Baru' }}
                </h3>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="grid grid-cols-1 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Customer
                            </label>
                            <select wire:model.live="customer_id" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="">Pilih Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->nomer_pelanggan }} - {{ $customer->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Periode Bulan
                            </label>
                            <input type="month" 
                                wire:model.live="periode_bulan"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                            @error('periode_bulan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Meteran Bulan Lalu (m³)
                                </label>
                                <input type="number" 
                                    wire:model="meteran_bulan_lalu"
                                    step="0.01"
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required
                                    readonly>
                                @error('meteran_bulan_lalu') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                <p class="text-xs text-gray-500 mt-1">Otomatis dari data bulan sebelumnya</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Meteran Bulan Ini (m³)
                                </label>
                                <input type="number" 
                                    wire:model="meteran_bulan_ini"
                                    step="0.01"
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('meteran_bulan_ini') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Info Pemakaian -->
                        @if($meteran_bulan_lalu !== null && $meteran_bulan_ini !== null)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-blue-800">Pemakaian Bulan Ini:</span>
                                <span class="text-lg font-bold text-blue-600">
                                    {{ number_format($meteran_bulan_ini - $meteran_bulan_lalu, 2) }} m³
                                </span>
                            </div>
                            @php
                                $tarif = \App\Models\Tarif::getTarifSekarang();
                            @endphp
                            @if($tarif)
                                <div class="mt-2 text-sm text-blue-700">
                                    Perhitungan: ({{ number_format($meteran_bulan_ini - $meteran_bulan_lalu, 2) }} × Rp {{ number_format($tarif->harga_per_meter, 0, ',', '.') }}) + Rp {{ number_format($tarif->beban_tetap, 0, ',', '.') }} = 
                                    <strong>Rp {{ number_format((($meteran_bulan_ini - $meteran_bulan_lalu) * $tarif->harga_per_meter) + $tarif->beban_tetap, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            type="button"
                            wire:click="closeModal"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg"
                        >
                            Batal
                        </button>
                        <button 
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg"
                        >
                            {{ $isEdit ? 'Update' : 'Simpan Data' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>