{{-- resources/views/kehilangan/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Kehilangan - SIGAWI Kota Cimahi</x-slot:title>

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
                        <span class="text-sm font-medium text-gray-700">Data Kehilangan</span>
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
                        <h1 class="text-2xl font-bold text-gray-900">Data Kehilangan</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data kehilangan dokumen/barang penduduk</p>
                    </div>
                </div>
                
                <button onclick="showModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-orange-600/20">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data Kehilangan
                </button>
            </div>

            <!-- Statistik Cards -->
            @php
                $bulanIni = $kehilangan->filter(function($item) {
                    return $item->created_at->isCurrentMonth();
                })->count();
                $tahunIni = $kehilangan->filter(function($item) {
                    return $item->created_at->isCurrentYear();
                })->count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Kehilangan -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Kehilangan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($kehilangan->total()) }}</p>
                        </div>
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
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
                            <p class="text-2xl font-bold text-gray-900">{{ $kehilangan->currentPage() }} / {{ $kehilangan->lastPage() }}</p>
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
                <form action="{{ route('kehilangan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan nama penduduk, NIK, atau dokumen..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2.5 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors shadow-sm">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('kehilangan.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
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
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tanggal Kehilangan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Dokumen/Barang</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Keterangan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($kehilangan as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $kehilangan->firstItem() + $index }}</td>
                                
                                <!-- NIK -->
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->penduduk->nik ?? '-' }}</div>
                                </td>

                                <!-- Nama Penduduk -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="h-7 w-7 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                            <span class="text-xs font-medium text-white">{{ $item->penduduk ? substr($item->penduduk->nama, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]" title="{{ $item->penduduk->nama ?? '-' }}">
                                                {{ $item->penduduk->nama ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Tanggal Kehilangan -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $item->tanggal_kehilangan ? \Carbon\Carbon::parse($item->tanggal_kehilangan)->format('d/m/Y') : '-' }}
                                </td>

                                <!-- Dokumen Kehilangan -->
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full">
                                        {{ $item->dokumen_hilang ?? '-' }}
                                    </span>
                                </td>

                                <!-- Keterangan -->
                                <td class="px-4 py-3 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $item->keterangan ?? '-' }}">
                                    {{ $item->keterangan ?? '-' }}
                                </td>

                                <!-- Aksi -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <button onclick="showModal('show', {{ $item->id_kehilangan }})" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        <button onclick="showModal('edit', {{ $item->id_kehilangan }})" 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('delete', {{ $item->id_kehilangan }}, '{{ $item->penduduk->nama ?? 'Penduduk' }}')" 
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
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">Belum ada data kehilangan</p>
                                    <button onclick="showModal('add')" class="text-sm text-orange-600 hover:text-orange-700 font-medium">
                                        + Tambah data kehilangan baru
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
                {{ $kehilangan->links() }}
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
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Data Kehilangan</h3>
                                <p class="text-sm text-orange-100 mt-1">Lengkapi data kehilangan dengan benar</p>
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
                    <form action="{{ route('kehilangan.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Penduduk -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200">
                                    <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Penduduk</span>
                                </h4>
                            </div>

                            <!-- ID Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Penduduk <span class="text-red-500">*</span>
                                </label>
                                <select name="id_penduduk" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white">
                                    <option value="">Pilih Penduduk</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nik }} - {{ $p->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Kehilangan -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Kehilangan</span>
                                </h4>
                            </div>

                            <!-- Tanggal Kehilangan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Kehilangan <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_kehilangan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            </div>

                            <!-- Dokumen/Barang yang Hilang -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Dokumen/Barang <span class="text-red-500">*</span>
                                </label>
                                <select name="dokumen_hilang" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-white">
                                    <option value="">Pilih Jenis</option>
                                    <option value="KTP">KTP</option>
                                    <option value="KK">Kartu Keluarga (KK)</option>
                                    <option value="Akta Kelahiran">Akta Kelahiran</option>
                                    <option value="Akta Kematian">Akta Kematian</option>
                                    <option value="Akta Perkawinan">Akta Perkawinan</option>
                                    <option value="Akta Perceraian">Akta Perceraian</option>
                                    <option value="IJazah">Ijazah</option>
                                    <option value="SKCK">SKCK</option>
                                    <option value="SIM">SIM</option>
                                    <option value="STNK">STNK</option>
                                    <option value="BPKB">BPKB</option>
                                    <option value="Paspor">Paspor</option>
                                    <option value="Sertifikat Tanah">Sertifikat Tanah</option>
                                    <option value="Barang Berharga">Barang Berharga</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="keterangan" required maxlength="255" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                    placeholder="Jelaskan detail kejadian kehilangan..."></textarea>
                            </div>
                        </div>

                        <!-- Informasi wajib diisi -->
                        <div class="mt-6 p-3 bg-orange-50 rounded-lg flex items-start">
                            <svg class="w-5 h-5 text-orange-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-orange-700">Field dengan tanda <span class="text-red-500">*</span> wajib diisi</p>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-orange-600 to-orange-700 text-white rounded-xl hover:from-orange-700 hover:to-orange-800 transition-all shadow-lg font-medium">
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
                                <h3 class="text-xl font-bold text-white">Edit Data Kehilangan</h3>
                                <p class="text-sm text-yellow-100 mt-1">Ubah data kehilangan yang sudah ada</p>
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
                                    <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Penduduk</span>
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

                            <!-- Data Kehilangan -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Kehilangan</span>
                                </h4>
                            </div>

                            <!-- Tanggal Kehilangan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Kehilangan <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_kehilangan" id="edit_tanggal_kehilangan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            </div>

                            <!-- Dokumen/Barang yang Hilang -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Dokumen/Barang <span class="text-red-500">*</span>
                                </label>
                                <select name="dokumen_hilang" id="edit_dokumen_hilang" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih Jenis</option>
                                    <option value="KTP">KTP</option>
                                    <option value="KK">Kartu Keluarga (KK)</option>
                                    <option value="Akta Kelahiran">Akta Kelahiran</option>
                                    <option value="Akta Kematian">Akta Kematian</option>
                                    <option value="Akta Perkawinan">Akta Perkawinan</option>
                                    <option value="Akta Perceraian">Akta Perceraian</option>
                                    <option value="IJazah">Ijazah</option>
                                    <option value="SKCK">SKCK</option>
                                    <option value="SIM">SIM</option>
                                    <option value="STNK">STNK</option>
                                    <option value="BPKB">BPKB</option>
                                    <option value="Paspor">Paspor</option>
                                    <option value="Sertifikat Tanah">Sertifikat Tanah</option>
                                    <option value="Barang Berharga">Barang Berharga</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="keterangan" id="edit_keterangan" required maxlength="255" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Jelaskan detail kejadian kehilangan..."></textarea>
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
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Detail Kehilangan</h3>
                                <p class="text-sm text-orange-100 mt-1">Informasi lengkap data kehilangan</p>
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
                    <div class="space-y-4">
                        <!-- Header Penduduk -->
                        <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100/50 rounded-xl">
                            <div class="h-16 w-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center shadow-md">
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
                            <!-- Tanggal Kehilangan -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Tanggal Kehilangan</p>
                                <p id="detail_tanggal" class="text-sm font-medium text-gray-900"></p>
                            </div>

                            <!-- Dokumen/Barang -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-gray-500 mb-1">Dokumen/Barang</p>
                                <p id="detail_dokumen" class="text-sm font-medium text-gray-900"></p>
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
                                class="px-6 py-3 bg-orange-600 text-white rounded-xl hover:bg-orange-700 transition-all shadow-lg font-medium">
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
                    <h3 class="text-xl font-bold mb-2">Hapus Data Kehilangan</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus data kehilangan <br>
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
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data kehilangan untuk keperluan modal
            window.kehilanganData = @json($kehilangan->items());
            
            // Modal elements
            window.overlay = document.getElementById('modalOverlay');
            window.container = document.getElementById('modalContainer');
            window.modals = {
                add: document.getElementById('addModal'),
                edit: document.getElementById('editModal'),
                show: document.getElementById('showModal'),
                delete: document.getElementById('deleteModal')
            };

            // Pastikan semua modal tersembunyi saat halaman dimuat
            hideModal();

            // Close modal when clicking overlay
            if (window.overlay) {
                window.overlay.addEventListener('click', window.hideModal);
            }

            // Close with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && window.overlay && !window.overlay.classList.contains('hidden')) {
                    window.hideModal();
                }
            });

            // Prevent closing when clicking inside modal
            Object.values(window.modals).forEach(modal => {
                if (modal) {
                    modal.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            });

            // Tampilkan error validasi di modal jika ada
            @if($errors->any())
                @if(session('action') === 'add')
                    showModal('add');
                @elseif(session('action') === 'edit' && session('id'))
                    showModal('edit', {{ session('id') }});
                @endif
            @endif
        });

        // Fungsi untuk menampilkan modal
        window.showModal = function(type, id = null, nama = null) {
            // Hide all modals first
            Object.values(window.modals).forEach(m => {
                if (m) m.classList.add('hidden');
            });

            if (type === 'add') {
                if (window.modals.add) {
                    // Reset form add
                    const addForm = document.querySelector('#addModal form');
                    if (addForm) addForm.reset();
                    window.modals.add.classList.remove('hidden');
                }
            } 
            else if (type === 'edit' && id) {
                const item = window.kehilanganData.find(k => k.id_kehilangan === id);
                if (item && window.modals.edit) {
                    // Isi form dengan data yang ada
                    document.getElementById('edit_id_penduduk').value = item.id_penduduk || '';
                    document.getElementById('edit_tanggal_kehilangan').value = item.tanggal_kehilangan || '';
                    document.getElementById('edit_dokumen_hilang').value = item.dokumen_hilang || '';
                    document.getElementById('edit_keterangan').value = item.keterangan || '';
                    
                    // Set action URL untuk form edit
                    document.getElementById('editForm').action = '/kehilangan/' + id;
                    
                    window.modals.edit.classList.remove('hidden');
                } else {
                    console.error('Data tidak ditemukan atau modal edit tidak ada');
                }
            }
            else if (type === 'show' && id) {
                const item = window.kehilanganData.find(k => k.id_kehilangan === id);
                if (item && item.penduduk && window.modals.show) {
                    // Data Penduduk
                    document.getElementById('detail_inisial').textContent = item.penduduk.nama ? item.penduduk.nama.charAt(0).toUpperCase() : '?';
                    document.getElementById('detail_nama').textContent = item.penduduk.nama || '-';
                    document.getElementById('detail_nik').textContent = item.penduduk.nik || '-';
                    
                    // Data Kehilangan
                    document.getElementById('detail_tanggal').textContent = item.tanggal_kehilangan ? new Date(item.tanggal_kehilangan).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
                    document.getElementById('detail_dokumen').textContent = item.dokumen_hilang || '-';
                    document.getElementById('detail_keterangan').textContent = item.keterangan || '-';
                    
                    // Metadata
                    document.getElementById('detail_created').textContent = item.created_at ? new Date(item.created_at).toLocaleString('id-ID') : '-';
                    document.getElementById('detail_updated').textContent = item.updated_at ? new Date(item.updated_at).toLocaleString('id-ID') : '-';
                    
                    window.modals.show.classList.remove('hidden');
                } else {
                    console.error('Data tidak ditemukan atau modal show tidak ada');
                }
            }
            else if (type === 'delete' && id) {
                if (window.modals.delete) {
                    document.getElementById('deleteNama').textContent = nama || '';
                    document.getElementById('deleteForm').action = '/kehilangan/' + id;
                    window.modals.delete.classList.remove('hidden');
                }
            }

            // Tampilkan overlay dan container
            if (window.overlay) window.overlay.classList.remove('hidden');
            if (window.container) window.container.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        // Fungsi untuk menyembunyikan modal
        window.hideModal = function() {
            if (window.overlay) window.overlay.classList.add('hidden');
            if (window.container) window.container.classList.add('hidden');
            
            // Hide all modals
            Object.values(window.modals).forEach(m => {
                if (m) m.classList.add('hidden');
            });
            
            document.body.style.overflow = '';
        };

        // Fungsi untuk edit dari detail modal
        window.editFromDetail = function() {
            // Ambil ID dari form edit
            const actionUrl = document.getElementById('editForm').action;
            const id = actionUrl.split('/').pop();
            
            if (id && !isNaN(parseInt(id))) {
                window.hideModal();
                setTimeout(() => window.showModal('edit', parseInt(id)), 200);
            }
        };

        // Fungsi untuk membersihkan form (jika diperlukan)
        window.resetAddForm = function() {
            const addForm = document.querySelector('#addModal form');
            if (addForm) addForm.reset();
        };
    </script>
</x-layout>