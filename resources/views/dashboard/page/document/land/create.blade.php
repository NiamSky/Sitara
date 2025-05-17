@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Create Land Certificate` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Create New Land Certificate
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Add a new land certificate with document upload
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
                <form action="{{ route('landcertificates.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div class="col-span-full sm:col-span-1">
                            <label for="nik" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                NIK
                            </label>
                            <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary"
                                placeholder="Enter NIK">
                        </div>
                        
                        <div class="col-span-full sm:col-span-1">
                            <label for="name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Nama
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary"
                                placeholder="Enter name">
                        </div>
                        
                        <div class="col-span-full sm:col-span-1">
                            <label for="class" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Kelas
                            </label>
                            <input type="text" id="class" name="class" value="{{ old('class') }}" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary"
                                placeholder="Masukkan Kelas">
                        </div>
                        
                        <div class="col-span-full">
                            <label for="pdf_file" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                PDF Document
                            </label>
                            <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" required
                                class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-gray-900 focus:border-primary focus:ring-primary dark:border-gray-800 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400 dark:focus:border-primary">
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">PDF files only, max 10MB</p>
                        </div>
                        
                        <div class="col-span-full flex justify-end space-x-4 mt-6">
                            <a href="{{ route('landcertificates.index') }}"
                                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-primary focus:z-10 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700">
                                Cancel
                            </a>
                            <button type="submit"
                                class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:bg-primary dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                Create Certificate
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection