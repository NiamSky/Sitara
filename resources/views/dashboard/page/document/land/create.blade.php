@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Penambahan Surat Tanah` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">
                    Penambahan Surat Tanah Baru
                </h3>

                <form action="{{ route('landcertificates.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <!-- No Tanah dan Nama Fields -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="no_tanah"
                                class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                No. Tanah
                            </label>
                            <div class="mt-2">
                                <input type="text" name="no_tanah" id="no_tanah" value="{{ old('no_tanah') }}" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                    placeholder="Masukkan Nomor Tanah">
                                @error('no_tanah')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="person_id"
                                class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                Nama Pemilik
                            </label>
                            <div class="mt-2">
                                <select name="person_id" id="person_id"
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary">
                                    <option value="">-- Pilih Pemilik --</option>
                                    @foreach ($persons as $person)
                                        <option value="{{ $person->id }}"
                                            {{ old('person_id') == $person->id ? 'selected' : '' }}>
                                            {{ $person->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('person_id')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Tidak menemukan pemilik?
                                    <a href="{{ route('persons.create') }}" class="text-primary hover:underline"
                                        target="_blank">
                                        Klik disini untuk menambah pemilik baru
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- class Field sebagai Select -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="class"
                                class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                Kelas
                            </label>
                            <div class="mt-2">
                                <select name="class" id="class" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary">
                                    <option value="" disabled {{ old('class') ? '' : 'selected' }}>Pilih Kelas
                                    </option>
                                    <option value="D-I" {{ old('class') == 'D-I' ? 'selected' : '' }}>D-I</option>
                                    <option value="D-II" {{ old('class') == 'D-II' ? 'selected' : '' }}>D-II</option>
                                    <option value="D-III" {{ old('class') == 'D-III' ? 'selected' : '' }}>D-III</option>
                                    <option value="D-IV" {{ old('class') == 'D-IV' ? 'selected' : '' }}>D-IV</option>
                                </select>
                                @error('class')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <!-- Empty space for grid alignment -->
                        </div>
                    </div>

                    <!-- PDF Document Field -->
                    <div>
                        <label for="pdf_file" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                            PDF Document
                        </label>
                        <div class="mt-2">
                            <input type="file" name="pdf_file" id="pdf_file" accept=".pdf" required
                                class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary">
                            <p class="mt-1 text-xs text-gray-500">PDF files only, max 10MB</p>
                            @error('pdf_file')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <a href="{{ route('landcertificates.index') }}"
                            class="rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Cancel
                        </a>
                        <button type="submit"
                            class="rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Create Certificate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            const personIdInput = document.getElementById('person_id');
            const dropdownMenu = document.getElementById('autocomplete-dropdown');
            let debounceTimer;
            let currentFocus = -1;

            // Function to fetch data from API based on input
            function fetchAutocompleteData(query) {
                // Clear previous suggestions
                dropdownMenu.innerHTML = '';

                // Don't search if query is too short
                if (!query || query.length < 2) {
                    dropdownMenu.classList.add('hidden');
                    return;
                }

                // Fetch data from API
                fetch(`{{ route('landcertificates.autocomplete') }}?term=${encodeURIComponent(query)}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Clear previous suggestions
                        dropdownMenu.innerHTML = '';

                        if (data && data.length > 0) {
                            // Show dropdown
                            dropdownMenu.classList.remove('hidden');

                            // Add each suggestion to dropdown
                            data.forEach(person => {
                                const item = document.createElement('div');
                                item.textContent = person.name;
                                item.dataset.id = person.id;
                                item.className =
                                    'px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer';

                                // Add click event to set input value and person ID
                                item.addEventListener('click', function() {
                                    nameInput.value = person.name;
                                    personIdInput.value = person.id;
                                    dropdownMenu.classList.add('hidden');
                                });

                                // Add to dropdown
                                dropdownMenu.appendChild(item);
                            });
                        } else {
                            // Hide dropdown if no results
                            dropdownMenu.classList.add('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching autocomplete data:', error);
                        dropdownMenu.classList.add('hidden');
                    });
            }

            // Input event to trigger autocomplete
            nameInput.addEventListener('input', function() {
                const query = this.value;

                // Reset person_id when manually typing
                personIdInput.value = '';

                // Clear previous timer
                clearTimeout(debounceTimer);

                // Set new timer to avoid too many requests
                debounceTimer = setTimeout(() => {
                    fetchAutocompleteData(query);
                }, 300);
            });

            // Click outside to hide dropdown
            document.addEventListener('click', function(e) {
                if (e.target !== nameInput) {
                    dropdownMenu.classList.add('hidden');
                }
            });

            // Focus input to show dropdown again if there's text
            nameInput.addEventListener('focus', function() {
                if (this.value.length >= 2) {
                    fetchAutocompleteData(this.value);
                }
            });

            // Keyboard navigation
            nameInput.addEventListener('keydown', function(e) {
                const items = dropdownMenu.querySelectorAll('div');

                if (!items.length) return;

                switch (e.key) {
                    case "ArrowDown":
                        currentFocus++;
                        addActive(items);
                        e.preventDefault();
                        break;

                    case "ArrowUp":
                        currentFocus--;
                        addActive(items);
                        e.preventDefault();
                        break;

                    case "Enter":
                        if (currentFocus > -1) {
                            if (items[currentFocus]) {
                                e.preventDefault();
                                items[currentFocus].click();
                            }
                        }
                        break;

                    case "Escape":
                        dropdownMenu.classList.add('hidden');
                        currentFocus = -1;
                        break;
                }
            });

            // Highlight active item
            function addActive(items) {
                if (!items) return false;

                // Clear all active items
                removeActive(items);

                // Adjust focus if needed
                if (currentFocus >= items.length) currentFocus = 0;
                if (currentFocus < 0) currentFocus = (items.length - 1);

                // Add active class
                items[currentFocus].classList.add('bg-gray-100', 'dark:bg-gray-800');
            }

            // Remove all active highlights
            function removeActive(items) {
                for (let i = 0; i < items.length; i++) {
                    items[i].classList.remove('bg-gray-100', 'dark:bg-gray-800');
                }
            }
        });
    </script>
@endpush
