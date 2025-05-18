@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Detail Surat Tanah` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <div class="mb-6 flex justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Detail Surat Tanah
                    </h3>
                    <div class="flex space-x-2">
                        <a href="{{ route('landcertificates.edit', $landCertificate->id) }}"
                            class="rounded-full border border-primary bg-white px-4 py-2 text-sm font-medium text-primary shadow-sm hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 dark:border-primary dark:bg-gray-800 dark:hover:bg-gray-700">
                            Edit
                        </a>
                        <a href="{{ route('landcertificates.index') }}"
                            class="rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Back
                        </a>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">NIK</h4>
                            <p class="text-base font-medium text-gray-800 dark:text-white/90">{{ $landCertificate->nik }}</p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama</h4>
                            <p class="text-base font-medium text-gray-800 dark:text-white/90">{{ $landCertificate->name }}</p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Kelas</h4>
                            <p class="text-base font-medium text-gray-800 dark:text-white/90">{{ $landCertificate->class }}</p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">PDF Document</h4>
                            <a href="{{ route('landcertificates.download', $landCertificate->id) }}" 
                                class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-primary bg-primary px-3 py-1.5 text-center text-sm font-medium text-white shadow-sm transition-colors hover:border-primary-400 hover:bg-primary-600 focus:outline-none focus:ring-4 focus:ring-primary-100 dark:border-primary-400 dark:bg-primary-400 dark:hover:border-primary-300 dark:hover:bg-primary-300 dark:focus:ring-primary-600/50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m-9 3V7a3 3 0 013-3h7.5a3 3 0 013 3v9a3 3 0 01-3 3h-7.5a3 3 0 01-3-3z"></path>
                                </svg>
                                Download PDF
                            </a>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Created At</h4>
                            <p class="text-base font-medium text-gray-800 dark:text-white/90">
                                {{ $landCertificate->created_at->format('F d, Y H:i') }}
                            </p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</h4>
                            <p class="text-base font-medium text-gray-800 dark:text-white/90">
                                {{ $landCertificate->updated_at->format('F d, Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection