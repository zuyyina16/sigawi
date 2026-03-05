{{-- resources/views/foto_penduduk/index.blade.php --}}
<x-layout>
    <x-slot:title>Foto Penduduk - SIGAWI Kota Cimahi</x-slot:title>

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard') }}" class="flex items-center text-sm text-gray-500 hover:text-gray-700">
                            Dashboard
                        </a>
                        <span class="text-gray-300">/</span>
                        <span class="text-sm font-medium text-gray-700">Foto Penduduk</span>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Data Foto Penduduk</h1>
                        <p class="text-sm text-gray-500 mt-1">Kelola foto-foto penduduk</p>
                    </div>
                </div>
                
                <button onclick="showModal('add')" 
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Foto
                </button>
            </div>

            <!-- Search Card -->
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <form action="{{ route('foto_penduduk.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan nama atau hubungan..." 
                               class="w-full pl-4 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2.5 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700">
                            Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('foto_penduduk.index') }}" class="px-4 py-2.5 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600">Foto</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600">Nama Penduduk</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600">Hubungan Keluarga</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($penduduk as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ Storage::url($item->file_foto) }}" alt="Foto" class="w-12 h-12 rounded-lg object-cover">
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $item->penduduk->nama_lengkap ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $item->penduduk->hubungan->nama_hubungan ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('foto_penduduk.download', $item->id_foto) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg transition-colors" title="Download">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </a>
                                    <button onclick="showModal('edit', {{ $item->id_foto }}, {{ $item->penduduk->id_penduduk ?? 'null' }}, '{{ Storage::url($item->file_foto) }}')" 
                                            class="p-2 text-green-600 hover:bg-green-600 hover:text-white rounded-lg transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button onclick="showModal('delete', {{ $item->id_foto }})" 
                                            class="p-2 text-red-600 hover:bg-red-600 hover:text-white rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-500">Belum ada data foto penduduk</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(method_exists($penduduk, 'links'))
            <div class="mt-4">
                {{ $penduduk->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Overlay -->
    <div id="modalOverlay" class="fixed inset-0 bg-black/50 hidden z-50"></div>

    <!-- Modal Container -->
    <div id="modalContainer" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">

            <!-- Add Modal -->
            <div id="addModal" class="hidden bg-white rounded-xl w-full max-w-md">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Tambah Foto Penduduk</h3>
                        <button onclick="hideModal()" class="text-gray-400 hover:text-gray-600">✕</button>
                    </div>
                    
                    <form action="{{ route('foto_penduduk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Penduduk</label>
                            <select name="id_penduduk" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="">Pilih penduduk</option>
                                @foreach(App\Models\Penduduk::with('hubunganKeluarga')->get() as $pdd)
                                    <option value="{{ $pdd->id_penduduk }}">
                                        {{ $pdd->nama_lengkap }} ({{ $pdd->hubunganKeluarga->nama_hubungan ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                            <input type="file" name="file_foto" accept="image/*" class="w-full" required>
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maks: 2MB</p>
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="hideModal()" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="hidden bg-white rounded-xl w-full max-w-md">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Edit Foto Penduduk</h3>
                        <button onclick="hideModal()" class="text-gray-400 hover:text-gray-600">✕</button>
                    </div>
                    
                    <form id="editForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Penduduk</label>
                            <select name="id_penduduk" id="editPenduduk" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                @foreach(App\Models\Penduduk::with('hubunganKeluarga')->get() as $pdd)
                                    <option value="{{ $pdd->id_penduduk }}">
                                        {{ $pdd->nama_lengkap }} ({{ $pdd->hubunganKeluarga->nama_hubungan ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini</label>
                            <img id="currentFoto" src="" alt="Current" class="w-20 h-20 rounded-lg object-cover mb-2">
                            <input type="file" name="file_foto" accept="image/*" class="w-full">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti foto</p>
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="hideModal()" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Modal -->
            <div id="deleteModal" class="hidden bg-white rounded-xl w-full max-w-md">
                <div class="p-6 text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Hapus Foto</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Yakin ingin menghapus foto ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                    
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="hideModal()" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Notification -->
    @if(session('success'))
    <div class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="fixed bottom-4 right-4 bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg">
        {{ session('error') }}
    </div>
    @endif

    <script>
        // Simple modal functions
        const overlay = document.getElementById('modalOverlay');
        const container = document.getElementById('modalContainer');
        const modals = {
            add: document.getElementById('addModal'),
            edit: document.getElementById('editModal'),
            delete: document.getElementById('deleteModal')
        };

        function showModal(type, id = null, idPenduduk = null, foto = null) {
            // Hide all modals
            Object.values(modals).forEach(m => m.classList.add('hidden'));

            // Show selected modal
            if (type === 'add') {
                modals.add.classList.remove('hidden');
            } 
            else if (type === 'edit') {
                document.getElementById('editPenduduk').value = idPenduduk || '';
                document.getElementById('currentFoto').src = foto || 'https://via.placeholder.com/80';
                document.getElementById('editForm').action = '/foto_penduduk/' + id;
                modals.edit.classList.remove('hidden');
            } 
            else if (type === 'delete') {
                document.getElementById('deleteForm').action = '/foto_penduduk/' + id;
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

        // Close modal when clicking overlay
        overlay.addEventListener('click', hideModal);

        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !overlay.classList.contains('hidden')) {
                hideModal();
            }
        });
    </script>
</x-layout>