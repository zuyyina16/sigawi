{{-- resources/views/dokumen/index.blade.php --}}
<x-layout>
    <x-slot:title>Dokumen Kependudukan - SIGAWI Kota Cimahi</x-slot:title>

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
                        <span class="text-sm font-medium text-gray-700">Dokumen Kependudukan</span>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Dokumen Kependudukan</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola dan arsipkan dokumen kependudukan warga</p>
                    </div>
                </div>
                
                <div class="flex gap-2">
                    <button onclick="showImportModal()" 
                        class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-xl transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8m0 0l-4-4m4 4l4-4"/>
                        </svg>
                        Import
                    </button>
                    
                    <button onclick="showModal('add')" 
                        class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-blue-600/20">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Dokumen
                    </button>
                </div>
            </div>

            <!-- Statistik Cards -->
            @php
                $totalDokumen = $dokumen->total();
                $totalJenis = $jnsdoc->count();
                $totalPenduduk = $penduduk->count();
                $persentasePenduduk = $totalPenduduk > 0 ? round(($totalDokumen / $totalPenduduk) * 100) : 0;
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Dokumen -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Dokumen</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalDokumen) }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Jenis Dokumen -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jenis Dokumen</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalJenis) }}</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Penduduk Terdata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Penduduk Terdata</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalPenduduk) }}</p>
                        </div>
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Cakupan Dokumen -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Cakupan Dokumen</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $persentasePenduduk }}%</p>
                        </div>
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Card -->
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <form action="{{ route('dokumen.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan nomor dokumen atau nama penduduk..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        <select name="jenis" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white min-w-[140px]">
                            <option value="">Semua Jenis</option>
                            @foreach($jnsdoc as $jenis)
                                <option value="{{ $jenis->id_jenis }}" {{ request('jenis') == $jenis->id_jenis ? 'selected' : '' }}>
                                    {{ $jenis->nama_jenis }}
                                </option>
                            @endforeach
                        </select>
                        
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            Cari
                        </button>
                        
                        @if(request('search') || request('jenis'))
                            <a href="{{ route('dokumen.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" style="table-layout: auto;">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Penduduk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Jenis Dokumen</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Nomor Dokumen</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">File</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($dokumen as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $dokumen->firstItem() + $index }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="h-7 w-7 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                            <span class="text-xs font-medium text-white">{{ $item->penduduk ? substr($item->penduduk->nama, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 truncate max-w-[150px]" title="{{ $item->penduduk->nama ?? 'Tidak Diketahui' }}">
                                                {{ $item->penduduk->nama ?? 'Tidak Diketahui' }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $item->penduduk->nik ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="p-1 bg-blue-100 rounded-lg">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                            </svg>
                                        </div>
                                        <span class="text-sm text-gray-700">{{ $item->jenisdokumen->nama_dokumen ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm font-mono text-gray-600 bg-gray-50 px-2 py-1 rounded border border-gray-200">
                                        {{ $item->nomor }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->file)
                                    <div class="flex items-center gap-2">
                                        <div class="p-1 bg-emerald-100 rounded-lg">
                                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.414 6.586a6 6 0 108.484 8.484L20.5 13"/>
                                            </svg>
                                        </div>
                                        <a href="{{ Storage::url($item->file) }}" target="_blank" class="text-sm text-blue-600 hover:underline truncate max-w-[150px]" title="{{ basename($item->file) }}">
                                            {{ basename($item->file) }}
                                        </a>
                                    </div>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        @if($item->file)
                                        <a href="{{ Storage::url($item->file) }}" target="_blank" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Lihat File">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ Storage::url($item->file) }}" download 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Download">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-4-4m4 4l4-4"/>
                                            </svg>
                                        </a>
                                        @endif
                                        <button onclick="showModal('edit', {{ $item->id_dokumen }})" 
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="showModal('delete', {{ $item->id_dokumen }}, '{{ $item->nomor }}')" 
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
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">Belum ada data dokumen</p>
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
                {{ $dokumen->appends(request()->query())->links() }}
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Dokumen</h3>
                                <p class="text-sm text-blue-100 mt-1">Lengkapi data dokumen dengan benar</p>
                            </div>
                        </div>
                        <button onclick="hideModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Form -->
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Pilih Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pilih Penduduk <span class="text-red-500">*</span>
                                </label>
                                <select name="id_penduduk" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">-- Pilih Penduduk --</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}" {{ old('id_penduduk') == $p->id_penduduk ? 'selected' : '' }}>
                                            {{ $p->nama }} - {{ $p->nik }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_penduduk')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Jenis Dokumen -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Dokumen <span class="text-red-500">*</span>
                                </label>
                                <select name="id_jenis_dokumen" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">-- Pilih Jenis --</option>
                                    @foreach($jnsdoc as $jenis)
                                        <option value="{{ $jenis->id_jenis }}" {{ old('id_jenis_dokumen') == $jenis->id_jenis ? 'selected' : '' }}>
                                            {{ $jenis->nama_dokumen }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_jenis_dokumen')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nomor Dokumen -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Dokumen <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nomor" value="{{ old('nomor') }}" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                       placeholder="Nomor dokumen">
                                @error('nomor')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- File Upload -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    File Dokumen <span class="text-red-500">*</span>
                                </label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-500 transition-colors">
                                    <input type="file" name="file" id="file" class="hidden" accept=".jpg,.jpeg,.png,.pdf" onchange="previewFileName(this)" required>
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600">
                                        <span class="font-medium text-blue-600 hover:underline cursor-pointer" onclick="document.getElementById('file').click()">Klik untuk upload</span> atau drag and drop
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1" id="file-name">PDF, JPG, JPEG, PNG (Maks. 5MB)</p>
                                </div>
                                @error('file')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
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
                                Simpan Dokumen
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="hidden bg-white rounded-2xl w-full max-w-2xl shadow-2xl">
                <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Edit Dokumen</h3>
                                <p class="text-sm text-green-100 mt-1">Ubah data dokumen</p>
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
                    <form id="editForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Pilih Penduduk -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pilih Penduduk <span class="text-red-500">*</span>
                                </label>
                                <select name="id_penduduk" id="edit_id_penduduk" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">-- Pilih Penduduk --</option>
                                    @foreach($penduduk as $p)
                                        <option value="{{ $p->id_penduduk }}">{{ $p->nama }} - {{ $p->nik }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Jenis Dokumen -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Dokumen <span class="text-red-500">*</span>
                                </label>
                                <select name="id_jenis_dokumen" id="edit_id_jenis_dokumen" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">-- Pilih Jenis --</option>
                                    @foreach($jnsdoc as $jenis)
                                        <option value="{{ $jenis->id_jenis }}">{{ $jenis->nama_dokumen }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Nomor Dokumen -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Dokumen <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nomor" id="edit_nomor" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                       placeholder="Nomor dokumen">
                            </div>

                            <!-- File Upload -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    File Dokumen (Kosongkan jika tidak ingin mengubah)
                                </label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-500 transition-colors">
                                    <input type="file" name="file" id="edit_file" class="hidden" accept=".jpg,.jpeg,.png,.pdf" onchange="previewEditFileName(this)">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600">
                                        <span class="font-medium text-green-600 hover:underline cursor-pointer" onclick="document.getElementById('edit_file').click()">Klik untuk upload</span> atau drag and drop
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1" id="edit-file-name">PDF, JPG, JPEG, PNG (Maks. 5MB)</p>
                                </div>
                                <p class="text-xs text-gray-500 mt-2" id="current-file"></p>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="hideModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 transition-all shadow-lg font-medium">
                                Update Dokumen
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
                                <h3 class="text-xl font-bold text-white">Detail Dokumen</h3>
                                <p class="text-sm text-blue-100 mt-1">Informasi lengkap dokumen</p>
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
                            <h4 id="detail_nama_penduduk" class="text-lg font-semibold text-gray-900"></h4>
                            <p id="detail_nik" class="text-sm text-gray-500"></p>
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Jenis Dokumen</p>
                            <p id="detail_jenis_dokumen" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Nomor Dokumen</p>
                            <p id="detail_nomor" class="text-sm font-mono font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Nama File</p>
                            <p id="detail_file" class="text-sm font-medium text-gray-900"></p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Tanggal Upload</p>
                            <p id="detail_tanggal" class="text-sm font-medium text-gray-900"></p>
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
                    <h3 class="text-xl font-bold mb-2">Hapus Dokumen</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus dokumen <br>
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

    <!-- Style -->
    <style>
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
        // Data dokumen untuk keperluan modal
        const dokumenData = @json($dokumen->items());
        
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
                const dokumen = dokumenData.find(d => d.id_dokumen === id);
                if (dokumen) {
                    document.getElementById('edit_id_penduduk').value = dokumen.id_penduduk || '';
                    document.getElementById('edit_id_jenis_dokumen').value = dokumen.id_jenis_dokumen || '';
                    document.getElementById('edit_nomor').value = dokumen.nomor || '';
                    
                    if (dokumen.file) {
                        document.getElementById('current-file').innerHTML = 'File saat ini: <span class="font-medium">' + dokumen.file.split('/').pop() + '</span>';
                    }
                    
                    document.getElementById('editForm').action = '{{ url("dokumen") }}/' + id;
                }
                modals.edit.classList.remove('hidden');
            }
            else if (type === 'detail' && id) {
                const dokumen = dokumenData.find(d => d.id_dokumen === id);
                if (dokumen) {
                    // Data penduduk
                    const penduduk = dokumen.penduduk || {};
                    
                    document.getElementById('detail_inisial').textContent = penduduk.nama ? penduduk.nama.charAt(0).toUpperCase() : '?';
                    document.getElementById('detail_nama_penduduk').textContent = penduduk.nama || '-';
                    document.getElementById('detail_nik').textContent = penduduk.nik || '-';
                    
                    // Data dokumen
                    document.getElementById('detail_jenis_dokumen').textContent = dokumen.jenisdokumen?.nama_dokumen || '-';
                    document.getElementById('detail_nomor').textContent = dokumen.nomor || '-';
                    document.getElementById('detail_file').textContent = dokumen.file ? dokumen.file.split('/').pop() : '-';
                    
                    // Tanggal
                    const tanggal = dokumen.created_at ? new Date(dokumen.created_at).toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    }) : '-';
                    document.getElementById('detail_tanggal').textContent = tanggal;
                }
                modals.detail.classList.remove('hidden');
            }
            else if (type === 'delete' && id) {
                document.getElementById('deleteNama').textContent = nama || '';
                document.getElementById('deleteForm').action = '{{ url("dokumen") }}/' + id;
                modals.delete.classList.remove('hidden');
            }

            overlay.classList.remove('hidden');
            container.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function showImportModal() {
            alert('Fitur import akan segera tersedia');
        }

        function hideModal() {
            overlay.classList.add('hidden');
            container.classList.add('hidden');
            document.body.style.overflow = '';
            
            // Reset form edit
            if (!modals.edit.classList.contains('hidden')) {
                document.getElementById('editForm').reset();
                document.getElementById('current-file').innerHTML = '';
                document.getElementById('edit-file-name').innerHTML = 'PDF, JPG, JPEG, PNG (Maks. 5MB)';
            }
            
            // Reset form add
            if (!modals.add.classList.contains('hidden')) {
                document.getElementById('file-name').innerHTML = 'PDF, JPG, JPEG, PNG (Maks. 5MB)';
            }
        }

        function editFromDetail() {
            // Get current edit form action to extract ID
            const editForm = document.getElementById('editForm');
            const id = editForm.action.split('/').pop();
            
            if (id && id !== 'dokumen') {
                hideModal();
                setTimeout(() => showModal('edit', parseInt(id)), 200);
            }
        }

        function previewFileName(input) {
            if (input.files && input.files[0]) {
                document.getElementById('file-name').innerHTML = 'File dipilih: ' + input.files[0].name;
            }
        }

        function previewEditFileName(input) {
            if (input.files && input.files[0]) {
                document.getElementById('edit-file-name').innerHTML = 'File baru: ' + input.files[0].name;
            }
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