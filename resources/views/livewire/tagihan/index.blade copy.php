{{-- resources/views/livewire/tagihan/index.blade.php --}}
<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Tagihan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <!-- Header dengan Search, Filter, dan Action Buttons -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Daftar Tagihan</h3>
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
                                    <option value="belum_bayar">Belum Bayar</option>
                                    <option value="lunas">Lunas</option>
                                    <option value="telat">Telat</option>
                                </select>
                            </div>

                            <!-- Bulan Filter -->
                            <div class="relative">
                                <select 
                                    wire:model.live="bulanFilter"
                                    class="pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white"
                                >
                                    <option value="">Semua Bulan</option>
                                    @foreach(range(1, 12) as $month)
                                        <option value="{{ str_pad($month, 2, '0', STR_PAD_LEFT) }}">
                                            {{ \Carbon\Carbon::create()->month($month)->monthName }}
                                        </option>
                                    @endforeach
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
                                Reset
                            </button>

                            <!-- Tombol Cetak (muncul jika ada yang dipilih) -->
                            @if(count($selectedTagihan) > 0)
                                <button 
                                    wire:click="cetakTagihan"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    Cetak ({{ count($selectedTagihan) }})
                                </button>
                            @endif

                            <!-- Generate All Button -->
                            <button 
                                wire:click="generateAllTagihan"
                                wire:confirm="Generate tagihan untuk semua pemakaian yang belum memiliki tagihan?"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center"
                            >
                                Generate All
                            </button>
                        </div>
                    </div>

                    <!-- Info Seleksi -->
                    @if(count($selectedTagihan) > 0)
                        <div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <span class="text-blue-700 font-medium">
                                        {{ count($selectedTagihan) }} tagihan dipilih.
                                    </span>
                                    <button 
                                        wire:click="$set('selectedTagihan', [])" 
                                        class="ml-4 text-blue-600 hover:text-blue-800 text-sm underline"
                                    >
                                        Batalkan pilihan
                                    </button>
                                </div>
                                <div>
                                    <label class="flex items-center text-sm text-blue-600">
                                        <input 
                                            type="checkbox" 
                                            wire:model="selectAll"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2"
                                        >
                                        Pilih semua yang terlihat
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif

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
                            <span class="text-gray-500">Menampilkan semua tagihan</span>
                        @endif
                    </div>

                    <!-- Success/Error Message -->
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

                    <!-- Tagihan Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-700">
                                    <th class="py-3 px-4 text-left w-12">
                                        <input 
                                            type="checkbox" 
                                            wire:model="selectAll"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        >
                                    </th>
                                    <th class="py-3 px-4 text-left">Customer</th>
                                    <th class="py-3 px-4 text-left">Periode</th>
                                    <th class="py-3 px-4 text-left">Pemakaian</th>
                                    <th class="py-3 px-4 text-left">Total Tagihan</th>
                                    <th class="py-3 px-4 text-left">Batas Bayar</th>
                                    <th class="py-3 px-4 text-left">Status</th>
                                    <th class="py-3 px-4 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tagihan as $item)
                                <tr class="border-b hover:bg-gray-50 {{ $item->is_telat ? 'bg-red-50' : '' }}">
                                    <td class="py-3 px-4">
                                        <input 
                                            type="checkbox" 
                                            wire:model="selectedTagihan"
                                            value="{{ $item->id }}"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        >
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
                                                {{ strtoupper(substr($item->customer->nama_lengkap, 0, 1)) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->customer->nama_lengkap }}</div>
                                                <div class="text-sm text-gray-500">{{ $item->customer->nomer_pelanggan }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium">{{ $item->periode_tagihan->format('M Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->nomor_tagihan ?? 'TGH-' . $item->id }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm">
                                            <div class="font-mono">{{ number_format($item->pemakaian_meter, 0) }} m³</div>
                                            <div class="text-xs text-gray-500">
                                                Rp {{ number_format($item->harga_per_meter, 0, ',', '.') }} / m³
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-lg font-bold text-blue-600">
                                            Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            + Beban: Rp {{ number_format($item->beban_tetap, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm {{ $item->is_telat ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                            {{ $item->batas_bayar->format('d M Y') }}
                                        </div>
                                        @if($item->is_telat)
                                            <div class="text-xs text-red-500">Telat {{ $item->batas_bayar->diffInDays(now()) }} hari</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($item->status_pembayaran === 'lunas')
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium border border-green-200">
                                                Lunas
                                            </span>
                                            @if($item->tanggal_bayar)
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $item->tanggal_bayar->format('d M Y') }}
                                                </div>
                                            @endif
                                        @elseif($item->status_pembayaran === 'telat')
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium border border-red-200">
                                                Telat
                                            </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium border border-yellow-200">
                                                Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex space-x-2">
                                            @if($item->status_pembayaran === 'belum_bayar' || $item->status_pembayaran === 'telat')
                                                <button 
                                                    wire:click="markAsLunas({{ $item->id }})"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Tandai sebagai Lunas"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Lunas
                                                </button>
                                            @else
                                                <button 
                                                    wire:click="markAsBelumBayar({{ $item->id }})"
                                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Tandai sebagai Belum Bayar"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Belum Bayar
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="py-8 px-4 text-center text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="mt-2">Tidak ada data tagihan.</p>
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
                            <span class="font-medium">{{ $tagihan->firstItem() ?? 0 }}</span>
                            sampai 
                            <span class="font-medium">{{ $tagihan->lastItem() ?? 0 }}</span>
                            dari 
                            <span class="font-medium">{{ $tagihan->total() }}</span>
                            hasil
                        </div>
                        <div>
                            {{ $tagihan->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>