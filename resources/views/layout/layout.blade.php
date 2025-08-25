<!DOCTYPE html>
<html lang="en">
<head>
    @include('partial.meta')
    @stack('styles')
</head>
<body>
    <div class="page-wrapper" id="page">
        {{-- header --}}
        @include('partial.header')
        {{-- header --}}

@yield('content')


        {{-- footer --}}
        @include('partial.footer')
        {{-- footer --}}
    </div>


    <!-- page wrapper End -->
@include('partial.scripts')
	

    @stack('scripts')
    
</body>
</html>