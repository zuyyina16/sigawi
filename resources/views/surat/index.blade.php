{{-- resources/views/surat/index.blade.php --}}
<x-layout>
    <x-slot:title>Data Surat - SIGAWI Kota Cimahi</x-slot:title>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <!-- Header -->
        <div class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center text-sm text-gray-500 hover:text-gray-700">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>
                        <span class="text-gray-300">/</span>
                        <span class="text-sm font-medium text-gray-700">Data Surat</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div>
                        <h1
                            class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            Data Surat</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola data surat masuk dan keluar</p>
                    </div>
                </div>

                <!-- Filter Tabs -->
                <div class="flex gap-2">
                    <a href="{{ route('surat.index', ['tipe' => 'semua']) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-all
                              {{ request('tipe', 'semua') == 'semua' ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                        Semua
                    </a>
                    <a href="{{ route('surat.index', ['tipe' => 'masuk']) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-all
                              {{ request('tipe') == 'masuk' ? 'bg-green-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                            </svg>
                            Surat Masuk
                        </span>
                    </a>
                    <a href="{{ route('surat.index', ['tipe' => 'keluar']) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-all
                              {{ request('tipe') == 'keluar' ? 'bg-orange-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                            Surat Keluar
                        </span>
                    </a>
                </div>

                <button onclick="openModal('add')"
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Surat
                </button>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Surat</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $surat->total() }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Surat Masuk</p>
                            <p class="text-2xl font-bold text-green-600">{{ \App\Models\Surat::where('tipe', 'masuk')->count() }}</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Surat Keluar</p>
                            <p class="text-2xl font-bold text-orange-600">{{ \App\Models\Surat::where('tipe', 'keluar')->count() }}</p>
                        </div>
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jenis Surat</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $jenis_surat->count() }}</p>
                        </div>
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No. Surat</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pengirim/Tujuan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jenis Surat</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Penduduk</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIK</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Keterangan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($surat as $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                                            {{ $item->tipe == 'masuk' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                            {{ ucfirst($item->tipe) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            @if($item->tipe == 'masuk' && $item->suratMasuk)
                                                {{ $item->suratMasuk->no_surat }}
                                            @elseif($item->tipe == 'keluar' && $item->suratKeluar)
                                                {{ $item->suratKeluar->no_surat }}
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600">
                                            @if($item->tipe == 'masuk' && $item->suratMasuk)
                                                <span class="font-medium">Dari:</span> {{ $item->suratMasuk->pengirim }}
                                            @elseif($item->tipe == 'keluar' && $item->suratKeluar)
                                                <span class="font-medium">Kepada:</span> {{ $item->suratKeluar->tujuan }}
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->jenisSurat->nama_surat ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->penduduk->nama ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600">{{ $item->penduduk->nik ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600 max-w-xs truncate">
                                            {{ $item->keterangan ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <button onclick="openModal('delete', {{ $item->id_surat }}, '{{ $item->jenisSurat->nama_surat ?? 'Surat' }}')"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-gray-500">Belum ada data surat</p>
                                        <button onclick="openModal('add')" class="mt-2 text-sm text-blue-600 hover:underline">
                                            Tambah data baru
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($surat->hasPages())
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        {{ $surat->appends(request()->query())->links() }}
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

            <!-- Add Modal -->
            <div id="addModal" class="hidden relative bg-white rounded-2xl w-full max-w-2xl transform transition-all scale-95 opacity-0 animate-modal-show">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl p-6">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tambah Surat Baru</h3>
                                <p class="text-sm text-blue-100 mt-1">Lengkapi data surat dengan benar</p>
                            </div>
                        </div>
                        <button type="button" onclick="closeModal()" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('surat.store') }}" method="POST" class="p-6" id="formTambahSurat">
                    @csrf
                    
                    <!-- Tampilkan error validasi -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex">
                                <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <h4 class="text-sm font-medium text-red-800">Terjadi kesalahan:</h4>
                                    <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Grid Layout untuk form -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Tipe Surat -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Tipe Surat <span class="text-red-500">*</span></label>
                            <div class="flex gap-4">
                                <label class="flex-1 relative">
                                    <input type="radio" name="tipe" value="masuk" class="peer hidden" required>
                                    <div class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-gray-300 transition-all">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="block font-medium text-gray-900">Surat Masuk</span>
                                            <span class="text-xs text-gray-500">Surat yang diterima</span>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex-1 relative">
                                    <input type="radio" name="tipe" value="keluar" class="peer hidden" required>
                                    <div class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:border-gray-300 transition-all">
                                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="block font-medium text-gray-900">Surat Keluar</span>
                                            <span class="text-xs text-gray-500">Surat yang dikirim</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Jenis Surat -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Surat <span class="text-red-500">*</span>
                            </label>
                            <select name="id_jenis" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih jenis surat</option>
                                @foreach ($jenis_surat as $jenis)
                                    <option value="{{ $jenis->id_jenis }}" {{ old('id_jenis') == $jenis->id_jenis ? 'selected' : '' }}>
                                        {{ $jenis->nama_surat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- No Surat -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                No. Surat <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="no_surat" value="{{ old('no_surat') }}" 
                                placeholder="Contoh: 001/SM/2024"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>

                        <!-- Field dinamis untuk masuk/keluar -->
                        <div id="field_masuk" class="hidden col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pengirim <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="pengirim" value="{{ old('pengirim') }}" 
                                placeholder="Masukkan nama pengirim"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div id="field_keluar" class="hidden col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tujuan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="tujuan" value="{{ old('tujuan') }}" 
                                placeholder="Masukkan tujuan surat"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Penduduk -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Penduduk <span class="text-red-500">*</span>
                            </label>
                            <select name="id_penduduk" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih penduduk</option>
                                @foreach ($penduduk as $p)
                                    <option value="{{ $p->id_penduduk }}" {{ old('id_penduduk') == $p->id_penduduk ? 'selected' : '' }}>
                                        {{ $p->nama }} - {{ $p->nik }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tanggal -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Surat <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal" value="{{ old('tanggal') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Keterangan -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="keterangan" rows="3" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                placeholder="Masukkan keterangan">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    <!-- Informasi tambahan -->
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-xs text-blue-700">Field dengan tanda <span class="text-red-500">*</span> wajib diisi</p>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal()"
                            class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg font-medium">
                            Simpan Surat
                        </button>
                    </div>
                </form>
            </div>

            <!-- Delete Modal -->
            <div id="deleteModal" class="hidden relative bg-white rounded-2xl w-full max-w-md transform transition-all scale-95 opacity-0 animate-modal-show">
                <div class="p-6 text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Hapus Surat</h3>
                    <p class="text-gray-500 mb-6">
                        Yakin ingin menghapus surat 
                        <span id="deleteNama" class="font-semibold text-gray-900 block mt-1 text-lg"></span>?
                    </p>
                    <p class="text-sm text-red-500 mb-6 bg-red-50 p-3 rounded-lg">
                        <span class="flex items-center justify-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Tindakan ini tidak dapat dibatalkan
                        </span>
                    </p>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                                Batal
                            </button>
                            <button type="submit"
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 transition-all shadow-lg font-medium">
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
            animation: modalShow 0.2s ease-out forwards;
        }
    </style>

    <!-- Notifikasi -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            class="fixed bottom-4 right-4 bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg">
            {{ session('error') }}
        </div>
    @endif

    <script>
        const modalContainer = document.getElementById('modalContainer');
        const addModal = document.getElementById('addModal');
        const deleteModal = document.getElementById('deleteModal');

        function openModal(type, id = null, nama = null) {
            // Hide all modals
            addModal.classList.add('hidden');
            deleteModal.classList.add('hidden');

            if (type === 'add') {
                addModal.classList.remove('hidden');
                
                // Reset form jika ada
                const form = document.getElementById('formTambahSurat');
                if (form) form.reset();
                
            } else if (type === 'delete' && id) {
                document.getElementById('deleteNama').textContent = nama || '';
                document.getElementById('deleteForm').action = '/surat/' + id;
                deleteModal.classList.remove('hidden');
            }

            modalContainer.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modalContainer.classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close modal when clicking overlay
        const overlay = document.querySelector('#modalContainer > div > div:first-child');
        if (overlay) {
            overlay.addEventListener('click', closeModal);
        }

        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modalContainer.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Tampilkan field berdasarkan tipe surat
        document.querySelectorAll('input[name="tipe"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const fieldMasuk = document.getElementById('field_masuk');
                const fieldKeluar = document.getElementById('field_keluar');
                
                if (this.value === 'masuk') {
                    fieldMasuk.classList.remove('hidden');
                    fieldKeluar.classList.add('hidden');
                    
                    // Set required attributes
                    document.querySelector('input[name="pengirim"]').required = true;
                    document.querySelector('input[name="tujuan"]').required = false;
                    document.querySelector('input[name="tujuan"]').value = '';
                    
                } else if (this.value === 'keluar') {
                    fieldMasuk.classList.add('hidden');
                    fieldKeluar.classList.remove('hidden');
                    
                    // Set required attributes
                    document.querySelector('input[name="pengirim"]').required = false;
                    document.querySelector('input[name="tujuan"]').required = true;
                    document.querySelector('input[name="pengirim"]').value = '';
                }
            });
        });

        // Cek apakah ada old value untuk tipe
        @if(old('tipe'))
            document.querySelectorAll('input[name="tipe"]').forEach(radio => {
                if (radio.value === '{{ old('tipe') }}') {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change'));
                }
            });
        @endif
    </script>
</x-layout>