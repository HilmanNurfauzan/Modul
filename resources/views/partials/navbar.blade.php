<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Toko Sepatu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('products') }}">Produk</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#wishlistModal" onclick="tampilkanWishlist()">
                    ⭐ Wishlist (<span id="wishlist-count">0</span>)
                </button>

                <button id="btn-theme" class="btn btn-outline-light btn-sm">
                    Mode Gelap
                </button>

            @auth
                <span class="text-white me-3">
                    {{ Auth::user()->name }}
                </span>
                <!-- Logout Form -->
                <form action=" {{  route('logout') }} " method="POST" class="d-inline m-0 p-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }} " class="btn btn-warning btn-sm ">
                    Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">
                    Register
                </a>
            @endguest
            </div>
        </div>
    </div>
</nav>
