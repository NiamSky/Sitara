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

                <form action="{{ route('landcertificates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- NIK and Nama Fields -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="nik" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                NIK
                            </label>
                            <div class="mt-2">
                                <input type="text" name="nik" id="nik" value="{{ old('nik') }}" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                    placeholder="Enter NIK">
                                @error('nik')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                Nama
                            </label>
                            <div class="mt-2">
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                    placeholder="Enter Nama">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- class Field -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="class" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                Kelas
                            </label>
                            <div class="mt-2">
                                <input type="text" name="class" id="class" value="{{ old('class') }}" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                    placeholder="Enter class">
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
                            class="rounded-full border border-primary bg-primary px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:hover:bg-primary-400">
                            Create Certificate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection