
<header class="header_section">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <nav class="navbar navbar-expand-lg custom_nav-container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <span style="font-size:40px; font-weight:bold;">
                GiftShop
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse"
            data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="{{ url('/') }}">
                        Home <span class="sr-only">(current)</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('add_shop') }}">
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('why') }}">
                        Why Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('testimonial') }}">
                        Testimonial
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('add_contact') }}">
                        Contact Us
                    </a>
                </li>
            </ul>

            <div class="user_option">

                {{-- Authentication Logic Start --}}

                @auth

                    <a href="{{ route('dashboard') }}">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span>Profile</span>
                    </a>

                    <a href="{{ url('add_cart') }}">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>({{ $count ?? 0 }})</span>
                    </a>

                    <a href="{{ url('my_order') }}">
                        My Order
                    </a>

                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault();
                       document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out" aria-hidden="true"></i>
                        <span>Logout</span>
                    </a>

                    <form id="logout-form"
                          action="{{ route('logout') }}"
                          method="POST"
                          class="d-none">
                        @csrf
                    </form>

                @else

                    <a href="{{ route('login') }}">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span>Login</span>
                    </a>

                    <a href="{{ route('register') }}">
                        <i class="fa fa-vcard" aria-hidden="true"></i>
                        <span>Register</span>
                    </a>

                @endauth

                {{-- Authentication Logic End --}}

            </div>
        </div>
    </nav>
</header>
