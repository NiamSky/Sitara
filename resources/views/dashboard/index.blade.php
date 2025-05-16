@extends('layouts.index')

@section('content')

    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex h-screen overflow-hidden">
      <!-- ===== Sidebar Start ===== -->
      @include('layouts.partials.sidebar')
      {{-- <include src="./partials/sidebar.html"></include> --}}
      <!-- ===== Sidebar End ===== -->

      <!-- ===== Content Area Start ===== -->
      <div
        class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto"
      >
        <!-- Small Device Overlay Start -->
        @include('layouts.partials.overlay')
        <!-- Small Device Overlay End -->

        <!-- ===== Navbar Start ===== -->
        @include('layouts.partials.navbar')
        <!-- ===== Navbar End ===== -->

        <!-- ===== Main Content Start ===== -->

       @yield('main-content')
       
        <!-- ===== Main Content End ===== -->
      </div>
      <!-- ===== Content Area End ===== -->
    </div>
    <!-- ===== Page Wrapper End ===== -->
@endsection