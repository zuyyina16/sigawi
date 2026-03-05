{{-- resources/views/RT/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Kartu Keluarga - SIGAWI Kota Cimahi</x-slot:title>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <!-- Header -->
        <div class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-10">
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
                        <span class="text-sm font-medium text-gray-700">Data Kartu Keluarga</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg shadow-blue-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">Kartu Keluarga</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data Kartu Keluarga dan anggota keluarga</p>
                    </div>
                </div>
                
                <button onclick="openModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-medium rounded-xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Kartu Keluarga
                </button>
            </div>

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total KK</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $kk->total() }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-gray-500">
                        Total {{ $kk->total() }} Kartu Keluarga terdaftar
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Anggota</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalAnggota ?? 0 }}</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-gray-500">
                        Rata-rata {{ round(($totalAnggota ?? 0) / max($kk->total(), 1)) }} jiwa/KK
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total RW</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $rtlist->groupBy('RW')->count() }}</p>
                        </div>
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-gray-500">
                        Tersebar di {{ $rtlist->count() }} RT
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Kepala Keluarga</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $kk->total() }}</p>
                        </div>
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-gray-500">
                        {{ round(($kk->total() / max($totalAnggota ?? 0, 1)) * 100) }}% dari total anggota
                    </div>
                </div>
            </div>

            <!-- Search Card -->
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <form action="{{ route('kk.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan No. KK atau Nama Kepala Keluarga..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-lg">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Cari
                            </span>
                        </button>
                        @if(request('search'))
                            <a href="{{ route('kk.index') }}" 
                               class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-all">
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
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No Kartu Keluarga</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kepala Keluarga</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah Anggota</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alamat</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">RT / RW</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($kk as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $kk->firstItem() + $index }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-sm group-hover:shadow transition-shadow">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-mono font-medium text-gray-900">{{ $item->no_kk }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-sm">
                                            <span class="text-xs font-medium text-white">{{ $item->kepala_keluarga ? substr($item->kepala_keluarga, 0, 1) : '?' }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->kepala_keluarga }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-2.5 py-1.5 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                            {{ $item->anggota_count ?? 0 }} Anggota
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600 max-w-xs truncate" title="{{ $item->alamat }}">
                                        {{ $item->alamat }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($item->rt)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            RT {{ $item->rt->nomor_rt }} / RW {{ $item->rt->rw->nomor_rw }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <button onclick="openModal('detail', {{ $item->id_kk }})" 
                                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                                title="Lihat Detail Keluarga">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button onclick="openModal('edit', {{ $item->id_kk }})" 
                                                class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" 
                                                title="Edit Data KK">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button onclick="openModal('delete', {{ $item->id_kk }}, '{{ $item->no_kk }}')" 
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                                title="Hapus KK">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <p class="text-gray-500 text-lg mb-2">Belum ada data Kartu Keluarga</p>
                                        <p class="text-gray-400 text-sm mb-4">Klik tombol "Tambah Kartu Keluarga" untuk menambahkan data</p>
                                        <button onclick="openModal('add')" 
                                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Tambah Data Baru
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($kk->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $kk->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Container -->
    <div id="modalContainer" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

            <!-- ADD MODAL -->
            <div id="addModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Kartu Keluarga</h3>
                                <p class="text-sm text-blue-100 mt-1">Lengkapi data Kartu Keluarga dengan benar</p>
                            </div>
                        </div>
                        <button onclick="closeModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Form -->
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <form action="{{ route('kk.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-2 gap-4">
                            <!-- No Kartu Keluarga -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    No Kartu Keluarga <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="no_kk" value="{{ old('no_kk') }}" required maxlength="16" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="16 digit No. KK">
                                @error('no_kk')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kepala Keluarga -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Kepala Keluarga <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="kepala_keluarga" value="{{ old('kepala_keluarga') }}" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Nama lengkap kepala keluarga">
                                @error('kepala_keluarga')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Alamat -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Alamat <span class="text-red-500">*</span>
                                </label>
                                <textarea name="alamat" required rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                    placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pilih RT -->
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pilih RT <span class="text-red-500">*</span>
                                </label>
                                <select name="id_rt" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">-- Pilih RT --</option>
                                    @foreach($rtlist as $rt)
                                        <option value="{{ $rt->id_rt }}" {{ old('id_rt') == $rt->id_rt ? 'selected' : '' }}>
                                            RT {{ $rt->nomor_rt }} | RW {{ $rt->RW }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_rt')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="closeModal()"
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-lg font-medium">
                                Simpan Kartu Keluarga
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- EDIT MODAL - Dengan data anggota keluarga -->
            <div id="editModal" class="hidden relative bg-white rounded-2xl w-full max-w-4xl transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Edit Kartu Keluarga</h3>
                                <p class="text-sm text-green-100 mt-1">Ubah data KK dan kelola anggota keluarga</p>
                            </div>
                        </div>
                        <button onclick="closeModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200 mb-6">
                        <div class="flex space-x-4">
                            <button type="button" onclick="switchEditTab('dataKK')" id="tabDataKKBtn" class="tab-edit-btn px-4 py-2 text-sm font-medium text-green-600 border-b-2 border-green-600">
                                Data Kartu Keluarga
                            </button>
                            <button type="button" onclick="switchEditTab('anggota')" id="tabAnggotaBtn" class="tab-edit-btn px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">
                                Anggota Keluarga (<span id="jumlahAnggotaEdit">0</span>)
                            </button>
                        </div>
                    </div>

                    <!-- Form Edit Data KK -->
                    <div id="tabDataKK" class="tab-edit-content">
                        <form id="editForm" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="grid grid-cols-2 gap-4">
                                <!-- No Kartu Keluarga -->
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">No Kartu Keluarga *</label>
                                    <input type="text" name="no_kk" id="edit_no_kk" required maxlength="16" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                </div>

                                <!-- Kepala Keluarga -->
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Kepala Keluarga *</label>
                                    <input type="text" name="kepala_keluarga" id="edit_kepala_keluarga" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                </div>

                                <!-- Alamat -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat *</label>
                                    <textarea name="alamat" id="edit_alamat" required rows="2"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 resize-none"></textarea>
                                </div>

                                <!-- Pilih RT -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih RT *</label>
                                    <select name="id_rt" id="edit_id_rt" required 
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                        <option value="">-- Pilih RT --</option>
                                        @foreach($rtlist as $rt)
                                            <option value="{{ $rt->id_rt }}">RT {{ $rt->nomor_rt }} | RW {{ $rt->RW }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                                <button type="button" onclick="closeModal()" 
                                        class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                                    Batal
                                </button>
                                <button type="submit" 
                                        class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 shadow-lg font-medium">
                                    Update Data KK
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Daftar Anggota Keluarga -->
                    <div id="tabAnggota" class="tab-edit-content hidden">
                        <div class="mb-4 flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-gray-900">Daftar Anggota Keluarga</h4>
                            <button onclick="showTambahAnggotaModal()" 
                                    class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Anggota
                            </button>
                        </div>

                        <!-- Tabel Anggota Keluarga -->
                        <div class="overflow-x-auto border border-gray-200 rounded-xl">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">JK</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hubungan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="anggotaTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DETAIL MODAL - Menampilkan detail KK dan anggota keluarga -->
            <div id="detailModal" class="hidden relative bg-white rounded-2xl w-full max-w-4xl transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Detail Kartu Keluarga</h3>
                                <p class="text-sm text-blue-100 mt-1">Informasi lengkap KK dan anggota keluarga</p>
                            </div>
                        </div>
                        <button onclick="closeModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 max-h-[80vh] overflow-y-auto">
                    <!-- Info KK Card -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 mb-6 border border-blue-100">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">No Kartu Keluarga</p>
                                <p id="detail_no_kk" class="text-sm font-mono font-semibold text-gray-900"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Kepala Keluarga</p>
                                <p id="detail_kepala_keluarga" class="text-sm font-semibold text-gray-900"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">RT / RW</p>
                                <p id="detail_rt_rw" class="text-sm font-semibold text-gray-900"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Jumlah Anggota</p>
                                <p id="detail_jumlah_anggota" class="text-sm font-semibold text-gray-900"></p>
                            </div>
                            <div class="col-span-2 md:col-span-4">
                                <p class="text-xs text-gray-500 mb-1">Alamat</p>
                                <p id="detail_alamat" class="text-sm text-gray-900"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs untuk Data Keluarga -->
                    <div class="border-b border-gray-200 mb-4">
                        <div class="flex space-x-4">
                            <button type="button" onclick="switchDetailTab('anggota')" id="detailTabAnggotaBtn" class="tab-detail-btn px-4 py-2 text-sm font-medium text-blue-600 border-b-2 border-blue-600">
                                Anggota Keluarga (<span id="detailJumlahAnggota">0</span>)
                            </button>
                        </div>
                    </div>

                    <!-- Daftar Anggota Keluarga -->
                    <div id="detailAnggotaList">
                        <div class="overflow-x-auto border border-gray-200 rounded-xl">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Kelamin</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hubungan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="detailAnggotaTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal()" 
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                            Tutup
                        </button>
                        <button onclick="editFromDetail()" 
                                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-lg font-medium">
                            Edit Data
                        </button>
                    </div>
                </div>
            </div>

            <!-- MODAL TAMBAH ANGGOTA KELUARGA -->
            <div id="tambahAnggotaModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl z-[60]">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Anggota Keluarga</h3>
                                <p class="text-sm text-blue-100 mt-1">Tambahkan anggota ke dalam Kartu Keluarga</p>
                            </div>
                        </div>
                        <button onclick="closeTambahAnggotaModal()" class="text-white/80 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <form id="tambahAnggotaForm" method="POST">
                        @csrf
                        <input type="hidden" name="id_kk" id="tambahAnggotaIdKK">
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Penduduk *</label>
                                <select name="id_penduduk" id="pilihPenduduk" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">-- Pilih Penduduk --</option>
                                    @foreach($pendudukList as $penduduk)
                                        <option value="{{ $penduduk->id_penduduk }}">
                                            {{ $penduduk->nama }} - {{ $penduduk->nik }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hubungan Keluarga *</label>
                                <select name="id_hubungan" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                    <option value="">-- Pilih Hubungan --</option>
                                    @foreach($hubunganList as $hubungan)
                                        <option value="{{ $hubungan->id_hubungan }}">{{ $hubungan->nama_hubungan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="closeTambahAnggotaModal()"
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-lg font-medium">
                                Tambah Anggota
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL EDIT ANGGOTA KELUARGA -->
            <div id="editAnggotaModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl z-[60]">
                <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Edit Anggota Keluarga</h3>
                                <p class="text-sm text-green-100 mt-1">Ubah data hubungan keluarga</p>
                            </div>
                        </div>
                        <button onclick="closeEditAnggotaModal()" class="text-white/80 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <form id="editAnggotaForm" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIK</label>
                                <input type="text" id="edit_anggota_nik" readonly disabled
                                       class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-xl">
                            </div>
                            
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                <input type="text" id="edit_anggota_nama" readonly disabled
                                       class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-xl">
                            </div>
                            
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hubungan Keluarga *</label>
                                <select name="id_hubungan" id="edit_anggota_hubungan" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                    <option value="">-- Pilih Hubungan --</option>
                                    @foreach($hubunganList as $hubungan)
                                        <option value="{{ $hubungan->id_hubungan }}">{{ $hubungan->nama_hubungan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                            <button type="button" onclick="closeEditAnggotaModal()"
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 shadow-lg font-medium">
                                Update Anggota
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- DELETE MODAL -->
            <div id="deleteModal" class="hidden relative bg-white rounded-2xl w-full max-w-md transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl">
                <div class="p-6 text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Hapus Kartu Keluarga</h3>
                    <p class="text-gray-500 mb-4">
                        Yakin ingin menghapus Kartu Keluarga dengan nomor:
                    </p>
                    <div class="bg-gray-50 p-4 rounded-xl mb-6">
                        <p id="deleteNama" class="text-lg font-semibold text-gray-900"></p>
                        <p class="text-xs text-gray-500 mt-1">Semua anggota keluarga juga akan terhapus</p>
                    </div>
                    
                    <p class="text-sm text-red-500 mb-6 bg-red-50 p-3 rounded-lg">
                        <span class="flex items-center justify-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Data yang dihapus tidak dapat dikembalikan
                        </span>
                    </p>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 shadow-lg font-medium">
                                Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- DELETE ANGGOTA MODAL -->
            <div id="deleteAnggotaModal" class="hidden relative bg-white rounded-2xl w-full max-w-md transform transition-all scale-95 opacity-0 animate-modal-show shadow-2xl z-[60]">
                <div class="p-6 text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Anggota Keluarga</h3>
                    <p class="text-gray-500 mb-4">
                        Yakin ingin menghapus <span id="deleteAnggotaNama" class="font-semibold"></span> dari KK ini?
                    </p>

                    <form id="deleteAnggotaForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex gap-3">
                            <button type="button" onclick="closeDeleteAnggotaModal()"
                                    class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 shadow-lg font-medium">
                                Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
        
        .animate-modal-show {
            animation: modalShow 0.3s ease-out forwards;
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
            background: linear-gradient(to bottom, #3b82f6, #2563eb);
            border-radius: 10px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #2563eb, #1d4ed8);
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>

    <!-- Notifikasi -->
    @if(session('success'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center z-[9999]">
        <div class="bg-white/20 rounded-full p-1 mr-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center z-[9999]">
        <div class="bg-white/20 rounded-full p-1 mr-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <span class="font-medium">{{ session('error') }}</span>
    </div>
    @endif
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeModals();
    
    // Load data from Laravel pagination
    window.kkData = @json($kk->items());
    window.pendudukList = @json($pendudukList ?? []);
    window.hubunganList = @json($hubunganList ?? []);
});

let modalContainer, addModal, editModal, detailModal, deleteModal, 
    tambahAnggotaModal, editAnggotaModal, deleteAnggotaModal;

let currentKKId = null;
let currentAnggota = [];
let currentAnggotaId = null;

function initializeModals() {
    modalContainer = document.getElementById('modalContainer');
    addModal = document.getElementById('addModal');
    editModal = document.getElementById('editModal');
    detailModal = document.getElementById('detailModal');
    deleteModal = document.getElementById('deleteModal');
    tambahAnggotaModal = document.getElementById('tambahAnggotaModal');
    editAnggotaModal = document.getElementById('editAnggotaModal');
    deleteAnggotaModal = document.getElementById('deleteAnggotaModal');

    const overlay = document.querySelector('#modalContainer > div > div:first-child');
    if (overlay) overlay.addEventListener('click', closeModal);
}

window.openModal = function(type, id = null, nama = null) {
    if (!modalContainer) initializeModals();

    // Hide all modals
    const modals = [addModal, editModal, detailModal, deleteModal, tambahAnggotaModal, editAnggotaModal, deleteAnggotaModal];
    modals.forEach(m => { if (m) m.classList.add('hidden'); });

    if (type === 'add') {
        if (addModal) {
            addModal.classList.remove('hidden');
            const addForm = document.querySelector('#addModal form');
            if (addForm) addForm.reset();
        }
    } 
    else if (type === 'edit' && id) {
        currentKKId = id;
        loadDataForEdit(id);
        if (editModal) {
            editModal.classList.remove('hidden');
            switchEditTab('dataKK');
        }
    }
    else if (type === 'detail' && id) {
        currentKKId = id;
        loadDataForDetail(id);
        if (detailModal) detailModal.classList.remove('hidden');
    }
    else if (type === 'delete' && id) {
        const deleteNama = document.getElementById('deleteNama');
        if (deleteNama) deleteNama.textContent = nama || '';

        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) deleteForm.action = '{{ url("penduduk/kk") }}/' + id;

        if (deleteModal) deleteModal.classList.remove('hidden');
    }

    if (modalContainer) {
        modalContainer.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

window.closeModal = function() {
    if (modalContainer) {
        modalContainer.classList.add('hidden');
        document.body.style.overflow = '';
    }
    
    // Reset current data
    currentKKId = null;
    currentAnggota = [];
    currentAnggotaId = null;
}

window.switchEditTab = function(tab) {
    const tabDataKK = document.getElementById('tabDataKK');
    const tabAnggota = document.getElementById('tabAnggota');
    const tabDataKKBtn = document.getElementById('tabDataKKBtn');
    const tabAnggotaBtn = document.getElementById('tabAnggotaBtn');

    if (!tabDataKK || !tabAnggota) return;

    if (tab === 'dataKK') {
        tabDataKK.classList.remove('hidden');
        tabAnggota.classList.add('hidden');
        if (tabDataKKBtn) {
            tabDataKKBtn.classList.add('text-green-600', 'border-green-600');
            tabDataKKBtn.classList.remove('text-gray-500');
        }
        if (tabAnggotaBtn) {
            tabAnggotaBtn.classList.add('text-gray-500');
            tabAnggotaBtn.classList.remove('text-green-600', 'border-green-600');
        }
    } else {
        tabDataKK.classList.add('hidden');
        tabAnggota.classList.remove('hidden');
        if (tabDataKKBtn) {
            tabDataKKBtn.classList.add('text-gray-500');
            tabDataKKBtn.classList.remove('text-green-600', 'border-green-600');
        }
        if (tabAnggotaBtn) {
            tabAnggotaBtn.classList.add('text-green-600', 'border-green-600');
            tabAnggotaBtn.classList.remove('text-gray-500');
        }
        if (currentKKId) loadAnggotaFromKK(currentKKId);
    }
}

window.switchDetailTab = function(tab) {
    // For detail modal, currently only has one tab
}

function findKK(id) {
    return window.kkData.find(k => String(k.id_kk) === String(id));
}

function loadDataForEdit(id) {
    const kk = findKK(id);
    if (!kk) {
        console.error('KK not found:', id);
        return;
    }

    const noKK = document.getElementById('edit_no_kk');
    const kepala = document.getElementById('edit_kepala_keluarga');
    const alamat = document.getElementById('edit_alamat');
    const rt = document.getElementById('edit_id_rt');

    if (noKK) noKK.value = kk.no_kk || '';
    if (kepala) kepala.value = kk.kepala_keluarga || '';
    if (alamat) alamat.value = kk.alamat || '';
    if (rt) rt.value = kk.id_rt || '';

    const editForm = document.getElementById('editForm');
    if (editForm) editForm.action = '{{ url("penduduk/kk") }}/' + id;

    // Load anggota data
    currentAnggota = kk.anggota || [];
    
    const jumlahSpan = document.getElementById('jumlahAnggotaEdit');
    if (jumlahSpan) jumlahSpan.textContent = currentAnggota.length;
}

function loadAnggotaFromKK(id) {
    const kk = findKK(id);
    if (kk) {
        currentAnggota = kk.anggota || [];
        renderAnggotaTable();
        
        const jumlahSpan = document.getElementById('jumlahAnggotaEdit');
        if (jumlahSpan) jumlahSpan.textContent = currentAnggota.length;
    }
}

function loadDataForDetail(id) {
    const kk = findKK(id);
    if (!kk) {
        console.error('KK not found:', id);
        return;
    }

    const noKK = document.getElementById('detail_no_kk');
    const kepala = document.getElementById('detail_kepala_keluarga');
    const alamat = document.getElementById('detail_alamat');
    const rtRwEl = document.getElementById('detail_rt_rw');
    const jumlahEl = document.getElementById('detailJumlahAnggota');
    const detailJumlahAnggotaSpan = document.getElementById('detail_jumlah_anggota');

    if (noKK) noKK.textContent = kk.no_kk || '-';
    if (kepala) kepala.textContent = kk.kepala_keluarga || '-';
    if (alamat) alamat.textContent = kk.alamat || '-';

    let rtRw = '-';
    if (kk.rt) {
        rtRw = `RT ${kk.rt.nomor_rt || ''}`;
        if (kk.rt.rw) {
            rtRw += ` / RW ${kk.rt.rw.nomor_rw || ''}`;
        }
    }
    if (rtRwEl) rtRwEl.textContent = rtRw;

    const anggota = kk.anggota || [];
    
    if (jumlahEl) jumlahEl.textContent = anggota.length;
    if (detailJumlahAnggotaSpan) detailJumlahAnggotaSpan.textContent = anggota.length;
    
    renderDetailAnggotaTable(anggota);
}

function renderAnggotaTable() {
    const tbody = document.getElementById('anggotaTableBody');
    if (!tbody) return;

    if (!currentAnggota || currentAnggota.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                    Belum ada anggota keluarga
                </td>
            </tr>
        `;
        return;
    }

    let html = '';
    currentAnggota.forEach((a, index) => {
        const hubungan = a.hubungan_keluarga?.nama_hubungan || 
                        a.hubunganKeluarga?.nama_hubungan || 
                        a.hubungan?.nama_hubungan || '-';
        
        const jenisKelamin = a.jenis_kelamin === 'L' ? 'Laki-laki' : 
                            (a.jenis_kelamin === 'P' ? 'Perempuan' : '-');

        html += `
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-500">${index + 1}</td>
            <td class="px-4 py-3 text-sm font-mono text-gray-600">${a.nik || '-'}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-900">${a.nama || '-'}</td>
            <td class="px-4 py-3 text-sm text-gray-600">${jenisKelamin}</td>
            <td class="px-4 py-3 text-sm text-gray-600">${hubungan}</td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                    <button onclick="editAnggota(${a.id_penduduk})" 
                            class="p-1 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                            title="Edit anggota">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>
                    <button onclick="deleteAnggota(${a.id_penduduk}, '${a.nama}')" 
                            class="p-1 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                            title="Hapus anggota">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
        `;
    });

    tbody.innerHTML = html;
}

function renderDetailAnggotaTable(anggota) {
    const tbody = document.getElementById('detailAnggotaTableBody');
    if (!tbody) return;

    if (!anggota || anggota.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                    Tidak ada anggota keluarga
                </td>
            </tr>
        `;
        return;
    }

    let html = '';
    anggota.forEach((a, index) => {
        const hubungan = a.hubungan_keluarga?.nama_hubungan || 
                        a.hubunganKeluarga?.nama_hubungan || 
                        a.hubungan?.nama_hubungan || '-';
        
        const jenisKelamin = a.jenis_kelamin === 'L' ? 'Laki-laki' : 
                            (a.jenis_kelamin === 'P' ? 'Perempuan' : '-');
        
        const statusClass = a.status_hidup === 'hidup' ? 'bg-green-100 text-green-800' : 
                           (a.status_hidup === 'meninggal' ? 'bg-gray-100 text-gray-800' : 'bg-gray-100 text-gray-800');
        const statusText = a.status_hidup === 'hidup' ? 'Hidup' : 
                          (a.status_hidup === 'meninggal' ? 'Meninggal' : '-');

        html += `
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-500">${index + 1}</td>
            <td class="px-4 py-3 text-sm font-mono text-gray-600">${a.nik || '-'}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-900">${a.nama || '-'}</td>
            <td class="px-4 py-3 text-sm text-gray-600">${jenisKelamin}</td>
            <td class="px-4 py-3 text-sm text-gray-600">${hubungan}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-1 text-xs font-medium rounded-full ${statusClass}">
                    ${statusText}
                </span>
            </td>
        </tr>
        `;
    });

    tbody.innerHTML = html;
}

// Anggota Management Functions
window.showTambahAnggotaModal = function() {
    if (!currentKKId) {
        alert('Pilih Kartu Keluarga terlebih dahulu');
        return;
    }
    
    const idKKInput = document.getElementById('tambahAnggotaIdKK');
    if (idKKInput) idKKInput.value = currentKKId;
    
    if (tambahAnggotaModal) {
        tambahAnggotaModal.classList.remove('hidden');
    }
}

window.closeTambahAnggotaModal = function() {
    if (tambahAnggotaModal) {
        tambahAnggotaModal.classList.add('hidden');
        const form = document.getElementById('tambahAnggotaForm');
        if (form) form.reset();
    }
}

window.editAnggota = function(idPenduduk) {
    const anggota = currentAnggota.find(a => String(a.id_penduduk) === String(idPenduduk));
    if (!anggota) return;
    
    currentAnggotaId = idPenduduk;
    
    const nikInput = document.getElementById('edit_anggota_nik');
    const namaInput = document.getElementById('edit_anggota_nama');
    const hubunganSelect = document.getElementById('edit_anggota_hubungan');
    
    if (nikInput) nikInput.value = anggota.nik || '';
    if (namaInput) namaInput.value = anggota.nama || '';
    
    // Set hubungan value
    if (hubunganSelect) {
        const hubunganId = anggota.id_hubungan || 
                          anggota.hubungan_keluarga?.id_hubungan || 
                          anggota.hubunganKeluarga?.id_hubungan || 
                          anggota.hubungan?.id_hubungan;
        if (hubunganId) hubunganSelect.value = hubunganId;
    }
    
    const editForm = document.getElementById('editAnggotaForm');
    if (editForm) {
        editForm.action = `{{ url("kk/anggota") }}/${idPenduduk}`;
    }
    
    if (editAnggotaModal) {
        editAnggotaModal.classList.remove('hidden');
    }
}

window.closeEditAnggotaModal = function() {
    if (editAnggotaModal) {
        editAnggotaModal.classList.add('hidden');
        currentAnggotaId = null;
    }
}

window.deleteAnggota = function(idPenduduk, nama) {
    currentAnggotaId = idPenduduk;
    
    const namaSpan = document.getElementById('deleteAnggotaNama');
    if (namaSpan) namaSpan.textContent = nama;
    
    const deleteForm = document.getElementById('deleteAnggotaForm');
    if (deleteForm) {
  deleteForm.action = `{{ url('penduduk/kk') }}/${idPenduduk}`;
    }
    
    if (deleteAnggotaModal) {
        deleteAnggotaModal.classList.remove('hidden');
    }
}

window.closeDeleteAnggotaModal = function() {
    if (deleteAnggotaModal) {
        deleteAnggotaModal.classList.add('hidden');
        currentAnggotaId = null;
    }
}

window.editFromDetail = function() {
    closeModal();
    if (currentKKId) {
        setTimeout(() => {
            openModal('edit', currentKKId);
        }, 300);
    }
}

// Form submit handlers
function handleTambahAnggotaSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeTambahAnggotaModal();
            // Reload anggota data
            if (currentKKId) {
                loadAnggotaFromKK(currentKKId);
            }
            // Show success message
            showNotification('Anggota keluarga berhasil ditambahkan', 'success');
        } else {
            showNotification('Gagal menambahkan anggota', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

// Helper function to show notifications
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed bottom-4 right-4 bg-gradient-to-r ${
        type === 'success' ? 'from-green-500 to-green-600' : 'from-red-500 to-red-600'
    } text-white px-6 py-4 rounded-xl shadow-2xl flex items-center z-[9999]`;
    
    notification.innerHTML = `
        <div class="bg-white/20 rounded-full p-1 mr-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                    type === 'success' ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12'
                }"/>
            </svg>
        </div>
        <span class="font-medium">${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Attach form submit handler
document.addEventListener('DOMContentLoaded', function() {
    const tambahAnggotaForm = document.getElementById('tambahAnggotaForm');
    if (tambahAnggotaForm) {
        tambahAnggotaForm.addEventListener('submit', handleTambahAnggotaSubmit);
    }
    
    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalContainer && !modalContainer.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>
</x-layout>