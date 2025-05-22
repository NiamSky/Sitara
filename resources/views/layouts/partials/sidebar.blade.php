<aside :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
    class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 dark:border-gray-800 dark:bg-black lg:static lg:translate-x-0">
    <!-- SIDEBAR HEADER -->
    <div :class="sidebarToggle ? 'justify-center' : 'justify-between'"
        class="flex items-center gap-2 pt-8 sidebar-header pb-7">
        <a href="#">
            <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
                <img class="dark:hidden" src="{{ asset('images/logo/logo.svg') }}" alt="Logo" />
                <img class="hidden dark:block" src="{{ asset('images/logo/logo-dark.svg') }}" alt="Logo" />
            </span>

            <img class="logo-icon" :class="sidebarToggle ? 'lg:block' : 'hidden'"
                src="{{ asset('images/logo/logo-icon.svg') }}" alt="Logo" />
        </a>
    </div>
    <!-- SIDEBAR HEADER -->

    <!-- Wrapper untuk konten dan copyright -->
    <div class="flex flex-col flex-grow min-h-0">
        <!-- Wrapper untuk konten yang bisa di-scroll -->
        <div class="flex-1 overflow-y-auto duration-300 ease-linear no-scrollbar">
            <!-- Sidebar Menu -->
            <nav x-data="{ selected: $persist('Management') }">
                <!-- Menu Group -->
                <div>
                    <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
                        <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
                            ADMINISTRATOR
                        </span>

                        <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
                            class="mx-auto fill-current menu-group-icon" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                                fill="" />
                        </svg>
                    </h3>

                    <ul class="flex flex-col gap-4 mb-6">
                        <li>
                            <a href="{{ asset('dashboard') }}"
                                @click="selected = (selected === 'Overview' ? '':'Profile')" class="menu-item group"
                                :class="(selected === 'Overview') && (page === 'overview') ? 'menu-item-active' :
                                'menu-item-inactive'">
                                <svg :class="(selected === 'Overview') && (page === 'overview') ? 'menu-item-icon-active' :
                                'menu-item-icon-inactive'"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M11.3356 2.25259C11.7145 1.9158 12.2855 1.9158 12.6644 2.25259L21.6644 10.2526C21.8848 10.4488 22 10.7357 22 11.0358V20C22 21.1046 21.1046 22 20 22H15C13.8954 22 13 21.1046 13 20V15H11V20C11 21.1046 10.1046 22 9 22H4C2.89543 22 2 21.1046 2 20V11.0358C2 10.7357 2.11523 10.4488 2.33563 10.2526L11.3356 2.25259ZM4 11.2559V20H9V15C9 13.8954 9.89543 13 11 13H13C14.1046 13 15 13.8954 15 15V20H20V11.2559L12 4.19701L4 11.2559Z"
                                        fill="" />
                                </svg>

                                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                    Home
                                </span>
                            </a>
                        </li>

                        @if (Auth::check() && Auth::user()->hasRole('admin'))
                            <!-- Menu Item Management -->
                            <li>
                                <a href="#"
                                    @click.prevent="selected = (selected === 'Management' ? '':'Management')"
                                    class="menu-item group"
                                    :class="(selected === 'Management') || (page === 'user' || page === 'analytics' ||
                                        page === 'marketing' || page === 'crm' || page === 'stocks') ?
                                    'menu-item-active' : 'menu-item-inactive'">
                                    <svg :class="(selected === 'Management') || (page === 'user' || page === 'analytics' ||
                                        page === 'marketing' || page === 'crm' || page === 'stocks') ?
                                    'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V8.99998C14.25 9.41419 14.5858 9.74998 15 9.74998H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z"
                                            fill="" />
                                    </svg>

                                    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                        Management
                                    </span>

                                    <svg class="menu-item-arrow"
                                        :class="[(selected === 'Management') ? 'menu-item-arrow-active' :
                                            'menu-item-arrow-inactive',
                                            sidebarToggle ? 'lg:hidden' : ''
                                        ]"
                                        width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585" stroke=""
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>

                                <!-- Dropdown Menu Start -->
                                <div class="overflow-hidden transform translate"
                                    :class="(selected === 'Management') ? 'block' : 'hidden'">
                                    <ul :class="sidebarToggle ? 'lg:hidden' : 'flex'"
                                        class="flex flex-col gap-1 mt-2 menu-dropdown pl-9">
                                        <li>
                                            <a href="{{ route('users.index') }}" class="menu-dropdown-item group"
                                                :class="page === 'user' ? 'menu-dropdown-item-active' :
                                                    'menu-dropdown-item-inactive'">
                                                User
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Dropdown Menu End -->
                            </li>

                            <!-- Menu Item Documents -->
                            <li>
                                <a href="#"
                                    @click.prevent="selected = (selected === 'Documents' ? '':'Documents')"
                                    class="menu-item group"
                                    :class="(selected === 'Documents') || (page === 'birth_certificate' ||
                                        page === 'land_certificate') ?
                                    'menu-item-active' : 'menu-item-inactive'">
                                    <svg :class="(selected === 'Documents') || (page === 'birth_certificate' ||
                                        page === 'land_certificate') ?
                                    'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M7 2C5.34315 2 4 3.34315 4 5V19C4 20.6569 5.34315 22 7 22H17C18.6569 22 20 20.6569 20 19V9C20 8.73478 19.8946 8.48043 19.7071 8.29289L13.7071 2.29289C13.5196 2.10536 13.2652 2 13 2H7ZM5.5 5C5.5 4.17157 6.17157 3.5 7 3.5H12.5V8.5C12.5 8.77614 12.7239 9 13 9H18.5V19C18.5 19.8284 17.8284 20.5 17 20.5H7C6.17157 20.5 5.5 19.8284 5.5 19V5ZM14 3.91421L17.5858 7.5H14V3.91421ZM8 11.5C8 11.2239 8.22386 11 8.5 11H15.5C15.7761 11 16 11.2239 16 11.5C16 11.7761 15.7761 12 15.5 12H8.5C8.22386 12 8 11.7761 8 11.5ZM8.5 15C8.22386 15 8 15.2239 8 15.5C8 15.7761 8.22386 16 8.5 16H15.5C15.7761 16 16 15.7761 16 15.5C16 15.2239 15.7761 15 15.5 15H8.5Z"
                                            fill="" />
                                    </svg>

                                    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">
                                        Documents
                                    </span>

                                    <svg class="menu-item-arrow"
                                        :class="[(selected === 'Documents') ? 'menu-item-arrow-active' :
                                            'menu-item-arrow-inactive',
                                            sidebarToggle ? 'lg:hidden' : ''
                                        ]"
                                        width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585" stroke=""
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>

                                <!-- Dropdown Menu Start -->
                                <div class="overflow-hidden transform translate"
                                    :class="(selected === 'Documents') ? 'block' : 'hidden'">
                                    <ul :class="sidebarToggle ? 'lg:hidden' : 'flex'"
                                        class="flex flex-col gap-1 mt-2 menu-dropdown pl-9">
                                        <li>
                                            <a href="{{ route('persons.index') }}" class="menu-dropdown-item group"
                                                :class="page === 'land_certificate' ? 'menu-dropdown-item-active' :
                                                    'menu-dropdown-item-inactive'">
                                                Pemilik Surat
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="overflow-hidden transform translate"
                                    :class="(selected === 'Documents') ? 'block' : 'hidden'">
                                    <ul :class="sidebarToggle ? 'lg:hidden' : 'flex'"
                                        class="flex flex-col gap-1 mt-2 menu-dropdown pl-9">
                                        <li>
                                            <a href="{{ route('landcertificates.index') }}"
                                                class="menu-dropdown-item group"
                                                :class="page === 'land_certificate' ? 'menu-dropdown-item-active' :
                                                    'menu-dropdown-item-inactive'">
                                                Surat Tanah
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Dropdown Menu End -->
                            </li>
                        @endif
                    </ul>
                </div>
            </nav>
            <!-- Sidebar Menu -->
        </div>

        <!-- Copyright yang selalu di bawah -->
        <div
            class="py-4 text-center text-xs text-gray-400 dark:text-gray-600 select-none border-t border-gray-200 dark:border-gray-800">
            <p>&copy; {{ date('Y') }} Program Studi D4 Administrasi Negara Unesa</p>
            <p class="mt-1">Hak cipta dilindungi</p>
        </div>
    </div>
</aside>
