@extends('layouts.index')

@section('content')
    <!-- Sign In Button (Pojok Kanan Atas) -->
    <div class="absolute top-6 right-6 z-50">
        <a href="{{ route('login') }}"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition shadow-theme-xs">
            Sign In
        </a>
    </div>

    <!-- ===== Page Wrapper Start ===== -->
    <div class="relative p-6 bg-white dark:bg-gray-900 sm:p-0">
        <div class="relative flex flex-col justify-center w-full min-h-screen dark:bg-gray-900 sm:p-0">
            <!-- Main Content -->
            <div class="flex flex-col flex-1 w-full items-center">
                <!-- Header Section -->
                <div class="w-full max-w-3xl pt-16 mx-auto text-center px-4">
                    <h1 class="mb-4 text-3xl font-bold text-gray-800 dark:text-white/90 sm:text-4xl lg:text-5xl">
                        Bank Data Surat Tanah
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Cari informasi surat tanah.
                    </p>

                    <!-- Logo -->
                    <div class="mt-6 flex justify-center">
                        <img src="{{ asset('images/logo/logo-icon.svg') }}" alt="Logo Sertifikat Tanah"
                            class="h-80 w-auto object-contain">
                    </div>
                </div>

                <!-- Search Form -->
                <div class="w-full max-w-xl mx-auto mt-12 px-4">
                    <!-- Search Input -->
                    <form onsubmit="event.preventDefault(); redirectToSearch();" class="space-y-5">
                        <div class="relative">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Masukkan Nama <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" id="search-name" placeholder="Contoh: John Doe" autocomplete="off"
                                    class="dark:bg-gray-800 h-14 w-full rounded-lg border border-gray-300 bg-transparent px-4 pr-16 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:text-white/90 dark:placeholder:text-gray-500 dark:focus:border-brand-800"
                                    required />
                                <button type="button" onclick="quickSearch()"
                                    class="absolute z-30 text-gray-500 -translate-y-1/2 right-5 top-1/2 dark:text-gray-400 hover:text-brand-500 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>

                                <!-- Autocomplete Results Container -->
                                <div id="autocomplete-results"
                                    class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 rounded-md shadow-lg border border-gray-300 dark:border-gray-700 hidden">
                                </div>
                            </div>
                            @if (isset($not_found) && $not_found)
                                <p class="mt-2 text-sm text-red-500">Data sertifikat dengan nama tersebut tidak
                                    ditemukan.</p>
                            @endif
                            @if (session('error'))
                                <p class="mt-2 text-sm text-red-500">{{ session('error') }}</p>
                            @endif
                        </div>

                        <!-- Submit Button dengan jarak yang lebih proporsional -->
                        <div class="mt-6">
                            <button type="submit"
                                class="flex items-center justify-center w-full px-4 py-3.5 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/50">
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
                                window.location.href = `{{ url('search') }}?${searchParam}`;
                            }
                        }

                        function quickSearch() {
                            redirectToSearch();
                        }
                    </script>
                </div>

                <!-- Results Section -->
                @if (isset($certificate))
                    <div class="w-full max-w-2xl mx-auto mt-12 px-4">
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
                            <h2 class="mb-4 text-xl font-semibold text-gray-800 dark:text-white/90">
                                Hasil Pencarian
                            </h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">NIK</h3>
                                        <p class="text-lg font-medium text-gray-800 dark:text-white/90">
                                            {{ $certificate->nik }}
                                        </p>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama</h3>
                                        <p class="text-lg font-medium text-gray-800 dark:text-white/90">
                                            {{ $certificate->name }}
                                        </p>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Kelas</h3>
                                        <p class="text-lg font-medium text-gray-800 dark:text-white/90">
                                            {{ $certificate->class }}</p>
                                    </div>
                                </div>

                                @if ($certificate->pdf_path)
                                    <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <a href="{{ route('landcertificates.download', $certificate->id) }}"
                                            class="flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 10v6m0 0l-3-3m3 3l3-3m-9 3V7a3 3 0 013-3h7.5a3 3 0 013 3v9a3 3 0 01-3 3h-7.5a3 3 0 01-3-3z">
                                                </path>
                                            </svg>
                                            Download Dokumen
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif(request('nik') && !isset($certificate))
                    <div class="w-full max-w-2xl mx-auto mt-12 px-4">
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
                                <p class="mt-1 text-base text-gray-500 dark:text-gray-400">Tidak ada sertifikat tanah yang
                                    terdaftar dengan NIK tersebut.</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Info Cards Section -->
                <div class="w-full max-w-5xl mx-auto mt-16 px-4">
                    <h2 class="mb-8 text-2xl font-semibold text-center text-gray-800 dark:text-white/90">
                        Informasi Layanan
                    </h2>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <!-- Card 1 -->
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
                            <div
                                class="mb-4 inline-flex items-center justify-center rounded-lg bg-brand-100 p-3 dark:bg-brand-900/30">
                                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white/90">Pencarian Cepat</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Temukan informasi sertifikat tanah dengan cepat hanya dengan memasukkan NIK pemilik.
                            </p>
                        </div>

                        <!-- Card 2 -->
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
                            <div
                                class="mb-4 inline-flex items-center justify-center rounded-lg bg-brand-100 p-3 dark:bg-brand-900/30">
                                <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white/90">Akses Dokumen</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Download dan akses dokumen sertifikat tanah dalam format PDF secara langsung.
                            </p>
                        </div>

                        <!-- Card 3 -->
                        <div
                            class="p-6 rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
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
                                Sistem kami menjamin keamanan data pribadi dan dokumen sertifikat tanah Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Footer -->
                <div
                    class="w-full mt-16 bg-gray-50 dark:bg-gray-800/50 py-12 px-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
                        <!-- Kolom 1: Info -->
                        <div>
                            <img src="{{ asset('images/logo/logo.svg') }}" alt="Logo Sertifikat Tanah"
                                class="h-12 w-auto mb-4">
                            <p class="text-gray-600 dark:text-gray-300 text-sm">
                                Sistem arsip digital sertifikat tanah terintegrasi untuk kemudahan pelayanan publik.
                            </p>
                        </div>

                        <!-- Kolom 2: Kontak -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4 dark:text-white">Contact Center</h3>
                            <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    info@sertifikattanah.go.id
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                        </path>
                                    </svg>
                                    1500-123
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mt-0.5 mr-2 text-brand-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                        </path>
                                    </svg>
                                    +62 812-3456-7890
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
                                <div
                                    class="rounded-lg overflow-hidden shadow-md border border-gray-200 dark:border-gray-700">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3957.0367443623863!2d112.724911583479!3d-7.34977072341544!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e4aba757de71%3A0xca00f719c081821e!2sBungurasih%20Village%20Office!5e0!3m2!1sen!2sid!4v1747585911752!5m2!1sen!2sid"
                                        width="100%" height="200" style="border:0;" allowfullscreen=""
                                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"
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
                                        <span>Jl. Bungurasih Tengah No.7, Bungurasih, Kec. Waru, Kabupaten Sidoarjo, Jawa
                                            Timur 61256</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Copyright -->
                        <div class="w-full mt-8 pt-8 border-t border-gray-200 dark:border-gray-700 text-center px-4">
                            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mx-auto">
                                &copy; {{ date('Y') }} Bank Data Sertifikat Tanah. Hak Cipta Dilindungi.
                            </p>
                        </div>
                        <!-- Dark Mode Toggler -->
                        <div class="fixed z-50 bottom-6 right-6">
                            <button
                                class="inline-flex items-center justify-center text-white transition-colors rounded-full size-14 bg-brand-500 hover:bg-brand-600 shadow-theme-sm"
                                @click.prevent="darkMode = !darkMode" aria-label="Toggle dark mode">
                                <svg class="hidden fill-current dark:block" width="20" height="20"
                                    viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.99998 1.5415C10.4142 1.5415 10.75 1.87729 10.75 2.2915V3.5415C10.75 3.95572 10.4142 4.2915 9.99998 4.2915C9.58577 4.2915 9.24998 3.95572 9.24998 3.5415V2.2915C9.24998 1.87729 9.58577 1.5415 9.99998 1.5415ZM10.0009 6.79327C8.22978 6.79327 6.79402 8.22904 6.79402 10.0001C6.79402 11.7712 8.22978 13.207 10.0009 13.207C11.772 13.207 13.2078 11.7712 13.2078 10.0001C13.2078 8.22904 11.772 6.79327 10.0009 6.79327ZM5.29402 10.0001C5.29402 7.40061 7.40135 5.29327 10.0009 5.29327C12.6004 5.29327 14.7078 7.40061 14.7078 10.0001C14.7078 12.5997 12.6004 14.707 10.0009 14.707C7.40135 14.707 5.29402 12.5997 5.29402 10.0001ZM15.9813 5.08035C16.2742 4.78746 16.2742 4.31258 15.9813 4.01969C15.6884 3.7268 15.2135 3.7268 14.9207 4.01969L14.0368 4.90357C13.7439 5.19647 13.7439 5.67134 14.0368 5.96423C14.3297 6.25713 14.8045 6.25713 15.0974 5.96423L15.9813 5.08035ZM18.4577 10.0001C18.4577 10.4143 18.1219 10.7501 17.7077 10.7501H16.4577C16.0435 10.7501 15.7077 10.4143 15.7077 10.0001C15.7077 9.58592 16.0435 9.25013 16.4577 9.25013H17.7077C18.1219 9.25013 18.4577 9.58592 18.4577 10.0001ZM14.9207 15.9806C15.2135 16.2735 15.6884 16.2735 15.9813 15.9806C16.2742 15.6877 16.2742 15.2128 15.9813 14.9199L15.0974 14.036C14.8045 13.7431 14.3297 13.7431 14.0368 14.036C13.7439 14.3289 13.7439 14.8038 14.0368 15.0967L14.9207 15.9806ZM9.99998 15.7088C10.4142 15.7088 10.75 16.0445 10.75 16.4588V17.7088C10.75 18.123 10.4142 18.4588 9.99998 18.4588C9.58577 18.4588 9.24998 18.123 9.24998 17.7088V16.4588C9.24998 16.0445 9.58577 15.7088 9.99998 15.7088ZM5.96356 15.0972C6.25646 14.8043 6.25646 14.3295 5.96356 14.0366C5.67067 13.7437 5.1958 13.7437 4.9029 14.0366L4.01902 14.9204C3.72613 15.2133 3.72613 15.6882 4.01902 15.9811C4.31191 16.274 4.78679 16.274 5.07968 15.9811L5.96356 15.0972ZM4.29224 10.0001C4.29224 10.4143 3.95645 10.7501 3.54224 10.7501H2.29224C1.87802 10.7501 1.54224 10.4143 1.54224 10.0001C1.54224 9.58592 1.87802 9.25013 2.29224 9.25013H3.54224C3.95645 9.25013 4.29224 9.58592 4.29224 10.0001ZM4.9029 5.9637C5.1958 6.25659 5.67067 6.25659 5.96356 5.9637C6.25646 5.6708 6.25646 5.19593 5.96356 4.90303L5.07968 4.01915C4.78679 3.72626 4.31191 3.72626 4.01902 4.01915C3.72613 4.31204 3.72613 4.78692 4.01902 5.07981L4.9029 5.9637Z"
                                        fill="" />
                                </svg>
                                <svg class="fill-current dark:hidden" width="20" height="20" viewBox="0 0 20 20"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M17.4547 11.97L18.1799 12.1611C18.265 11.8383 18.1265 11.4982 17.8401 11.3266C17.5538 11.1551 17.1885 11.1934 16.944 11.4207L17.4547 11.97ZM8.0306 2.5459L8.57989 3.05657C8.80718 2.81209 8.84554 2.44682 8.67398 2.16046C8.50243 1.8741 8.16227 1.73559 7.83948 1.82066L8.0306 2.5459ZM12.9154 13.0035C9.64678 13.0035 6.99707 10.3538 6.99707 7.08524H5.49707C5.49707 11.1823 8.81835 14.5035 12.9154 14.5035V13.0035ZM16.944 11.4207C15.8869 12.4035 14.4721 13.0035 12.9154 13.0035V14.5035C14.8657 14.5035 16.6418 13.7499 17.9654 12.5193L16.944 11.4207ZM16.7295 11.7789C15.9437 14.7607 13.2277 16.9586 10.0003 16.9586V18.4586C13.9257 18.4586 17.2249 15.7853 18.1799 12.1611L16.7295 11.7789ZM10.0003 16.9586C6.15734 16.9586 3.04199 13.8433 3.04199 10.0003H1.54199C1.54199 14.6717 5.32892 18.4586 10.0003 18.4586V16.9586ZM3.04199 10.0003C3.04199 6.77289 5.23988 4.05695 8.22173 3.27114L7.83948 1.82066C4.21532 2.77574 1.54199 6.07486 1.54199 10.0003H3.04199ZM6.99707 7.08524C6.99707 5.52854 7.5971 4.11366 8.57989 3.05657L7.48132 2.03522C6.25073 3.35885 5.49707 5.13487 5.49707 7.08524H6.99707Z"
                                        fill="" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endsection
