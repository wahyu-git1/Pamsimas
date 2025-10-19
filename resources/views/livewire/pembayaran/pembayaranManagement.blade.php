<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pembayaran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <!-- Header dengan Search, Filter, dan Add Button -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Data Pembayaran</h3>
                        <div class="flex space-x-4">
                            <!-- Search Input -->
                            <div class="relative">
                                <input 
                                    type="text" 
                                    wire:model.live="search"
                                    placeholder="Cari kode/nama customer..."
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
                                    <option value="pending">Menunggu Verifikasi</option>
                                    <option value="verified">Terverifikasi</option>
                                    <option value="rejected">Ditolak</option>
                                </select>
                            </div>

                            <!-- Metode Filter -->
                            <div class="relative">
                                <select 
                                    wire:model.live="metodeFilter"
                                    class="pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white"
                                >
                                    <option value="">Semua Metode</option>
                                    <option value="tunai">Tunai</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="qris">QRIS</option>
                                    <option value="payment_gateway">Payment Gateway</option>
                                </select>
                            </div>

                            <!-- Reset Filter Button -->
                            <button 
                                wire:click="resetFilters"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center"
                            >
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
                                Input Pembayaran
                            </button>
                        </div>
                    </div>

                    <!-- Filter Status Info -->
                    <div class="mb-4 flex items-center space-x-4 text-sm">
                        @if($search || $statusFilter || $metodeFilter)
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
                            @if($metodeFilter)
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full">
                                    Metode: {{ ucfirst($metodeFilter) }}
                                </span>
                            @endif
                        @else
                            <span class="text-gray-500">Menampilkan semua pembayaran</span>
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

                    <!-- Pembayaran Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-700">
                                    <th class="py-3 px-4 text-left">Kode</th>
                                    <th class="py-3 px-4 text-left">Customer</th>
                                    <th class="py-3 px-4 text-left">Tagihan</th>
                                    <th class="py-3 px-4 text-left">Metode</th>
                                    <th class="py-3 px-4 text-left">Jumlah Bayar</th>
                                    <th class="py-3 px-4 text-left">Tanggal Bayar</th>
                                    <th class="py-3 px-4 text-left">Status</th>
                                    <th class="py-3 px-4 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pembayaran as $item)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <div class="font-mono text-sm font-semibold">{{ $item->kode_pembayaran }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-green-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                                {{ strtoupper(substr($item->customer->nama_lengkap, 0, 1)) }}
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->customer->nama_lengkap }}</div>
                                                <div class="text-xs text-gray-500">{{ $item->customer->nomer_pelanggan }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm">
                                            <div class="font-medium">{{ $item->tagihan->periode_tagihan->format('M Y') }}</div>
                                            <div class="text-xs text-gray-500">Rp {{ number_format($item->tagihan->total_tagihan, 0, ',', '.') }}</div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded-full text-xs 
                                            {{ $item->metode_pembayaran === 'tunai' ? 'bg-blue-100 text-blue-800' : 
                                               ($item->metode_pembayaran === 'transfer' ? 'bg-green-100 text-green-800' : 
                                               'bg-purple-100 text-purple-800') }}">
                                            {{ $item->metode_pembayaran_text }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-lg font-bold text-green-600">
                                            Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm">{{ $item->tanggal_bayar->format('d M Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($item->status_verifikasi === 'verified')
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium border border-green-200">
                                                Terverifikasi
                                            </span>
                                            @if($item->verifier)
                                                <div class="text-xs text-gray-500 mt-1">
                                                    oleh {{ $item->verifier->name }}
                                                </div>
                                            @endif
                                        @elseif($item->status_verifikasi === 'rejected')
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium border border-red-200">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium border border-yellow-200">
                                                Menunggu
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex space-x-2">
                                            @if($item->status_verifikasi === 'pending')
                                                <button 
                                                    wire:click="verify({{ $item->id }})"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Verifikasi Pembayaran"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Verifikasi
                                                </button>
                                            @endif

                                            @if($item->bukti_bayar)
                                                <a 
                                                    href="{{ asset('storage/' . $item->bukti_bayar) }}" 
                                                    target="_blank"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Lihat Bukti Bayar"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    Bukti
                                                </a>
                                            @endif

                                            <button 
                                                wire:click="edit({{ $item->id }})"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                title="Edit Pembayaran"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </button>

                                            <button 
                                                wire:click="delete({{ $item->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus pembayaran ini?"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                title="Hapus Pembayaran"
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
                                    <td colspan="8" class="py-8 px-4 text-center text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                        <p class="mt-2">Tidak ada data pembayaran.</p>
                                        @if($search || $statusFilter || $metodeFilter)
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
                            <span class="font-medium">{{ $pembayaran->firstItem() ?? 0 }}</span>
                            sampai 
                            <span class="font-medium">{{ $pembayaran->lastItem() ?? 0 }}</span>
                            dari 
                            <span class="font-medium">{{ $pembayaran->total() }}</span>
                            hasil
                        </div>
                        <div>
                            {{ $pembayaran->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create/Edit/Verify -->
    @if ($isOpen)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    @if($isVerification)
                        Verifikasi Pembayaran
                    @else
                        {{ $isEdit ? 'Edit Pembayaran' : 'Input Pembayaran Baru' }}
                    @endif
                </h3>

                <form wire:submit.prevent="{{ $isVerification ? 'verifyPayment' : 'store' }}">
                    @if(!$isVerification)
                    <!-- Form Input/Edit Pembayaran -->
                    <div class="grid grid-cols-1 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tagihan</label>
                            <select wire:model.live="tagihan_id" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="">Pilih Tagihan</option>
                                @foreach($tagihan as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->customer->nomer_pelanggan }} - {{ $item->customer->nama_lengkap }} 
                                        ({{ $item->periode_tagihan->format('M Y') }} - Rp {{ number_format($item->total_tagihan, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('tagihan_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                            <select wire:model.live="metode_pembayaran" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="">Pilih Metode</option>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="payment_gateway">Payment Gateway</option>
                            </select>
                            @error('metode_pembayaran') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar (Rp)</label>
                                <input type="number" 
                                    wire:model="jumlah_bayar"
                                    step="0.01"
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('jumlah_bayar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar</label>
                                <input type="date" 
                                    wire:model="tanggal_bayar"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('tanggal_bayar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @if($metode_pembayaran !== 'tunai')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Bayar</label>
                            <input type="file" 
                                wire:model="bukti_bayar"
                                accept="image/*"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('bukti_bayar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            
                            @if($bukti_bayar)
                                <div class="mt-2">
                                    <img src="{{ $bukti_bayar->temporaryUrl() }}" class="max-w-xs rounded-lg border">
                                </div>
                            @endif
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                            <textarea wire:model="catatan" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Catatan tambahan..."></textarea>
                            @error('catatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    @else
                    <!-- Form Verifikasi Pembayaran -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <span class="text-yellow-800 font-medium">Verifikasi Pembayaran</span>
                        </div>
                        <p class="text-sm text-yellow-700 mt-2">
                            Pastikan bukti pembayaran valid dan jumlah yang dibayar sesuai sebelum melakukan verifikasi.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Verifikasi</label>
                        <textarea wire:model="catatan" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Berikan catatan verifikasi..."></textarea>
                        @error('catatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    <!-- Modal Actions -->
                    <div class="flex justify-end space-x-3 mt-6">
                        @if($isVerification)
                            <button 
                                type="button"
                                wire:click="rejectPayment"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg flex items-center"
                            >
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Tolak
                            </button>
                        @endif

                        <button 
                            type="button"
                            wire:click="closeModal"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg"
                        >
                            Batal
                        </button>
                        
                        <button 
                            type="submit"
                            class="{{ $isVerification ? 'bg-green-500 hover:bg-green-600' : 'bg-blue-500 hover:bg-blue-600' }} text-white px-4 py-2 rounded-lg"
                        >
                            @if($isVerification)
                                Verifikasi
                            @else
                                {{ $isEdit ? 'Update' : 'Simpan' }}
                            @endif
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>