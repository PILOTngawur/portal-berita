<!DOCTYPE html>
<html lang="en">

<head>
    @include('includes.header')
</head>

<body class="d-flex flex-column min-vh-100">
    {{-- Header --}}
    <div class="container-fluid bg-faded fh5co_padd_mediya padding_786">
        <div class="container padding_786">
            @include('includes.nav')
        </div>
    </div>


    {{-- Content --}}
    <div class="container-fluid pb-4 pt-4 paddding">
        @yield('content')
    </div>


    {{-- Footer --}}
    <div class="container-fluid fh5co_footer_right_reserved mt-auto">
        @include('includes.footer')
    </div>


    <div class="gototop js-top">
        <a href="#" class="js-gotop"><i class="fa fa-arrow-up"></i></a>
    </div>

    @include('includes.scripts')

</body>

</html>