<!doctype html>
<html class="no-js" lang="zxx">
<head>

@include('home.css')    
</head>
<body>
    <!-- ? Preloader Start -->
@include('home.preloader')
    <!-- Preloader Start -->
<header>
@include('home.headerstart')
</header>
<main>
    <!--? slider Area Start-->
@include('home.slider')
    <!-- slider Area End-->
    <!--? About Start-->
{{-- @include('home.about') --}}
    <!-- About  End-->
@include('home.team')

    <!--? department_area_start  -->
@include('home.department')
    <!-- depertment area end  -->
     <!--? Gallery Area Start -->
{{-- @include('home.gallery') --}}
    <!-- Gallery Area End -->
    <!--? All startups Start -->
{{-- @include('home.allstartups') --}}
    <!--All startups End -->
     <!--? Team Start -->
    <!-- Team End -->
     <!--? Contact form Start -->
@include('home.contactform')
    <!-- Contact form End -->
    <!--? gallery Products Start -->
@include('home.galleryproducts')
    <!-- gallery Products End -->
    <!--? Blog start -->
@include('home.blog')
    <!-- Blog End -->
    </main>
    <footer>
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