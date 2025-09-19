<!-- Header Starts -->
<header id="site-header" class="bg-black text-white shadow-sm fixed-top">
  <div class="container-fluid py-3 px-4">
    <div class="d-flex justify-content-between align-items-center">

      <!-- Logo -->
      <a href="{{ url('/') }}" class="d-flex align-items-center">
        <img src="{{ asset('images/logo.png') }}" alt="Khodiyar Jewellers" height="70">
      </a>

      <!-- Hamburger (Mobile Only) -->
      <button class="navbar-toggler d-lg-none border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNavbar" aria-label="Toggle navigation">
        <i class="fas fa-bars fa-xl"></i>
      </button>

      <!-- Desktop Navigation -->
      <nav class="d-none d-lg-block">
        <ul class="nav">
          <li class="nav-item"><a href="{{ url('/') }}" class="nav-link text-white px-3">Home</a></li>
          <li class="nav-item"><a href="#our-collection" class="nav-link text-white px-3">Our Collection</a></li>
          <li class="nav-item"><a href="#about-us" class="nav-link text-white px-3">About Us</a></li>
          {{-- <li class="nav-item"><a href="#trending-products" class="nav-link text-white px-3">Trending Products</a></li> --}}
          <li class="nav-item"><a href="#testimonials" class="nav-link text-white px-3">Testimonials</a></li>
          <li class="nav-item"><a href="#contact-us" class="nav-link text-white px-3">Contact Us</a></li>
        </ul>
      </nav>
    </div>
  </div>

  <!-- Mobile Navigation -->
  <div class="collapse d-lg-none bg-black px-4 pb-3" id="mobileNavbar">
    <ul class="nav flex-column">
      <li class="nav-item"><a href="{{ url('/') }}" class="nav-link text-white">Home</a></li>
      <li class="nav-item"><a href="#our-collection" class="nav-link text-white">Our Collection</a></li>
      <li class="nav-item"><a href="#about-us" class="nav-link text-white">About Us</a></li>
      {{-- <li class="nav-item"><a href="#trending-products" class="nav-link text-white">Trending Products</a></li> --}}
      <li class="nav-item"><a href="#testimonials" class="nav-link text-white">Testimonials</a></li>
      <li class="nav-item"><a href="#contact-us" class="nav-link text-white">Contact Us</a></li>
    </ul>
  </div>
</header>
