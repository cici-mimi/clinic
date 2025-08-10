<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="admin/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Mark Stephen</h1>
            <p>Web Designer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="{{route('home')}}"> <i class="icon-home"></i>Home </a></li>
            
              
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Clinic Records</a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{route('patient_info')}}">Patients Information</a></li>
                    <li><a href="{{route('view_prescription')}}">Prescriptions</a></li>
                    <li><a href="{{route('medicine')}}">Medicine</a></li>
                    <li><a href="{{route('vaccine')}}">Vaccine</a></li>
                    <li><a href="{{route( 'services')}}">Services</a></li>
                    <li><a href="{{route( 'doctor')}}">Doctors</a></li>
                    {{-- <li><a href="{{route( 'slots_manage')}}">Appointment</a></li> --}}
                  
                  </ul>
                </li>


                
    
        </ul>
      </nav>