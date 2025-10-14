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