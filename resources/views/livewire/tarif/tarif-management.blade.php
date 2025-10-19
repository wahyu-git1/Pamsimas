<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Tarif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <!-- Header dengan Search, Filter, dan Add Button -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Daftar Tarif</h3>
                        <div class="flex space-x-4">
                            <!-- Search Input -->
                            <div class="relative">
                                <input 
                                    type="text" 
                                    wire:model.live="search"
                                    placeholder="Cari tarif..."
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
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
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
                                Tambah Tarif
                            </button>
                        </div>
                    </div>

                    <!-- Filter Status Info -->
                    <div class="mb-4 flex items-center space-x-4 text-sm">
                        @if($search || $statusFilter !== '')
                            <span class="text-gray-600">Filter aktif:</span>
                            @if($search)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                    Pencarian: "{{ $search }}"
                                </span>
                            @endif
                            @if($statusFilter !== '')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full">
                                    Status: {{ $statusFilter ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            @endif
                        @else
                            <span class="text-gray-500">Menampilkan semua tarif</span>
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

                    <!-- Current Active Tarif Info -->
                    @php
                        $activeTarif = \App\Models\Tarif::active()->first();
                    @endphp
                    @if($activeTarif)
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-blue-800">Tarif Aktif Saat Ini</h4>
                                    <p class="text-sm text-blue-600">
                                        Harga: Rp {{ number_format($activeTarif->harga_per_meter, 0, ',', '.') }} / meter | 
                                        Beban: Rp {{ number_format($activeTarif->beban_tetap, 0, ',', '.') }} | 
                                        Berlaku sejak: {{ $activeTarif->berlaku_mulai->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Tarifs Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-700">
                                    <th class="py-3 px-4 text-left">Harga per Meter</th>
                                    <th class="py-3 px-4 text-left">Beban Tetap</th>
                                    <th class="py-3 px-4 text-left">Berlaku Mulai</th>
                                    <th class="py-3 px-4 text-left">Status</th>
                                    <th class="py-3 px-4 text-left">Dibuat Oleh</th>
                                    <th class="py-3 px-4 text-left">Tanggal Dibuat</th>
                                    <th class="py-3 px-4 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tarifs as $tarif)
                                <tr class="border-b hover:bg-gray-50 {{ $tarif->is_active ? 'bg-green-50' : '' }}">
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-gray-900">Rp {{ number_format($tarif->harga_per_meter, 0, ',', '.') }}</div>
                                        <div class="text-sm text-gray-500">per meter kubik</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-gray-900">Rp {{ number_format($tarif->beban_tetap, 0, ',', '.') }}</div>
                                        <div class="text-sm text-gray-500">per bulan</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium">{{ $tarif->berlaku_mulai->format('d M Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $tarif->berlaku_mulai->diffForHumans() }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($tarif->is_active)
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium border border-green-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium border border-gray-200">
                                                Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                                {{ strtoupper(substr($tarif->creator->name, 0, 1)) }}
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $tarif->creator->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-sm text-gray-900">{{ $tarif->created_at->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $tarif->created_at->format('H:i') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex space-x-2">
                                            @if(!$tarif->is_active)
                                                <button 
                                                    wire:click="activate({{ $tarif->id }})"
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                    title="Aktifkan Tarif"
                                                >
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Aktifkan
                                                </button>
                                            @endif
                                            
                                            <button 
                                                wire:click="edit({{ $tarif->id }})"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                title="Edit Tarif"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </button>
                                            
                                            <button 
                                                wire:click="delete({{ $tarif->id }})"
                                                wire:confirm="Apakah Anda yakin ingin menghapus tarif ini?"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center"
                                                title="Hapus Tarif"
                                                {{ $tarif->is_active ? 'disabled' : '' }}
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
                                        <p class="mt-2">Tidak ada data tarif.</p>
                                        @if($search || $statusFilter !== '')
                                            <p class="text-sm">Coba ubah filter atau reset filter untuk melihat semua tarif.</p>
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
                            <span class="font-medium">{{ $tarifs->firstItem() ?? 0 }}</span>
                            sampai 
                            <span class="font-medium">{{ $tarifs->lastItem() ?? 0 }}</span>
                            dari 
                            <span class="font-medium">{{ $tarifs->total() }}</span>
                            hasil
                        </div>
                        <div>
                            {{ $tarifs->links() }}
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
                    {{ $isEdit ? 'Edit Tarif' : 'Tambah Tarif Baru' }}
                </h3>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Harga per Meter (Rp)
                            </label>
                            <input type="number" 
                                wire:model="harga_per_meter"
                                step="0.01"
                                min="0"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="0"
                                required>
                            @error('harga_per_meter') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Beban Tetap Bulanan (Rp)
                            </label>
                            <input type="number" 
                                wire:model="beban_tetap"
                                step="0.01"
                                min="0"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="0"
                                required>
                            @error('beban_tetap') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Berlaku Mulai
                        </label>
                        <input type="date" 
                            wire:model="berlaku_mulai"
                            min="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('berlaku_mulai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        
                        @if(!$isEdit)
                        <p class="text-xs text-gray-500 mt-1">
                            <strong>Perhatian:</strong> Tarif baru akan otomatis diaktifkan dan menonaktifkan tarif sebelumnya.
                        </p>
                        @endif
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex justify-end space-x-3">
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
                            {{ $isEdit ? 'Update' : 'Simpan Tarif' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>