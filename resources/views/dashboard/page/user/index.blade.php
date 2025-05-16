@extends('dashboard.index')

@section('main-content')
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Users Management` }">
                @include('layouts.partials.breadcrumb')
            </div>
            <!-- Breadcrumb End -->

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Users
                    </h3>
                    <a href="{{ route('users.create') }}"
                        class="flex items-center justify-center gap-2 rounded-full border border-primary bg-primary px-4 py-2.5 text-center text-sm font-medium text-white shadow-sm transition-all hover:border-primary-400 hover:bg-primary-400 focus:ring focus:ring-primary-400/30 disabled:cursor-not-allowed disabled:border-primary-300 disabled:bg-primary-300">
                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 4.1665V15.8332" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M4.16699 10H15.8337" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Add New User
                    </a>
                </div>

                <!-- Users Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-white/5">
                                <th
                                    class="px-3 py-4 text-xs font-medium text-gray-500 uppercase dark:text-gray-400 rounded-tl-lg">
                                    Name
                                </th>
                                <th class="px-3 py-4 text-xs font-medium text-gray-500 uppercase dark:text-gray-400">
                                    Email
                                </th>
                                <th class="px-3 py-4 text-xs font-medium text-gray-500 uppercase dark:text-gray-400">
                                    Roles
                                </th>
                                <th
                                    class="px-3 py-4 text-xs font-medium text-gray-500 uppercase dark:text-gray-400 rounded-tr-lg text-right">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr
                                    class="border-b border-gray-200 dark:border-gray-800 hover:bg-gray-50/50 dark:hover:bg-white/5">
                                    <td
                                        class="px-3 py-4 text-sm font-medium text-gray-800 dark:text-white/90 whitespace-nowrap">
                                        {{ $user->name }}
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-600 dark:text-gray-400 whitespace-nowrap">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-600 dark:text-gray-400">
                                        @foreach ($user->roles as $role)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-100 mr-1">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-4 text-sm font-medium text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="{{ route('users.edit', $user->id) }}"
                                                class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700">
                                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" viewBox="0 0 24 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M15.2322 5.23223L18.7677 8.76777M16.7322 3.73223C17.7085 2.75592 19.2914 2.75592 20.2677 3.73223C21.244 4.70854 21.244 6.29146 20.2677 7.26777L6.5 21.0355H3V17.4644L16.7322 3.73223Z"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Are you sure you want to delete this user?')"
                                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 hover:bg-red-100 dark:bg-gray-800 dark:hover:bg-red-900/30">
                                                    <svg class="w-5 h-5 text-gray-600 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M19 7L18.1327 19.1425C18.0579 20.1891 17.187 21 16.1378 21H7.86224C6.81296 21 5.94208 20.1891 5.86732 19.1425L5 7M10 11V17M14 11V17M15 7V4C15 3.44772 14.5523 3 14 3H10C9.44772 3 9 3.44772 9 4V7M4 7H20"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </main>
@endsection
