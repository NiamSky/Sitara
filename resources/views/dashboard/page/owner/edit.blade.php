@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Edit Pemilik Tanah` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">
                    Edit Pemilik Tanah: {{ $person->name }}
                </h3>

                <form action="{{ route('persons.update', ['person' => $person->id]) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-800 dark:text-white/90">
                            Nama Pemilik
                        </label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" value="{{ old('name', $person->name) }}" required
                                class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder-gray-500 dark:focus:border-primary"
                                placeholder="Masukkan Nama Pemilik">
                            @error('name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Land Certificates Info -->
                    @if ($person->landCertificates->count() > 0)
                        <div class="mt-4">
                            <h4 class="text-md font-medium text-gray-800 dark:text-white/90 mb-2">
                                Surat Tanah Terkait ({{ $person->landCertificates->count() }})
                            </h4>
                            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach($person->landCertificates as $cert)
                                        <li class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $cert->no_tanah }} (Kelas: {{ $cert->class }})
                                            <a href="{{ route('landcertificates.edit', ['landCertificate' => $cert->id]) }}" class="text-primary hover:underline ml-2">
                                                Edit
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Buttons -->
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <a href="{{ route('persons.index') }}"
                            class="rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Cancel
                        </a>
                        <button type="submit"
                            class="rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            Update Pemilik
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection