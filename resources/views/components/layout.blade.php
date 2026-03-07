<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIGAWI') }} - Sistem Informasi Warga Digital</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Custom Scrollbar - ultra thin */
        ::-webkit-scrollbar {
            width: 3px;
            height: 3px;
        }
        
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 30px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
        
        /* Base animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-5px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        /* Menu items dengan animasi */
        .menu-item {
            font-weight: 400;
            font-size: 0.9rem;
            padding: 0.5rem 0.9rem;
            border-radius: 40px;
            color: #4b5563;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
            margin-bottom: 2px;
            animation: slideIn 0.3s ease-out;
        }
        
        .menu-item:hover {
            background-color: #f8fafc;
            color: #3b82f6;
            border-color: #e2e8f0;
            transform: translateX(3px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }
        
        .menu-item.active {
            background: linear-gradient(90deg, #f0f9ff, #ffffff);
            color: #3b82f6;
            border-color: #bfdbfe;
            box-shadow: 0 2px 12px rgba(59, 130, 246, 0.08);
        }
        
        .menu-item i {
            color: #94a3b8;
            font-size: 0.9rem;
            width: 1.5rem;
            transition: all 0.2s ease;
        }
        
        .menu-item:hover i,
        .menu-item.active i {
            color: #3b82f6;
            transform: scale(1.05);
        }
        
        /* Submenu items */
        .submenu-item {
            font-size: 0.85rem;
            padding: 0.4rem 0.9rem 0.4rem 2.7rem;
            color: #64748b;
            border-radius: 40px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            margin-bottom: 1px;
            animation: slideIn 0.3s ease-out;
            animation-delay: calc(var(--index) * 0.03s);
        }
        
        .submenu-item:hover {
            background-color: #f8fafc;
            color: #3b82f6;
            border-color: #e2e8f0;
            transform: translateX(3px);
        }
        
        .submenu-item.active {
            color: #3b82f6;
            background-color: #f0f9ff;
            border-color: #bfdbfe;
        }
        
        /* Section titles */
        .menu-section {
            font-size: 0.65rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #a0aec0;
            padding: 1.2rem 0.9rem 0.3rem 0.9rem;
            animation: fadeIn 0.4s ease-out;
        }
        
        /* Icons */
        .menu-icon {
            width: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Badges */
        .menu-badge {
            background-color: #f1f4f9;
            color: #64748b;
            font-size: 0.6rem;
            font-weight: 500;
            padding: 0.15rem 0.5rem;
            border-radius: 30px;
            margin-left: auto;
            transition: all 0.2s ease;
        }
        
        .menu-item:hover .menu-badge {
            background-color: #e2e8f0;
            transform: scale(1.05);
        }
        
        /* Shadows ultra thin */
        .shadow-extra-light {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }
        
        /* Search container dengan radius oval penuh */
        .search-container {
            position: relative;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }
        
        .search-input {
            width: 100%;
            padding: 0.6rem 1.2rem 0.6rem 2.8rem;
            background-color: #f8fafc;
            border: 1px solid #e9eef2;
            border-radius: 40px;
            font-size: 0.85rem;
            color: #334155;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
            letter-spacing: 0.2px;
        }
        
        .search-input::placeholder {
            color: #94a3b8;
            font-weight: 300;
            font-size: 0.8rem;
        }
        
        .search-input:hover {
            background-color: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.02);
        }
        
        .search-input:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.08);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.8rem;
            transition: all 0.2s ease;
            pointer-events: none;
        }
        
        .search-container:focus-within .search-icon {
            color: #3b82f6;
            transform: translateY(-50%) scale(1.05);
        }
        
        .search-shortcut {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            padding: 0.15rem 0.5rem;
            font-size: 0.6rem;
            color: #94a3b8;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }
        
        .search-container:focus-within .search-shortcut {
            border-color: #3b82f6;
            color: #3b82f6;
            background: #f0f9ff;
        }
        
        /* Search results dengan radius oval */
        .search-results {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: white;
            border-radius: 24px;
            border: 1px solid #edf2f7;
            box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.05);
            z-index: 50;
            max-height: 360px;
            overflow-y: auto;
            padding: 8px;
            backdrop-filter: blur(5px);
            animation: scaleIn 0.2s ease-out;
        }
        
        .search-result-item {
            padding: 0.6rem 1rem;
            border-radius: 30px;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            border: 1px solid transparent;
            margin-bottom: 2px;
            animation: fadeIn 0.3s ease-out;
            animation-delay: calc(var(--delay) * 0.05s);
        }
        
        .search-result-item:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            transform: translateX(3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }
        
        .search-result-icon {
            width: 32px;
            height: 32px;
            background: #f1f4f9;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .search-result-item:hover .search-result-icon {
            background: #ffffff;
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }
        
        .search-result-icon i {
            color: #64748b;
            font-size: 0.8rem;
            transition: all 0.2s ease;
        }
        
        .search-result-item:hover .search-result-icon i {
            color: #3b82f6;
        }
        
        .search-result-category {
            font-size: 0.6rem;
            background: #f1f4f9;
            padding: 0.2rem 0.6rem;
            border-radius: 30px;
            color: #64748b;
            transition: all 0.2s ease;
        }
        
        .search-result-item:hover .search-result-category {
            background: #e2e8f0;
            color: #334155;
        }
        
        /* Profile button dengan animasi */
        .profile-button {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 0.5rem 0.3rem 0.3rem;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 40px;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .profile-button:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            transform: scale(1.02);
        }
        
        .profile-avatar {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
            font-weight: 500;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
        }
        
        .profile-button:hover .profile-avatar {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }
        
        /* Icon buttons */
        .icon-button {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 40px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
            position: relative;
        }
        
        .icon-button:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            transform: scale(1.05);
        }
        
        .icon-button i {
            color: #94a3b8;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        
        .icon-button:hover i {
            color: #3b82f6;
        }
        
        .badge-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 6px;
            height: 6px;
            border-radius: 30px;
            background: #ef4444;
            border: 1px solid white;
            animation: pulse 1.5s ease-in-out infinite;
        }
        
        /* Dropdown animations */
        .dropdown-menu {
            background: white;
            border-radius: 24px;
            border: 1px solid #edf2f7;
            box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.05);
            padding: 6px;
            min-width: 200px;
            animation: scaleIn 0.2s ease-out;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            margin-bottom: 2px;
        }
        
        .dropdown-item:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            transform: translateX(3px);
        }
        
        .dropdown-item i {
            color: #94a3b8;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover i {
            color: #3b82f6;
        }
        
        /* Chevron animation */
        .chevron-icon {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .chevron-icon.rotate-90 {
            transform: rotate(90deg);
        }
        
        /* Hide scrollbar for search results */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="font-['Inter'] antialiased bg-white" 
      x-data="{ 
          searchQuery: '',
          searchResults: [],
          showSearchResults: false,
          allMenuItems: [
              // Dashboard
              { name: 'Dashboard', icon: 'fa-home', category: 'Dashboard', url: '/dashboard', keywords: 'home utama beranda' },
              
              // Data Penduduk
              { name: 'Data Penduduk', icon: 'fa-users', category: 'Data Penduduk', url: '/penduduk', keywords: 'penduduk warga penduduk data' },
              { name: 'Kartu Keluarga', icon: 'fa-address-card', category: 'Data Penduduk', url: '/kartu-keluarga', keywords: 'kk keluarga kartu' },
              { name: 'Foto Penduduk', icon: 'fa-camera', category: 'Data Penduduk', url: '/foto-penduduk', keywords: 'foto gambar penduduk' },
              { name: 'Status Penduduk', icon: 'fa-flag', category: 'Data Penduduk', url: '/status-penduduk', keywords: 'status penduduk' },
              
              // Dokumen
              { name: 'Data Dokumen', icon: 'fa-folder', category: 'Dokumen', url: '/dokumen', keywords: 'dokumen file arsip' },
              { name: 'Jenis Dokumen', icon: 'fa-tags', category: 'Dokumen', url: '/jenis-dokumen', keywords: 'jenis kategori dokumen master' },
              
              // Kejadian
              { name: 'Kelahiran', icon: 'fa-baby', category: 'Kejadian', url: '/kelahiran', keywords: 'lahir bayi kelahiran' },
              { name: 'Kematian', icon: 'fa-cross', category: 'Kejadian', url: '/kematian', keywords: 'mati meninggal kematian' },
              { name: 'Pindah', icon: 'fa-truck-moving', category: 'Kejadian', url: '/pindah', keywords: 'pindah domisili' },
              { name: 'Kehilangan', icon: 'fa-question-circle', category: 'Kejadian', url: '/kehilangan', keywords: 'hilang kehilangan' },
              { name: 'Riwayat Kejadian', icon: 'fa-history', category: 'Kejadian', url: '/riwayat-kejadian', keywords: 'history riwayat log' },
              
              // Surat
              { name: 'Buat Surat', icon: 'fa-plus-circle', category: 'Surat', url: '/surat/buat', keywords: 'buat surat baru' },
              { name: 'Data Surat', icon: 'fa-file-alt', category: 'Surat', url: '/surat', keywords: 'surat data' },
              { name: 'Surat Masuk', icon: 'fa-inbox', category: 'Surat', url: '/surat-masuk', keywords: 'masuk surat' },
              { name: 'Surat Keluar', icon: 'fa-outbox', category: 'Surat', url: '/surat-keluar', keywords: 'keluar surat' },
              { name: 'Jenis Surat', icon: 'fa-tag', category: 'Surat', url: '/jenis-surat', keywords: 'jenis kategori surat master' },
              
              // Wilayah
              { name: 'Data RW', icon: 'fa-layer-group', category: 'Wilayah', url: '/rw', keywords: 'rw wilayah' },
              { name: 'Data RT', icon: 'fa-grid-2', category: 'Wilayah', url: '/rt', keywords: 'rt wilayah' },
              { name: 'Data Alamat', icon: 'fa-map-pin', category: 'Wilayah', url: '/alamat', keywords: 'alamat lokasi' },
              
              // User & Hak Akses
              { name: 'Data User', icon: 'fa-users-cog', category: 'Manajemen', url: '/user', keywords: 'user pengguna' },
              { name: 'Role / Hak Akses', icon: 'fa-shield-alt', category: 'Manajemen', url: '/role', keywords: 'role hak akses permission' },
              { name: 'Log Aktivitas', icon: 'fa-history', category: 'Manajemen', url: '/log', keywords: 'log aktivitas history' },
              
              // Master Data
              { name: 'Agama', icon: 'fa-pray', category: 'Master Data', url: '/master/agama', keywords: 'agama religion' },
              { name: 'Pekerjaan', icon: 'fa-briefcase', category: 'Master Data', url: '/master/pekerjaan', keywords: 'pekerjaan job' },
              { name: 'Pendidikan', icon: 'fa-graduation-cap', category: 'Master Data', url: '/master/pendidikan', keywords: 'pendidikan school' },
              { name: 'Status Perkawinan', icon: 'fa-heart', category: 'Master Data', url: '/master/status-kawin', keywords: 'kawin nikah status' },
              { name: 'Hubungan Keluarga', icon: 'fa-link', category: 'Master Data', url: '/master/hubungan', keywords: 'hubungan keluarga' },
              { name: 'Jenis Kejadian', icon: 'fa-exclamation-triangle', category: 'Master Data', url: '/master/jenis-kejadian', keywords: 'jenis kejadian' },
              
              // Laporan
              { name: 'Laporan Penduduk', icon: 'fa-file-alt', category: 'Laporan', url: '/laporan/penduduk', keywords: 'laporan penduduk report' },
              { name: 'Laporan Kejadian', icon: 'fa-calendar-alt', category: 'Laporan', url: '/laporan/kejadian', keywords: 'laporan kejadian report' },
              { name: 'Laporan Surat', icon: 'fa-envelope', category: 'Laporan', url: '/laporan/surat', keywords: 'laporan surat report' },
              { name: 'Export PDF', icon: 'fa-file-pdf', category: 'Laporan', url: '/export/pdf', keywords: 'export pdf cetak' },
              { name: 'Export Excel', icon: 'fa-file-excel', category: 'Laporan', url: '/export/excel', keywords: 'export excel xls' },
              
              // Pengaturan
              { name: 'Setting Aplikasi', icon: 'fa-sliders-h', category: 'Pengaturan', url: '/pengaturan/aplikasi', keywords: 'setting aplikasi config' },
              { name: 'Logo', icon: 'fa-image', category: 'Pengaturan', url: '/pengaturan/logo', keywords: 'logo gambar' },
              { name: 'Profil RW', icon: 'fa-address-card', category: 'Pengaturan', url: '/pengaturan/profil-rw', keywords: 'profil rw desa' }
          ]
      }"
      x-init="
          $watch('searchQuery', value => {
              if (value.length > 0) {
                  const query = value.toLowerCase();
                  searchResults = allMenuItems.filter(item => 
                      item.name.toLowerCase().includes(query) || 
                      item.category.toLowerCase().includes(query) ||
                      item.keywords.toLowerCase().includes(query)
                  ).slice(0, 6);
                  showSearchResults = true;
              } else {
                  searchResults = [];
                  showSearchResults = false;
              }
          });
          
          document.addEventListener('click', (e) => {
              if (!e.target.closest('.search-container')) {
                  showSearchResults = false;
              }
          });
          
          document.addEventListener('keydown', (e) => {
              if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                  e.preventDefault();
                  $refs.searchInput.focus();
              }
              if (e.key === 'Escape') {
                  showSearchResults = false;
                  searchQuery = '';
                  $refs.searchInput.blur();
              }
          });
      ">
    
    <!-- Top Navigation -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-sm transition-all duration-200 hover:shadow-md hover:scale-105">
                        <span class="text-white font-medium text-sm">S</span>
                    </div>
                    <span class="font-medium text-gray-700 text-sm hidden md:block">SIGAWI</span>
                </div>
                
                <!-- Search Bar - Oval design -->
                <div class="search-container flex-1 max-w-md mx-auto">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           x-ref="searchInput"
                           x-model="searchQuery"
                           @focus="showSearchResults = searchQuery.length > 0"
                           placeholder="Cari menu atau data..." 
                           class="search-input">
                    <span class="search-shortcut">⌘K</span>
                    
                    <!-- Search Results -->
                    <div x-show="showSearchResults && searchResults.length > 0"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         class="search-results hide-scrollbar">
                        <template x-for="(result, index) in searchResults" :key="index">
                            <a :href="result.url" class="search-result-item" :style="'--delay: ' + (index + 1)">
                                <div class="search-result-icon">
                                    <i :class="'fas ' + result.icon"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-medium text-gray-700" x-text="result.name"></span>
                                        <span class="search-result-category" x-text="result.category"></span>
                                    </div>
                                    <p class="text-[9px] text-gray-400 mt-0.5" x-text="'Buka menu ' + result.category"></p>
                                </div>
                                <i class="fas fa-arrow-right text-[8px] text-gray-300 transition-all group-hover:text-blue-500 group-hover:translate-x-1"></i>
                            </a>
                        </template>
                        
                        <!-- No results -->
                        <div x-show="searchResults.length === 0 && searchQuery.length > 0" 
                             class="p-4 text-center">
                            <div class="w-12 h-12 bg-gray-50 rounded-full mx-auto mb-2 flex items-center justify-center">
                                <i class="fas fa-search text-gray-300"></i>
                            </div>
                            <p class="text-xs text-gray-400">Tidak ada menu yang ditemukan</p>
                            <p class="text-[9px] text-gray-300 mt-1">Coba kata kunci lain</p>
                        </div>
                    </div>
                </div>
                
                <!-- Right Navigation -->
                <div class="flex items-center space-x-1">
                    <!-- Notifications -->
                    <button class="icon-button">
                        <i class="fas fa-bell"></i>
                        <span class="badge-dot"></span>
                    </button>
                    
                    <!-- Messages -->
                    <button class="icon-button">
                        <i class="fas fa-envelope"></i>
                        <span class="badge-dot" style="background: #3b82f6;"></span>
                    </button>
                    
                    <!-- Profile -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="profile-button">
                            <div class="profile-avatar">
                                AD
                            </div>
                            <i class="fas fa-chevron-down text-[8px] text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        
                        <!-- Profile Dropdown -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             class="absolute right-0 mt-2 dropdown-menu z-50">
                            <div class="px-3 py-2 border-b border-gray-100">
                                <p class="text-xs font-medium text-gray-700">Admin Desa</p>
                                <p class="text-[9px] text-gray-400 mt-0.5">admin@desa.id</p>
                            </div>
                            
                            <div class="mt-1">
                                <a href="#" class="dropdown-item flex items-center space-x-2">
                                    <i class="fas fa-user w-3.5 text-gray-400 text-[10px]"></i>
                                    <span class="text-xs">Profil Saya</span>
                                </a>
                                <a href="#" class="dropdown-item flex items-center space-x-2">
                                    <i class="fas fa-cog w-3.5 text-gray-400 text-[10px]"></i>
                                    <span class="text-xs">Pengaturan</span>
                                </a>
                                <a href="#" class="dropdown-item flex items-center space-x-2">
                                    <i class="fas fa-shield-alt w-3.5 text-gray-400 text-[10px]"></i>
                                    <span class="text-xs">Keamanan</span>
                                </a>
                                <hr class="my-1 border-gray-100">
                                <button class="dropdown-item flex items-center space-x-2 text-red-500 w-full">
                                    <i class="fas fa-sign-out-alt w-3.5 text-[10px]"></i>
                                    <span class="text-xs">Keluar</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex">
        <!-- Sidebar -->
      <aside class="w-56 bg-white border-r border-gray-100 h-[calc(100vh-4rem)] sticky top-16 overflow-y-auto">
<div class="p-2">

    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}" class="menu-item flex items-center space-x-2">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
    </a>

    <!-- ================= DATA PENDUDUK ================= -->
    <div x-data="{ open:false }" class="mb-0.5">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-users"></i>
                <span>Data Penduduk</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('data_penduduk.index') }}" class="submenu-item block">Penduduk</a>
            <a href="{{ route('kk.index') }}" class="submenu-item block">Kartu Keluarga</a>
            <a href="{{ route('foto_penduduk.index') }}" class="submenu-item block">Foto Penduduk</a>
            <a href="{{ route('hubungan_keluarga.index') }}" class="submenu-item block">Hubungan Keluarga</a>
        </div>
    </div>


    <!-- ================= DOKUMEN ================= -->
    <div x-data="{ open:false }" class="mb-0.5">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-folder-open"></i>
                <span>Dokumen</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('dokumen.index') }}" class="submenu-item block">Data Dokumen</a>
            <a href="{{ route('jenis_dokumen.index') }}" class="submenu-item block">Jenis Dokumen</a>
        </div>
    </div>


    <!-- ================= KEJADIAN ================= -->
    <div x-data="{ open:false }" class="mb-0.5">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-calendar-alt"></i>
                <span>Kejadian</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('kelahiran.index') }}" class="submenu-item block">Kelahiran</a>
            <a href="{{ route('kematian.index') }}" class="submenu-item block">Kematian</a>
            <a href="{{ route('penduduk_keluar.index') }}" class="submenu-item block">Pindah</a>
            <a href="{{ route('kehilangan.index') }}" class="submenu-item block">Kehilangan</a>
            <a href="" class="submenu-item block">Riwayat Kejadian</a>
        </div>
    </div>


    <!-- ================= SURAT ================= -->
    <div x-data="{ open:false }" class="mb-0.5">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-envelope"></i>
                <span>Surat</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('surat.index') }}" class="submenu-item block">Data Surat</a>
            <a href="{{ route('surat_masuk.index') }}" class="submenu-item block">Surat Masuk</a>
            <a href="{{ route('surat_keluar.index') }}" class="submenu-item block">Surat Keluar</a>
            <a href="{{ route('jenis_surat.index') }}" class="submenu-item block">Jenis Surat</a>
        </div>
    </div>


    <!-- ================= WILAYAH ================= -->
    <div x-data="{ open:false }" class="mb-0.5">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-map-marked-alt"></i>
                <span>Wilayah</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('provinsi.index') }}" class="submenu-item block">Provinsi</a>
            <a href="{{ route('kabupaten.index') }}" class="submenu-item block">Kabupaten \ Kota</a>
            <a href="{{ route('kecamatan.index') }}" class="submenu-item block">Kecamatan</a>
            <a href="{{ route('desa_kelurahan.index') }}" class="submenu-item block">Desa Dan Kelurahan</a>
            <a href="{{ route('rw.index') }}" class="submenu-item block">RW</a>
            <a href="{{ route('rt.index') }}" class="submenu-item block">RT</a>
        
        </div>
    </div>


    <!-- ================= MANAJEMEN ================= -->
    <div class="menu-section">MANAJEMEN</div>

    <div x-data="{ open:false }">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-user-cog"></i>
                <span>User</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('user') }}" class="submenu-item block">Data User</a>
            <a href="{{ route('role.index') }}" class="submenu-item block">Role</a>
            <a href="{{ route('log_aktivitas') }}" class="submenu-item block">Log Aktivitas</a>
        </div>
    </div>


    <!-- ================= MASTER DATA ================= -->
    <div x-data="{ open:false }">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-database"></i>
                <span>Master Data</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="{{ route('agama.index') }}" class="submenu-item block">Agama</a>
            <a href="{{ route('pekerjaan.index') }}" class="submenu-item block">Pekerjaan</a>
            <a href="{{ route('pendidikan.index') }}" class="submenu-item block">Pendidikan</a>
            <a href="{{ route('status_kawin.index') }}" class="submenu-item block">Status Kawin</a>
            <a href="{{ route('jenis_kejadian.index') }}" class="submenu-item block">Jenis Kejadian</a>
        </div>
    </div>


    <!-- ================= LAPORAN ================= -->
    <div x-data="{ open:false }">
        <button @click="open=!open" class="menu-item w-full flex justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan</span>
            </div>
            <i class="fas fa-chevron-right text-[8px]" :class="{ 'rotate-90':open }"></i>
        </button>

        <div x-show="open" x-collapse>
            <a href="" class="submenu-item block">Laporan Penduduk</a>
            <a href="" class="submenu-item block">Laporan Bulanan</a>
            <a href="" class="submenu-item block">Statistik</a>
        </div>
    </div>


    <!-- ================= PENGATURAN ================= -->
    <div class="menu-section">PENGATURAN</div>

    <a href="{{ route('setting_aplikasi') }}" class="menu-item flex items-center space-x-2">
        <i class="fas fa-cog"></i>
        <span>Setting Aplikasi</span>
    </a>

</div>
</aside>


        <!-- Main Content -->
        <main class="flex-1 p-5 bg-white">
            @if (isset($header))
                <div class="mb-4">
                    {{ $header }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>


</body>
</html>