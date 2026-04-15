<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Booking system')</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="apple-touch-icon" href="{{asset('app-assets/images/favicon.png')}}">
  <link rel="shortcut icon" type="image/x-icon" href="{{asset('app-assets/images/favicon.png')}}">

  <style>
    html, body {
      height: 100%; /* Ensure the html and body take full height */
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column; /* Make body a flex container */
    }
    .content {
      flex: 1; /* Allow content to grow and take available space */
      padding-top: 70px; /* Add padding to account for fixed navbar */
    }
    .footer {
      background-color: #333;
      color: white;
      padding: 20px 0;
      text-align: center;
      flex-shrink: 0; /* Prevent footer from shrinking */
    }
    .navbar {
      background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent background */
    }
    .navbar-brand, .nav-link {
      color: white !important;
    }
    .nav-link:hover {
      color: #007bff !important;
    }
    .dropdown-menu {
      background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent background */
    }
    .dropdown-item {
      color: white !important;
    }
    .dropdown-item:hover {
      background-color: #007bff;
      color: white !important;
    }
    .logo {
      height: 35px;
      padding: 0px 12px;
      background: white;
    }
    .features-section {
      padding: 60px 0;
    }
    .feature-card {
      text-align: center;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .feature-card i {
      font-size: 3rem;
      margin-bottom: 20px;
      color: #007bff;
    }
    .alert-custom {
      border-left: 9px solid #00830954;
      border-radius: 0;
      margin: 20px 0;
      padding: 15px;
      border-bottom: 4px solid #00830954;
      border-right: 9px solid #00830954;
    }
    .alert-custom-warning{
      border-left: 9px solid rgb(227 72 72 / 57%);
      border-radius: 0;
      margin: 20px 0px 0px 0px;
      padding: 15px;
      border-bottom: 4px solid rgb(211 79 79 / 57%);
      border-top-left-radius: 18px;
      color: red;
    }
  </style>

@livewireStyles
</head>
<body>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#"><img class="logo" src="{{ asset('app-assets/images/pal.png') }}" alt="palmal"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <!-- Account Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Account
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              @guest
                <li><a class="dropdown-item" href="{{route('login')}}">Login</a></li>
              @else
                <li><a class="dropdown-item" href="{{route('home')}}">Dashboard</a></li>
                <div class="mt-2"></div>

                <li><a class="dropdown-item" href="{{route('profile')}}">My Profile</a></li>
                <div class="mt-2"></div>
                <li><a class="dropdown-item" href="javaScript:;" onclick="document.getElementById('logout-form').submit();">Logout</a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf </form>
              @endguest
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
    <div class="content" style="background: url('{{asset('/app-assets/images/bg.jpg')}}') center center no-repeat fixed;background-size: cover;">
        @yield('component')
    </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>&copy; {{date('Y')}} Palmal Group of Industries. All rights reserved.</p>
    </div>
  </footer>


  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  @livewireScripts
</body>
</html>
