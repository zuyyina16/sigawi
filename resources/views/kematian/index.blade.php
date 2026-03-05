{{-- resources/views/kematian/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Kematian - SIGAWI Kota Cimahi</x-slot:title>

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
                        <span class="text-sm font-medium text-gray-700">Data Kematian</span>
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
                        <h1 class="text-2xl font-bold text-gray-900">Data Kematian</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data kematian penduduk di Kota Cimahi</p>
                    </div>
                </div>
                
                <button onclick="showModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-blue-600/20">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data Kematian
                </button>
            </div>

            <!-- Statistik Cards -->
            @php
                $bulanIni = $kematian->filter(function($item) {
                    return $item->created_at->isCurrentMonth();
                })->count();
                $tahunIni = $kematian->filter(function($item) {
                    return $item->created_at->isCurrentYear();
                })->count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Kematian -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Kematian</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($kematian->total()) }}</p>
                        </div>
                        <div class="p-3 bg-gray-100 rounded-lg">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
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

                <!-- Rata-rata Usia -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Halaman</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $kematian->currentPage() }} / {{ $kematian->lastPage() }}</p>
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
                <form action="{{ route('kematian.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan NIK, nama penduduk, atau sebab kematian..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('kematian.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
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
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tanggal Kematian</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Sebab</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tempat Meninggal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Keterangan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($kematian as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $kematian->firstItem() + $index }}</td>
                                
                                <!-- NIK -->
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->penduduk->nik ?? '-' }}</div>
                                </td>

                                <!-- Nama Penduduk -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="h-7 w-7 bg-gradient-to-br from-gray-500 to-gray-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                            <span class="text-xs font-medium text-black">{{ $item->penduduk ? substr($item->penduduk->nama, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]" title="{{ $item->penduduk->nama ?? '-' }}">
                                                {{ $item->penduduk->nama ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Tanggal Kematian -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $item->tanggal_meninggal ? \Carbon\Carbon::parse($item->tanggal_meninggal)->format('d/m/Y') : '-' }}
                                </td>

                                <!-- Sebab -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $item->sebab ?? '-' }}
                                </td>

                                <!-- Tempat Meninggal -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $item->tempat_meninggal ?? '-' }}
                                </td>

                                <!-- Keterangan -->
                                <td class="px-4 py-3 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $item->keterangan ?? '-' }}">
                                    {{ $item->keterangan ?? '-' }}
                                </td>

                                <!-- Aksi -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <button onclick="showModal('show', {{ $item->id_kematian }})" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('edit', {{ $item->id_kematian }})" 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('delete', {{ $item->id_kematian }}, '{{ $item->penduduk->nama ?? 'Penduduk' }}')" 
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">Belum ada data kematian</p>
                                    <button onclick="showModal('add')" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                        + Tambah data kematian baru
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
                {{ $kematian->links() }}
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
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Data Kematian</h3>
                                <p class="text-sm text-blue-100 mt-1">Lengkapi data kematian dengan benar</p>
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
                    <form action="{{ route('kematian.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Penduduk -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Penduduk</span>
                                </h4>
                            </div>

                            <!-- ID Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Penduduk <span class="text-red-500">*</span>
                                </label>
                                <select name="id_penduduk" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih Penduduk</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nik }} - {{ $p->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Kematian -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Kematian</span>
                                </h4>
                            </div>

                            <!-- Tanggal Meninggal -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Kematian <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_meninggal" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <!-- Sebab -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Sebab Kematian <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="sebab" required maxlength="50"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan sebab kematian">
                            </div>

                            <!-- Tempat Meninggal -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tempat Meninggal <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="tempat_meninggal" required maxlength="50"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan tempat meninggal">
                            </div>

                            <!-- Keterangan -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="keterangan" required maxlength="255" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan keterangan"></textarea>
                            </div>
                        </div>

                        <!-- Informasi wajib diisi -->
                        <div class="mt-6 p-3 bg-blue-50 rounded-lg flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-blue-700">Field dengan tanda <span class="text-red-500">*</span> wajib diisi</p>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg font-medium">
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
                                <h3 class="text-xl font-bold text-white">Edit Data Kematian</h3>
                                <p class="text-sm text-yellow-100 mt-1">Ubah data kematian yang sudah ada</p>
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
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Penduduk</span>
                                </h4>
                            </div>

                            <!-- ID Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Penduduk <span class="text-red-500">*</span>
                                </label>
                                <select name="id_penduduk" id="edit_id_penduduk" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih Penduduk</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nik }} - {{ $p->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Kematian -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Kematian</span>
                                </h4>
                            </div>

                            <!-- Tanggal Meninggal -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Kematian <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_meninggal" id="edit_tanggal_meninggal" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            </div>

                            <!-- Sebab -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Sebab Kematian <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="sebab" id="edit_sebab" required maxlength="50"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Masukkan sebab kematian">
                            </div>

                            <!-- Tempat Meninggal -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tempat Meninggal <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="tempat_meninggal" id="edit_tempat_meninggal" required maxlength="50"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Masukkan tempat meninggal">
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
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Detail Kematian</h3>
                                <p class="text-sm text-blue-100 mt-1">Informasi lengkap data kematian</p>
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
                    <!-- Info Kematian -->
                    <div class="space-y-4">
                        <!-- Header Penduduk -->
                        <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100/50 rounded-xl">
                            <div class="h-16 w-16 bg-gradient-to-br from-gray-500 to-gray-600 rounded-full flex items-center justify-center shadow-md">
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
                            <!-- Tanggal Meninggal -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Tanggal Kematian</p>
                                <p id="detail_tanggal" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Sebab -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Sebab Kematian</p>
                                <p id="detail_sebab" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Tempat Meninggal -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Tempat Meninggal</p>
                                <p id="detail_tempat" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Usia saat meninggal -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Usia Saat Meninggal</p>
                                <p id="detail_usia" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Keterangan -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2">
                                <p class="text-xs text-gray-500 mb-1">Keterangan</p>
                                <p id="detail_keterangan" class="text-sm font-medium text-gray-900"></p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                        <button type="button" onclick="hideModal()" 
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                            Tutup
                        </button>
                        <button onclick="editFromDetail()" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all shadow-lg font-medium">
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
                    <h3 class="text-xl font-bold mb-2">Hapus Data Kematian</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus data kematian <br>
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
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>

    <script>
        // Data kematian untuk keperluan modal
        const kematianData = @json($kematian->items());
        
        // Modal elements
        const overlay = document.getElementById('modalOverlay');
        const container = document.getElementById('modalContainer');
        const modals = {
            add: document.getElementById('addModal'),
            edit: document.getElementById('editModal'),
            show: document.getElementById('showModal'),
            delete: document.getElementById('deleteModal')
        };

        function showModal(type, id = null, nama = null) {
            // Hide all modals
            Object.values(modals).forEach(m => m.classList.add('hidden'));

            if (type === 'add') {
                modals.add.classList.remove('hidden');
            } 
            else if (type === 'edit' && id) {
                const item = kematianData.find(k => k.id_kematian === id);
                if (item) {
                    document.getElementById('edit_id_penduduk').value = item.id_penduduk || '';
                    document.getElementById('edit_tanggal_meninggal').value = item.tanggal_meninggal || '';
                    document.getElementById('edit_sebab').value = item.sebab || '';
                    document.getElementById('edit_tempat_meninggal').value = item.tempat_meninggal || '';
                    document.getElementById('edit_keterangan').value = item.keterangan || '';
                    
                    document.getElementById('editForm').action = '/kejadian/kematian/' + id;
                }
                modals.edit.classList.remove('hidden');
            }
            else if (type === 'show' && id) {
                const item = kematianData.find(k => k.id_kematian === id);
                if (item && item.penduduk) {
                    // Data Penduduk
                    document.getElementById('detail_inisial').textContent = item.penduduk.nama ? item.penduduk.nama.charAt(0).toUpperCase() : '?';
                    document.getElementById('detail_nama').textContent = item.penduduk.nama || '-';
                    document.getElementById('detail_nik').textContent = item.penduduk.nik || '-';
                    
                    // Data Kematian
                    document.getElementById('detail_tanggal').textContent = item.tanggal_meninggal ? new Date(item.tanggal_meninggal).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
                    document.getElementById('detail_sebab').textContent = item.sebab || '-';
                    document.getElementById('detail_tempat').textContent = item.tempat_meninggal || '-';
                    document.getElementById('detail_keterangan').textContent = item.keterangan || '-';
                    
                    // Hitung usia saat meninggal (jika ada data tanggal lahir)
                    if (item.penduduk.tanggal_lahir && item.tanggal_meninggal) {
                        const tglLahir = new Date(item.penduduk.tanggal_lahir);
                        const tglMeninggal = new Date(item.tanggal_meninggal);
                        
                        // Hitung usia dalam tahun
                        let usiaTahun = tglMeninggal.getFullYear() - tglLahir.getFullYear();
                        const bulan = tglMeninggal.getMonth() - tglLahir.getMonth();
                        
                        if (bulan < 0 || (bulan === 0 && tglMeninggal.getDate() < tglLahir.getDate())) {
                            usiaTahun--;
                        }
                        
                        if (usiaTahun > 0) {
                            document.getElementById('detail_usia').textContent = usiaTahun + ' tahun';
                        } else {
                            // Hitung dalam bulan
                            let usiaBulan = (tglMeninggal.getFullYear() - tglLahir.getFullYear()) * 12;
                            usiaBulan -= tglLahir.getMonth();
                            usiaBulan += tglMeninggal.getMonth();
                            
                            if (tglMeninggal.getDate() < tglLahir.getDate()) {
                                usiaBulan--;
                            }
                            
                            if (usiaBulan > 0) {
                                document.getElementById('detail_usia').textContent = usiaBulan + ' bulan';
                            } else {
                                // Hitung dalam hari
                                const selisihHari = Math.floor((tglMeninggal - tglLahir) / (1000 * 60 * 60 * 24));
                                document.getElementById('detail_usia').textContent = selisihHari + ' hari';
                            }
                        }
                    } else {
                        document.getElementById('detail_usia').textContent = '-';
                    }
                }
                modals.show.classList.remove('hidden');
            }
            else if (type === 'delete' && id) {
                document.getElementById('deleteNama').textContent = nama || '';
                document.getElementById('deleteForm').action = '/kejadian/kematian/' + id;
                modals.delete.classList.remove('hidden');
            }

            overlay.classList.remove('hidden');
            container.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function hideModal() {
            overlay.classList.add('hidden');
            container.classList.add('hidden');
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