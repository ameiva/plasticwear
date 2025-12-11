<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>PlasticWear - @yield('title', 'Home')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
            height: 100%;
        }
        
        body {
            background: #fffdf7;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding-top: 80px !important; 
            min-height: 100vh;
            margin: 0;
        }

        /* NAVBAR - FIXED POSITION (DIPERBAIKI) */
        nav.navbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 80px !important;
            z-index: 9999 !important;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.1),
                0 0 25px rgba(255, 230, 80, 0.25);
            border-bottom: 2px solid rgba(245, 177, 0, 0.4);
            display: flex !important;
            align-items: center !important;
        }

        /* Container dalam navbar */
        nav.navbar > .container {
            height: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 20px !important;
            width: 100% !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
        }

        /* Brand */
        .navbar-brand {
            font-weight: 900;
            font-size: 1.8rem;
            letter-spacing: -0.5px;
            color: #f5b100 !important;
            text-shadow: 0 0 12px rgba(255, 200, 80, 0.5);
            padding: 0 !important;
            margin: 0 !important;
            display: flex;
            align-items: center;
            text-decoration: none !important;
        }

        /* Navigation Links */
        .navbar-nav {
            display: flex;
            align-items: center;
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        .nav-item {
            display: flex;
            align-items: center;
            height: 100%;
            margin: 0 5px;
        }

        .nav-link {
            color: #111 !important;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 12px 18px !important;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-decoration: none !important;
        }

        .nav-link i {
            margin-right: 8px;
            font-size: 1rem;
        }

        .nav-link:hover {
            color: #f5b100 !important;
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(245, 177, 0, 0.15);
        }

        .nav-link.active {
            color: white !important;
            background: linear-gradient(135deg, #f5b100, #ff9800);
            box-shadow: 0 4px 15px rgba(245, 177, 0, 0.3);
        }

        /* Admin Link */
        .nav-link.admin-link {
            background: linear-gradient(135deg, #ff6b6b, #ff4757);
            color: white !important;
            border: none;
        }

        .nav-link.admin-link:hover {
            background: linear-gradient(135deg, #ff4757, #ff2e43);
            transform: translateY(-2px) scale(1.05);
        }

        /* Cart */
        .cart-icon-wrapper {
            position: relative;
            margin-left: 10px;
        }

        .cart-btn {
            background: linear-gradient(135deg, #4d8dff, #6fa3ff);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(77, 141, 255, 0.3);
            text-decoration: none !important;
        }

        .cart-btn:hover {
            transform: translateY(-2px) rotate(5deg);
            box-shadow: 0 6px 20px rgba(77, 141, 255, 0.4);
        }

        .cart-count-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #ffe066, #ffd93d);
            color: #111;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 3px 6px;
            min-width: 20px;
            height: 20px;
            border-radius: 10px;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(255, 224, 102, 0.4);
            border: 2px solid white;
        }

        .cart-count-badge.show {
            display: flex;
        }

        /* Main Content */
        .page-offset {
            padding-top: 20px;
            min-height: calc(100vh - 100px);
            width: 100%;
        }

        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Toggler Button */
        .navbar-toggler {
            border: none !important;
            padding: 8px !important;
            color: #f5b100 !important;
            font-size: 1.4rem !important;
            background: rgba(255, 255, 255, 0.2) !important;
            border-radius: 8px !important;
            box-shadow: none !important;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            nav.navbar {
                height: 70px !important;
            }
            
            body {
                padding-top: 70px !important;
            }
            
            .navbar-collapse {
                position: absolute;
                top: 70px;
                left: 10px;
                right: 10px;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                border-radius: 15px;
                padding: 20px;
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            
            .nav-item {
                height: auto;
                margin: 8px 0;
            }
            
            .nav-link {
                height: 50px;
                justify-content: center;
            }
            
            .cart-icon-wrapper {
                margin: 15px auto 0;
                display: flex;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            nav.navbar {
                height: 65px !important;
            }
            
            body {
                padding-top: 65px !important;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .nav-link {
                font-size: 0.9rem;
                padding: 10px 15px !important;
            }
        }

        /* FORCE FIXED POSITION DENGAN JAVASCRIPT BACKUP */
        .force-fixed {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            z-index: 9999 !important;
        }
    </style>
</head>

<body>

<!-- NAVBAR - FIXED -->
<nav class="navbar navbar-expand-lg" id="mainNavbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="{{ route('plasticwear.home') }}">
            PlasticWear
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
                aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>

        <!-- Navigation -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('plasticwear.home') ? 'active' : '' }}"
                       href="{{ route('plasticwear.home') }}">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('plasticwear.about') ? 'active' : '' }}"
                       href="{{ route('plasticwear.about') }}">
                        <i class="bi bi-info-circle"></i> About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('plasticwear.product') ? 'active' : '' }}"
                       href="{{ route('plasticwear.product') }}">
                        <i class="bi bi-bag"></i> Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('plasticwear.contact.create') ? 'active' : '' }}"
                       href="{{ route('plasticwear.contact.create') }}">
                        <i class="bi bi-envelope"></i> Contact
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link admin-link"
                       href="{{ route('plasticwear.admin.login') }}">
                        <i class="bi bi-lock-fill"></i> Admin
                    </a>
                </li>

                <!-- Cart -->
                <li class="nav-item">
                    <div class="cart-icon-wrapper">
                        <a href="{{ route('plasticwear.product') }}" class="cart-btn" aria-label="Shopping Cart">
                            <i class="bi bi-cart3"></i>
                        </a>
                        <span class="cart-count-badge" id="layoutCartCount">
                            0
                        </span>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container page-offset">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// FORCE FIXED NAVBAR - PASTIKAN TIDAK BERGERAK
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.getElementById('mainNavbar');
    
    // Force fixed position dengan JavaScript
    function forceNavbarFixed() {
        navbar.style.position = 'fixed';
        navbar.style.top = '0';
        navbar.style.left = '0';
        navbar.style.width = '100%';
        navbar.style.zIndex = '9999';
        navbar.classList.add('force-fixed');
        
        // Pastikan body punya padding
        document.body.style.paddingTop = navbar.offsetHeight + 'px';
    }
    
    // Apply saat load
    forceNavbarFixed();
    
    // Apply saat resize
    window.addEventListener('resize', forceNavbarFixed);
    
    // Apply setiap frame (extreme measure)
    let lastScrollY = window.scrollY;
    function checkNavbarPosition() {
        if (window.scrollY !== lastScrollY) {
            navbar.style.top = '0';
            lastScrollY = window.scrollY;
        }
        requestAnimationFrame(checkNavbarPosition);
    }
    checkNavbarPosition();
});

// CART SYSTEM
document.addEventListener('DOMContentLoaded', function() {
    const cartCountBadge = document.getElementById('layoutCartCount');
    
    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('pw_cart_v1') || '[]');
        const count = cart.length;
        
        if (cartCountBadge) {
            cartCountBadge.textContent = count;
            if (count > 0) {
                cartCountBadge.classList.add('show');
            } else {
                cartCountBadge.classList.remove('show');
            }
        }
    }
    
    updateCartCount();
    
    window.addEventListener('storage', function(e) {
        if (e.key === 'pw_cart_v1') {
            updateCartCount();
        }
    });
    
    window.addEventListener('cartUpdated', updateCartCount);
});

setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

document.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    const rect = navbar.getBoundingClientRect();
    console.log('Navbar position:', {
        top: rect.top,
        left: rect.left,
        computedPosition: getComputedStyle(navbar).position
    });
});
</script>

@yield('scripts')

</body>
</html>