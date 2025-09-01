        <!-- Sidebar -->
          <style>
                 .bg{
                    background-color: #27548A;
                 }
          </style>

        <div class=bg>
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-car"></i>
                </div>
                <div class="sidebar-brand-text mx-3">RENT A CAR</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
        
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDashboard"
                    aria-expanded="true" aria-controls="collapseDashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <div id="collapseDashboard" class="collapse" aria-labelledby="headingUsers" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                         
                        <a class="collapse-item" href="{{url('/')}}"><i class="fas fa-home"></i> Home</a>
                        <a class="collapse-item" href="{{url('/profit')}}"><i class="nav-icon fas fa-wallet"></i> Summary</a>
                    </div>
                </div>
            </li>


         
                   <!-- For Users -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers"
                    aria-expanded="true" aria-controls="collapseUsers">
                    <i class="	fas fa-users"></i>
                    <span>Users</span>
                </a>
                <div id="collapseUsers" class="collapse" aria-labelledby="headingUsers" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                         
                        <a class="collapse-item" href="{{url('/car-users')}}"><i class="fas fa-th-list"></i> User List</a>
                        <a class="collapse-item" href="{{url('/car-users/create')}}"><i class="fas fa-plus"></i> Add User</a>
                    </div>
                </div>
            </li>

       

            <!-- Nav Item - Pages Collapse Menu -->


            <!-- For Cars -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-car-alt"></i>
                    <span>Cars</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                         
                        <a class="collapse-item" href="{{url('/cars')}}"><i class="fas fa-th-list"></i> Car List</a>
                        <a class="collapse-item" href="{{url('/cars/create')}}"><i class="fas fa-plus"></i> Add Car</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Utilities Collapse Menu -->


                      <!-- For Car Categories -->
             
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-car-side"></i>
                    <span>Car Categories</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/car-categories')}}"><i class="fas fa-th-list"></i> Category List</a>
                        <a class="collapse-item" href="{{url('/car-categories/create')}}"><i class="fas fa-plus"></i> Add Category</a>
                
                    </div>
                </div>
            </li>

            

            <!-- For Customers -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-street-view"></i>
                    <span>Customers</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{url('/customers')}}"><i class="fas fa-th-list"></i> Customer List</a>
                        <a class="collapse-item" href="{{url('/customers/create')}}"><i class="fas fa-plus"></i> Add Customer</a>
                       
                    </div>
                </div>
            </li>


            <!-- Nav Item - Pages Collapse Menu -->


   

            <!-- Nav Item - Charts -->


            <!-- For Bookings -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBookings"
                    aria-expanded="true" aria-controls="collapseBookings">
                    <i class="fas fa-briefcase"></i>
                    <span>Bookings</span>
                </a>
                <div id="collapseBookings" class="collapse" aria-labelledby="headingBookings" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/bookings')}}"><i class="fas fa-th-list"></i> Booking List</a>
                        <a class="collapse-item" href="{{url('/available-cars')}}"><i class="fas fa-plus"></i> Create Booking</a>
                        <a class="collapse-item" href="{{url('/reports/bookings')}}"><i class="far fa-address-book"></i> Booking Report</a>
                
                    </div>
                </div>
            </li>

               


            <!-- For Drivers -->

                     <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDrivers"
                    aria-expanded="true" aria-controls="collapseDrivers">
                    <i class="fas fa-user-cog"></i>
                    <span>Drivers</span>
                </a>
                <div id="collapseDrivers" class="collapse" aria-labelledby="headingDrivers" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/drivers')}}"><i class="fas fa-th-list"></i> Driver List</a>
                        <a class="collapse-item" href="{{url('/drivers/create')}}"><i class="fas fa-plus"></i> Add Driver</a>
                
                    </div>
                </div>
            </li>
              

            <!-- For Driver Assignments (Optional) -->

                           <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDriverAssignments"
                    aria-expanded="true" aria-controls="collapseDrivers">
                    <i class="fas fa-address-card"></i>
                    <span>Drivers Assignments</span>
                </a>
                <div id="collapseDriverAssignments" class="collapse" aria-labelledby="headingDriverAssignments" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/driver-assignments')}}"><i class="fas fa-th-list"></i> Driver Assignment List</a>
                        <a class="collapse-item" href="{{url('/driver-assignments/create')}}"><i class="fas fa-plus"></i> Assign Driver</a>
                
                    </div>
                </div>
            </li>


              <!-- For Payments -->

                     <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePayments"
                    aria-expanded="true" aria-controls="collapsePayments">
                    <i class="fas fa-coins"></i>
                    <span>Payments</span>
                </a>
                <div id="collapsePayments" class="collapse" aria-labelledby="headingPayments" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/payments')}}"><i class="fas fa-th-list"></i> Payment List</a>
                        <a class="collapse-item" href="{{url('/payments/create')}}"><i class="fas fa-plus"></i> Create Payment</a>
                
                    </div>
                </div>
            </li>

              
            <!-- For Driver-Payments -->
          
                     <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDriverPayments"
                    aria-expanded="true" aria-controls="collapseExpenses">
                    <i class="fab fa-amazon-pay"></i>
                    <span>Driver Payments</span>
                </a>
                <div id="collapseDriverPayments" class="collapse" aria-labelledby="headingDriverPayments" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/driver-payments')}}"><i class="fas fa-th-list"></i> Driver Payment List</a>
                        <!-- <a class="collapse-item" href="{{url('/driver-payments/create')}}"><i class="fas fa-plus"></i> Add Driver Payment</a> -->
                
                    </div>
                </div>
            </li>


                       <!-- For Expenses -->

                     <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseExpenses"
                    aria-expanded="true" aria-controls="collapseExpenses">
                    <i class="fas fa-money-check-alt"></i>
                    <span>Expenses</span>
                </a>
                <div id="collapseExpenses" class="collapse" aria-labelledby="headingExpenses" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/car-expenses')}}"><i class="fas fa-th-list"></i> Car Expenses List</a>
                        <a class="collapse-item" href="{{url('/car-expenses/create')}}"><i class="fas fa-plus"></i> Add Car Expenses</a>
                        <a class="collapse-item" href="{{url('/expenses')}}"><i class="fas fa-th-list"></i> Generel Expenses List</a>
                        <a class="collapse-item" href="{{url('/expenses/create')}}"><i class="fas fa-plus"></i> Add Generel Expenses</a>
                
                    </div>
                </div>
            </li>


            <!-- For Notifications -->

                          <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseNotifications"
                    aria-expanded="true" aria-controls="collapseNotifications">
                    <i class="	far fa-bell"></i>
                    <span>Notifications</span>
                </a>
                <div id="collapseNotifications" class="collapse" aria-labelledby="headingNotifications" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                       
                        <a class="collapse-item" href="{{url('/notifications')}}"><i class="fas fa-th-list"></i> Notification List</a>
                        <a class="collapse-item" href="{{url('/notifications/create')}}"><i class="fas fa-plus"></i> Add Notification</a>
                      
                
                    </div>
                </div>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="{{asset('img/undraw_rocket.svg')}}" alt="...">
                <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!</p>
                <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
            </div>

        </ul>
        </div>
        <!-- End of Sidebar -->