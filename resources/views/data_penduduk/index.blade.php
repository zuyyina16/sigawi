{{-- resources/views/data_penduduk/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Penduduk - SIGAWI Kota Cimahi</x-slot:title>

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
                        <span class="text-sm font-medium text-gray-700">Data Penduduk</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="p-3 bg-blue-100 rounded-xl">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Data Penduduk</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data penduduk Kota Cimahi</p>
                    </div>
                </div>
                
                <button onclick="showModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-blue-600/20">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data
                </button>
            </div>

            <!-- Statistik Cards -->
            @php
                $totalLakiLaki = $penduduk->where('jenis_kelamin', 'L')->count();
                $totalPerempuan = $penduduk->where('jenis_kelamin', 'P')->count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Penduduk -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Penduduk</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($penduduk->total()) }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Kepala Keluarga -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Kepala Keluarga</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalKK ?? 0) }}</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Jumlah Laki-laki -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Laki-laki</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalLakiLaki) }}</p>
                        </div>
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Jumlah Perempuan -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Perempuan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalPerempuan) }}</p>
                        </div>
                        <div class="p-3 bg-pink-100 rounded-lg">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Card -->
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <form action="{{ route('data_penduduk.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan NIK, Nama, atau No KK..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('data_penduduk.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table dengan desain flexibel -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" style="table-layout: auto;">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">NIK</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">No KK</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">JK</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Hubungan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Agama</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Pekerjaan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Pendidikan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Status Kawin</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($penduduk as $index => $p)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $penduduk->firstItem() + $index }}</td>
                                <td class="px-4 py-3 text-sm font-mono text-gray-600 whitespace-nowrap">{{ $p->nik ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="h-7 w-7 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                            <span class="text-xs font-medium text-white">{{ $p->nama ? substr($p->nama, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]" title="{{ $p->nama ?? '-' }}">{{ $p->nama ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                    @if($p->kartuKeluarga)
                                        {{ $p->kartuKeluarga->no_kk ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($p->jenis_kelamin == 'L')
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 whitespace-nowrap">
                                            L
                                        </span>
                                    @elseif($p->jenis_kelamin == 'P')
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-pink-100 text-pink-800 whitespace-nowrap">
                                            P
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 whitespace-nowrap">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $p->hubunganKeluarga->nama_hubungan ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $p->agamaMaster->nama_agama ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $p->pekerjaanMaster->nama_pekerjaan ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $p->pendidikanMaster->nama_pendidikan ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $p->statusPerkawinan->nama_status ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($p->status_hidup == 'hidup')
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800 whitespace-nowrap">
                                            Hidup
                                        </span>
                                    @elseif($p->status_hidup == 'meninggal')
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 whitespace-nowrap">
                                            Meninggal
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 whitespace-nowrap">
                                            {{ $p->status_hidup ?? '-' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <button onclick="showModal('detail', {{ $p->id_penduduk }})" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('edit', {{ $p->id_penduduk }})" 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('delete', {{ $p->id_penduduk }}, '{{ $p->nama }}')" 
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
                                <td colspan="12" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">Belum ada data penduduk</p>
                                    <button onclick="showModal('add')" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                        + Tambah data baru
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
                {{ $penduduk->links() }}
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
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Data Penduduk</h3>
                                <p class="text-sm text-blue-100 mt-1">Lengkapi data penduduk dengan benar</p>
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
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <form action="{{ route('data_penduduk.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <!-- NIK -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    NIK <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nik" maxlength="16" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    placeholder="16 digit NIK">
                            </div>

                            <!-- Nama -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    placeholder="Masukkan nama lengkap">
                            </div>

                            <!-- ID KK -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    No Kartu Keluarga <span class="text-red-500">*</span>
                                </label>
                                <select name="id_kk" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih No KK</option>
                                    @foreach($kkList as $kk)
                                        <option value="{{ $kk->id_kk }}">
                                            {{ $kk->no_kk }} @if($kk->kepalaKeluarga) - {{ $kk->kepalaKeluarga->nama }} @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Kelamin <span class="text-red-500">*</span>
                                </label>
                                <select name="jenis_kelamin" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                            <!-- Hubungan Keluarga -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Hubungan Keluarga <span class="text-red-500">*</span>
                                </label>
                                <select name="id_hubungan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih hubungan</option>
                                    @foreach($hubunganList as $hub)
                                        <option value="{{ $hub->id_hubungan }}">
                                            {{ $hub->nama_hubungan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Agama -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Agama <span class="text-red-500">*</span>
                                </label>
                                <select name="id_agama" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih agama</option>
                                    @foreach($agamaList as $agama)
                                        <option value="{{ $agama->id_agama }}">
                                            {{ $agama->nama_agama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pendidikan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pendidikan <span class="text-red-500">*</span>
                                </label>
                                <select name="id_pendidikan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih pendidikan</option>
                                    @foreach($pendidikanList as $pendidikan)
                                        <option value="{{ $pendidikan->id_pendidikan }}">
                                            {{ $pendidikan->nama_pendidikan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pekerjaan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pekerjaan <span class="text-red-500">*</span>
                                </label>
                                <select name="id_pekerjaan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih pekerjaan</option>
                                    @foreach($pekerjaanList as $pekerjaan)
                                        <option value="{{ $pekerjaan->id_pekerjaan }}">
                                            {{ $pekerjaan->nama_pekerjaan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Perkawinan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Status Perkawinan <span class="text-red-500">*</span>
                                </label>
                                <select name="id_status" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">Pilih status</option>
                                    @foreach($statusPerkawinanList as $status)
                                        <option value="{{ $status->id_status }}">
                                            {{ $status->nama_status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Hidup -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    Status Hidup <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-4">
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="status_hidup" value="hidup" required class="hidden peer">
                                        <div class="flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-gray-300 transition-all">
                                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span class="font-medium text-gray-900">Hidup</span>
                                        </div>
                                    </label>
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="status_hidup" value="meninggal" class="hidden peer">
                                        <div class="flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-gray-300 transition-all">
                                            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span class="font-medium text-gray-900">Meninggal</span>
                                        </div>
                                    </label>
                                </div>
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
            <div id="editModal" class="hidden bg-white rounded-2xl w-full max-w-3xl shadow-2xl">
                <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Edit Data Penduduk</h3>
                                <p class="text-sm text-green-100 mt-1">Ubah data penduduk yang sudah ada</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-white/80 hover:text-white transition-colors">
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
                            <!-- NIK -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK *</label>
                                <input type="text" name="nik" id="edit_nik" maxlength="16" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>

                            <!-- Nama -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                                <input type="text" name="nama" id="edit_nama" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>

                            <!-- ID KK -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">No Kartu Keluarga *</label>
                                <select name="id_kk" id="edit_id_kk" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih No KK</option>
                                    @foreach($kkList as $kk)
                                        <option value="{{ $kk->id_kk }}">
                                            {{ $kk->no_kk }} - {{ $kk->kepala_keluarga ?? '-' }} 
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin *</label>
                                <select name="jenis_kelamin" id="edit_jenis_kelamin" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                            <!-- Hubungan Keluarga -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hubungan Keluarga *</label>
                                <select name="id_hubungan" id="edit_id_hubungan" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Hubungan</option>
                                    @foreach($hubunganList as $hub)
                                        <option value="{{ $hub->id_hubungan }}">{{ $hub->nama_hubungan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Agama -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Agama *</label>
                                <select name="id_agama" id="edit_id_agama" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Agama</option>
                                    @foreach($agamaList as $agama)
                                        <option value="{{ $agama->id_agama }}">{{ $agama->nama_agama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pendidikan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pendidikan *</label>
                                <select name="id_pendidikan" id="edit_id_pendidikan" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Pendidikan</option>
                                    @foreach($pendidikanList as $pendidikan)
                                        <option value="{{ $pendidikan->id_pendidikan }}">{{ $pendidikan->nama_pendidikan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pekerjaan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pekerjaan *</label>
                                <select name="id_pekerjaan" id="edit_id_pekerjaan" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Pekerjaan</option>
                                    @foreach($pekerjaanList as $pekerjaan)
                                        <option value="{{ $pekerjaan->id_pekerjaan }}">{{ $pekerjaan->nama_pekerjaan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Perkawinan -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Perkawinan *</label>
                                <select name="id_status" id="edit_id_status" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">Pilih Status</option>
                                    @foreach($statusPerkawinanList as $status)
                                        <option value="{{ $status->id_status }}">{{ $status->nama_status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Hidup -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Status Hidup *</label>
                                <div class="flex gap-4">
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="status_hidup" id="edit_status_hidup_hidup" value="hidup" class="hidden peer">
                                        <div class="flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-gray-300 transition-all">
                                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span class="font-medium text-gray-900">Hidup</span>
                                        </div>
                                    </label>
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" name="status_hidup" id="edit_status_hidup_meninggal" value="meninggal" class="hidden peer">
                                        <div class="flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-gray-300 transition-all">
                                            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span class="font-medium text-gray-900">Meninggal</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()" 
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 transition-all shadow-lg font-medium">
                                Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Detail Modal -->
            <div id="detailModal" class="hidden bg-white rounded-2xl w-full max-w-2xl shadow-2xl">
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
                                <h3 class="text-xl font-bold text-white">Detail Penduduk</h3>
                                <p class="text-sm text-blue-100 mt-1">Informasi lengkap data penduduk</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <!-- Profile Header -->
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl mb-6">
                        <div class="h-16 w-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-md">
                            <span id="detail_inisial" class="text-2xl font-semibold text-white">?</span>
                        </div>
                        <div>
                            <h4 id="detail_nama_lengkap" class="text-lg font-semibold text-gray-900"></h4>
                            <p id="detail_nik" class="text-sm text-gray-500"></p>
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">No Kartu Keluarga</p>
                            <p id="detail_no_kk" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Jenis Kelamin</p>
                            <p id="detail_jk" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Hubungan Keluarga</p>
                            <p id="detail_hubungan" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Agama</p>
                            <p id="detail_agama" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Pekerjaan</p>
                            <p id="detail_pekerjaan" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Pendidikan</p>
                            <p id="detail_pendidikan" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Status Perkawinan</p>
                            <p id="detail_status_kawin" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Status Hidup</p>
                            <p id="detail_status_hidup" class="text-sm font-medium"></p>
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
            <div id="deleteModal" class="hidden bg-white rounded-2xl w-full max-w-md shadow-2xl">
                <div class="p-6 text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Hapus Data Penduduk</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus data penduduk <br>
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
                                    class="px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all shadow-lg font-medium">
                                Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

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
        
        #addModal, #editModal, #detailModal, #deleteModal {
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

    <!-- Success/Error Notifications -->
    @if(session('success'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center">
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
         class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
        {{ session('error') }}
    </div>
    @endif

    <script>
        // Data penduduk untuk keperluan modal
        const pendudukData = @json($penduduk->items());
        
        // Modal elements
        const overlay = document.getElementById('modalOverlay');
        const container = document.getElementById('modalContainer');
        const modals = {
            add: document.getElementById('addModal'),
            edit: document.getElementById('editModal'),
            detail: document.getElementById('detailModal'),
            delete: document.getElementById('deleteModal')
        };

        function showModal(type, id = null, nama = null) {
            // Hide all modals
            Object.values(modals).forEach(m => m.classList.add('hidden'));

            if (type === 'add') {
                modals.add.classList.remove('hidden');
            } 
            else if (type === 'edit' && id) {
                const penduduk = pendudukData.find(p => p.id_penduduk === id);
                if (penduduk) {
                    document.getElementById('edit_nik').value = penduduk.nik || '';
                    document.getElementById('edit_nama').value = penduduk.nama || '';
                    document.getElementById('edit_id_kk').value = penduduk.id_kk || '';
                    document.getElementById('edit_jenis_kelamin').value = penduduk.jenis_kelamin || '';
                    document.getElementById('edit_id_hubungan').value = penduduk.id_hubungan || '';
                    document.getElementById('edit_id_agama').value = penduduk.id_agama || '';
                    document.getElementById('edit_id_pendidikan').value = penduduk.id_pendidikan || '';
                    document.getElementById('edit_id_pekerjaan').value = penduduk.id_pekerjaan || '';
                    document.getElementById('edit_id_status').value = penduduk.id_status || '';
                    
                    // Set radio button untuk status hidup
                    if (penduduk.status_hidup === 'hidup') {
                        document.getElementById('edit_status_hidup_hidup').checked = true;
                    } else if (penduduk.status_hidup === 'meninggal') {
                        document.getElementById('edit_status_hidup_meninggal').checked = true;
                    }
                    
                    document.getElementById('editForm').action = '/penduduk/data_penduduk/' + id;
                }
                modals.edit.classList.remove('hidden');
            }
            else if (type === 'detail' && id) {
    const penduduk = pendudukData.find(p => p.id_penduduk === id);
    if (penduduk) {
        console.log('Data penduduk:', penduduk); // Untuk debugging
        
        document.getElementById('detail_inisial').textContent = penduduk.nama ? penduduk.nama.charAt(0).toUpperCase() : '?';
        document.getElementById('detail_nama_lengkap').textContent = penduduk.nama || '-';
        document.getElementById('detail_nik').textContent = penduduk.nik || '-';
        
        // Kartu Keluarga
        document.getElementById('detail_no_kk').textContent = penduduk.kartu_keluarga?.no_kk || penduduk.kartuKeluarga?.no_kk || '-';
        
        // Jenis Kelamin
        let jkText = '-';
        if (penduduk.jenis_kelamin === 'L') jkText = 'Laki-laki';
        else if (penduduk.jenis_kelamin === 'P') jkText = 'Perempuan';
        document.getElementById('detail_jk').textContent = jkText;
        
        // Hubungan Keluarga - coba beberapa kemungkinan nama relasi
        document.getElementById('detail_hubungan').textContent = 
            penduduk.hubungan_keluarga?.nama_hubungan || 
            penduduk.hubunganKeluarga?.nama_hubungan || 
            penduduk.hubungan?.nama_hubungan || '-';
        
        // Agama - coba beberapa kemungkinan nama relasi
        document.getElementById('detail_agama').textContent = 
            penduduk.agama_master?.nama_agama || 
            penduduk.agamaMaster?.nama_agama || 
            penduduk.agama?.nama_agama || '-';
        
        // Pekerjaan - coba beberapa kemungkinan nama relasi
        document.getElementById('detail_pekerjaan').textContent = 
            penduduk.pekerjaan_master?.nama_pekerjaan || 
            penduduk.pekerjaanMaster?.nama_pekerjaan || 
            penduduk.pekerjaan?.nama_pekerjaan || '-';
        
        // Pendidikan - coba beberapa kemungkinan nama relasi
        document.getElementById('detail_pendidikan').textContent = 
            penduduk.pendidikan_master?.nama_pendidikan || 
            penduduk.pendidikanMaster?.nama_pendidikan || 
            penduduk.pendidikan?.nama_pendidikan || '-';
        
        // Status Perkawinan - PERBAIKAN UTAMA: gunakan statusPerkawinan (s kecil)
        document.getElementById('detail_status_kawin').textContent = 
            penduduk.status_perkawinan?.nama_status || 
            penduduk.statusPerkawinan?.nama_status ||  // <-- INI YANG BENAR (huruf s kecil)
            penduduk.StatusPerkawinanMaster?.nama_status || 
            penduduk.status?.nama_status || '-';
        
        // Status Hidup
        const statusHidup = document.getElementById('detail_status_hidup');
        if (penduduk.status_hidup === 'hidup') {
            statusHidup.textContent = 'Hidup';
            statusHidup.className = 'text-sm font-medium text-green-600';
        } else if (penduduk.status_hidup === 'meninggal') {
            statusHidup.textContent = 'Meninggal';
            statusHidup.className = 'text-sm font-medium text-red-600';
        } else {
            statusHidup.textContent = penduduk.status_hidup || '-';
            statusHidup.className = 'text-sm font-medium text-gray-600';
        }
    }
    modals.detail.classList.remove('hidden');
}
            else if (type === 'delete' && id) {
                document.getElementById('deleteNama').textContent = nama || '';
                document.getElementById('deleteForm').action = '/penduduk/data_penduduk/' + id;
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