{{-- resources/views/dashboard/index.blade.php --}}
<x-layout>
    <x-slot:title>Dashboard RW 06 Kampung Sukamaju - Kelurahan Padasuka Kecamatan Cimahi Tengah</x-slot:title>

    <div class="min-h-screen bg-white" 
         x-data="dashboardRW()"
         x-init="init(); initCharts(); initRealTimeUpdates(); initMap()"
         @resize.window="handleResize">
        
        <!-- Premium Header -->
        <div class="bg-white border-b border-gray-200 shadow-sm mb-6 rounded-b-2xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 rounded-b-xl">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <!-- Left Section -->
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-gray-100 rounded-2xl">
                            <svg class="w-8 h-8 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center space-x-3">
                                <h1 class="text-3xl font-bold text-gray-900">
                                    Dashboard RW 06 Kampung Sukamaju
                                </h1>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                    RW 06
                                </span>
                            </div>
                            <div class="flex items-center space-x-3 mt-1">
                                <p class="text-gray-600">Kelurahan Padasuka, Kecamatan Cimahi Tengah, Kota Cimahi</p>
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                <div class="flex items-center text-gray-600 text-sm">
                                    <span class="relative flex h-2 w-2 mr-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                    </span>
                                    Sistem Online
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Selamat datang kembali, 
                                <span class="font-semibold">{{ Auth::user()->name ?? 'Ketua RW 06' }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="flex items-center space-x-6">
                        <!-- Weather Widget -->
                        <div class="flex items-center space-x-3 bg-gray-50 rounded-2xl px-4 py-2 border border-gray-200">
                            <i class="fas fa-sun text-2xl text-yellow-500"></i>
                            <div>
                                <p class="text-xs text-gray-500">Cuaca Cimahi</p>
                                <p class="text-sm font-semibold text-gray-900" x-text="weather.temperature + '°C'"></p>
                            </div>
                        </div>

                        <!-- RT Status -->
                        <div class="flex items-center space-x-3 bg-gray-50 rounded-2xl px-4 py-2 border border-gray-200">
                            <i class="fas fa-layer-group text-2xl text-green-500"></i>
                            <div>
                                <p class="text-xs text-gray-500">RT Aktif</p>
                                <p class="text-sm font-semibold text-gray-900" x-text="rtAktif + '/' + totalRT"></p>
                            </div>
                        </div>

                        <!-- Last Sync -->
                        <div class="flex items-center space-x-3 bg-gray-50 rounded-2xl px-4 py-2 border border-gray-200">
                            <i class="fas fa-sync-alt text-2xl text-blue-500" :class="{ 'animate-spin': syncing }"></i>
                            <div>
                                <p class="text-xs text-gray-500">Update Terakhir</p>
                                <p class="text-sm font-semibold text-gray-900" x-text="lastSync"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats Row -->
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mt-6">
                    <template x-for="stat in quickStats" :key="stat.label">
                        <div class="bg-gray-50 rounded-xl px-3 py-2 border border-gray-200">
                            <p class="text-xs text-gray-500" x-text="stat.label"></p>
                            <p class="text-lg font-bold text-gray-900" x-text="stat.value"></p>
                            <p class="text-xs" :class="stat.trend > 0 ? 'text-green-600' : 'text-red-600'">
                                <i :class="stat.trend > 0 ? 'fas fa-arrow-up' : 'fas fa-arrow-down'"></i>
                                <span x-text="Math.abs(stat.trend) + '%'"></span>
                            </p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            <!-- KPI Cards per RT -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <template x-for="(card, index) in kpiCards" :key="index">
                    <div class="group relative bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-500 hover:-translate-y-1 overflow-hidden"
                         @mouseenter="card.hover = true" 
                         @mouseleave="card.hover = false">
                        
                        <!-- Animated Background -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-gray-50/50 to-transparent"
                             :class="{ 'translate-x-full': !card.hover }"
                             style="transition: transform 1s ease-in-out;"></div>
                        
                        <!-- Decorative Elements -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gray-100 opacity-30 rounded-full -mr-16 -mt-16"></div>
                        
                        <div class="relative z-10">
                            <!-- Header -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 rounded-xl" :class="card.bgColor">
                                    <i :class="card.icon + ' text-2xl ' + card.textColor"></i>
                                </div>
                                <span class="text-sm font-medium px-2 py-1 rounded-full" 
                                      :class="card.trend > 0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'">
                                    <i :class="card.trend > 0 ? 'fas fa-arrow-up' : 'fas fa-arrow-down'"></i>
                                    <span x-text="Math.abs(card.trend) + '%'"></span>
                                </span>
                            </div>
                            
                            <!-- Value -->
                            <p class="text-sm font-medium text-gray-500 mb-1" x-text="card.label"></p>
                            <p class="text-3xl font-bold text-gray-900 mb-2" x-text="formatNumber(card.value)"></p>
                            
                            <!-- Progress Bar -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Target: <span x-text="formatNumber(card.target)"></span></span>
                                    <span class="text-gray-700 font-medium" x-text="card.percentage + '%'"></span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full transition-all duration-500"
                                         :class="card.progressColor"
                                         :style="'width: ' + card.percentage + '%'"></div>
                                </div>
                            </div>

                            <!-- Footer Stats -->
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-gray-500">
                                        <i class="fas fa-history mr-1"></i>
                                        <span x-text="card.lastUpdate"></span>
                                    </span>
                                    <span class="text-gray-700 font-medium">
                                        <i class="fas fa-chart-line mr-1"></i>
                                        <span x-text="card.daily + ' hari ini'"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Demografi per RT -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Demografi Warga RW 06 Kampung Sukamaju</h2>
                                <p class="text-sm text-gray-500">Kelurahan Padasuka, Kecamatan Cimahi Tengah - Data penduduk per RT</p>
                            </div>
                            
                            <!-- Advanced Filters -->
                            <div class="flex items-center space-x-2">
                                <select x-model="demografiFilter.rt" 
                                        @change="filterDemografiData()"
                                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 bg-white">
                                    <option value="all">Semua RT</option>
                                    <option value="RT 01">RT 01</option>
                                    <option value="RT 02">RT 02</option>
                                    <option value="RT 03">RT 03</option>
                                    <option value="RT 04">RT 04</option>
                                    <option value="RT 05">RT 05</option>
                                </select>
                                
                                <select x-model="demografiFilter.periode" 
                                        @change="filterDemografiData()"
                                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 bg-white">
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                </select>
                                
                                <button @click="exportChart('demografi')" 
                                        class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                                    <i class="fas fa-download"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Chart Type Tabs -->
                        <div class="flex items-center space-x-1 mt-4 bg-gray-100 p-1 rounded-lg w-fit">
                            <template x-for="type in chartTypes" :key="type.value">
                                <button @click="demografiChartType = type.value; updateChartType(type.value)"
                                        class="px-4 py-2 text-sm font-medium rounded-lg transition-all"
                                        :class="demografiChartType === type.value ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:bg-white/50'">
                                    <i :class="type.icon + ' mr-2'"></i>
                                    <span x-text="type.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="p-6">
                        <!-- Multi Chart Container -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Main Chart -->
                            <div class="h-80">
                                <canvas id="demografiMainChart"></canvas>
                            </div>
                            
                            <!-- Donut Chart -->
                            <div class="h-80">
                                <canvas id="demografiDonutChart"></canvas>
                            </div>
                        </div>

                        <!-- Detailed Stats per RT -->
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-6">
                            <template x-for="stat in demografiStats" :key="stat.label">
                                <div class="text-center p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                                    <p class="text-xs text-gray-500" x-text="stat.label"></p>
                                    <p class="text-lg font-bold text-gray-900" x-text="stat.value"></p>
                                    <p class="text-xs" :class="stat.change > 0 ? 'text-green-600' : 'text-red-600'">
                                        <i :class="stat.change > 0 ? 'fas fa-arrow-up' : 'fas fa-arrow-down'"></i>
                                        <span x-text="Math.abs(stat.change) + '%'"></span>
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Real-time Activity per RT -->
                <div class="space-y-6">
                    <!-- Live Activity Feed -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Aktivitas Warga RW 06 Kampung Sukamaju</h3>
                            <span class="flex items-center text-xs bg-gray-100 px-2 py-1 rounded-full text-gray-700">
                                <span class="relative flex h-2 w-2 mr-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                </span>
                                <span x-text="liveActivity.count + ' aktif'"></span>
                            </span>
                        </div>

                        <div class="space-y-3 max-h-96 overflow-y-auto custom-scrollbar">
                            <template x-for="(activity, index) in liveActivity.items" :key="index">
                                <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition group">
                                    <div class="relative">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br flex items-center justify-center text-white"
                                             :class="activity.color">
                                            <i :class="activity.icon"></i>
                                        </div>
                                        <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"
                                              x-show="activity.status === 'online'"></span>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-gray-900" x-text="activity.user"></p>
                                            <span class="text-xs text-gray-500" x-text="activity.time"></span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1" x-text="activity.action"></p>
                                        <div class="flex items-center space-x-2 mt-2">
                                            <span class="text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded-full"
                                                  x-text="'RT ' + activity.rt"></span>
                                            <span class="text-xs text-gray-500" x-text="activity.location"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Activity Chart -->
                        <div class="mt-4 h-16">
                            <canvas id="activitySparkline"></canvas>
                        </div>
                    </div>

                    <!-- RW Health Status -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Status RW 06 Kampung Sukamaju</h3>
                        
                        <div class="space-y-4">
                            <template x-for="metric in rwHealth" :key="metric.name">
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="text-gray-600" x-text="metric.name"></span>
                                        <span class="font-medium" :class="metric.status === 'baik' ? 'text-green-600' : 'text-yellow-600'">
                                            <span x-text="metric.value + metric.unit"></span>
                                            <i class="fas fa-check-circle ml-1" x-show="metric.status === 'baik'"></i>
                                            <i class="fas fa-exclamation-circle ml-1" x-show="metric.status === 'warning'"></i>
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="h-2 rounded-full transition-all duration-500"
                                             :class="metric.status === 'baik' ? 'bg-green-500' : 'bg-yellow-500'"
                                             :style="'width: ' + metric.percentage + '%'"></div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- RW Stats -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-900" x-text="totalKK"></p>
                                    <p class="text-xs text-gray-500">Total KK</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-gray-900" x-text="totalJiwa"></p>
                                    <p class="text-xs text-gray-500">Total Jiwa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Data Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Events per RT -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Kejadian Terkini RW 06 Kampung Sukamaju</h3>
                                <p class="text-sm text-gray-500">Kelurahan Padasuka, Kecamatan Cimahi Tengah - Data mutasi warga per RT</p>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <div class="relative">
                                    <input type="text"
                                           placeholder="Cari warga..."
                                           x-model="eventSearch"
                                           @input="filterEvents"
                                           class="pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                </div>
                                
                                <select x-model="eventFilter" 
                                        @change="filterEvents"
                                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white">
                                    <option value="all">Semua RT</option>
                                    <option value="RT 01">RT 01</option>
                                    <option value="RT 02">RT 02</option>
                                    <option value="RT 03">RT 03</option>
                                    <option value="RT 04">RT 04</option>
                                    <option value="RT 05">RT 05</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto" id="events-container">
                        <template x-for="(event, index) in filteredEvents" :key="index">
                            <div class="p-4 hover:bg-gray-50 transition group">
                                <div class="flex items-start space-x-3">
                                    <div class="w-8 h-8 rounded-full" :class="event.bgColor"></div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-gray-900" x-text="event.nama"></p>
                                            <span class="text-xs px-2 py-1 rounded-full" :class="event.statusClass" x-text="event.status"></span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1" x-text="event.keterangan"></p>
                                        <div class="flex items-center justify-between mt-2">
                                            <span class="text-xs text-gray-500">
                                                <i class="far fa-clock mr-1"></i>
                                                <span x-text="event.waktu"></span>
                                            </span>
                                            <span class="text-xs font-medium text-blue-600" x-text="'RT ' + event.rt"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Pagination -->
                    <div class="p-4 border-t border-gray-100 flex items-center justify-between">
                        <p class="text-sm text-gray-600" x-text="'Menampilkan ' + eventsPagination.from + '-' + eventsPagination.to + ' dari ' + eventsPagination.total"></p>
                        <div class="flex items-center space-x-2">
                            <button @click="prevPage" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition disabled:opacity-50" :disabled="eventsPagination.current === 1">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <span class="text-sm text-gray-700">Halaman <span x-text="eventsPagination.current"></span> dari <span x-text="eventsPagination.totalPages"></span></span>
                            <button @click="nextPage" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition disabled:opacity-50" :disabled="eventsPagination.current === eventsPagination.totalPages">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Warga per RT -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Dokumen Warga RW 06 Kampung Sukamaju</h3>
                                <p class="text-sm text-gray-500">Kelurahan Padasuka, Kecamatan Cimahi Tengah - Arsip dokumen kependudukan per RT</p>
                            </div>
                            <button @click="uploadDocument" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-plus mr-2"></i>Upload Baru
                            </button>
                        </div>

                        <!-- Document Type Tabs per RT -->
                        <div class="flex space-x-1 mt-4">
                            <template x-for="tab in documentTabs" :key="tab.id">
                                <button @click="activeDocTab = tab.id; filterDocuments(tab.id)"
                                        class="flex-1 py-2 text-sm font-medium rounded-lg transition-all"
                                        :class="activeDocTab === tab.id ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50'">
                                    <i :class="tab.icon + ' mr-2'"></i>
                                    <span x-text="tab.name"></span>
                                    <span class="ml-2 text-xs px-1.5 py-0.5 rounded-full" 
                                          :class="activeDocTab === tab.id ? 'bg-blue-200' : 'bg-gray-200'" 
                                          x-text="tab.count.toLocaleString()"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                        <template x-for="doc in filteredDocuments" :key="doc.id">
                            <div class="p-4 hover:bg-gray-50 transition group">
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 rounded-lg" :class="doc.bgColor">
                                        <i :class="doc.icon" class="text-xl" :class="doc.iconColor"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-gray-900" x-text="doc.nama"></p>
                                            <span class="text-xs text-gray-500" x-text="doc.rt"></span>
                                        </div>
                                        <p class="text-xs text-gray-600" x-text="doc.jenis + ' • ' + doc.nomor"></p>
                                        <div class="flex items-center space-x-3 mt-2">
                                            <button @click="previewDocument(doc)" class="text-xs text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-eye mr-1"></i>Lihat
                                            </button>
                                            <button @click="downloadDocument(doc)" class="text-xs text-green-600 hover:text-green-800">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </button>
                                            <button @click="deleteDocument(doc)" class="text-xs text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- View All Link -->
                    <div class="p-4 border-t border-gray-100 text-center">
                        <a href="#" @click.prevent="viewAllDocuments" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            Lihat Semua Dokumen RW 06 Kampung Sukamaju
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Peta Wilayah RW 06 Kampung Sukamaju -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Peta Wilayah RW 06 Kampung Sukamaju</h3>
                        <p class="text-sm text-gray-500">Kelurahan Padasuka, Kecamatan Cimahi Tengah, Kota Cimahi - Visualisasi sebaran penduduk per RT</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button @click="toggleMapLayers" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition text-gray-700">
                            <i class="fas fa-layer-group mr-2"></i>Layer RT
                        </button>
                        <button @click="showMapFilterModal = true" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition text-gray-700">
                            <i class="fas fa-filter mr-2"></i>Filter RT
                        </button>
                        <button @click="toggleFullscreen" class="px-3 py-1 text-sm bg-blue-600 text-white hover:bg-blue-700 rounded-lg transition">
                            <i class="fas fa-expand mr-2"></i>Fullscreen
                        </button>
                    </div>
                </div>

                <!-- Hierarki Wilayah -->
                <div class="grid grid-cols-5 gap-2 mb-4 text-xs text-center">
                    <div class="bg-gray-100 p-2 rounded-lg">
                        <i class="fas fa-globe text-blue-600"></i>
                        <p class="font-bold">Kota</p>
                        <p>Cimahi</p>
                    </div>
                    <div class="bg-gray-100 p-2 rounded-lg">
                        <i class="fas fa-map-marked-alt text-green-600"></i>
                        <p class="font-bold">Kecamatan</p>
                        <p>Cimahi Tengah</p>
                    </div>
                    <div class="bg-gray-100 p-2 rounded-lg">
                        <i class="fas fa-city text-yellow-600"></i>
                        <p class="font-bold">Kelurahan</p>
                        <p>Padasuka</p>
                    </div>
                    <div class="bg-gray-100 p-2 rounded-lg">
                        <i class="fas fa-map-pin text-purple-600"></i>
                        <p class="font-bold">Kampung</p>
                        <p>Sukamaju</p>
                    </div>
                    <div class="bg-gray-100 p-2 rounded-lg">
                        <i class="fas fa-home text-orange-600"></i>
                        <p class="font-bold">RW / RT</p>
                        <p>RW 06 / 5 RT</p>
                    </div>
                </div>

                <!-- Map Container -->
                <div class="relative h-96 bg-gray-100 rounded-xl overflow-hidden" x-ref="mapContainer">
                    <div id="map" class="w-full h-full"></div>
                    
                    <!-- Map Controls -->
                    <div class="absolute top-4 right-4 space-y-2">
                        <button @click="zoomIn" class="w-10 h-10 bg-white rounded-lg shadow-sm flex items-center justify-center hover:bg-gray-50 border border-gray-200">
                            <i class="fas fa-plus text-gray-600"></i>
                        </button>
                        <button @click="zoomOut" class="w-10 h-10 bg-white rounded-lg shadow-sm flex items-center justify-center hover:bg-gray-50 border border-gray-200">
                            <i class="fas fa-minus text-gray-600"></i>
                        </button>
                        <button @click="centerMap" class="w-10 h-10 bg-white rounded-lg shadow-sm flex items-center justify-center hover:bg-gray-50 border border-gray-200">
                            <i class="fas fa-location-dot text-gray-600"></i>
                        </button>
                    </div>

                    <!-- Map Legend -->
                    <div class="absolute bottom-4 left-4 bg-white rounded-lg shadow-sm border border-gray-200 p-3">
                        <p class="text-xs font-semibold text-gray-700 mb-2">Kepadatan per RT</p>
                        <div class="space-y-1">
                            <div class="flex items-center text-xs">
                                <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                                <span class="text-gray-600">RT 01 (Padat)</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                                <span class="text-gray-600">RT 02 (Sedang)</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                                <span class="text-gray-600">RT 03 (Rendah)</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                                <span class="text-gray-600">RT 04 (Sedang)</span>
                            </div>
                            <div class="flex items-center text-xs">
                                <span class="w-3 h-3 bg-purple-500 rounded-full mr-2"></span>
                                <span class="text-gray-600">RT 05 (Rendah)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Summary per RT -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-6">
                    <div class="text-center p-3 bg-blue-50 rounded-xl">
                        <p class="text-2xl font-bold text-blue-700" x-text="luasWilayah + ' ha'"></p>
                        <p class="text-xs text-gray-600">Luas Wilayah RW</p>
                    </div>
                    <div class="text-center p-3 bg-green-50 rounded-xl">
                        <p class="text-2xl font-bold text-green-700" x-text="kepadatan"></p>
                        <p class="text-xs text-gray-600">Kepadatan/km²</p>
                    </div>
                    <div class="text-center p-3 bg-purple-50 rounded-xl">
                        <p class="text-2xl font-bold text-purple-700" x-text="totalRT"></p>
                        <p class="text-xs text-gray-600">Total RT</p>
                    </div>
                    <div class="text-center p-3 bg-orange-50 rounded-xl">
                        <p class="text-2xl font-bold text-orange-700" x-text="totalKK"></p>
                        <p class="text-xs text-gray-600">Total KK</p>
                    </div>
                    <div class="text-center p-3 bg-indigo-50 rounded-xl">
                        <p class="text-2xl font-bold text-indigo-700" x-text="totalJiwa"></p>
                        <p class="text-xs text-gray-600">Total Jiwa</p>
                    </div>
                </div>

                <!-- Info Panel per RT -->
                <div class="mt-6 space-y-3">
                    <!-- RT 01 -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-semibold text-gray-900">
                                <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
                                RT 01
                            </h4>
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                <span x-text="rt01.kk"></span> KK • <span x-text="rt01.jiwa"></span> Jiwa
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Ketua RT</p>
                                <p class="font-semibold" x-text="rt01.ketua"></p>
                            </div>
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Kontak</p>
                                <p class="font-semibold" x-text="rt01.kontak"></p>
                            </div>
                        </div>
                    </div>

                    <!-- RT 02 -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-semibold text-gray-900">
                                <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                                RT 02
                            </h4>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">
                                <span x-text="rt02.kk"></span> KK • <span x-text="rt02.jiwa"></span> Jiwa
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Ketua RT</p>
                                <p class="font-semibold" x-text="rt02.ketua"></p>
                            </div>
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Kontak</p>
                                <p class="font-semibold" x-text="rt02.kontak"></p>
                            </div>
                        </div>
                    </div>

                    <!-- RT 03 -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-semibold text-gray-900">
                                <i class="fas fa-map-marker-alt text-purple-600 mr-2"></i>
                                RT 03
                            </h4>
                            <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">
                                <span x-text="rt03.kk"></span> KK • <span x-text="rt03.jiwa"></span> Jiwa
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Ketua RT</p>
                                <p class="font-semibold" x-text="rt03.ketua"></p>
                            </div>
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Kontak</p>
                                <p class="font-semibold" x-text="rt03.kontak"></p>
                            </div>
                        </div>
                    </div>

                    <!-- RT 04 -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-semibold text-gray-900">
                                <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>
                                RT 04
                            </h4>
                            <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full">
                                <span x-text="rt04.kk"></span> KK • <span x-text="rt04.jiwa"></span> Jiwa
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Ketua RT</p>
                                <p class="font-semibold" x-text="rt04.ketua"></p>
                            </div>
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Kontak</p>
                                <p class="font-semibold" x-text="rt04.kontak"></p>
                            </div>
                        </div>
                    </div>

                    <!-- RT 05 -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-semibold text-gray-900">
                                <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                                RT 05
                            </h4>
                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">
                                <span x-text="rt05.kk"></span> KK • <span x-text="rt05.jiwa"></span> Jiwa
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Ketua RT</p>
                                <p class="font-semibold" x-text="rt05.ketua"></p>
                            </div>
                            <div class="bg-white p-2 rounded border border-gray-200">
                                <p class="text-gray-500">Kontak</p>
                                <p class="font-semibold" x-text="rt05.kontak"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->
        <!-- Upload Document Modal -->
        <div x-show="showUploadModal" 
             class="fixed inset-0 z-50 overflow-y-auto"
             x-cloak>
            
            <!-- Overlay -->
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="showUploadModal = false"></div>

            <!-- Modal Content -->
            <div class="relative min-h-screen flex items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full">
                    
                    <!-- Header -->
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-900">Upload Dokumen Warga RW 06 Kampung Sukamaju</h3>
                        <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <!-- Body -->
                    <form @submit.prevent="submitUpload" class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">RT</label>
                            <select x-model="uploadForm.rt" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Pilih RT</option>
                                <option value="RT 01">RT 01</option>
                                <option value="RT 02">RT 02</option>
                                <option value="RT 03">RT 03</option>
                                <option value="RT 04">RT 04</option>
                                <option value="RT 05">RT 05</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Dokumen</label>
                            <select x-model="uploadForm.jenis" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Pilih Jenis</option>
                                <option value="KTP">KTP</option>
                                <option value="Kartu Keluarga">Kartu Keluarga</option>
                                <option value="Akta Kelahiran">Akta Kelahiran</option>
                                <option value="Akta Kematian">Akta Kematian</option>
                                <option value="Ijazah">Ijazah</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIK</label>
                            <input type="text" x-model="uploadForm.nik" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="Masukkan NIK" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" x-model="uploadForm.nama" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">File Dokumen</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition">
                                <input type="file" @change="handleFileUpload" class="hidden" id="file-upload" accept=".pdf,.jpg,.jpeg,.png">
                                <label for="file-upload" class="cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-sm text-gray-600">Klik untuk upload atau drag and drop</p>
                                    <p class="text-xs text-gray-500 mt-1">PDF, JPG, JPEG, PNG (Max 10MB)</p>
                                </label>
                            </div>
                        </div>

                        <div x-show="uploadForm.fileName" class="bg-gray-50 p-3 rounded-lg flex items-center justify-between">
                            <span class="text-sm text-gray-700" x-text="uploadForm.fileName"></span>
                            <span class="text-xs text-gray-500" x-text="uploadForm.fileSize"></span>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" @click="showUploadModal = false" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Upload Dokumen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview Document Modal -->
        <div x-show="showPreviewModal" 
             class="fixed inset-0 z-50 overflow-y-auto"
             x-cloak>
            
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="showPreviewModal = false"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl shadow-xl max-w-2xl w-full">
                    
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-900">Preview Dokumen</h3>
                        <button @click="showPreviewModal = false" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="p-6" x-show="selectedDoc">
                        <div class="bg-gray-100 rounded-lg p-8 flex items-center justify-center">
                            <i :class="selectedDoc?.icon" class="text-6xl" :class="selectedDoc?.iconColor"></i>
                        </div>
                        
                        <div class="mt-6 space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">RT:</span>
                                <span class="font-semibold" x-text="selectedDoc?.rt || '-'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama:</span>
                                <span class="font-semibold" x-text="selectedDoc?.nama || '-'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Jenis:</span>
                                <span class="font-semibold" x-text="selectedDoc?.jenis || '-'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nomor:</span>
                                <span class="font-semibold" x-text="selectedDoc?.nomor || '-'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tanggal:</span>
                                <span class="font-semibold" x-text="selectedDoc?.tanggal || '-'"></span>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                            <button @click="downloadDocument(selectedDoc)" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                <i class="fas fa-download mr-2"></i>Download
                            </button>
                            <button @click="printDocument(selectedDoc)" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                                <i class="fas fa-print mr-2"></i>Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showDeleteModal" 
             class="fixed inset-0 z-50 overflow-y-auto"
             x-cloak>
            
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="showDeleteModal = false"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Dokumen</h3>
                        <p class="text-sm text-gray-500 mb-6">
                            Apakah Anda yakin ingin menghapus dokumen ini? 
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <div class="flex justify-center space-x-3">
                            <button @click="showDeleteModal = false" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Batal
                            </button>
                            <button @click="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Filter Modal -->
        <div x-show="showMapFilterModal" 
             class="fixed inset-0 z-50 overflow-y-auto"
             x-cloak>
            
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="showMapFilterModal = false"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full">
                    <div class="flex items-center justify-between p-6 border-b">
                        <h3 class="text-lg font-bold text-gray-900">Filter Peta RW 06 Kampung Sukamaju</h3>
                        <button @click="showMapFilterModal = false" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih RT</label>
                            <select x-model="mapFilters.rt" class="w-full border rounded-lg px-3 py-2">
                                <option value="all">Semua RT</option>
                                <option value="RT 01">RT 01</option>
                                <option value="RT 02">RT 02</option>
                                <option value="RT 03">RT 03</option>
                                <option value="RT 04">RT 04</option>
                                <option value="RT 05">RT 05</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tampilkan Data</label>
                            <select x-model="mapFilters.data" class="w-full border rounded-lg px-3 py-2">
                                <option value="all">Semua</option>
                                <option value="kk">Kepala Keluarga</option>
                                <option value="penduduk">Penduduk</option>
                                <option value="lansia">Lansia</option>
                            </select>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <button @click="resetMapFilters" class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">
                                Reset
                            </button>
                            <button @click="applyMapFilters" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine Component untuk RW 06 Kampung Sukamaju - Kelurahan Padasuka, Kecamatan Cimahi Tengah -->
    <script>
        function dashboardRW() {
            return {
                // State Management
                currentTime: '',
                formattedDate: '',
                lastSync: '',
                syncing: false,
                serverResponse: 45,
                weather: { temperature: 28, condition: 'Cerah' },
                
                // Data RW 06 Kampung Sukamaju - Kelurahan Padasuka, Kecamatan Cimahi Tengah
                totalRT: 5,
                rtAktif: 5,
                totalKK: 187,
                totalJiwa: 623,
                luasWilayah: 32.8,
                kepadatan: '1.899',
                
                // Data per RT dengan nama-nama khas Cimahi
                rt01: {
                    kk: 42,
                    jiwa: 138,
                    ketua: 'Bapak Asep Saepulloh',
                    kontak: '0812-3456-7890'
                },
                rt02: {
                    kk: 38,
                    jiwa: 124,
                    ketua: 'Ibu Tati Sumiati',
                    kontak: '0813-4567-8901'
                },
                rt03: {
                    kk: 35,
                    jiwa: 117,
                    ketua: 'Bapak Dedi Mulyadi',
                    kontak: '0814-5678-9012'
                },
                rt04: {
                    kk: 40,
                    jiwa: 132,
                    ketua: 'Bapak Yana Mulyana',
                    kontak: '0815-6789-0123'
                },
                rt05: {
                    kk: 32,
                    jiwa: 112,
                    ketua: 'Ibu Ai Siti Maryam',
                    kontak: '0816-7890-1234'
                },
                
                // Modal States
                showUploadModal: false,
                showPreviewModal: false,
                showDeleteModal: false,
                showMapFilterModal: false,
                
                // Selected Items
                selectedDoc: null,
                
                // Form Data
                uploadForm: {
                    rt: '',
                    jenis: '',
                    nik: '',
                    nama: '',
                    file: null,
                    fileName: '',
                    fileSize: ''
                },
                
                // Map Filters
                mapFilters: {
                    rt: 'all',
                    data: 'all'
                },
                
                // Quick Stats
                quickStats: [
                    { label: 'Total RT', value: '5', trend: 0 },
                    { label: 'Total KK', value: '187', trend: 3.2 },
                    { label: 'Total Jiwa', value: '623', trend: 2.1 },
                    { label: 'Kepadatan', value: '1.899/km²', trend: 1.5 },
                    { label: 'Laki-laki', value: '318', trend: 1.8 },
                    { label: 'Perempuan', value: '305', trend: 2.4 }
                ],

                // KPI Cards
                kpiCards: [
                    {
                        label: 'Warga Terdaftar',
                        value: 623,
                        target: 650,
                        percentage: 96,
                        icon: 'fas fa-users',
                        bgColor: 'bg-blue-50',
                        textColor: 'text-blue-600',
                        progressColor: 'bg-blue-600',
                        trend: 2.5,
                        lastUpdate: 'Hari ini',
                        daily: 3,
                        hover: false
                    },
                    {
                        label: 'Kartu Keluarga',
                        value: 187,
                        target: 200,
                        percentage: 93.5,
                        icon: 'fas fa-address-card',
                        bgColor: 'bg-green-50',
                        textColor: 'text-green-600',
                        progressColor: 'bg-green-600',
                        trend: 3.2,
                        lastUpdate: 'Hari ini',
                        daily: 2,
                        hover: false
                    },
                    {
                        label: 'Dokumen Digital',
                        value: 412,
                        target: 623,
                        percentage: 66,
                        icon: 'fas fa-file-alt',
                        bgColor: 'bg-purple-50',
                        textColor: 'text-purple-600',
                        progressColor: 'bg-purple-600',
                        trend: 8.5,
                        lastUpdate: 'Kemarin',
                        daily: 7,
                        hover: false
                    },
                    {
                        label: 'Kunjungan Hari Ini',
                        value: 31,
                        target: 50,
                        percentage: 62,
                        icon: 'fas fa-clock',
                        bgColor: 'bg-orange-50',
                        textColor: 'text-orange-600',
                        progressColor: 'bg-orange-600',
                        trend: 5.2,
                        lastUpdate: 'Online',
                        daily: 31,
                        hover: false
                    }
                ],

                // Chart Configuration
                chartTypes: [
                    { value: 'bar', label: 'Bar', icon: 'fas fa-chart-bar' },
                    { value: 'line', label: 'Line', icon: 'fas fa-chart-line' },
                    { value: 'pie', label: 'Pie', icon: 'fas fa-chart-pie' }
                ],
                
                demografiChartType: 'bar',
                demografiFilter: { rt: 'all', periode: '2024' },
                
                demografiStats: [
                    { label: 'RT 01', value: '138 jiwa', change: 2.1 },
                    { label: 'RT 02', value: '124 jiwa', change: 1.5 },
                    { label: 'RT 03', value: '117 jiwa', change: 0.8 },
                    { label: 'RT 04', value: '132 jiwa', change: 2.3 },
                    { label: 'RT 05', value: '112 jiwa', change: 1.2 }
                ],

                // Live Activity
                liveActivity: {
                    count: 7,
                    items: [
                        {
                            user: 'Bapak Asep Saepulloh',
                            action: 'Melaporkan warga baru pindah',
                            time: '5 menit lalu',
                            rt: 'RT 01',
                            location: 'RT 01 / RW 06',
                            color: 'from-blue-500 to-blue-600',
                            icon: 'fas fa-truck-moving',
                            status: 'online'
                        },
                        {
                            user: 'Ibu Tati Sumiati',
                            action: 'Mengajukan KK baru',
                            time: '15 menit lalu',
                            rt: 'RT 02',
                            location: 'RT 02 / RW 06',
                            color: 'from-green-500 to-green-600',
                            icon: 'fas fa-address-card',
                            status: 'online'
                        },
                        {
                            user: 'Bapak Dedi Mulyadi',
                            action: 'Update data kelahiran',
                            time: '25 menit lalu',
                            rt: 'RT 03',
                            location: 'RT 03 / RW 06',
                            color: 'from-yellow-500 to-yellow-600',
                            icon: 'fas fa-baby',
                            status: 'online'
                        },
                        {
                            user: 'Bapak Yana Mulyana',
                            action: 'Laporan warga meninggal',
                            time: '1 jam lalu',
                            rt: 'RT 04',
                            location: 'RT 04 / RW 06',
                            color: 'from-purple-500 to-purple-600',
                            icon: 'fas fa-heartbeat',
                            status: 'offline'
                        },
                        {
                            user: 'Ibu Ai Siti Maryam',
                            action: 'Verifikasi dokumen KTP',
                            time: '2 jam lalu',
                            rt: 'RT 05',
                            location: 'RT 05 / RW 06',
                            color: 'from-red-500 to-red-600',
                            icon: 'fas fa-id-card',
                            status: 'offline'
                        }
                    ]
                },

                // RW Health
                rwHealth: [
                    { name: 'Data Warga', value: 98, unit: '%', percentage: 98, status: 'baik' },
                    { name: 'Dokumen Digital', value: 66, unit: '%', percentage: 66, status: 'warning' },
                    { name: 'Partisipasi', value: 82, unit: '%', percentage: 82, status: 'baik' },
                    { name: 'Kinerja', value: 94, unit: '%', percentage: 94, status: 'baik' }
                ],

                // Events Data
                eventSearch: '',
                eventFilter: 'all',
                eventsPagination: {
                    current: 1,
                    total: 0,
                    from: 0,
                    to: 0,
                    totalPages: 0
                },

                allEvents: [
                    {
                        nama: 'Ahmad Fauzi',
                        rt: 'RT 01',
                        status: 'Selesai',
                        statusClass: 'bg-green-100 text-green-800',
                        bgColor: 'bg-blue-100',
                        keterangan: 'Pembuatan KTP baru',
                        waktu: '10 menit lalu'
                    },
                    {
                        nama: 'Siti Nurjanah',
                        rt: 'RT 02',
                        status: 'Proses',
                        statusClass: 'bg-yellow-100 text-yellow-800',
                        bgColor: 'bg-green-100',
                        keterangan: 'Perpanjangan KK',
                        waktu: '1 jam lalu'
                    },
                    {
                        nama: 'Joko Susilo',
                        rt: 'RT 03',
                        status: 'Pending',
                        statusClass: 'bg-red-100 text-red-800',
                        bgColor: 'bg-purple-100',
                        keterangan: 'Akta kelahiran',
                        waktu: '3 jam lalu'
                    },
                    {
                        nama: 'Dewi Lestari',
                        rt: 'RT 04',
                        status: 'Selesai',
                        statusClass: 'bg-green-100 text-green-800',
                        bgColor: 'bg-orange-100',
                        keterangan: 'Pindah datang',
                        waktu: '5 jam lalu'
                    },
                    {
                        nama: 'Hendra Wijaya',
                        rt: 'RT 05',
                        status: 'Proses',
                        statusClass: 'bg-yellow-100 text-yellow-800',
                        bgColor: 'bg-red-100',
                        keterangan: 'Update KK',
                        waktu: '1 hari lalu'
                    }
                ],

                filteredEvents: [],

                // Documents
                activeDocTab: 'all',
                documentTabs: [
                    { id: 'all', name: 'Semua', icon: 'fas fa-folder', count: 412 },
                    { id: 'ktp', name: 'KTP', icon: 'fas fa-id-card', count: 198 },
                    { id: 'kk', name: 'KK', icon: 'fas fa-address-card', count: 145 },
                    { id: 'akte', name: 'Akte', icon: 'fas fa-file-contract', count: 69 }
                ],

                documents: [
                    {
                        id: 1,
                        rt: 'RT 01',
                        nama: 'Ahmad Fauzi',
                        jenis: 'KTP',
                        nomor: '3273011234560001',
                        tanggal: '15 Mar 2024',
                        icon: 'fas fa-id-card',
                        bgColor: 'bg-blue-100',
                        iconColor: 'text-blue-600'
                    },
                    {
                        id: 2,
                        rt: 'RT 02',
                        nama: 'Siti Nurjanah',
                        jenis: 'Kartu Keluarga',
                        nomor: 'KK001234',
                        tanggal: '14 Mar 2024',
                        icon: 'fas fa-address-card',
                        bgColor: 'bg-green-100',
                        iconColor: 'text-green-600'
                    },
                    {
                        id: 3,
                        rt: 'RT 03',
                        nama: 'Joko Susilo',
                        jenis: 'Akta Kelahiran',
                        nomor: 'AK-2024-001',
                        tanggal: '13 Mar 2024',
                        icon: 'fas fa-file-contract',
                        bgColor: 'bg-purple-100',
                        iconColor: 'text-purple-600'
                    },
                    {
                        id: 4,
                        rt: 'RT 04',
                        nama: 'Dewi Lestari',
                        jenis: 'KTP',
                        nomor: '3273011234560002',
                        tanggal: '12 Mar 2024',
                        icon: 'fas fa-id-card',
                        bgColor: 'bg-orange-100',
                        iconColor: 'text-orange-600'
                    },
                    {
                        id: 5,
                        rt: 'RT 05',
                        nama: 'Hendra Wijaya',
                        jenis: 'Kartu Keluarga',
                        nomor: 'KK005678',
                        tanggal: '11 Mar 2024',
                        icon: 'fas fa-address-card',
                        bgColor: 'bg-red-100',
                        iconColor: 'text-red-600'
                    }
                ],

                filteredDocuments: [],

                // Chart instances
                demografiChart: null,
                donutChart: null,
                activityChart: null,
                map: null,
                markers: [],

                // Methods
                init() {
                    this.updateTime();
                    setInterval(() => this.updateTime(), 1000);
                    
                    const options = { 
                        weekday: 'long', 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    };
                    this.formattedDate = new Date().toLocaleDateString('id-ID', options);
                    
                    this.filteredEvents = [...this.allEvents];
                    this.filteredDocuments = [...this.documents];
                    this.updatePagination();
                    
                    setTimeout(() => {
                        this.initCharts();
                        this.initRealTimeUpdates();
                        this.initMap();
                    }, 100);
                },

                handleResize() {
                    if (this.map) {
                        setTimeout(() => {
                            this.map.invalidateSize();
                        }, 100);
                    }
                },

                initCharts() {
                    this.initDemografiChart();
                    this.initDonutChart();
                    this.initActivitySparkline();
                },

                initDemografiChart() {
                    const ctx = document.getElementById('demografiMainChart')?.getContext('2d');
                    if (!ctx) return;
                    
                    if (this.demografiChart) {
                        this.demografiChart.destroy();
                    }
                    
                    this.demografiChart = new Chart(ctx, {
                        type: this.demografiChartType,
                        data: {
                            labels: ['RT 01', 'RT 02', 'RT 03', 'RT 04', 'RT 05'],
                            datasets: [
                                {
                                    label: 'Laki-laki',
                                    data: [71, 63, 60, 68, 56],
                                    backgroundColor: '#3b82f6',
                                    borderRadius: 8
                                },
                                {
                                    label: 'Perempuan',
                                    data: [67, 61, 57, 64, 56],
                                    backgroundColor: '#ec4899',
                                    borderRadius: 8
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                },

                filterDemografiData() {
                    if (this.demografiChart) {
                        if (this.demografiFilter.rt === 'all') {
                            this.demografiChart.data.labels = ['RT 01', 'RT 02', 'RT 03', 'RT 04', 'RT 05'];
                            this.demografiChart.data.datasets[0].data = [71, 63, 60, 68, 56];
                            this.demografiChart.data.datasets[1].data = [67, 61, 57, 64, 56];
                        } else if (this.demografiFilter.rt === 'RT 01') {
                            this.demografiChart.data.labels = ['RT 01'];
                            this.demografiChart.data.datasets[0].data = [71];
                            this.demografiChart.data.datasets[1].data = [67];
                        } else if (this.demografiFilter.rt === 'RT 02') {
                            this.demografiChart.data.labels = ['RT 02'];
                            this.demografiChart.data.datasets[0].data = [63];
                            this.demografiChart.data.datasets[1].data = [61];
                        } else if (this.demografiFilter.rt === 'RT 03') {
                            this.demografiChart.data.labels = ['RT 03'];
                            this.demografiChart.data.datasets[0].data = [60];
                            this.demografiChart.data.datasets[1].data = [57];
                        } else if (this.demografiFilter.rt === 'RT 04') {
                            this.demografiChart.data.labels = ['RT 04'];
                            this.demografiChart.data.datasets[0].data = [68];
                            this.demografiChart.data.datasets[1].data = [64];
                        } else if (this.demografiFilter.rt === 'RT 05') {
                            this.demografiChart.data.labels = ['RT 05'];
                            this.demografiChart.data.datasets[0].data = [56];
                            this.demografiChart.data.datasets[1].data = [56];
                        }
                        this.demografiChart.update();
                    }
                },

                updateChartType(type) {
                    this.demografiChartType = type;
                    this.initDemografiChart();
                },

                initDonutChart() {
                    const ctx = document.getElementById('demografiDonutChart')?.getContext('2d');
                    if (!ctx) return;
                    
                    if (this.donutChart) {
                        this.donutChart.destroy();
                    }
                    
                    this.donutChart = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: ['0-14 (Anak)', '15-64 (Produktif)', '65+ (Lansia)'],
                            datasets: [{
                                data: [142, 412, 69],
                                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                },

                initActivitySparkline() {
                    const ctx = document.getElementById('activitySparkline')?.getContext('2d');
                    if (!ctx) return;
                    
                    if (this.activityChart) {
                        this.activityChart.destroy();
                    }
                    
                    this.activityChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                            datasets: [{
                                data: [18, 24, 21, 28, 31, 22, 15],
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.4,
                                pointRadius: 0,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { x: { display: false }, y: { display: false } }
                        }
                    });
                },

                initRealTimeUpdates() {
                    setInterval(() => {
                        this.syncing = true;
                        setTimeout(() => {
                            this.syncing = false;
                            this.lastSync = new Date().toLocaleTimeString('id-ID');
                            this.serverResponse = Math.floor(Math.random() * 100) + 20;
                            
                            if (this.activityChart) {
                                const newData = Array.from({length: 7}, () => Math.floor(Math.random() * 35) + 10);
                                this.activityChart.data.datasets[0].data = newData;
                                this.activityChart.update();
                            }
                        }, 1000);
                    }, 30000);
                },

                initMap() {
                    if (typeof L !== 'undefined' && this.$refs.mapContainer && !this.map) {
                        if (this.map) {
                            this.map.remove();
                        }
                        
                        // Koordinat untuk RW 06 Kampung Sukamaju, Kelurahan Padasuka, Kecamatan Cimahi Tengah
                        // Koordinat perkiraan wilayah Cimahi Tengah
                        this.map = L.map('map').setView([-6.8821, 107.5426], 16);
                        
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap | RW 06 Kampung Sukamaju, Cimahi Tengah',
                            maxZoom: 19
                        }).addTo(this.map);

                        // Markers untuk setiap RT di RW 06 Kampung Sukamaju
                        const rtMarkers = [
                            { rt: 'RT 01', pos: [-6.8871, 107.5426], kk: 42, jiwa: 138, ketua: 'Bapak Asep Saepulloh' },
                            { rt: 'RT 02', pos: [-6.8845, 107.5440], kk: 38, jiwa: 124, ketua: 'Ibu Tati Sumiati' },
                            { rt: 'RT 03', pos: [-6.8800, 107.5450], kk: 35, jiwa: 117, ketua: 'Bapak Dedi Mulyadi' },
                            { rt: 'RT 04', pos: [-6.8835, 107.5400], kk: 40, jiwa: 132, ketua: 'Bapak Yana Mulyana' },
                            { rt: 'RT 05', pos: [-6.8810, 107.5390], kk: 32, jiwa: 112, ketua: 'Ibu Ai Siti Maryam' }
                        ];

                        rtMarkers.forEach(rt => {
                            const marker = L.marker(rt.pos).addTo(this.map);
                            marker.bindPopup(`
                                <div style="padding: 8px;">
                                    <h4 style="font-weight: bold; margin-bottom: 4px;">${rt.rt} - RW 06</h4>
                                    <p style="margin: 2px 0; font-weight: 500;">Kampung Sukamaju</p>
                                    <p style="margin: 2px 0;">Kel. Padasuka, Kec. Cimahi Tengah</p>
                                    <p style="margin: 2px 0;">Kota Cimahi</p>
                                    <hr style="margin: 8px 0;">
                                    <p style="margin: 2px 0;">KK: ${rt.kk}</p>
                                    <p style="margin: 2px 0;">Jiwa: ${rt.jiwa}</p>
                                    <p style="margin: 2px 0;">Laki: ${Math.round(rt.jiwa * 0.51)} | Perempuan: ${Math.round(rt.jiwa * 0.49)}</p>
                                    <hr style="margin: 8px 0;">
                                    <p style="margin: 2px 0;"><strong>Ketua RT:</strong> ${rt.ketua}</p>
                                </div>
                            `, { minWidth: 240 });
                            this.markers.push(marker);
                        });

                        // Tambahkan batas wilayah RW 06 Kampung Sukamaju
                        const rwBounds = [
                            [-6.8799329,107.5290337],
                            [-6.878612, 107.529093],
                            [-6.872849, 107.522092],
                            [-6.876490, 107.520915]
                            
                        ];
                        
                        L.polygon(rwBounds, {
                            color: '#3b82f6',
                            weight: 2,
                            opacity: 0.6,
                            fillOpacity: 0.1
                        }).addTo(this.map).bindPopup('Wilayah RW 06 Kampung Sukamaju<br>Kelurahan Padasuka, Kec. Cimahi Tengah');

                        // Tambahkan marker untuk Kantor Kelurahan Padasuka
                        L.marker([-6.8780, 107.5400]).addTo(this.map)
                            .bindPopup('<b>Kantor Kelurahan Padasuka</b><br>Kecamatan Cimahi Tengah<br>Kota Cimahi');

                        // Tambahkan marker untuk Kantor Kecamatan Cimahi Tengah
                        L.marker([-6.8850, 107.5380]).addTo(this.map)
                            .bindPopup('<b>Kantor Kecamatan Cimahi Tengah</b><br>Kota Cimahi');

                        L.control.scale({ imperial: false, metric: true }).addTo(this.map);
                    }
                },

                applyMapFilters() {
                    if (this.mapFilters.rt !== 'all') {
                        const rtIndex = parseInt(this.mapFilters.rt.split(' ')[1]) - 1;
                        if (this.markers[rtIndex]) {
                            this.map.setView(this.markers[rtIndex].getLatLng(), 18);
                            this.markers[rtIndex].openPopup();
                        }
                    } else {
                        this.map.setView([-6.8821, 107.5426], 16);
                    }
                    this.showMapFilterModal = false;
                },

                resetMapFilters() {
                    this.mapFilters = {
                        rt: 'all',
                        data: 'all'
                    };
                    this.map.setView([-6.8821, 107.5426], 16);
                    this.showMapFilterModal = false;
                },

                filterEvents() {
                    if (this.eventFilter === 'all') {
                        this.filteredEvents = this.allEvents;
                    } else {
                        this.filteredEvents = this.allEvents.filter(e => e.rt === this.eventFilter);
                    }
                    
                    if (this.eventSearch) {
                        this.filteredEvents = this.filteredEvents.filter(e => 
                            e.nama.toLowerCase().includes(this.eventSearch.toLowerCase())
                        );
                    }
                    
                    this.updatePagination();
                },

                updatePagination() {
                    this.eventsPagination.total = this.filteredEvents.length;
                    this.eventsPagination.totalPages = Math.ceil(this.filteredEvents.length / 10) || 1;
                    this.eventsPagination.current = 1;
                    this.updatePaginationRange();
                },

                updatePaginationRange() {
                    this.eventsPagination.from = (this.eventsPagination.current - 1) * 10 + 1;
                    this.eventsPagination.to = Math.min(this.eventsPagination.current * 10, this.eventsPagination.total);
                },

                prevPage() {
                    if (this.eventsPagination.current > 1) {
                        this.eventsPagination.current--;
                        this.updatePaginationRange();
                    }
                },

                nextPage() {
                    if (this.eventsPagination.current < this.eventsPagination.totalPages) {
                        this.eventsPagination.current++;
                        this.updatePaginationRange();
                    }
                },

                updateTime() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('id-ID');
                },

                formatNumber(num) {
                    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                },

                exportChart(type) {
                    const canvas = document.getElementById('demografiMainChart');
                    if (canvas) {
                        const link = document.createElement('a');
                        link.download = `chart-demografi-rw06-sukamaju-${Date.now()}.png`;
                        link.href = canvas.toDataURL();
                        link.click();
                    }
                },

                handleFileUpload(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.uploadForm.file = file;
                        this.uploadForm.fileName = file.name;
                        this.uploadForm.fileSize = (file.size / 1024).toFixed(2) + ' KB';
                    }
                },

                submitUpload() {
                    if (!this.uploadForm.rt || !this.uploadForm.jenis || !this.uploadForm.nik || !this.uploadForm.nama || !this.uploadForm.file) {
                        alert('Harap lengkapi semua field');
                        return;
                    }
                    
                    alert('Dokumen berhasil diupload untuk RW 06 Kampung Sukamaju!');
                    this.showUploadModal = false;
                    
                    this.uploadForm = {
                        rt: '',
                        jenis: '',
                        nik: '',
                        nama: '',
                        file: null,
                        fileName: '',
                        fileSize: ''
                    };
                },

                uploadDocument() {
                    this.showUploadModal = true;
                },

                filterDocuments(tabId) {
                    this.activeDocTab = tabId;
                    if (tabId === 'all') {
                        this.filteredDocuments = this.documents;
                    } else if (tabId === 'ktp') {
                        this.filteredDocuments = this.documents.filter(d => d.jenis === 'KTP');
                    } else if (tabId === 'kk') {
                        this.filteredDocuments = this.documents.filter(d => d.jenis === 'Kartu Keluarga');
                    } else if (tabId === 'akte') {
                        this.filteredDocuments = this.documents.filter(d => d.jenis === 'Akta Kelahiran');
                    }
                },

                previewDocument(doc) {
                    this.selectedDoc = doc;
                    this.showPreviewModal = true;
                },

                downloadDocument(doc) {
                    alert(`Mendownload dokumen ${doc.nama} dari RW 06 Kampung Sukamaju, Kelurahan Padasuka`);
                },

                printDocument(doc) {
                    alert(`Mencetak dokumen ${doc.nama}`);
                },

                deleteDocument(doc) {
                    this.selectedDoc = doc;
                    this.showDeleteModal = true;
                },

                confirmDelete() {
                    this.documents = this.documents.filter(d => d.id !== this.selectedDoc.id);
                    this.filterDocuments(this.activeDocTab);
                    this.showDeleteModal = false;
                    this.selectedDoc = null;
                    alert('Dokumen berhasil dihapus dari RW 06 Kampung Sukamaju');
                },

                viewAllDocuments() {
                    alert('Menampilkan semua dokumen RW 06 Kampung Sukamaju');
                },

                toggleMapLayers() {
                    alert('Fitur layers peta RW 06 Kampung Sukamaju akan segera tersedia');
                },

                toggleFullscreen() {
                    const mapContainer = this.$refs.mapContainer;
                    if (mapContainer.requestFullscreen) {
                        mapContainer.requestFullscreen();
                    }
                },

                zoomIn() {
                    if (this.map) this.map.zoomIn();
                },

                zoomOut() {
                    if (this.map) this.map.zoomOut();
                },

                centerMap() {
                    if (this.map) this.map.setView([-6.8821, 107.5426], 16);
                }
            }
        }
    </script>

    <!-- Additional Styles -->
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        /* Leaflet Popup Customization */
        .leaflet-popup-content {
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            line-height: 1.5;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 12px !important;
            padding: 0 !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15) !important;
            border: 1px solid #e5e7eb !important;
        }

        .leaflet-popup-tip {
            background: white !important;
            border: 1px solid #e5e7eb !important;
        }

        /* Modal Animations */
        [x-cloak] { display: none !important; }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Leaflet for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</x-layout>