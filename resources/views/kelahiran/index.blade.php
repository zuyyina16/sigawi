{{-- resources/views/kelahiran/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Kelahiran - SIGAWI Kota Cimahi</x-slot:title>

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
                        <span class="text-sm font-medium text-gray-700">Data Kelahiran</span>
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
                        <h1 class="text-2xl font-bold text-gray-900">Data Kelahiran</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data kelahiran di Kota Cimahi</p>
                    </div>
                </div>
                
                <button onclick="showModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-black-600/20">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data Kelahiran
                </button>
            </div>

            <!-- Statistik Cards -->
            @php
                $bulanIni = $kelahiran->filter(function($item) {
                    return $item->created_at->isCurrentMonth();
                })->count();
                $tahunIni = $kelahiran->filter(function($item) {
                    return $item->created_at->isCurrentYear();
                })->count();
                $rataBerat = $kelahiran->avg('berat_badan');
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Kelahiran -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Kelahiran</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($kelahiran->total()) }}</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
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

                <!-- Rata-rata Berat Badan -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Rata-rata Berat Badan</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $rataBerat ? number_format($rataBerat, 2) : '0' }} kg
                            </p>
                        </div>
                        <div class="p-3 bg-pink-100 rounded-lg">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Card -->
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <form action="{{ route('kelahiran.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan nama bayi, ayah, atau ibu..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('kelahiran.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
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
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Nama Bayi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Nama Ayah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Nama Ibu</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">No KK</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tgl Lahir</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tempat Lahir</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Penolong</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Berat</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Panjang</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($kelahiran as $index => $k)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $kelahiran->firstItem() + $index }}</td>
                                
                                <!-- Nama Bayi -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="h-7 w-7 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                            <span class="text-xs font-medium text-black">{{ $k->bayi ? substr($k->bayi->nama, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]" title="{{ $k->bayi->nama ?? '-' }}">
                                                {{ $k->bayi->nama ?? '-' }}
                                            </div>
                                            <div class="text-xs text-gray-500">NIK: {{ $k->bayi->nik ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Nama Ayah -->
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $k->ayah->nama ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $k->ayah->nik ?? '-' }}</div>
                                </td>

                                <!-- Nama Ibu -->
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $k->ibu->nama ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $k->ibu->nik ?? '-' }}</div>
                                </td>

                                <!-- No KK -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $k->kartukeluarga->no_kk ?? '-' }}
                                </td>

                                <!-- Tanggal Lahir -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $k->tanggal_lahir ? \Carbon\Carbon::parse($k->tanggal_lahir)->format('d/m/Y') : '-' }}
                                </td>

                                <!-- Tempat Lahir -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $k->tempat_lahir ?? '-' }}
                                </td>

                                <!-- Penolong Lahir -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        @if($k->penolong_kelahiran == 'Dokter') bg-blue-100 text-blue-800
                                        @elseif($k->penolong_kelahiran == 'Bidan') bg-green-100 text-green-800
                                        @elseif($k->penolong_kelahiran == 'Dukun') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $k->penolong_kelahiran ?? '-' }}
                                    </span>
                                </td>

                                <!-- Berat Badan -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $k->berat_badan ?? '-' }} kg
                                </td>

                                <!-- Panjang Badan -->
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $k->panjang_badan ?? '-' }} cm
                                </td>

                                <!-- Aksi -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <button onclick="showModal('show', {{ $k->id_kelahiran }})" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('edit', {{ $k->id_kelahiran }})" 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('delete', {{ $k->id_kelahiran }}, '{{ $k->bayi->nama ?? 'Bayi' }}')" 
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
                                <td colspan="11" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">Belum ada data kelahiran</p>
                                    <button onclick="showModal('add')" class="text-sm text-green-600 hover:text-green-700 font-medium">
                                        + Tambah data kelahiran baru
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
                {{ $kelahiran->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Overlay -->
    <div id="modalOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 transition-opacity"></div>

    <!-- Modal Container -->
    <div id="modalContainer" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">

            <!-- Add Modal -->
            <div id="addModal" class="hidden relative bg-white rounded-2xl w-full max-w-3xl transform transition-all shadow-2xl">
                <!-- Header -->
                <div class="bg-white/600 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div>
                                <h3 class="text-xl font-bold text-black">Tambah Data Kelahiran</h3>
                                <p class="text-sm text-black-600 mt-1">Lengkapi data kelahiran dengan benar</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-black/80 hover:text-black transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Form -->
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <form action="{{ route('kelahiran.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Bayi -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200">
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Bayi</span>
                                </h4>
                            </div>

                            <!-- ID Bayi -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Bayi <span class="text-red-500">*</span>
                                </label>
                                <select name="id_bayi" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Bayi</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nama }} (NIK: {{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Ayah -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Ayah</span>
                                </h4>
                            </div>

                            <!-- ID Ayah -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Ayah <span class="text-red-500">*</span>
                                </label>
                                <select name="id_ayah" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Ayah</option>
                                    @foreach($penduduk->where('jenis_kelamin', 'L') as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nama }} (NIK: {{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Ibu -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-pink-100 text-pink-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Ibu</span>
                                </h4>
                            </div>

                            <!-- ID Ibu -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Ibu <span class="text-red-500">*</span>
                                </label>
                                <select name="id_ibu" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Ibu</option>
                                    @foreach($penduduk->where('jenis_kelamin', 'P') as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nama }} (NIK: {{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Kelahiran -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Kelahiran</span>
                                </h4>
                            </div>

                            <!-- ID KK -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    No Kartu Keluarga <span class="text-red-500">*</span>
                                </label>
                                <select name="id_kk" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih No KK</option>
                                    @foreach($kk as $k)
                                        <option value="{{ $k->id_kk }}">
                                            {{ $k->no_kk }} 
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Lahir <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_lahir" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tempat Lahir <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="tempat_lahir" required maxlength="100"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="Contoh: Rumah Sakit/Cimahi">
                            </div>

                            <!-- Penolong Lahir -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Penolong Lahir <span class="text-red-500">*</span>
                                </label>
                                <select name="penolong_kelahiran" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Penolong</option>
                                    <option value="Dokter">Dokter</option>
                                    <option value="Bidan">Bidan</option>
                                    <option value="Dukun">Dukun</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Berat Badan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Berat Badan (kg) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="berat_badan" required step="0.01" min="0" max="30"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="Contoh: 3.2">
                            </div>

                            <!-- Panjang Badan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Panjang Badan (cm) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="panjang_badan" required step="0.1" min="0" max="100"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    placeholder="Contoh: 48.5">
                            </div>
                        </div>

                        <!-- Informasi wajib diisi -->
                        <div class="mt-6 p-3 bg-green-50 rounded-lg flex items-start">
                            <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-green-700">Field dengan tanda <span class="text-red-500">*</span> wajib diisi</p>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-black rounded-xl hover:from-green-700 hover:to-green-800 transition-all shadow-lg font-medium">
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="hidden bg-white rounded-2xl w-full max-w-3xl shadow-2xl">
                <div class="bg-white rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-black">Edit Data Kelahiran</h3>
                                <p class="text-sm text-back mt-1">Ubah data kelahiran yang sudah ada</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-black/80 hover:text-black transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Bayi -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200">
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Bayi</span>
                                </h4>
                            </div>

                            <!-- ID Bayi -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bayi *</label>
                                <select name="id_bayi" id="edit_id_bayi" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih Bayi</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nama }} (NIK: {{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Ayah -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Ayah</span>
                                </h4>
                            </div>

                            <!-- ID Ayah -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ayah *</label>
                                <select name="id_ayah" id="edit_id_ayah" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih Ayah</option>
                                    @foreach($penduduk->where('jenis_kelamin', 'L') as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nama }} (NIK: {{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Ibu -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-pink-100 text-pink-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Ibu</span>
                                </h4>
                            </div>

                            <!-- ID Ibu -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ibu *</label>
                                <select name="id_ibu" id="edit_id_ibu" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih Ibu</option>
                                    @foreach($penduduk->where('jenis_kelamin', 'P') as $p)
                                        <option value="{{ $p->id_penduduk }}">
                                            {{ $p->nama }} (NIK: {{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Data Kelahiran -->
                            <div class="col-span-2">
                                <h4 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-200 mt-2">
                                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded-full mr-2">Data Kelahiran</span>
                                </h4>
                            </div>

                            <!-- ID KK -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">No Kartu Keluarga *</label>
                                <select name="id_kk" id="edit_id_kk" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih No KK</option>
                                    @foreach($kk as $k)
                                        <option value="{{ $k->id_kk }}">
                                            {{ $k->no_kk }} 
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir *</label>
                                <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir *</label>
                                <input type="text" name="tempat_lahir" id="edit_tempat_lahir" required maxlength="100"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Contoh: Rumah Sakit/Cimahi">
                            </div>

                            <!-- Penolong Lahir -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Penolong Lahir *</label>
                                <select name="penolong_kelahiran" id="edit_penolong_kelahiran" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-white">
                                    <option value="">Pilih Penolong</option>
                                    <option value="Dokter">Dokter</option>
                                    <option value="Bidan">Bidan</option>
                                    <option value="Dukun">Dukun</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <!-- Berat Badan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Berat Badan (kg) *</label>
                                <input type="number" name="berat_badan" id="edit_berat_badan" required step="0.01" min="0" max="30"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Contoh: 3.2">
                            </div>

                            <!-- Panjang Badan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Panjang Badan (cm) *</label>
                                <input type="number" name="panjang_badan" id="edit_panjang_badan" required step="0.1" min="0" max="100"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    placeholder="Contoh: 48.5">
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()" 
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-6 py-3 bg-yellow-500 text-black rounded-xl hover:from-yellow-700 hover:to-yellow-800 transition-all shadow-lg font-medium">
                                Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Detail Modal -->
            <div id="showModal" class="hidden bg-white rounded-2xl w-full max-w-3xl shadow-2xl">
                <div class="bg-white-600 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-black">Detail Kelahiran</h3>
                                <p class="text-sm text-black mt-1">Informasi lengkap data kelahiran</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-black/80 hover:text-black transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <!-- Info Kelahiran -->
                    <div class="space-y-4">
                        <!-- Header Bayi -->
                        <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-green-100/50 rounded-xl">
                            <div class="h-16 w-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-md">
                                <span id="detail_inisial_bayi" class="text-2xl font-semibold text-black">?</span>
                            </div>
                            <div>
                                <p class="text-xs text-green-600 font-medium">DATA BAYI</p>
                                <h4 id="detail_nama_bayi" class="text-lg font-semibold text-gray-900"></h4>
                                <p id="detail_nik_bayi" class="text-sm text-gray-600"></p>
                            </div>
                        </div>

                        <!-- Grid Info -->
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Data Ayah -->
                            <div class="p-4 bg-blue-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-blue-600 font-medium mb-2">DATA AYAH</p>
                                <div class="space-y-2">
                                    <div>
                                        <p class="text-xs text-gray-500">Nama</p>
                                        <p id="detail_nama_ayah" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">NIK</p>
                                        <p id="detail_nik_ayah" class="text-sm font-mono text-gray-600"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Ibu -->
                            <div class="p-4 bg-pink-50 rounded-xl col-span-2 md:col-span-1">
                                <p class="text-xs text-pink-600 font-medium mb-2">DATA IBU</p>
                                <div class="space-y-2">
                                    <div>
                                        <p class="text-xs text-gray-500">Nama</p>
                                        <p id="detail_nama_ibu" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">NIK</p>
                                        <p id="detail_nik_ibu" class="text-sm font-mono text-gray-600"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Keluarga -->
                            <div class="p-4 bg-purple-50 rounded-xl col-span-2">
                                <p class="text-xs text-purple-600 font-medium mb-2">DATA KELUARGA</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <p class="text-xs text-gray-500">No Kartu Keluarga</p>
                                        <p id="detail_no_kk" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Kepala Keluarga</p>
                                        <p id="detail_kepala_keluarga" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Kelahiran -->
                            <div class="p-4 bg-gray-50 rounded-xl col-span-2">
                                <p class="text-xs text-gray-600 font-medium mb-2">DETAIL KELAHIRAN</p>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <div>
                                        <p class="text-xs text-gray-500">Tanggal Lahir</p>
                                        <p id="detail_tgl_lahir" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Tempat Lahir</p>
                                        <p id="detail_tempat_lahir" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Penolong</p>
                                        <p id="detail_penolong" class="text-sm font-medium"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Berat Badan</p>
                                        <p id="detail_berat" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Panjang Badan</p>
                                        <p id="detail_panjang" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Usia</p>
                                        <p id="detail_usia" class="text-sm font-medium text-gray-900"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                        <button type="button" onclick="hideModal()" 
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                            Tutup
                        </button>
                        <button onclick="editFromDetail()" 
                                class="px-6 py-3 bg-blue-600 text-black rounded-xl hover:bg-blue-700 transition-all shadow-lg font-medium">
                            Edit Data
                        </button>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div id="deleteModal" class="hidden bg-white rounded-2xl w-full max-w-md shadow-2xl">
                <div class="p-6 text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Hapus Data Kelahiran</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus data kelahiran <br>
                        <span id="deleteNamaBayi" class="font-semibold text-gray-900"></span>? <br>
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
                                    class="px-6 py-3 bg-red-600 text-black rounded-xl hover:bg-red-700 transition-all shadow-lg font-medium">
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
         class="fixed bottom-4 right-4 bg-green-500 text-black px-6 py-4 rounded-xl shadow-lg flex items-center z-50">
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
         class="fixed bottom-4 right-4 bg-red-500 text-black px-6 py-4 rounded-xl shadow-lg flex items-center z-50">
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
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
    </style>

    <script>
        // Data kelahiran untuk keperluan modal
        const kelahiranData = @json($kelahiran->items());
        
        // Modal elements
        const overlay = document.getElementById('modalOverlay');
        const container = document.getElementById('modalContainer');
        const modals = {
            add: document.getElementById('addModal'),
            edit: document.getElementById('editModal'),
            show: document.getElementById('showModal'),
            delete: document.getElementById('deleteModal')
        };

        function showModal(type, id = null, namaBayi = null) {
            // Hide all modals
            Object.values(modals).forEach(m => m.classList.add('hidden'));

            if (type === 'add') {
                modals.add.classList.remove('hidden');
            } 
            else if (type === 'edit' && id) {
                const kelahiran = kelahiranData.find(k => k.id_kelahiran === id);
                if (kelahiran) {
                    document.getElementById('edit_id_bayi').value = kelahiran.id_bayi || '';
                    document.getElementById('edit_id_ayah').value = kelahiran.id_ayah || '';
                    document.getElementById('edit_id_ibu').value = kelahiran.id_ibu || '';
                    document.getElementById('edit_id_kk').value = kelahiran.id_kk || '';
                    document.getElementById('edit_tanggal_lahir').value = kelahiran.tanggal_lahir || '';
                    document.getElementById('edit_tempat_lahir').value = kelahiran.tempat_lahir || '';
                    document.getElementById('edit_penolong_kelahiran').value = kelahiran.penolong_kelahiran || '';
                    document.getElementById('edit_berat_badan').value = kelahiran.berat_badan || '';
                    document.getElementById('edit_panjang_badan').value = kelahiran.panjang_badan || '';
                    
                    document.getElementById('editForm').action = '/kejadian/kelahiran/' + id;
                }
                modals.edit.classList.remove('hidden');
            }
            else if (type === 'show' && id) {
                const kelahiran = kelahiranData.find(k => k.id_kelahiran === id);
                if (kelahiran) {
                    // Data Bayi
                    document.getElementById('detail_inisial_bayi').textContent = kelahiran.bayi?.nama ? kelahiran.bayi.nama.charAt(0).toUpperCase() : '?';
                    document.getElementById('detail_nama_bayi').textContent = kelahiran.bayi?.nama || '-';
                    document.getElementById('detail_nik_bayi').textContent = kelahiran.bayi?.nik || '-';
                    
                    // Data Ayah
                    document.getElementById('detail_nama_ayah').textContent = kelahiran.ayah?.nama || '-';
                    document.getElementById('detail_nik_ayah').textContent = kelahiran.ayah?.nik || '-';
                    
                    // Data Ibu
                    document.getElementById('detail_nama_ibu').textContent = kelahiran.ibu?.nama || '-';
                    document.getElementById('detail_nik_ibu').textContent = kelahiran.ibu?.nik || '-';
                    
                    // Data Keluarga
                    document.getElementById('detail_no_kk').textContent = kelahiran.kartukeluarga?.no_kk || '-';
                    document.getElementById('detail_kepala_keluarga').textContent = kelahiran.kartukeluarga?.kepalaKeluarga?.nama || '-';
                    
                    // Data Kelahiran
                    document.getElementById('detail_tgl_lahir').textContent = kelahiran.tanggal_lahir ? new Date(kelahiran.tanggal_lahir).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
                    document.getElementById('detail_tempat_lahir').textContent = kelahiran.tempat_lahir || '-';
                    
                    const penolong = document.getElementById('detail_penolong');
                    penolong.textContent = kelahiran.penolong_kelahiran || '-';
                    penolong.className = 'text-sm font-medium';
                    if (kelahiran.penolong_kelahiran === 'Dokter') penolong.className += ' text-blue-600';
                    else if (kelahiran.penolong_kelahiran === 'Bidan') penolong.className += ' text-green-600';
                    else if (kelahiran.penolong_kelahiran === 'Dukun') penolong.className += ' text-yellow-600';
                    
                    document.getElementById('detail_berat').textContent = kelahiran.berat_badan ? kelahiran.berat_badan + ' kg' : '-';
                    document.getElementById('detail_panjang').textContent = kelahiran.panjang_badan ? kelahiran.panjang_badan + ' cm' : '-';
                    
                    // Hitung usia jika ada tanggal lahir
                    if (kelahiran.tanggal_lahir) {
                        const tglLahir = new Date(kelahiran.tanggal_lahir);
                        const sekarang = new Date();
                        const selisihTahun = sekarang.getFullYear() - tglLahir.getFullYear();
                        const selisihBulan = sekarang.getMonth() - tglLahir.getMonth();
                        
                        if (selisihTahun > 0) {
                            document.getElementById('detail_usia').textContent = selisihTahun + ' tahun';
                        } else if (selisihBulan > 0) {
                            document.getElementById('detail_usia').textContent = selisihBulan + ' bulan';
                        } else {
                            const selisihHari = Math.floor((sekarang - tglLahir) / (1000 * 60 * 60 * 24));
                            document.getElementById('detail_usia').textContent = selisihHari + ' hari';
                        }
                    } else {
                        document.getElementById('detail_usia').textContent = '-';
                    }
                }
                modals.show.classList.remove('hidden');
            }
            else if (type === 'delete' && id) {
                document.getElementById('deleteNamaBayi').textContent = namaBayi || '';
                document.getElementById('deleteForm').action = '/kejadian/kelahiran/' + id;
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
    </script>
</x-layout>