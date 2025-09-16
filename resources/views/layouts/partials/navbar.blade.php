<nav class="navbar navbar-expand-lg navbar-light bg-light navbar-elevated">
  <a href="{{ route('home') }}" class="navbar-brand">
    Wink<b>cart</b>
  </a>

  <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div id="navbarCollapse" class="collapse navbar-collapse justify-content-start">
    {{-- Left: primary links --}}
    <div class="navbar-nav align-items-lg-center">
      <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('about') }}" class="nav-item nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>

      {{-- Categories dropdown --}}
      <div class="nav-item dropdown">
        <a href="#" data-toggle="dropdown" class="nav-item nav-link dropdown-toggle">Categories</a>
        <div class="dropdown-menu">
          @php $cats = ($categories ?? collect()); @endphp
          @forelse($cats as $cat)
            <a href="{{ route('categories.show', $cat->slug ?? $cat->id) }}" class="dropdown-item">
              {{ $cat->name }}
            </a>
          @empty
            <span class="dropdown-item text-muted">No categories</span>
          @endforelse
        </div>
      </div>
    </div>

    {{-- Middle: search box --}}
    <form class="navbar-form form-inline mx-lg-3" action="{{ route('search') }}" method="GET">
      <div class="input-group search-box">
        <input type="text" name="q" id="search" class="form-control" value="{{ request('q') }}" placeholder="Search here...">
        <div class="input-group-append">
          <span class="input-group-text"><i class="material-icons">&#xE8B6;</i></span>
        </div>
      </div>
    </form>

    {{-- Right: cart + auth --}}
    <div class="navbar-nav ml-auto align-items-lg-center action-buttons">
      {{-- Cart --}}
      @php $cartCount = $cartCount ?? 0; @endphp
      <a href="{{ route('cart.index') }}" class="nav-item nav-link cart-link">
        <i class="fa fa-shopping-cart"></i>
        <span>Cart</span>
        <span class="cart-badge">{{ $cartCount }}</span>
      </a>

      @auth
        <a href="{{ route('dashboard') }}" class="nav-item nav-link">Dashboard</a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button class="btn btn-outline-secondary btn-sm ml-lg-2">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="nav-item nav-link">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary sign-up-btn ml-lg-2">Sign up</a>
      @endauth
    </div>
  </div>
</nav>
