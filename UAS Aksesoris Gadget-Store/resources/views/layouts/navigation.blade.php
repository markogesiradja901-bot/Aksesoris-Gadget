<nav class="navbar">
    <div class="container nav-inner">
        <a class="logo" href="{{ auth()->check() ? route('products.index') : route('login') }}">TOKO AKSESORIS GADGET</a>
        <div class="nav-links">
            @auth
                <a href="{{ route('products.index') }}">Katalog</a>
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <a href="{{ route('orders.index') }}">Riwayat</a>
                @if(auth()->user()->role === 'admin')<a href="{{ route('products.create') }}">Tambah Produk</a>@endif
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-small" type="submit">Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
