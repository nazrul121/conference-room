<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
      <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
        <li class=" nav-item"><a href="{{route('home')}}">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
            <path fill="#888888" d="M13 9V3h8v6zM3 13V3h8v10zm10 8V11h8v10zM3 21v-6h8v6zm2-10h4V5H5zm10 8h4v-6h-4zm0-12h4V5h-4zM5 19h4v-2H5zm4-2"/></svg>
          <span class="menu-title" data-i18n="Dashboard">Dashboard</span></a>
        </li>

        <li class="nav-item {{ request()->is('*book-room-inner*') ? 'active' : '' }}">
            <a href="{{route('booking-inner')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                    <title>Conference room</title>
                    <path fill="none" stroke="#010101" d="M6 14.5H1.5v-13h21v13H18m-.5 9.5a10.6 10.6 0 0 1 1.572-5.555l.428-.695v-.25h-15v.25l.428.695A10.6 10.6 0 0 1 6.5 24m9.5-9v-3.5s-1.5-1-4-1s-4 1-4 1V15m3.85-6.5s-1.6-1-1.6-2.25a1.747 1.747 0 1 1 3.496 0c0 1.25-1.596 2.25-1.596 2.25z"/>
                </svg>
                Conf. room bookings <span class="badge badge badge-primary badge-pill" title="Pending Booking Request">{{pendingBookings()}}</span>
            </a>
        </li>

        <li class="nav-item {{ request()->is('*inner-showroom*') ? 'active' : '' }}">
            <a href="{{route('inner-showroom')}}">
                <!-- Inline SVG (inherits color from parent) -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" role="img" aria-label="Showroom">
                    <title>Showroom</title>
                    <path fill="currentColor" d="M13 9V3h8v6zM3 13V3h8v10zm10 8V11h8v10zM3 21v-6h8v6zm2-10h4V5H5zm10 8h4v-6h-4zm0-12h4V5h-4zM5 19h4v-2H5zm4-2"/>
                </svg>
                Showroom bookings <span class="badge badge badge-primary badge-pill" title="Pending Booking Request">{{pendingShowroomBookings()}}</span>
            </a>
        </li>

        <li class=" nav-item">
            <a href="{{ route('users') }}"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="none" stroke="#888888" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0-8 0M3 21v-2a4 4 0 0 1 4-4h4c.96 0 1.84.338 2.53.901M16 3.13a4 4 0 0 1 0 7.75M16 19h6m-3-3v6"/></svg>
                <span class="menu-title" data-i18n="Documentation"> Users</span></a>
        </li>

        <li class="nav-item has-sub open"><a href="javaScript:;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="#888888" d="M14.5 23q-.625 0-1.062-.437T13 21.5v-7q0-.625.438-1.062T14.5 13h7q.625 0 1.063.438T23 14.5v7q0 .625-.437 1.063T21.5 23zM11 17.425V22h-.425q-.675 0-1.037-.45t-.463-1.1L8.85 18.8q-.325-.125-.612-.3t-.563-.375l-1.55.65q-.625.275-1.25.05t-.975-.8l-1.175-2.05q-.35-.575-.2-1.225t.675-1.075l1.325-1Q4.5 12.5 4.5 12.337v-.675q0-.162.025-.337l-1.325-1Q2.675 9.9 2.525 9.25t.2-1.225L3.9 5.975q.35-.575.975-.8t1.25.05l1.55.65q.275-.2.575-.375t.6-.3l.225-1.65q.1-.65.588-1.1T10.825 2h2.35q.675 0 1.163.45t.587 1.1l.225 1.65q.325.125.613.3t.562.375l1.55-.65q.625-.275 1.25-.05t.975.8l1.175 2.05q.35.575.2 1.238t-.675 1.062l-.6.45q-.35.25-.737.2T18.8 10.6t-.225-.725t.375-.675l.475-.35l-.975-1.7l-2.475 1.05q-.55-.575-1.213-.962t-1.437-.588L13 4h-1.975l-.35 2.65q-.775.2-1.437.588t-1.213.937L5.55 7.15l-.975 1.7l2.15 1.6q-.125.375-.175.75t-.05.8q0 .4.05.775t.175.75l-2.15 1.625l.975 1.7l2.475-1.05q.6.625 1.363 1.038t1.612.587M12.05 8.5q-1.45 0-2.475 1.013T8.55 12q0 .525.15 1.025t.45.95q.275.375.713.475t.787-.175q.35-.25.413-.663t-.213-.712q-.15-.2-.225-.413T10.55 12q0-.625.438-1.062t1.062-.438q.25 0 .488.088t.437.237q.3.225.675.163t.625-.413t.163-.775T14 9.1q-.35-.3-.85-.45t-1.1-.15M18 19q-.625 0-1.225.163t-1.125.512q-.325.2-.488.425t-.162.475q0 .175.125.3t.3.125h5.25q.125 0 .225-.125t.1-.3q0-.25-.162-.475t-.488-.425q-.525-.35-1.125-.513T18 19m0-1q.625 0 1.063-.437T19.5 16.5t-.437-1.062T18 15t-1.062.438T16.5 16.5t.438 1.063T18 18"/></svg>
            <span class="menu-title" data-i18n="Dashboard">Settings</span></a>

          <ul class="menu-content">
            <li class=" nav-item">
                <a href="{{ route('room') }}"> Rooms</span></a>
            </li>
            <li class="nav-item">
                <a href="{{ route('floor') }}" ><span class="menu-title" >Levels</span></a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('buyer') }}" data-i18n="Analytics">Buyers</a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('department') }}" data-i18n="eCommerce">Departments</a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('designation') }}" data-i18n="Analytics">Designations</a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('category') }}" data-i18n="Analytics">Category</a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('request-type') }}" data-i18n="Analytics">Request Type</a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('space-setup') }}" data-i18n="Analytics">Space setup needed</a>
            </li>
            <li>
                <a class="menu-item" href="{{ route('hospitality') }}" data-i18n="Analytics">Hospitality</a>
            </li>
          </ul>
        </li>

        <li class=" nav-item">
           <a class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logoutNavbar').submit();">
                <i class="feather icon-power text-danger"></i> Logout
            </a>
            <form id="logoutNavbar" action="{{ route('logout') }}" method="POST" style="display: none;">  @csrf  </form>
        </li>


      </ul>
    </div>
  </div>
