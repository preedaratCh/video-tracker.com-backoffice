<header class="site-header">
    <div class="container">
        <nav class="main-nav">
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="ฮับดอกไม้" width="200" height="60">
                </a>
            </div>

            <!-- Mobile menu button -->
            <button class="mobile-menu-toggle" x-data="{ open: false }" @click="open = !open" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Navigation links with mobile responsive menu -->
            <div class="nav-links" x-data="{ open: false }" :class="{ 'active': open }" @click.away="open = false">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">หน้าแรก</a>
                <a href="{{ url('articles') }}" class="{{ request()->is('articles*') ? 'active' : '' }}">บทความ</a>
                <a href="{{ url('experts') }}" class="{{ request()->is('experts*') ? 'active' : '' }}">ผู้เชี่ยวชาญ</a>
                <a href="{{ url('products') }}" class="{{ request()->is('products*') ? 'active' : '' }}">สินค้า</a>
                <a href="{{ url('contact') }}" class="{{ request()->is('contact*') ? 'active' : '' }}">ติดต่อเรา</a>
            </div>

            <div class="nav-right">
                <!-- Collapsible search form -->
                <div class="search-container" x-data="{ searchOpen: false }">
                    <button class="search-toggle" @click="searchOpen = !searchOpen" aria-label="Toggle search">
                        <i class="fas fa-search"></i>
                    </button>
                    <form action="{{ url('search') }}" method="GET" class="search-form" :class="{ 'active': searchOpen }">
                        <input type="text" name="q" placeholder="ค้นหา..." required>
                        <button type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                @auth
                    <div class="user-menu" x-data="{ open: false }">
                        <button @click="open = !open" class="user-menu-toggle">
                            <img src="{{ auth()->user()->avatar }}" alt="User Avatar" class="avatar">
                        </button>
                        <div x-show="open" @click.away="open = false" class="dropdown-menu">
                            <a href="{{ url('profile') }}">โปรไฟล์</a>
                            <a href="{{ url('dashboard') }}">แดชบอร์ด</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">ออกจากระบบ</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="auth-buttons">
                        <a href="#" class="btn-login">เข้าสู่ระบบ</a>
                        <a href="#" class="btn-register">สมัครสมาชิก</a>
                    </div>
                @endauth
            </div>
        </nav>
    </div>
</header>
