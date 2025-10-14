<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="admin/img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5" style="color: #ffff;">Clinic Staff</h1>
            <p>Admin</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus--><span class="heading" style="color: #ffff;">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="{{route('home')}}"> <i class="icon-home"></i>Dashboard </a></li>
            
              
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Clinic Records</a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{route('logbook-dates')}}">Log book</a></li>
                    <li><a href="{{route('patientlist.index')}}">SOAP</a></li>
                    <li><a href="{{route('patient_info')}}">Appointment list</a></li>
                    <li><a href="{{route( 'index_slots')}}">Adding Slot</a></li>
                    <li><a href="{{route('view_prescription')}}">Prescriptions</a></li>
                    <li><a href="{{route('medicine')}}">Medicine</a></li>
                    <li><a href="{{ route('adminchats') }}">Open Admin Chat</a></li>
                    {{-- <li><a href="{{route('vaccine')}}">Vaccine</a></li> --}}
                    {{-- <li><a href="{{route( 'services')}}">Services</a></li> --}}
                    {{-- <li><a href="{{route( 'doctor')}}">Doctors</a></li> --}}
                  
                  </ul>
                </li>


                
    
        </ul>
      </nav>