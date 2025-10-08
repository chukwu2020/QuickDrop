<!-- Google Translate -->
<div id="google_translate_element"></div>
<script>
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en'
    }, 'google_translate_element');
  }
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
  #google_translate_element {
    color: transparent;
  }
  #google_translate_element a {
    display: none;
  }
  select.google_translate_element {
    color: white;
  }
  div.goog-te-gadget {
    color: transparent;
  }
  .goog-te-gadget .goog-te-combo {
    padding: 5px 5px;
    font-size: 10px;
    font-weight: 300;
    background: #2154CF;
    border: 1px solid #c9ffc6;
    color: #fff !important;
    cursor: pointer;
    outline: none;
    font-family: 'Poppins', sans-serif;
    border-radius: 5px;
    margin: 0;
  }
</style>

<!-- Top Bar -->
<div class="top-bar-wrapper d-none d-sm-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="top-left">
      <a href="tel:+1 (315) 679-0105"><i class="fab fa-whatsapp"></i>+44 (7742) 663-627</a>
      <a href="mailto:support@quickdrop-express.com"><i class="fal fa-envelope"></i>support@quickdrop-express.com</a>
      <a href="#"><i class="fal fa-map-marker-alt"></i>B2, Miranda City Tower New York, USA</a>
    </div>
    <div class="top-right d-none d-md-block">
      <div class="social-pages">
        <a href="/"><i class="fab fa-facebook-f"></i></a>
        <a href="/"><i class="fab fa-twitter"></i></a>
        <a href="/"><i class="fab fa-linkedin-in"></i></a>
        <a href="/"><i class="fab fa-youtube"></i></a>
        <a href="/"><i class="fab fa-skype"></i></a>
      </div>
    </div>
  </div>
</div>

<!-- Header -->
<!-- Header -->
<header class="header-1" style="box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
">
  <!-- Use container-fluid to stretch full width -->
  <div class="container-fluid px-4">
    <div class="d-flex align-items-center justify-content-between py-2">

      <!-- Logo (flush-left, no padding) -->
      <div class="logo m-0">
        <a href="/">
          <img src="{{ asset('assets/img/Quickdroplogo.png') }}" 
               alt="QUICKDROP" 
               style="height:70px; width:250px; display:block;">
        </a>
      </div>

      <!-- Desktop Menu (flush-right) -->
      <div class="d-none d-lg-flex align-items-center">
        <div class="menu-wrap me-2">
          <div class="main-menu">
            <ul class="d-flex gap-2 mb-0">
              <li><a href="/">Home</a></li>
              <li><a href="{{route('about.us')}}">About</a></li>
              <li><a href="{{route('Our.services')}}">Services</a></li>
              <li><a href="{{route('News.us')}}">News</a></li>
              <li><a href="{{route('contact.us')}}">Contact</a></li>
            </ul>
          </div>
        </div>
        <div class="header-right-element d-flex align-items-center gap-3">
          <a href="{{route('track.code')}}" class="theme-btn">Track <i class="fal fa-long-arrow-right"></i></a>
        </div>
      </div>

      <!-- Hamburger (mobile only, right) -->
      <div class="d-lg-none">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu"
          aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="fas fa-bars" style="font-size:35px;"></span>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Menu -->
  <div class="collapse d-lg-none" id="mobileMenu">
    <div class="p-3 bg-light">
      <ul class="list-unstyled">
        <li><a href="/">Home</a></li>
        <li><a href="{{route('about.us')}}">About</a></li>
        <li><a href="{{route('Our.services')}}">Services</a></li>
        <li><a href="{{route('News.us')}}">News</a></li>
        <li><a href="{{route('contact.us')}}">Contact</a></li>
        <li>
          <div class="header-right-element d-flex align-items-center gap-3 mt-2">
            <a href="{{route('track.code')}}" class="theme-btn w-100 text-center">Track <i class="fal fa-long-arrow-right"></i></a>
          </div>
        </li>
      </ul>
    </div>
  </div>
</header>

