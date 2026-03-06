{{-- resources/views/pindah_keluar/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Pindah Keluar - SIGAWI Kota Cimahi</x-slot:title>

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard') }}" class="flex items-center text-sm text-gray-500 hover:text-gray-700">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Dashboard
                        </a>
                        <span class="text-gray-300">/</span>
                        <span class="text-sm font-medium text-gray-700">Data Pindah Keluar</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-3">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Data Pindah Keluar</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data pindah keluar penduduk di Kota Cimahi</p>
                    </div>
                </div>
                
                <button onclick="showModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-indigo-600/20">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data Pindah
                </button>
            </div>

            <!-- Statistik Cards -->
            @php
                $bulanIni = $pindah->filter(function($item) {
                    return $item->created_at->isCurrentMonth();
                })->count();
                $tahunIni = $pindah->filter(function($item) {
                    return $item->created_at->isCurrentYear();
                })->count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Pindah -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Pindah</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($pindah->total()) }}</p>
                        </div>
                        <div class="p-3 bg-indigo-100 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 8l-4 4-4-4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Bulan Ini -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Bulan Ini</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($bulanIni) }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tahun Ini -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Tahun Ini</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($tahunIni) }}</p>
                        </div>
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Halaman -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Halaman</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $pindah->currentPage() }} / {{ $pindah->lastPage() }}</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Card -->
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <form action="{{ route('penduduk_keluar.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan NIK, nama penduduk, atau alasan pindah..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('penduduk_keluar.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">NIK</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Nama Penduduk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Alamat Baru</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tanggal Pindah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Alasan Pindah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Keterangan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($pindah as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $pindah->firstItem() + $index }}</td>
                                
                                <!-- NIK -->
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->penduduk->nik ?? '-' }}</div>
                                </td>

                                <!-- Nama Penduduk -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="h-7 w-7 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                            <span class="text-xs font-medium text-white">{{ $item->penduduk ? substr($item->penduduk->nama, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]" title="{{ $item->penduduk->nama ?? '-' }}">
                                                {{ $item->penduduk->nama ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Alamat Baru -->
                                <td class="px-4 py-3 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $item->alamat_baru ?? '-' }}">
                                    {{ $item->alamat_baru ?? '-' }}
                                </td>

                                <!-- Tanggal Pindah -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $item->tanggal_pindah ? \Carbon\Carbon::parse($item->tanggal_pindah)->format('d/m/Y') : '-' }}
                                </td>

                                <!-- Alasan Pindah -->
                                <td class="px-4 py-3 text-sm text-gray-500 max-w-[150px] truncate" title="{{ $item->alasan_pindah ?? '-' }}">
                                    {{ $item->alasan_pindah ?? '-' }}
                                </td>

                                <!-- Keterangan -->
                                <td class="px-4 py-3 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $item->keterangan ?? '-' }}">
                                    {{ $item->keterangan ?? '-' }}
                                </td>

                                <!-- Aksi -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <button onclick="showModal('show', {{ $item->id_pindah }})" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('edit', {{ $item->id_pindah }})" 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('delete', {{ $item->id_pindah }}, '{{ $item->penduduk->nama ?? 'Penduduk' }}')" 
                                                class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 8l-4 4-4-4"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">Belum ada data pindah keluar</p>
                                    <button onclick="showModal('add')" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                                        + Tambah data pindah baru
                                    </button>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $pindah->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Overlay -->
    <div id="modalOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 transition-opacity"></div>

    <!-- Modal Container -->
    <div id="modalContainer" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">

            <!-- Add Modal -->
            <div id="addModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all shadow-2xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Data Pindah</h3>
                                <p class="text-sm text-indigo-100 mt-1">Lengkapi data pindah penduduk dengan benar</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Form -->
                <div class="p-6 max-h-[70vh] overflow-y-auto">
                    <form action="{{ route('penduduk_keluar.store') }}" method="POST" id="addForm">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Penduduk -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200">
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Penduduk</span>
                                </h4>
                            </div>

                            <!-- Pencarian Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Cari Penduduk <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" id="add_searchPenduduk" placeholder="Ketik nama atau NIK..." 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                           autocomplete="off">
                                    <div id="add_searchResults" class="absolute z-20 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden"></div>
                                </div>
                            </div>

                            <!-- ID Penduduk (hidden) -->
                            <input type="hidden" name="id_penduduk" id="add_id_penduduk" required>

                            <!-- Data Penduduk Terpilih -->
                            <div id="add_selectedPenduduk" class="col-span-2 hidden p-4 bg-indigo-50 rounded-lg border border-indigo-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium" id="add_selectedNama"></p>
                                        <p class="text-sm text-gray-600" id="add_selectedNik"></p>
                                    </div>
                                    <button type="button" onclick="clearSelectedPenduduk('add')" class="text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Data Pindah -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Pindah</span>
                                </h4>
                            </div>

                            <!-- Alamat Baru -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Alamat Baru <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="alamat_baru" required maxlength="155"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Masukkan alamat baru">
                            </div>

                            <!-- Tanggal Pindah -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Pindah <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_pindah" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <!-- Alasan Pindah -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Alasan Pindah <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="alasan_pindah" required maxlength="155"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Masukkan alasan pindah">
                            </div>

                            <!-- Keterangan -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="keterangan" required maxlength="255" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Masukkan keterangan"></textarea>
                            </div>
                        </div>

                        <!-- Informasi wajib diisi -->
                        <div class="mt-6 p-3 bg-indigo-50 rounded-lg flex items-start">
                            <svg class="w-5 h-5 text-indigo-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-indigo-700">Field dengan tanda <span class="text-red-500">*</span> wajib diisi</p>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl hover:from-indigo-700 hover:to-indigo-800 transition-all shadow-lg font-medium">
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all shadow-2xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Edit Data Pindah</h3>
                                <p class="text-sm text-yellow-100 mt-1">Ubah data pindah yang sudah ada</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Form -->
                <div class="p-6 max-h-[70vh] overflow-y-auto">
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Penduduk -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200">
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Penduduk</span>
                                </h4>
                            </div>

                            <!-- Pencarian Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Cari Penduduk <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" id="edit_searchPenduduk" placeholder="Ketik nama atau NIK..." 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                           autocomplete="off">
                                    <div id="edit_searchResults" class="absolute z-20 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden"></div>
                                </div>
                            </div>

                            <!-- ID Penduduk (hidden) -->
                            <input type="hidden" name="id_penduduk" id="edit_id_penduduk" required>

                            <!-- Data Penduduk Terpilih -->
                            <div id="edit_selectedPenduduk" class="col-span-2 hidden p-4 bg-indigo-50 rounded-lg border border-indigo-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium" id="edit_selectedNama"></p>
                                        <p class="text-sm text-gray-600" id="edit_selectedNik"></p>
                                    </div>
                                    <button type="button" onclick="clearSelectedPenduduk('edit')" class="text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Data Pindah -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Pindah</span>
                                </h4>
                            </div>

                            <!-- Alamat Baru -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Alamat Baru <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="alamat_baru" id="edit_alamat_baru" required maxlength="155"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Masukkan alamat baru">
                            </div>

                            <!-- Tanggal Pindah -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Pindah <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_pindah" id="edit_tanggal_pindah" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            </div>

                            <!-- Alasan Pindah -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Alasan Pindah <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="alasan_pindah" id="edit_alasan_pindah" required maxlength="155"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Masukkan alasan pindah">
                            </div>

                            <!-- Keterangan -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="keterangan" id="edit_keterangan" required maxlength="255" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Masukkan keterangan"></textarea>
                            </div>
                        </div>

                        <!-- Informasi wajib diisi -->
                        <div class="mt-6 p-3 bg-yellow-50 rounded-lg flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-yellow-700">Field dengan tanda <span class="text-red-500">*</span> wajib diisi</p>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl hover:from-yellow-600 hover:to-yellow-700 transition-all shadow-lg font-medium">
                                Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Detail Modal -->
            <div id="showModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all shadow-2xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Detail Pindah</h3>
                                <p class="text-sm text-indigo-100 mt-1">Informasi lengkap data pindah penduduk</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 max-h-[70vh] overflow-y-auto">
                    <!-- Info Pindah -->
                    <div class="space-y-4">
                        <!-- Header Penduduk -->
                        <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100/50 rounded-xl">
                            <div class="h-16 w-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center shadow-md">
                                <span id="detail_inisial" class="text-2xl font-semibold text-white">?</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-medium">DATA PENDUDUK</p>
                                <h4 id="detail_nama" class="text-lg font-semibold text-gray-900"></h4>
                                <p id="detail_nik" class="text-sm text-gray-600"></p>
                            </div>
                        </div>

                        <!-- Grid Info -->
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Alamat Baru -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2">
                                <p class="text-xs text-gray-500 mb-1">Alamat Baru</p>
                                <p id="detail_alamat_baru" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Tanggal Pindah -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Tanggal Pindah</p>
                                <p id="detail_tanggal" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Alasan Pindah -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Alasan Pindah</p>
                                <p id="detail_alasan" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Keterangan -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2">
                                <p class="text-xs text-gray-500 mb-1">Keterangan</p>
                                <p id="detail_keterangan" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Metadata -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Dibuat pada</p>
                                <p id="detail_created" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Diupdate pada</p>
                                <p id="detail_updated" class="text-sm font-medium text-gray-900"></p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                        <button type="button" onclick="hideModal()" 
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                            Tutup
                        </button>
                        <button onclick="editFromDetail()" 
                                class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all shadow-lg font-medium">
                            Edit Data
                        </button>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div id="deleteModal" class="hidden relative bg-white rounded-2xl w-full max-w-md transform transition-all shadow-2xl">
                <div class="p-6 text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Hapus Data Pindah</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus data pindah <br>
                        <span id="deleteNama" class="font-semibold text-gray-900"></span>? <br>
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                    
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-center gap-3">
                            <button type="button" onclick="hideModal()" 
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 transition-all shadow-lg font-medium">
                                Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Success/Error Notifications -->
    @if(session('success'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center z-50">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center z-50">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
        {{ session('error') }}
    </div>
    @endif

    <style>
        /* Animations */
        @keyframes modalShow {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        #addModal, #editModal, #showModal, #deleteModal {
            animation: modalShow 0.2s ease-out forwards;
        }

        /* Custom scrollbar */
        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Input focus styles */
        input:focus, select:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
    </style>

    <script>
        // Data pindah untuk keperluan modal
        const pindahData = @json($pindah->items());
        
        // Modal elements
        const overlay = document.getElementById('modalOverlay');
        const container = document.getElementById('modalContainer');
        const modals = {
            add: document.getElementById('addModal'),
            edit: document.getElementById('editModal'),
            show: document.getElementById('showModal'),
            delete: document.getElementById('deleteModal')
        };

        // Fungsi pencarian penduduk dengan AJAX
        function setupPencarianPenduduk(modalType) {
            const searchInput = document.getElementById(`${modalType}_searchPenduduk`);
            const resultsDiv = document.getElementById(`${modalType}_searchResults`);
            
            if (!searchInput) return;

            let debounceTimer;
            
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                const query = this.value.trim();
                
                if (query.length < 2) {
                    resultsDiv.classList.add('hidden');
                    return;
                }

                debounceTimer = setTimeout(() => {
                    fetch(`{{ route('penduduk_keluar.searchPenduduk') }}?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length > 0) {
                                resultsDiv.innerHTML = data.map(p => `
                                    <div onclick="selectPenduduk('${modalType}', ${p.id_penduduk}, '${p.nama}', '${p.nik}')" 
                                         class="p-3 hover:bg-indigo-50 cursor-pointer border-b last:border-b-0 transition-colors">
                                        <div class="font-medium text-gray-900">${p.nama}</div>
                                        <div class="text-sm text-gray-500">NIK: ${p.nik}</div>
                                    </div>
                                `).join('');
                                resultsDiv.classList.remove('hidden');
                            } else {
                                resultsDiv.innerHTML = '<div class="p-3 text-gray-500 text-center">Penduduk tidak ditemukan</div>';
                                resultsDiv.classList.remove('hidden');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            resultsDiv.innerHTML = '<div class="p-3 text-red-500 text-center">Terjadi kesalahan</div>';
                            resultsDiv.classList.remove('hidden');
                        });
                }, 300);
            });

            // Sembunyikan hasil saat klik di luar
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                    resultsDiv.classList.add('hidden');
                }
            });
        }

        // Fungsi memilih penduduk
        function selectPenduduk(modalType, id, nama, nik) {
            document.getElementById(`${modalType}_id_penduduk`).value = id;
            document.getElementById(`${modalType}_selectedNama`).textContent = nama;
            document.getElementById(`${modalType}_selectedNik`).textContent = `NIK: ${nik}`;
            document.getElementById(`${modalType}_selectedPenduduk`).classList.remove('hidden');
            document.getElementById(`${modalType}_searchPenduduk`).value = '';
            document.getElementById(`${modalType}_searchResults`).classList.add('hidden');
        }

        // Fungsi membersihkan penduduk terpilih
        function clearSelectedPenduduk(modalType) {
            document.getElementById(`${modalType}_id_penduduk`).value = '';
            document.getElementById(`${modalType}_selectedPenduduk`).classList.add('hidden');
            document.getElementById(`${modalType}_searchPenduduk`).value = '';
            document.getElementById(`${modalType}_searchPenduduk`).focus();
        }

        function showModal(type, id = null, nama = null) {
            // Hide all modals
            Object.values(modals).forEach(m => m.classList.add('hidden'));

            if (type === 'add') {
                modals.add.classList.remove('hidden');
                // Setup pencarian untuk modal add
                setTimeout(() => setupPencarianPenduduk('add'), 100);
            } 
            else if (type === 'edit' && id) {
                const item = pindahData.find(k => k.id_pindah === id);
                if (item) {
                    // Isi form edit
                    document.getElementById('edit_id_penduduk').value = item.id_penduduk || '';
                    document.getElementById('edit_alamat_baru').value = item.alamat_baru || '';
                    document.getElementById('edit_tanggal_pindah').value = item.tanggal_pindah || '';
                    document.getElementById('edit_alasan_pindah').value = item.alasan_pindah || '';
                    document.getElementById('edit_keterangan').value = item.keterangan || '';
                    
                    // Tampilkan data penduduk terpilih
                    if (item.penduduk) {
                        document.getElementById('edit_selectedNama').textContent = item.penduduk.nama || '';
                        document.getElementById('edit_selectedNik').textContent = `NIK: ${item.penduduk.nik || ''}`;
                        document.getElementById('edit_selectedPenduduk').classList.remove('hidden');
                    }
                    
                    document.getElementById('editForm').action = '/pindah/' + id;
                    
                    // Setup pencarian untuk modal edit
                    setTimeout(() => setupPencarianPenduduk('edit'), 100);
                }
                modals.edit.classList.remove('hidden');
            }
            else if (type === 'show' && id) {
                const item = pindahData.find(k => k.id_pindah === id);
                if (item && item.penduduk) {
                    // Data Penduduk
                    document.getElementById('detail_inisial').textContent = item.penduduk.nama ? item.penduduk.nama.charAt(0).toUpperCase() : '?';
                    document.getElementById('detail_nama').textContent = item.penduduk.nama || '-';
                    document.getElementById('detail_nik').textContent = item.penduduk.nik || '-';
                    
                    // Data Pindah
                    document.getElementById('detail_alamat_baru').textContent = item.alamat_baru || '-';
                    document.getElementById('detail_tanggal').textContent = item.tanggal_pindah ? new Date(item.tanggal_pindah).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
                    document.getElementById('detail_alasan').textContent = item.alasan_pindah || '-';
                    document.getElementById('detail_keterangan').textContent = item.keterangan || '-';
                    
                    // Metadata
                    document.getElementById('detail_created').textContent = item.created_at ? new Date(item.created_at).toLocaleString('id-ID') : '-';
                    document.getElementById('detail_updated').textContent = item.updated_at ? new Date(item.updated_at).toLocaleString('id-ID') : '-';
                }
                modals.show.classList.remove('hidden');
            }
            else if (type === 'delete' && id) {
                document.getElementById('deleteNama').textContent = nama || '';
                document.getElementById('deleteForm').action = '/pindah/' + id;
                modals.delete.classList.remove('hidden');
            }

            overlay.classList.remove('hidden');
            container.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function hideModal() {
            overlay.classList.add('hidden');
            container.classList.add('hidden');
            
            // Reset semua form dan pencarian
            Object.values(modals).forEach(m => {
                if (m) m.classList.add('hidden');
            });
            
            // Reset form add
            const addForm = document.getElementById('addForm');
            if (addForm) addForm.reset();
            clearSelectedPenduduk('add');
            
            // Reset form edit
            const editForm = document.getElementById('editForm');
            if (editForm) editForm.reset();
            clearSelectedPenduduk('edit');
            
            document.body.style.overflow = '';
        }

        function editFromDetail() {
            const id = document.getElementById('editForm').action.split('/').pop();
            hideModal();
            setTimeout(() => showModal('edit', parseInt(id)), 200);
        }

        // Close modal when clicking overlay
        overlay.addEventListener('click', hideModal);

        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !overlay.classList.contains('hidden')) {
                hideModal();
            }
        });

        // Prevent closing when clicking inside modal
        Object.values(modals).forEach(modal => {
            modal.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });

        // Tampilkan error validasi di modal jika ada
        @if($errors->any())
            @if(session('action') === 'add')
                showModal('add');
            @elseif(session('action') === 'edit' && session('id'))
                showModal('edit', {{ session('id') }});
            @endif
        @endif
    </script>
</x-layout>