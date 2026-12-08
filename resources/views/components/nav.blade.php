<nav class="site-nav">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
    <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'active' : '' }}">Menu</a>
    <a href="{{ url('/orders/create') }}" class="{{ request()->is('orders*') ? 'active' : '' }}">Order</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
    <a href="{{ url('/admin') }}" class="{{ request()->is('admin*') ? 'active' : '' }}">Admin</a>
</nav>
