<!--::Navbar part start::-->
<header class="main_menu home_menu">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a class="navbar-brand" href="index.html"> <img src="{{ asset('template/img/logo.png') }}"
                            alt="logo"> </a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="menu_icon"><i class="fas fa-bars"></i></span>
                    </button>

                    <div class="collapse navbar-collapse main-menu-item" id="navbarSupportedContent">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">Home</a>
                            </li>

                            <li class="nav-item dropdown" href="{{ route('store.index') }}">
                                <a class="nav-link dropdown-toggle" href="{{ route('store.index') }}"
                                    id="navbarDropdown_1" role="button" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    Store
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown_1">

                                    <a class="dropdown-item" href="{{ route('store.index') }}">Product Listing</a>

                                    @auth
                                    <a class="dropdown-item" href="{{ route('cart.index') }}">Cart</a>

                                    <a class="dropdown-item" href="elements.html">elements</a>
                                    @endauth

                                </div>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="blog.html" id="navbarDropdown_3" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Profile
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown_2">

                                    @auth
                                    <a class="dropdown-item" href="myaccount.html">My Account</a>
                                    <a class="dropdown-item" href="confirmation.html">Order History</a>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">Logout</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                    @endauth

                                    @guest
                                    <a class="dropdown-item" href="{{ route('login') }}">Login</a>
                                    <a class="dropdown-item" href="{{ route('register') }}">Register</a>
                                    @endguest

                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="about.html">about</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="contact.html">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="hearer_icon d-flex align-items-center">
                        <a id="search_1" href="javascript:void(0)"><i class="ti-search"></i></a>

                        @auth
                        <a href="{{ route('cart.index') }}">
                            <i class="flaticon-shopping-cart-black-shape "></i>
                            {{ $cartNumber }}
                        </a>
                        @endauth
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <div class="search_input" id="search_input_box">
        <div class="container ">
            <form class="d-flex justify-content-between search-inner">
                <input type="text" class="form-control" id="search_input" placeholder="Search Here">
                <button type="submit" class="btn"></button>
                <span class="ti-close" id="close_search" title="Close Search"></span>
            </form>
        </div>
    </div>
</header>
<!-- Navbar part end-->