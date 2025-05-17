@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Edit Land Certificate` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Edit Land Certificate
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Update land certificate information
                    </p>
                </div>

                <!-- Form Errors -->
                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/50 dark:bg-red-900/20 dark:text-red-400">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Land Certificate Form -->
                <form action="{{ route('landcertificates.update', $landCertificate->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div class="col-span-full sm:col-span-1">
                            <label for="nik" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                NIK
                            </label>
                            <input type="text" id="nik" name="nik" value="{{ old('nik', $landCertificate->nik) }}" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary"
                                placeholder="Enter NIK">
                        </div>
                        
                        <div class="col-span-full sm:col-span-1">
                            <label for="nama" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Nama
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $landCertificate->name) }}" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary"
                                placeholder="Enter Nama">
                        </div>
                        
                        <div class="col-span-full sm:col-span-1">
                            <label for="kelas" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Kelas
                            </label>
                            <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $landCertificate->class) }}" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary"
                                placeholder="Enter Kelas">
                        </div>
                        
                        <div class="col-span-full">
                            <label for="pdf_file" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                PDF Document
                            </label>
                            <input type="file" id="pdf_file" name="pdf_file" accept=".pdf"
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary">
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                PDF files only, max 10MB. Leave empty to keep current file.
                            </p>
                            
                            @if ($landCertificate->pdf_path)
                                <div class="mt-3 flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Current file:</span>
                                    <a href="{{ route('landcertificates.download', $landCertificate->id) }}" class="text-primary hover:underline text-sm">
                                        Download PDF
                                    </a>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-span-full flex justify-end space-x-4 mt-6">
                            <a href="{{ route('landcertificates.index') }}"
                                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-primary focus:z-10 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700">
                                Cancel
                            </a>
                            <button type="submit"
                                class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:bg-primary dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                Update Certificate
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection