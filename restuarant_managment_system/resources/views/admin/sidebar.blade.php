<!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <!--<div class="avatar"><img src="public/admin/img/avatar-me.jpeg" alt="..." class="img-fluid rounded-circle"></div>-->
          <div class="title">
            <h1 class="h5">Shimra Milahudheen</h1>
            <p>Web Designer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus-->
        <span class="heading">Main</span>
        <ul class="list-unstyled">
                <li class="active"><a href="{{url('home')}}"> <i class="icon-home"></i>Home </a></li>
              
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="icon-windows"></i>Food </a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{url('add_food')}}">Add Food</a></li>
                    <li><a href="{{url('view_food')}}">View Food</a></li>
                    
                  </ul>
                </li>
                
        </ul>
        <li>
          <a href="{{url('orders')}}"><i class="icon-list-1"></i>Orders</a>
        </li>
        <li>
          <a href="{{url('reservations')}}"><i class="icon-paper-and-pencil"></i>Reservations</a>
        </li>


      </nav>
      <!-- Sidebar Navigation end-->