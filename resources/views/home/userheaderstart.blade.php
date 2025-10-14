 <!--? Header Start -->
    <div class="header-area">
        <div class="main-header header-sticky">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-xl-2 col-lg-2 col-md-1">
                        <div class="logo">
                            <a href="{{route('mainhomepage')}}"><img src="assets/img/logo/logo.png" alt=""></a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-10 col-md-10">
                        <div class="menu-main d-flex align-items-center justify-content-end">
                            <!-- Main-menu -->
                            <div class="main-menu f-right d-none d-lg-block">
                                <nav>
                                    <ul id="navigation" class="d-flex align-items-center">
                                        <li class="nav-item"><a class="nav-link" href="{{route('mainhomepage')}}">Home</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{route('userprofile')}}">Profile</a></li>
                                         
                                        @if (Route::has('login'))
                                            @auth
                                                <x-app-layout>
    
                                                </x-app-layout>

                                            @else
                                                <li class="nav-item">
                                                    <a href="{{ url('login') }}" class="nav-link">Login</a>
                                                </li>
                                                @if (Route::has('register'))
                                                    <li class="nav-item">
                                                        <a href="{{ url('register') }}" class="nav-link">Register</a>
                                                    </li>
                                                @endif
                                            @endauth
                                        @endif
                                        <li class="nav-item"><a href="{{route('about')}}" class=" nav-link">About Us</a></li>
                                        <li class="nav-item"><a href="{{route('services_page')}}" class=" nav-link">Services</a></li>
                                        <li class="nav-item"><a href="{{route('check_booking')}}" class=" nav-link">Check Booking Status</a></li>
                                        <li class="nav-item"><a href="{{route('check_prices')}}" class=" nav-link">Check Prices</a></li>   
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>   
                    <!-- Mobile Menu -->
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Header End -->