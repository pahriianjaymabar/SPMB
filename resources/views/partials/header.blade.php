<header id="header" class="header sticky-top">

  <div class="topbar d-flex align-items-center">
    <div class="container d-flex justify-content-center justify-content-md-between">
      <div class="contact-info d-flex align-items-center">
        <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:ppdb@sekolah.sch.id">ppdb@baknus.sch.id</a></i>
        <i class="bi bi-phone d-flex align-items-center ms-4"><span>+62 831 7456 8325</span></i>
      </div>
     
    </div>
  </div><!-- End Top Bar -->

  <div class="branding d-flex align-items-center">

    <div class="container position-relative d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename">BAKNUS 666</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
          <li><a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a></li>
          <li><a href="/jurusan" class="{{ request()->is('jurusan') ? 'active' : '' }}">Jurusan</a></li>
          <li><a href="/pendaftaran" class="{{ request()->is('pendaftaran') ? 'active' : '' }}">Pendaftaran</a></li>
          <li><a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @auth
        @if(auth()->user()->role === 'siswa')
          <div class="d-flex align-items-center gap-2">
            <span class="text-muted d-none d-md-inline">Halo, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="cta-btn d-none d-sm-block">Logout</button>
            </form>
          </div>
        @else
          <a class="cta-btn d-none d-sm-block" href="/login">Login</a>
        @endif
      @else
        <a class="cta-btn d-none d-sm-block" href="/login">Login</a>
      @endauth



    </div>

  </div>

</header>