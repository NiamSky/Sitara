@extends('layouts.index')

@section('content')
    <!-- Navbar -->
    <nav
        class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-sm dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center space-x-3">
                    <!-- SITARA Text Logo -->
                    <div class="flex items-center space-x-2">
                        <h1 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                            SI<span class="text-brand-500">TARA</span>
                        </h1>
                        <div class="h-6 w-px bg-gray-300 dark:bg-gray-700"></div>
                        <div class="flex flex-col justify-center">
                            <span class="text-sm font-semibold text-gray-800 dark:text-white">BUNGURASIH</span>
                            <span class="text-xs text-gray-600 dark:text-gray-400 leading-none">Sistem Informasi Tanah dan
                                Arsip</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:space-x-8">
                    <a href="#home"
                        class="text-gray-900 dark:text-white hover:text-brand-500 px-3 py-2 text-sm font-medium">Beranda</a>
                    <a href="#about"
                        class="text-gray-900 dark:text-white hover:text-brand-500 px-3 py-2 text-sm font-medium">Tentang</a>
                    <a href="#contact"
                        class="text-gray-900 dark:text-white hover:text-brand-500 px-3 py-2 text-sm font-medium">Kontak</a>
                </div>

                <!-- Sign In & Dark Mode -->
                <div class="flex items-center space-x-4">
                    <button
                        class="p-2 text-gray-500 dark:text-gray-400 hover:text-brand-500 dark:hover:text-brand-400 transition"
                        @click.prevent="darkMode = !darkMode">
                        <svg class="hidden w-5 h-5 fill-current dark:block" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" />
                        </svg>
                        <svg class="w-5 h-5 fill-current dark:hidden" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                        </svg>
                    </button>
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition">
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="relative min-h-screen overflow-hidden" id="home">
        <!-- Background Image with Blur -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <picture>
                <!-- Mobile-first image -->
                <source media="(max-width: 640px)" srcset="{{ asset('images/hero-bg.webp') }}">
                <!-- Tablet image -->
                <source media="(max-width: 1024px)" srcset="{{ asset('images/hero-bg.webp') }}">
                <!-- Desktop image -->
                <img src="{{ asset('images/hero-bg.webp') }}" alt="Hero Background"
                    class="w-full h-full object-cover object-center md:object-[center_center] transform scale-105 min-h-[100vh] select-none blur-md">
            </picture>

            <!-- Gradient overlays -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-black/30"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/30 via-transparent to-black/30"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-screen flex items-center">
            <div class="w-full py-16 sm:py-20 lg:py-24">
                <div class="text-center space-y-8">
                    <!-- Title -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight leading-tight">
                        Bank Data Surat Tanah Digital
                    </h1>

                    <!-- Logo Container -->
                    <div class="flex justify-center items-center py-8">
                        <div class="relative">
                            <!-- Glow effect -->
                            <div class="absolute inset-0 bg-white/10 rounded-full blur-3xl transform scale-110"></div>

                            <!-- Logo with larger sizes -->
                            <img src="{{ asset('images/logo/logo-icon.svg') }}" alt="Logo Sertifikat Tanah"
                                class="h-40 sm:h-48 lg:h-56 xl:h-64 w-auto object-contain relative z-10 transform transition-transform duration-500 hover:scale-105">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="max-w-3xl mx-auto">
                        <p class="text-lg sm:text-xl lg:text-2xl text-white/90 leading-relaxed">
                            SITARA merupakan hasil kerja sama antara
                            <span class="font-medium text-white">Kelurahan Bungurasih</span> dan
                            <span class="font-medium text-white">Sarjana Terapan Administrasi Negara, Universitas Negeri
                                Surabaya</span>
                            dalam menyediakan akses informasi terkait digitalisasi arsip PTSL
                        </p>
                    </div>

                    <!-- CTA Button -->
                    <div class="pt-4">
                        <div class="mb-2">
                            <span class="block text-sm text-white text-center">
                                Validitas surat tanah bisa diakses di bawah ini
                            </span>
                        </div>
                        <a href="#search-section"
                            class="group inline-flex items-center px-8 py-4 text-lg font-medium text-white bg-brand-500 rounded-xl hover:bg-brand-600 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg hover:shadow-brand-500/25">
                            Mulai Pencarian
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black/20 to-transparent z-10"></div>
    </div>

    <!-- ===== Page Wrapper Start ===== -->
    <div class="relative bg-white dark:bg-gray-900 min-h-screen flex flex-col">
        <div class="flex-grow container mx-auto px-4 py-6 sm:py-12">
            <!-- Main Content with better spacing -->
            <div class="flex flex-col items-center">

                <!-- Search Form with better proportions -->
                <div class="w-full max-w-lg mx-auto mb-16" id="search-section">
                    <!-- Search Input -->
                    <form onsubmit="event.preventDefault(); redirectToSearch();" class="space-y-6">
                        <div class="relative">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Masukkan Nama <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" id="search-name" placeholder="Contoh: John Doe" autocomplete="off"
                                    class="dark:bg-gray-800 h-12 w-full rounded-lg border border-gray-300 bg-transparent px-4 pr-16 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-800"
                                    required />
                                <button type="button" onclick="quickSearch()"
                                    class="absolute z-30 text-gray-500 -translate-y-1/2 right-4 top-1/2 dark:text-gray-400 hover:text-brand-500 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>

                                <!-- Autocomplete Results Container -->
                                <div id="autocomplete-results"
                                    class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 rounded-md shadow-lg border border-gray-300 dark:border-gray-700 hidden overflow-hidden max-h-60 overflow-y-auto">
                                </div>
                            </div>
                            @if (isset($not_found) && $not_found)
                                <p class="mt-2 text-sm text-red-500">Data surat dengan nama tersebut tidak
                                    ditemukan.</p>
                            @endif
                            @if (session('error'))
                                <p class="mt-2 text-sm text-red-500">{{ session('error') }}</p>
                            @endif
                        </div>

                        <!-- Submit Button dengan jarak yang lebih proporsional -->
                        <div>
                            <button type="submit"
                                class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                Cari Data
                            </button>
                        </div>
                    </form>

                    <script>
                        // Javascript tetap sama seperti sebelumnya
                        // Variabel untuk menyimpan ID person yang dipilih
                        let selectedPersonId = null;

                        // Fungsi untuk menangani autocomplete
                        document.addEventListener('DOMContentLoaded', function() {
                            const searchInput = document.getElementById('search-name');
                            const autocompleteResults = document.getElementById('autocomplete-results');

                            // Tambahkan event listener untuk input
                            searchInput.addEventListener('input', function() {
                                const query = this.value.trim();

                                if (query.length < 2) {
                                    autocompleteResults.classList.add('hidden');
                                    return;
                                }

                                // Kirim permintaan AJAX untuk autocomplete
                                fetch(`{{ route('landcertificates.autocomplete') }}?term=${encodeURIComponent(query)}`)
                                    .then(response => response.json())
                                    .then(data => {
                                        autocompleteResults.innerHTML = '';

                                        if (data.length > 0) {
                                            data.forEach(person => {
                                                const item = document.createElement('div');
                                                item.classList.add('p-3', 'cursor-pointer', 'hover:bg-gray-100',
                                                    'dark:hover:bg-gray-700');
                                                item.textContent = person.name;
                                                item.dataset.id = person.id;

                                                item.addEventListener('click', function() {
                                                    searchInput.value = person.name;
                                                    selectedPersonId = person.id;
                                                    autocompleteResults.classList.add('hidden');
                                                });

                                                autocompleteResults.appendChild(item);
                                            });

                                            autocompleteResults.classList.remove('hidden');
                                        } else {
                                            autocompleteResults.classList.add('hidden');
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        autocompleteResults.classList.add('hidden');
                                    });
                            });

                            // Sembunyikan hasil autocomplete saat klik di luar
                            document.addEventListener('click', function(event) {
                                if (!searchInput.contains(event.target) && !autocompleteResults.contains(event.target)) {
                                    autocompleteResults.classList.add('hidden');
                                }
                            });
                        });

                        function redirectToSearch() {
                            const nameValue = document.getElementById('search-name').value.trim();

                            if (nameValue) {
                                if (nameValue.length < 1) {
                                    alert('Nama tidak boleh kosong.');
                                    return;
                                }

                                const searchParam = selectedPersonId ? `personId=${selectedPersonId}` :
                                    `name=${encodeURIComponent(nameValue)}`;
                                window.location.href = `{{ route('landcertificates.search') }}?${searchParam}`;

                            }
                        }

                        function quickSearch() {
                            redirectToSearch();
                        }
                    </script>
                </div>

                <!-- Results Section - Improved width and spacing -->
                @if (isset($certificates))
                    <div class="w-full max-w-2xl mx-auto mb-16">
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
                            <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-white/90">
                                Hasil Pencarian
                            </h2>

                            @foreach ($certificates as $certificate)
                                <div class="mb-6 last:mb-0">
                                    <div
                                        class="pb-4 mb-4 border-b border-gray-200 dark:border-gray-700 last:border-0 last:pb-0 last:mb-0">
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama</h3>
                                                <p class="text-lg font-medium text-gray-800 dark:text-white/90">
                                                    {{ $certificate->person->name }}
                                                </p>
                                            </div>
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">No Tanah
                                                </h3>
                                                <p class="text-lg font-medium text-gray-800 dark:text-white/90">
                                                    {{ $certificate->no_tanah }}
                                                </p>
                                            </div>
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Kelas</h3>
                                                <p class="text-lg font-medium text-gray-800 dark:text-white/90">
                                                    {{ $certificate->class }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif(request()->has('personId') || request()->has('name'))
                    <div class="w-full max-w-2xl mx-auto mb-16">
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
                            <div class="flex flex-col items-center justify-center text-center">
                                <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 mb-4" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                <h2 class="text-xl font-medium text-gray-900 dark:text-white/90">Data Tidak Ditemukan</h2>
                                <p class="mt-1 text-base text-gray-500 dark:text-gray-400">
                                    Tidak ada sertifikat tanah yang terdaftar dengan nama tersebut.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Info Cards Section - Better grid and responsive layout -->
                <div class="w-full max-w-5xl mx-auto mb-16" id="about">
                    <h2 class="mb-8 text-2xl font-semibold text-center text-gray-800 dark:text-white/90">
                        Informasi Layanan
                    </h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <!-- Card 1 -->
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50 flex flex-col h-full">
                            <div
                                class="mb-4 inline-flex items-center justify-center rounded-lg bg-brand-100 p-3 dark:bg-brand-900/30">
                                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white/90">Pencarian Cepat</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Temukan informasi surat tanah dengan cepat hanya dengan memasukkan NIK pemilik.
                            </p>
                        </div>

                        <!-- Card 2 -->
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50 flex flex-col h-full">
                            <div
                                class="mb-4 inline-flex items-center justify-center rounded-lg bg-brand-100 p-3 dark:bg-brand-900/30">
                                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white/90">Data Aman</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Sistem kami menjamin keamanan data pribadi dan dokumen surat tanah Anda.
                            </p>
                        </div>

                        <!-- Card 3 (Added for balance) -->
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50 flex flex-col h-full md:col-span-2 lg:col-span-1">
                            <div
                                class="mb-4 inline-flex items-center justify-center rounded-lg bg-brand-100 p-3 dark:bg-brand-900/30">
                                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white/90">Informasi Lengkap</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Dapatkan informasi surat tanah yang lengkap dan akurat dari database resmi kami.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Footer with better spacing -->
        <div
            class="w-full bg-gray-50 dark:bg-gray-800/50 py-12 px-4 border-t border-gray-200 dark:border-gray-700 mt-auto">
            <div class="max-w-6xl mx-auto">
                <!-- Grid Layout for Main Footer Content -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                    <!-- Kolom 1: Info -->
                    <div>
                        <div class="flex items-center space-x-4 mb-6">
                            <img src="{{ asset('images/logo/logo.svg') }}" alt="Logo Sertifikat Tanah"
                                class="h-10 md:h-12 w-auto">
                            <img src="{{ asset('images/logo/logo-unesa.svg') }}" alt="Logo Sertifikat Tanah"
                                class="h-10 md:h-12 w-auto">

                        </div>
                        <p class="text-gray-600 dark:text-gray-300 text-sm text-justify">
                            SITARA merupakan hasil kerja sama antara
                            <span class="font-medium text-gray-800 dark:text-white">Kelurahan Bungurasih</span> dan
                            <span class="font-medium text-gray-800 dark:text-white">Program Studi D4 Administrasi Negara,
                                Universitas Negeri Surabaya</span>
                            dalam menyediakan akses informasi terkait digitalisasi arsip PTSL
                        </p>
                    </div>

                    <!-- Kolom 2: Kontak -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 dark:text-white" id="contact">Contact Center</h3>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span>Bungurasihwaru@gmail.com</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                <span>031-85585017</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                    </path>
                                </svg>
                                <span>+6282234210413</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Kolom 3: Sosial Media -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 dark:text-white">Sosial Media</h3>
                        <div class="flex space-x-4">
                            <a href="https://www.instagram.com/desa.bungurasih?igsh=ZWxyMTI0c2kzZjE4"
                                class="text-gray-600 hover:text-brand-500 dark:text-gray-300 dark:hover:text-brand-400 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="text-gray-600 hover:text-brand-500 dark:text-gray-300 dark:hover:text-brand-400 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="text-gray-600 hover:text-brand-500 dark:text-gray-300 dark:hover:text-brand-400 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom 4: Info Lokasi -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 dark:text-white">Lokasi Kami</h3>
                        <div class="space-y-4">
                            <!-- Google Maps -->
                            <div class="rounded-lg overflow-hidden shadow-md border border-gray-200 dark:border-gray-700">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3957.0367443623863!2d112.724911583479!3d-7.34977072341544!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e4aba757de71%3A0xca00f719c081821e!2sBungurasih%20Village%20Office!5e0!3m2!1sen!2sid!4v1747585911752!5m2!1sen!2sid"
                                    width="100%" height="160" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    class="dark:brightness-90 dark:contrast-110">
                                </iframe>
                            </div>

                            <!-- Alamat Text -->
                            <div class="text-sm text-gray-600 dark:text-gray-300">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>Jl. Bungurasih Tengah No.7, Bungurasih, Kec. Waru, Kabupaten Sidoarjo,
                                        Jawa Timur 61256</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Copyright Section - Separated and Centered -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        &copy; {{ date('Y') }} Sarjana Terapan Administrasi Negara Unesa </br>Hak Cipta Dilindungi
                    </p>
                </div>
            </div>
        </div>

    </div>

    <style>
        .blur-[2px] {
            backdrop-filter: blur(2px);
        }

        .bg-black/40 {
            background-color: rgba(0, 0, 0, 0.4);
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection
