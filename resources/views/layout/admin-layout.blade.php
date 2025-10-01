@extends('layout.head')
@section('body')

<body class="bg-gray-100 text-gray-900"
    style="font-family: poppins; background: linear-gradient(113.49deg, #463898 -30.3%, #181E41 58.12%);">
    <!-- <div class="flex relative"> -->
    <div class="relative">
        <!-- Sidebar -->
        @include('partials.admin-sidebar')

        <!-- Main content -->
        <div class="sm:ml-64 flex-1 flex flex-col min-h-screen">
            <!-- Header -->
            @include('partials.admin-header')

            <!-- Content -->
            <main class="flex-1 p-4">
                @yield('content')
            </main>
        </div>
    </div>
</body>
@endsection