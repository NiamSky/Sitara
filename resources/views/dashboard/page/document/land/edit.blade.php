@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Edit Surat Tanah` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">
                    Edit Surat Tanah: {{ $landCertificate->name }}
                </h3>

                <form action="{{ route('landcertificates.update', ['landcertificate' => $landCertificate->id]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- NIK and Name Fields -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="nik" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                NIK
                            </label>
                            <div class="mt-2">
                                <input type="text" name="nik" id="nik" value="{{ old('nik', $landCertificate->nik) }}" required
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
                                <input type="text" name="name" id="name" value="{{ old('name', $landCertificate->name) }}" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                    placeholder="Enter Nama">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Class Field -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label for="class" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                                Kelas
                            </label>
                            <div class="mt-2">
                                <input type="text" name="class" id="class" value="{{ old('class', $landCertificate->class) }}" required
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                    placeholder="Enter Kelas">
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
                            PDF Document <span class="text-xs text-gray-500">(Leave empty to keep current file)</span>
                        </label>
                        <div class="mt-2">
                            <input type="file" name="pdf_file" id="pdf_file" accept=".pdf"
                                class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary">
                            @error('pdf_file')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($landCertificate->pdf_path)
                            <div class="mt-3 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <a href="{{ route('landcertificates.download', $landCertificate->id) }}" class="text-primary hover:underline text-sm">
                                    Current File - Download PDF
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <a href="{{ route('landcertificates.index') }}"
                            class="rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Cancel
                        </a>
                        <button type="submit"
                            class="rounded-full border border-primary bg-primary px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:hover:bg-primary-400">
                            Update Certificate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection