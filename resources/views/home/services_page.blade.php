<!doctype html>
<html class="no-js" lang="zxx">
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
  body {
    background-color: #f5f7fa;
    padding-top: 2rem;
  }

  main {
    background-color: #ffffff;
    padding: 2rem;
    border-radius: 0.75rem;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
  }

  .table-container {
    border-radius: 0.5rem;
    margin-bottom: 2rem;
    /* Removed max-height and overflow-y to disable scroll */
  }

  thead th {
    position: sticky;
    top: 0;
    background-color: #002d72;
    color: #fff;
    font-size: 1.1rem;
    z-index: 2;
    padding: 1rem;
  }

  table td, table th {
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    padding: 0.75rem 1rem;
    font-size: 2rem;
  }

  .card {
    border-radius: 0.5rem;
  }

  h3 {
    margin-bottom: 1rem;
    color: #002d72;
  }

  @media (min-width: 992px) {
    .col-lg-6 {
      flex: 0 0 48%;
      max-width: 48%;
    }

    .row.justify-content-center {
      gap: 4%;
    }
  }
</style>

  @include('home.css')
</head>
<body>
  <!-- ? Preloader Start -->
  @include('home.preloader')
  <!-- Preloader End -->

  <header>
    @include('home.headerstart')
  </header>

  <main>
   <div class="department_area section-padding2">
        <div class="container">
            <!-- Section Tittle -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-tittle text-center mb-100">
                        <span>Services</span>
                        <h2>Our Medical Services</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-lg-12">
                        <div class="depart_ment_tab mb-30">
                            <!-- Tabs Buttons -->
                            <ul class="nav" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">
                                        {{-- <i class="flaticon-baby"></i> --}}
                                        <h4>Infant Consultation</h4>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                        {{-- <i class="flaticon-cardiovascular"></i> --}}
                                        <h4>Child Consultation</h4>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">
                                        {{-- <i class="flaticon-ear"></i> --}}
                                        <h4>Adolescent Consultation</h4>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="Astrology-tab" data-toggle="tab" href="#Astrology" role="tab" aria-controls="contact" aria-selected="false">
                                        {{-- <i class="flaticon-bone"></i> --}}
                                        <h4>Vaccine</h4>
                                    </a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a class="nav-link" id="Neuroanatomy-tab" data-toggle="tab" href="#Neuroanatomy" role="tab" aria-controls="contact" aria-selected="false">
                                        <i class="flaticon-lung"></i>
                                        <h4></h4>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="Blood-tab" data-toggle="tab" href="#Blood" role="tab" aria-controls="contact" aria-selected="false">
                                        <i class="flaticon-cell"></i>
                                        <h4>Blood Screening</h4>
                                    </a>
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="dept_main_info white-bg">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <!-- single_content  -->
                            <div class="row align-items-center no-gutters">
                                <div class="col-lg-7">
                                    <div class="dept_info">
                                        <h3>Welcoming a new baby is magical—and sometimes a little overwhelming.</h3 >
                                        <p>
                                        Our infant consultations are here to support you through those early months,
                                        offering gentle guidance on feeding, sleep, growth, and development. Whether
                                        you're navigating your first diaper change or wondering if your baby’s milestones
                                        are on track, we’re here to listen, reassure, and help you feel confident every step of the way. </p>
                                        {{-- <a href="#" class="dep-btn">Appointment<i class="ti-arrow-right"></i></a> --}}
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="dept_thumb">
                                        <img src="assets/img/gallery/infants.jpg" alt="">
                                    </div>
                                </div>
                            </div> 
                            <!-- single_content  --> 
                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <!-- single_content  -->
                            <div class="row align-items-center no-gutters">
                                <div class="col-lg-7">
                                    <div class="dept_info">
                                        <h3>Toddlers and young children are full of energy, curiosity, and surprises.</h3 >
                                        <p>
                                        Our child consultations are designed to help you understand your child’s physical 
                                        and emotional development, answer questions about behavior or nutrition, and make
                                        sure they’re thriving. We’re not just checking boxes—we’re building a relationship
                                        with your family to support your child’s journey as they grow. </p>
                                        {{-- <a href="#" class="dep-btn">Appointment<i class="ti-arrow-right"></i></a> --}}
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="dept_thumb">
                                        <img src="assets/img/gallery/child.jpg" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- single_content  -->
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <!-- single_content  -->
                            <div class="row align-items-center no-gutters">
                                <div class="col-lg-7">
                                    <div class="dept_info">
                                        <h3>The teenage years can be exciting, confusing, and sometimes challenging—for both teens and parents.</h3 >
                                        <p>
                                        Our adolescent consultations offer a safe space to talk about puberty, mental health,
                                        school stress, and lifestyle choices. We’re here to support teens as they figure out 
                                        who they are, and to help parents stay connected through the ups and downs of adolescence. </p>
                                        {{-- <a href="#" class="dep-btn">Appointment<i class="ti-arrow-right"></i></a> --}}
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="dept_thumb">
                                        <img src="assets/img/gallery/adult.jpg" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- single_content  -->
                        </div>
                        <div class="tab-pane fade" id="Astrology" role="tabpanel" aria-labelledby="Astrology-tab">
                            <!-- single_content  -->
                            <div class="row align-items-center no-gutters">
                                <div class="col-lg-7">
                                    <div class="dept_info">
                                        <h3>Vaccines protect your child from serious illnesses—and give you peace of mind.</h3 >
                                        <p>
                                        We offer all recommended vaccinations for babies, kids, and teens, and we take the 
                                        time to explain what each one does and why it matters. Our team makes the experience
                                        as calm and comfortable as possible, because we know that a little kindness goes a long way. </p>
                                        {{-- <a href="#" class="dep-btn">Appointment<i class="ti-arrow-right"></i></a> --}}
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="dept_thumb">
                                        <img src="assets/img/gallery/vac.jpg" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- single_content  -->
                        </div>
                        {{-- <div class="tab-pane fade" id="Neuroanatomy" role="tabpanel" aria-labelledby="Neuroanatomy-tab">
                            <!-- single_content  -->
                            <div class="row align-items-center no-gutters">
                                <div class="col-lg-7">
                                    <div class="dept_info">
                                        <h3>Dentist with surgical mask holding <br> scaler near patient</h3 >
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis. </p>
                                        <a href="#" class="dep-btn">Appointment<i class="ti-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="dept_thumb">
                                        <img src="assets/img/gallery/department_man.png" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- single_content  -->
                        </div>
                        <div class="tab-pane fade" id="Blood" role="tabpanel" aria-labelledby="Blood-tab">
                            <!-- single_content  -->
                            <div class="row align-items-center no-gutters">
                                <div class="col-lg-7">
                                    <div class="dept_info">
                                        <h3>Dentist with surgical mask holding <br> scaler near patient</h3 >
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis. </p>
                                        <a href="#" class="dep-btn">Appointment<i class="ti-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="dept_thumb">
                                        <img src="assets/img/gallery/department_man.png" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- single_content  -->
                        </div> --}}
                        </div>
                </div>
            </div>



        <div class="home_blog-area section-padding30">
            <div class="container">
                <div class="row justify-content-sm-center">
                    <div class="cl-xl-7 col-lg-8 col-md-10">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Our recent consultations</span>
                            <h2>Consultations</h2>
                        </div> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-blogs mb-30">
                            <div class="blog-img">
                                <img src="assets/img/gallery/1.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <div class="date-info">
                                    <span>Flu Shots
                                    <p>March 18, 2024</p>
                                </div>
                                {{-- <h4><a href="blog_details.html">Amazing Places To Visit In Summer</a></h4>
                                <a href="blog_details.html" class="read-more1">Read more</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-blogs mb-30">
                            <div class="blog-img">
                                <img src="assets/img/gallery/2.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <div class="date-info">
                                    <span>Vaccine</span>
                                    <p>April 01, 2023</p>
                                </div>
                                {{-- <h4><a href="blog_details.html">Developing Creativithout Losing Visual</a></h4>
                                <a href="blog_details.html" class="read-more1">Read more</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-blogs mb-30">
                            <div class="blog-img">
                                <img src="assets/img/gallery/3.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <div class="date-info">
                                    <span>Rota Vaccine</span>
                                    <p>March 20, 2024</p>
                                </div>
                                {{-- <h4><a href="blog_details.html">Winter Photography Tips from Glenn</a></h4>
                                <a href="blog_details.html" class="read-more1">Read more</a> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="team-area section-padding30">
            <div class="container">
                <!-- Section Tittle -->
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="section-tittle text-center mb-100">
                            <span>Our Doctors</span>
                        </div>
                    </div>
                </div>
            
                <div class="row">
                    @foreach ($doctor as $doc)

                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="photo/{{$doc->photo}}" alt="" style="width: 100%; height: 300px; object-fit: cover; border-radius: 10px;">
                            </div>
                            <div class="team-caption">
                                <h2 class="fw-bold" style="text-align:center;">{{$doc->first_name}} {{$doc->last_name}}</h2>
                                <h4 style="text-align:center;"><a class="text-success" href="{{route('profile',$doc->id)}}">View Profile</a></h4>
                                
                                <div style="text-align: center;" class="team-social">
                                    <a href="#"><i class="fas fa-globe"></i></a>
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                </div>
                                
                                
                            </div>
                        </div>
                    </div>

                    @endforeach
            </div>

        </div>
    </div>
       
    </div>

    <!--? Footer Start-->
    @include('home.footer')
    <!-- Footer End-->
  </main>

  <!-- Scroll Up -->
  @include('home.scrollup')

  <!-- JS here -->
  @include('home.js')

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>