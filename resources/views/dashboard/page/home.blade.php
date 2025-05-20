@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Home` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <!-- Metric Item - Total Sertifikat -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 dark:bg-gray-800">
                        <svg class="fill-green-600 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M4.29297 8.19203V16.0946C4.29297 16.3787 4.45347 16.6384 4.70757 16.7654L11.25 20.0366V11.6513C11.1631 11.6205 11.0777 11.5843 10.9942 11.5426L4.29297 8.19203ZM12.75 20.037L19.2933 16.7654C19.5474 16.6384 19.7079 16.3787 19.7079 16.0946V8.19202L13.0066 11.5426C12.9229 11.5844 12.8372 11.6208 12.75 11.6516V20.037ZM13.0066 2.41456C12.3732 2.09786 11.6277 2.09786 10.9942 2.41456L4.03676 5.89319C3.27449 6.27432 2.79297 7.05342 2.79297 7.90566V16.0946C2.79297 16.9469 3.27448 17.726 4.03676 18.1071L10.9942 21.5857L11.3296 20.9149L10.9942 21.5857C11.6277 21.9024 12.3732 21.9024 13.0066 21.5857L19.9641 18.1071C20.7264 17.726 21.2079 16.9469 21.2079 16.0946V7.90566C21.2079 7.05342 20.7264 6.27432 19.9641 5.89319L13.0066 2.41456Z" />
                        </svg>
                    </div>

                    <div class="mt-5 flex items-end justify-between">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Total Surat</span>
                            <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">
                                {{ $certificateCount ?? 0 }}
                            </h4>
                        </div>
                    </div>
                </div>

                <!-- Metric Item - Total Pengguna -->
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 dark:bg-gray-800">
                        <svg class="fill-blue-600 dark:fill-white/90" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M8.80443 5.60156C7.59109 5.60156 6.60749 6.58517 6.60749 7.79851C6.60749 9.01185 7.59109 9.99545 8.80443 9.99545C10.0178 9.99545 11.0014 9.01185 11.0014 7.79851C11.0014 6.58517 10.0178 5.60156 8.80443 5.60156ZM5.10749 7.79851C5.10749 5.75674 6.76267 4.10156 8.80443 4.10156C10.8462 4.10156 12.5014 5.75674 12.5014 7.79851C12.5014 9.84027 10.8462 11.4955 8.80443 11.4955C6.76267 11.4955 5.10749 9.84027 5.10749 7.79851ZM4.86252 15.3208C4.08769 16.0881 3.70377 17.0608 3.51705 17.8611C3.48384 18.0034 3.5211 18.1175 3.60712 18.2112C3.70161 18.3141 3.86659 18.3987 4.07591 18.3987H13.4249C13.6343 18.3987 13.7992 18.3141 13.8937 18.2112C13.9797 18.1175 14.017 18.0034 13.9838 17.8611C13.7971 17.0608 13.4132 16.0881 12.6383 15.3208C11.8821 14.572 10.6899 13.955 8.75042 13.955C6.81096 13.955 5.61877 14.572 4.86252 15.3208ZM3.8071 14.2549C4.87163 13.2009 6.45602 12.455 8.75042 12.455C11.0448 12.455 12.6292 13.2009 13.6937 14.2549C14.7397 15.2906 15.2207 16.5607 15.4446 17.5202C15.7658 18.8971 14.6071 19.8987 13.4249 19.8987H4.07591C2.89369 19.8987 1.73504 18.8971 2.05628 17.5202C2.28015 16.5607 2.76117 15.2906 3.8071 14.2549Z" />
                        </svg>
                    </div>

                    <div class="mt-5 flex items-end justify-between">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Total Pengguna</span>
                            <h4 class="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">
                                {{ $userCount ?? 0 }}
                            </h4>
                        </div>
                    </div>
                </div>

                <!-- Recent Certificates - Dipindahkan ke dalam grid Stats Cards -->
                <div class="col-span-1 sm:col-span-2">
                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6 h-full">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                                Surat Terbaru
                            </h3>
                            {{-- <a href="{{ route('admin.landcertificates.index') }}" class="text-sm text-primary hover:underline font-medium">
                                Lihat Semua
                            </a> --}}
                        </div>

                        <div class="space-y-4">
                            @forelse($recentCertificates as $certificate)
                                <!-- Certificate Item -->
                                <div
                                    class="flex items-start gap-3 p-3 border border-gray-100 rounded-lg hover:bg-gray-50 transition-colors dark:border-gray-700 dark:hover:bg-white/5">
                                    <div
                                        class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 dark:bg-gray-800">
                                        <svg class="h-5 w-5 fill-green-600 dark:fill-white/90" viewBox="0 0 20 20"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9 2C8.44772 2 8 2.44772 8 3V3.10002C4.99513 3.54172 2.73131 6.07813 2.1748 9.25H3C3.55228 9.25 4 9.69772 4 10.25C4 10.8023 3.55228 11.25 3 11.25H2.2002C2.85572 14.2278 5.15753 16.6005 8 17.1V17C8 16.4477 8.44772 16 9 16C9.55229 16 10 16.4477 10 17V17.1C13.0826 16.546 15.5084 13.8271 15.9504 10.5H16.5C17.0523 10.5 17.5 10.0523 17.5 9.5C17.5 8.94772 17.0523 8.5 16.5 8.5H15.9188C15.439 5.70752 13.3315 3.41895 10.6223 2.68003C10.406 2.2542 9.74831 2 9 2ZM10 11.75C10.6904 11.75 11.25 11.1904 11.25 10.5C11.25 9.80964 10.6904 9.25 10 9.25C9.30964 9.25 8.75 9.80964 8.75 10.5C8.75 11.1904 9.30964 11.75 10 11.75Z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-700 dark:text-white/90">
                                            {{ $certificate->person->name }}
                                        </p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                No. Tanah: {{ $certificate->no_tanah }}
                                            </span>
                                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                            <span
                                                class="text-xs px-1.5 py-0.5 bg-blue-50 text-blue-700 rounded dark:bg-blue-900/30 dark:text-blue-300">
                                                {{ $certificate->class }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($certificate->pdf_path)
                                        <a href="{{ route('landcertificates.download', ['landCertificate' => $certificate->id, 'v' => time()]) }}" target="_blank"
                                            class="ml-auto">
                                            <svg class="w-5 h-5 text-gray-400 hover:text-blue-600 dark:text-gray-500 dark:hover:text-blue-400"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    Belum ada surat yang diupload
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6">
                <!-- Certificates by No. Tanah Table -->
                <!-- Di bagian tabel statistik sertifikat -->
                <div class="col-span-12">
                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                                    Statistik Surat per Pemilik
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Jumlah surat yang dimiliki tiap individu
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <!-- Filter buttons -->
                                <div x-data="{ selected: 'all' }"
                                    class="inline-flex w-fit items-center gap-0.5 rounded-lg bg-gray-100 p-0.5 dark:bg-gray-900">
                                    <button @click="selected = 'all'"
                                        :class="selected === 'all' ?
                                            'shadow-theme-xs text-gray-900 dark:text-white bg-white dark:bg-gray-800' :
                                            'text-gray-500 dark:text-gray-400'"
                                        class="px-3 py-2 font-medium rounded-md text-theme-sm hover:text-gray-900 dark:hover:text-white">
                                        Semua
                                    </button>
                                    <button @click="selected = 'top'"
                                        :class="selected === 'top' ?
                                            'shadow-theme-xs text-gray-900 dark:text-white bg-white dark:bg-gray-800' :
                                            'text-gray-500 dark:text-gray-400'"
                                        class="px-3 py-2 font-medium rounded-md text-theme-sm hover:text-gray-900 dark:hover:text-white">
                                        Terbanyak
                                    </button>
                                </div>
                            </div>
                        </div>

                        @if (count($personCounts) > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-separate border-spacing-0">
                                    <thead>
                                        <tr class="bg-gray-50 dark:bg-white/5">
                                            <th
                                                class="px-6 py-4 text-xs font-medium text-gray-500 uppercase dark:text-gray-400 rounded-tl-lg">
                                                Nama Pemilik
                                            </th>
                                            <th
                                                class="px-6 py-4 text-xs font-medium text-gray-500 uppercase dark:text-gray-400 rounded-tr-lg">
                                                Jumlah Surat
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($personCounts as $person)
                                            <tr
                                                class="border-b border-gray-200 dark:border-gray-800 hover:bg-gray-50/50 dark:hover:bg-white/5">
                                                <td
                                                    class="px-6 py-4 text-sm font-medium text-gray-800 dark:text-white/90 whitespace-nowrap">
                                                    {{ $person->name }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                        {{ $person->land_certificates_count }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-10 text-gray-500 dark:text-gray-400">
                                Belum ada data surat yang tersedia untuk dianalisis
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- JavaScript for Charts -->
    <script>
        // Wait for document to load
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Certificate Class Distribution
            const chartOneOptions = {
                series: {!! json_encode(array_values($classCounts)) !!},
                chart: {
                    type: 'pie',
                    height: 300,
                    fontFamily: 'inherit',
                },
                labels: {!! json_encode(array_keys($classCounts)) !!},
                colors: ['#4ade80', '#3b82f6', '#f97316', '#8b5cf6', '#ec4899'],
                legend: {
                    position: 'bottom',
                    fontFamily: 'inherit',
                    fontSize: '14px',
                    markers: {
                        radius: 12
                    }
                },
                stroke: {
                    width: 2
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return Math.round(val) + "%";
                    },
                    style: {
                        fontFamily: 'inherit',
                        fontSize: '14px'
                    }
                },
                tooltip: {
                    style: {
                        fontFamily: 'inherit'
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 300
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            // Initialize Charts
            if (document.getElementById('chartOne')) {
                const chartOne = new ApexCharts(document.getElementById('chartOne'), chartOneOptions);
                chartOne.render();
            }
        });
    </script>
@endsection
