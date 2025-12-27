<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <title>{{ optional($setting)->meta_title ?? config('app.name') }}</title>
    <meta name="description" content="{{ optional($setting)->meta_description ?? '' }}">
    <meta name="keywords" content="{{ optional($setting)->meta_tags ?? '' }}">
    <meta property="og:title" content="{{ optional($setting)->meta_title ?? config('app.name') }}" />
    <meta property="og:description" content="{{ optional($setting)->meta_description ?? '' }}" />
    <meta property="og:type" content="profile" />
    <meta property="og:image" content="{{ asset('images/favicon.png') }}" />
    <meta property="og:url" content="https://ahmednouh.art" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Ahmed Nouh | Creative Director" />
    <meta name="twitter:description" content="Branding, visual identity & creative direction by Ahmed Nouh. Designing brands that stand out." />
    <meta name="twitter:image" content="{{ asset('images/favicon.png') }}" />
    <meta name="author" content="Mohamed Nouh" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="https://ahmednouh.art/" />
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/favicon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon.png') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon.png') }}" />
    <meta property="og:image" content="{{ asset('images/favicon.png') }}" />
    <meta property="og:image" content="{{ asset('images/favicon.png') }}" />
    <meta property="twitter:image" content="{{ asset('images/favicon.png') }}" />
    <meta name="msapplication-TileColor" content="#000000" />
    <meta name="theme-color" content="#000000" />



</head>




    @include('web.layouts.scripts.css')
    <!-- ========================= CSS ============================ -->

</head>

<body>

    <!-- loader -->
    @include('web.layouts.loader')
    <!-- loader -->

    <!-- header -->
    @include('web.layouts.header')
    <!-- end header -->

    <!-- about -->
    @include('web.about')
    <!-- end about -->

    <!-- resume -->
    @include('web.resume')
    <!-- end resume -->

    <!-- portfolio -->
    @include('web.portfolio')
    <!-- end portfolio -->

    <!-- projects -->
    @include('web.projects')
    <!-- end projects -->

    <!-- contact -->
    @include('web.contact')
    <!-- end contact -->

    <!-- payment -->
    {{-- @include('web.payment') --}}
    <!-- end payment -->

    <!-- footer -->
    {{-- @include('web.layouts.footer') --}}
    <!-- end footer -->

    <!-- footer area start-->
    <footer>
        <div class="footer-area text-center">
            <p>© Copyright {{ date('Y') }}. All right reserved. Developed by <a href="https://www.mohamed-nouh.com" target="_blank">Mohamed Nouh</a>.</p>
        </div>
    </footer>
    <!-- footer area end-->
    <!-- JS -->
    @include('web.layouts.scripts.js')

</body>

</html>
