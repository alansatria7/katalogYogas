<link rel="stylesheet" href="/css/navbar.css">

<nav class="navbar">
    <div class="logo">
        <img src="{{ asset('img/yogashd1.png') }}" alt="Sirup Yogas Logo">
    </div>

    <div class="nav-capsule">
        <ul class="nav-menu">
            <li class="nav-item {{ Request::is('home') ? 'active' : '' }}">
                <a href="/home">Home</a>
            </li>
    <li class="nav-item {{ Request::is('product*') ? 'active' : '' }}">
        <a href="/product">Product</a>
    </li>
            <li class="nav-item {{ Request::is('about') ? 'active' : '' }}">
                <a href="/about">About</a>
            </li>
        </ul>
    </div>
    <div class="nav-line"></div>
</nav>

