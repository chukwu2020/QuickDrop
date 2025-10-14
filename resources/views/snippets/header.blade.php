
<!-- Google Translate (Single Instance, visible on all screens) -->
<div id="google_translate_element" class="d-inline-block"></div>
<script>
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en'
    }, 'google_translate_element');
  }
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
  .top-bar-wrapper .container {
    padding-top: 2px !important;
    padding-bottom: 1px !important;
}


  #google_translate_element {
    display: inline-block !important;
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1 !important;
    vertical-align: middle; /* Aligns with text/icons in top bar */
}

  select.goog-te-combo {
    margin: 0 !important;
    padding: 2px 6px !important;  /* reduce extra height */
    font-size: 12px;
    height: auto !important;
    line-height: normal !important;
    vertical-align: middle;
}

  .header-1{
    margin-top: 0;
  }
</style>

<!-- Top Bar -->
<!-- Top Bar -->
<div class="top-bar-wrapper d-none d-sm-block" >
  <div class="container d-flex justify-content-between align-items-center py-1">
    <div class="top-left d-flex gap-3">
      <a href="tel:+447742663627"><i class="fab fa-whatsapp"></i> +44 (7742) 663-627</a>
      <a href="mailto:support@quickdrop-express.com"><i class="fal fa-envelope"></i> support@quickdrop-express.com</a>
      <a href="#"><i class="fal fa-map-marker-alt"></i> B2, Miranda City Tower New York, USA</a>
    </div>
    <div class="top-right d-flex align-items-center gap-1"> <!-- Reduced gap -->
      <div class="social-pages d-flex gap-1"> <!-- Reduced gap -->
        <a href="/"><i class="fab fa-facebook-f"></i></a>
        <a href="/"><i class="fab fa-twitter"></i></a>
        <a href="/"><i class="fab fa-linkedin-in"></i></a>
        <a href="/"><i class="fab fa-youtube"></i></a>
        <a href="/"><i class="fab fa-skype"></i></a>
      </div>
      <div id="google_translate_element" style="margin-left:5px;"></div> <!-- Tiny left margin -->
    </div>
  </div>
</div>


<!-- Header -->
<header class="header-1" style="box-shadow: 0 4px 10px rgba(15, 88, 182, 0.15);">
  <div class="container-fluid px-4">
    <div class="d-flex align-items-center justify-content-between py-2">

      <!-- Logo -->
      <div class="logo m-0">
        <a href="/">
          <img src="{{ asset('assets/img/Quickdroplogo.png') }}" 
               alt="QUICKDROP" 
               style="height:70px; width:auto; display:block;">
        </a>
      </div>

      <!-- Desktop Menu -->
      <nav class="d-none d-lg-flex align-items-center gap-3">
        <ul class="d-flex gap-3 mb-0 list-unstyled">
          <li><a href="/">Home</a></li>
          <li><a href="{{route('about.us')}}">About</a></li>
          <li><a href="{{route('Our.services')}}">Services</a></li>
          <li><a href="{{route('News.us')}}">News</a></li>
          <li><a href="{{route('contact.us')}}">Contact</a></li>
        </ul>
        <a href="{{route('track.code')}}" class="theme-btn">Track <i class="fal fa-long-arrow-right"></i></a>
      </nav>

      <!-- Hamburger Menu -->
      <div class="d-lg-none">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu"
          aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="fas fa-bars" style="font-size: 28px;"></span>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Menu -->
  <div class="collapse d-lg-none" id="mobileMenu">
    <div class="p-3 bg-light">
      <ul class="list-unstyled mb-0">
        <li><a href="/">Home</a></li>
        <li><a href="{{route('about.us')}}">About</a></li>
        <li><a href="{{route('Our.services')}}">Services</a></li>
        <li><a href="{{route('News.us')}}">News</a></li>
        <li><a href="{{route('contact.us')}}">Contact</a></li>
        <li class="mt-2">
          <a href="{{route('track.code')}}" class="theme-btn w-100 text-center">Track <i class="fal fa-long-arrow-right"></i></a>
        </li>
      </ul>
    </div>
  </div>
</header>
