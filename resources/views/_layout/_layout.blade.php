<!doctype html>
<html class="no-js" lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-D41MR5BCFT"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-D41MR5BCFT');
    </script>

    <title>@yield('title', 'Oleka Capital')</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="Oleka Capital">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="description" content="@yield('desc', 'We invest in high-growth scale-ups that are building a competitive advantage.')">

    <!-- Open Graph / Facebook / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Oleka Capital')">
    <meta property="og:description" content="@yield('desc', 'We invest in high-growth scale-ups that are building a competitive advantage.')">
    <meta property="og:image" content="@yield('og_image', asset('/images/oleka/oleka-logo.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Oleka Capital')">
    <meta property="twitter:description" content="@yield('desc', 'We invest in high-growth scale-ups that are building a competitive advantage.')">
    <meta property="twitter:image" content="@yield('og_image', asset('/images/oleka/oleka-logo.png'))">

    <!-- favicon icon -->
    <link rel="shortcut icon" href="{{ asset("/images/oleka/favicon-olekarocks.png") }}">
    <link rel="icon" type="image/png" href="{{ asset("/images/oleka/favicon-olekarocks.png") }}">
    <link rel="apple-touch-icon" href="{{ asset("/images/oleka/favicon-olekarocks.png") }}">
    <!-- google fonts preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- style sheets and font icons  -->
    <link rel="stylesheet" href="{{ asset("/css/vendors.min.css") }}"/>
    <link rel="stylesheet" href="{{ asset("/css/icon.min.css") }}"/>
    <link rel="stylesheet" href="{{ asset("/css/style.css") }}"/>
    <link rel="stylesheet" href="{{ asset("/css/responsive.css") }}"/>
    <link rel="stylesheet" href="{{ asset("/css/oleka.css") }}?v=4" />

    <!-- Canonical Link -->
    <link rel="canonical" href="{{ url()->current() }}" />

    <!-- Schema Markup -->
    @yield('schema_markup')

    <!-- Global Multi-Location FinancialService Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FinancialService",
      "name": "Oleka Capital",
      "url": "https://www.oleka.rocks",
      "logo": "https://www.oleka.rocks/images/oleka/oleka-logo.svg",
      "address": [
        {
          "@type": "PostalAddress",
          "addressLocality": "London",
          "addressCountry": "UK",
          "streetAddress": "Pavilion Kensington, 96 Kensington High St, W8 4SG"
        },
        {
          "@type": "PostalAddress",
          "addressLocality": "Istanbul",
          "addressCountry": "TR",
          "streetAddress": "Ferko, Building A, Floor B4, Number 175. Buyukdere Street, Sisli"
        },
        {
          "@type": "PostalAddress",
          "addressLocality": "Luxembourg",
          "addressCountry": "LU",
          "streetAddress": "Rue Dicks, No:6, 1417, Luxembourg City"
        }
      ]
    }
    </script>
</head>
<body data-mobile-nav-style="classic" class="background-position-center-top text-dark-gray">

<div class="page-loader">
</div>

@include('_layout._header')

@yield('content')

@include('_layout._footer')


<!-- start scroll progress -->
<div class="scroll-progress d-none d-xxl-block">
    <a href="#" class="scroll-top" aria-label="scroll">
        <span class="scroll-text">Scroll to top</span><span class="scroll-line"><span class="scroll-point"></span></span>
    </a>
</div>
<!-- end scroll progress -->
<!-- javascript libraries -->
<script type="text/javascript" src="{{ asset("js/jquery.js") }}"></script>
<script type="text/javascript" src="{{ asset("js/vendors.min.js") }}"></script>
<script type="text/javascript" src="{{ asset("js/main.js") }}"></script>
<script type="text/javascript" src="{{ asset("js/three.min.js") }}"></script>
<script type="text/javascript" src="{{ asset("js/TweenMax.min.js") }}"></script>
<script type="text/javascript" src="{{ asset("js/oleka.js") }}"></script>

<script async>(function(o){var s = o.createElement("script");s.setAttribute("src", "https://www.oorly.com/widget.js?account=F8QVf7ax&lang="+document.documentElement.getAttribute("lang"));(o.body || o.head).appendChild(s);})(document)</script><noscript>Please ensure Javascript is enabled for purposes of <a href="https://www.oorly.com">website accessibility</a></noscript>

</body>
</html>
