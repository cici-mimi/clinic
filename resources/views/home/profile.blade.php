<!doctype html>
<html class="no-js" lang="zxx">
<head>
<base href="/public">
@include('home.css')    
</head>
<body>
    <!-- ? Preloader Start -->
@include('home.preloader')
    <!-- Preloader Start -->
<header>
@include('home.headerstart')
</header>

     <div class="team-area py-5">
    <div class="container">
        <!-- Section Title -->
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-tittle text-center mb-5">
                    <span>Our Doctors</span>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 mx-auto">
                <div class="single-team mb-4 shadow rounded">
                    <div class="team-img text-center">
                        <img src="{{ asset('photo/' . $doctor->photo) }}" alt="Doctor Photo" style="height:200px; width:100%; object-fit:cover; border-radius:8px;">
                    </div>
                    <div class="team-caption text-center p-4">
                        <h2 class="fw-bold">{{ $doctor->first_name }} {{ $doctor->last_name }}</h2>
                        <p class="text-muted">{{ $doctor->profile }}</p>
                        <div class="team-social mt-3">
                            <a href="#"><i class="fas fa-globe me-2"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>










        <!--? Footer Start-->
@include('home.footer')
        <!-- Footer End-->
    </footer>
    <!-- Scroll Up -->
@include('home.scrollup')
    <!-- JS here -->
@include('home.js')
</main>
    
    </body>
</html>