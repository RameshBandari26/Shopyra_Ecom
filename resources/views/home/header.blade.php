<header class="header_section">
  <nav class="navbar navbar-expand-lg custom_nav-container ">
    <a class="navbar-brand" href="{{ url('/') }}">
      <span>
        Giftos
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class=""></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav  ">
        <li class="nav-item active">
          <a class="nav-link" href="{{ url('/') }}">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="shop.html">
            Shop
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="why.html">
            Why Us
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="testimonial.html">
            Testimonial
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.html">Contact Us</a>
        </li>
      </ul>

      @if(Route::has('login'))
        @auth
          <a href="{{ url('mycart') }}" class="position-relative d-inline-block text-decoration-none px-3">

            <i class="fa fa-shopping-bag fs-4"></i>

            <span class="position-absolute top-0 start-100 translate-middle 
                   badge">
              {{ $cart_count }}
            </span>

          </a>

          <div class="list-inline-item logout px-3">

            <form method="POST" action="{{ route('logout') }}">
              @csrf

              <button type="submit" class="btn btn-danger nav-link text-black">Logout <i class="icon-logout"></i></button>
            </form>
          </div>
          <h3>{{ Auth::user()->name }}</h3>
        @else
          <div class="user_option">
            <a href="{{ url('/login') }}">
              <i class="fa fa-user" aria-hidden="true"></i>
              <span>
                Login
              </span>
            </a>
            <a href="{{ url('/register') }}">
              <i class="fa fa-vcard" aria-hidden="true"></i>
              <span>
                Register
              </span>
            </a>

            {{-- <form class="form-inline ">
              <button class="btn nav_search-btn" type="submit">
                <i class="fa fa-search" aria-hidden="true"></i>
              </button>
            </form> --}}
          </div>
        @endauth
      @endif
    </div>
  </nav>
</header>