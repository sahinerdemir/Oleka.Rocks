<!-- start header -->
<header>
    <!-- start navigation -->
    <nav class="navbar navbar-expand-lg header-light header-transparent bg-transparent header-reverse" data-header-hover="dark">
        <div class="container-fluid">
            <div class="col-auto col-lg-2 me-lg-0 me-auto">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('images/oleka/oleka-logo.svg') }}" data-at2x="{{ asset('images/oleka/oleka-logo.svg') }}" alt="Oleka Capital Logo" class="default-logo">
                    <img src="{{ asset('images/oleka/oleka-logo.svg') }}" data-at2x="{{ asset('images/oleka/oleka-logo.svg') }}" alt="Oleka Capital Logo" class="mobile-first-logo">
                    <img src="{{ asset('images/oleka/oleka-logo-light.svg') }}" data-at2x="{{ asset('images/oleka/oleka-logo-light.svg') }}" alt="Oleka Capital Logo" class="alt-logo">
                    <img src="{{ asset('images/oleka/oleka-logo-light.svg') }}" data-at2x="{{ asset('images/oleka/oleka-logo-light.svg') }}" alt="Oleka Capital Logo" class="mobile-logo">
                </a>
            </div>
            <div class="col-auto col-lg-8 menu-order position-static">
                <button class="navbar-toggler float-start" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                       {{-- <li class="nav-item">
                            <a href="index.html" class="nav-link">Home</a>
                        </li>
                        <li class="nav-item dropdown dropdown-with-icon">
                            <a href="index.html#home-thesis" class="nav-link">Thesis</a>
                            <i class="fa-solid fa-angle-down dropdown-toggle" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a href="index.html#perspective">
                                        <div class="submenu-icon-content">
                                            <span>Perspective</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="index.html#investment-checklist">
                                        <div class="submenu-icon-content">
                                            <span>Investment Checklist</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="creating-value.html">
                                        <div class="submenu-icon-content">
                                            <span>Creating Value</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item"><a href="index.html#home-portfolio" class="nav-link">Portfolio</a></li>
                        <li class="nav-item"><a href="index.html#home-thinking" class="nav-link">Thinking</a></li>
                        <li class="nav-item"><a href="index.html#home-team" class="nav-link">Team</a></li>
                        <li class="nav-item"><a href="index.html#home-news" class="nav-link">News</a></li>
                        <li class="nav-item"><a href="index.html#home-contact" class="nav-link">Contact</a></li>--}}

                        {{ menu('header', 'headerMenuLinks') }}
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <!-- end navigation -->
</header>
<!-- end header -->
