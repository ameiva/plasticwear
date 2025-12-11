<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PlasticWear - @yield('title', 'Home')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        /* ============================================================
           GLOBAL STYLES
        ============================================================ */
        :root {
            --primary-gold: #f5b100;
            --primary-green: #4CAF50;
            --dark-charcoal: #1a1a2e;
            --light-cream: #fffdf7;
            --electric-blue: #4d8dff;
            --sun-yellow: #ffe066;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--light-cream);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated background gradient */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(245, 177, 0, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(76, 175, 80, 0.05) 0%, transparent 50%);
            z-index: -1;
            pointer-events: none;
        }

        /* ============================================================
           STICKY NAVBAR - ENHANCED
        ============================================================ */
        nav.navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            padding: 18px 0;
            box-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.08),
                0 0 30px rgba(255, 230, 80, 0.25);
            border-bottom: 2px solid rgba(245, 177, 0, 0.4);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0 0 20px 20px;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            padding: 12px 0;
            box-shadow: 
                0 6px 25px rgba(0, 0, 0, 0.12),
                0 0 35px rgba(100, 140, 255, 0.35);
            border-bottom: 2px solid rgba(90, 140, 255, 0.6);
            transform: translateY(0);
        }

        .navbar-brand {
            font-weight: 900;
            font-size: 2rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--primary-gold), var(--sun-yellow));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 15px rgba(245, 177, 0, 0.2);
            position: relative;
            padding-left: 45px;
            transition: all 0.3s ease;
        }

        .navbar-brand::before {
            content: "🌿";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.8rem;
            animation: leafFloat 3s ease-in-out infinite;
        }

        @keyframes leafFloat {
            0%, 100% { transform: translateY(-50%) rotate(0deg); }
            50% { transform: translateY(-55%) rotate(5deg); }
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        /* NAVIGATION LINKS */
        .nav-item {
            position: relative;
            margin: 0 8px;
        }

        .nav-link {
            color: var(--dark-charcoal) !important;
            font-weight: 600;
            font-size: 1rem;
            padding: 10px 18px !important;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.3px;
        }

        .nav-link::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(245, 177, 0, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            color: var(--primary-gold) !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 177, 0, 0.15);
            background: linear-gradient(135deg, rgba(245, 177, 0, 0.05), rgba(255, 224, 102, 0.05));
        }

        .nav-link.active {
            color: white !important;
            background: linear-gradient(135deg, var(--primary-gold), #ff9800);
            box-shadow: 
                0 4px 15px rgba(245, 177, 0, 0.3),
                inset 0 1px 1px rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-link.active::after {
            display: none;
        }

        /* ADMIN LINK */
        .nav-link.admin-link {
            background: linear-gradient(135deg, #ff6b6b, #ff4757);
            color: white !important;
            padding: 10px 22px !important;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
            transition: all 0.3s ease;
        }

        .nav-link.admin-link:hover {
            background: linear-gradient(135deg, #ff4757, #ff2e43);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
            color: white !important;
        }

        .nav-link.admin-link i {
            margin-right: 8px;
            animation: lockPulse 2s ease-in-out infinite;
        }

        @keyframes lockPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ============================================================
           CART BADGE - ENHANCED
        ============================================================ */
        .cart-icon-wrapper {
            position: relative;
            margin-left: 20px;
            transition: transform 0.3s ease;
        }

        .cart-icon-wrapper:hover {
            transform: scale(1.1);
        }

        .cart-btn {
            background: linear-gradient(135deg, var(--electric-blue), #6fa3ff);
            color: white;
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 
                0 4px 15px rgba(77, 141, 255, 0.3),
                inset 0 1px 1px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .cart-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .cart-btn:hover::before {
            left: 100%;
        }

        .cart-btn:hover {
            background: linear-gradient(135deg, #3d7dff, #5a93ff);
            transform: translateY(-3px) rotate(8deg);
            box-shadow: 
                0 8px 25px rgba(77, 141, 255, 0.4),
                inset 0 1px 1px rgba(255, 255, 255, 0.3);
        }

        .cart-count-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: linear-gradient(135deg, var(--sun-yellow), #ffd93d);
            color: var(--dark-charcoal);
            font-size: 0.75rem;
            font-weight: 800;
            padding: 4px 8px;
            min-width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 3px 10px rgba(255, 224, 102, 0.4),
                0 0 0 3px rgba(255, 255, 255, 0.9);
            animation: badgePulse 2s ease-in-out infinite;
            transition: all 0.3s ease;
            display: none;
        }

        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 3px 10px rgba(255, 224, 102, 0.4), 0 0 0 3px rgba(255, 255, 255, 0.9); }
            50% { box-shadow: 0 5px 15px rgba(255, 224, 102, 0.6), 0 0 0 3px rgba(255, 255, 255, 1); }
        }

        .cart-count-badge.show {
            display: flex;
            animation: badgeAppear 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes badgeAppear {
            0% { transform: scale(0) rotate(-180deg); opacity: 0; }
            100% { transform: scale(1) rotate(0); opacity: 1; }
        }

        /* ============================================================
           CONTENT AREA
        ============================================================ */
        .page-offset {
            padding-top: 140px;
            min-height: calc(100vh - 200px);
            position: relative;
        }

        /* ALERTS */
        .alert {
            border-radius: 16px;
            border: none;
            padding: 18px 24px;
            margin-bottom: 25px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
            border-left: 5px solid;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.1), rgba(46, 125, 50, 0.1));
            border-left-color: var(--primary-green);
            color: #1b5e20;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(255, 71, 87, 0.1));
            border-left-color: #ff4757;
            color: #c62828;
        }

        .alert::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
        }

        /* ============================================================
           RESPONSIVE DESIGN
        ============================================================ */
        @media (max-width: 992px) {
            .navbar-brand {
                font-size: 1.6rem;
                padding-left: 40px;
            }
            
            .nav-link {
                padding: 12px 20px !important;
                margin: 5px 0;
                text-align: center;
                border-radius: 10px;
            }
            
            .navbar-nav {
                padding: 20px 0;
                background: rgba(255, 255, 255, 0.95);
                border-radius: 20px;
                margin-top: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }
            
            .cart-icon-wrapper {
                margin-left: 0;
                margin-top: 10px;
                justify-content: center;
                display: flex;
            }
            
            .page-offset {
                padding-top: 120px;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.4rem;
                padding-left: 35px;
            }
            
            .navbar-brand::before {
                font-size: 1.4rem;
            }
            
            .page-offset {
                padding-top: 100px;
            }
            
            .alert {
                padding: 15px 20px;
                font-size: 0.95rem;
            }
        }

        /* ============================================================
           CUSTOM SCROLLBAR
        ============================================================ */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(245, 177, 0, 0.05);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-gold), var(--sun-yellow));
            border-radius: 10px;
            border: 2px solid var(--light-cream);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #e6a500, #ffd93d);
        }

        /* ============================================================
           GLOW EFFECTS
        ============================================================ */
        .glow {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: -1;
        }

        .glow-1 {
            background: radial-gradient(circle at 20% 50%, rgba(245, 177, 0, 0.15), transparent 50%);
            animation: glowMove1 20s ease-in-out infinite alternate;
        }

        .glow-2 {
            background: radial-gradient(circle at 80% 20%, rgba(76, 175, 80, 0.1), transparent 50%);
            animation: glowMove2 25s ease-in-out infinite alternate;
        }

        @keyframes glowMove1 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-50px, 50px) scale(1.2); }
        }

        @keyframes glowMove2 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, -50px) scale(1.3); }
        }
    </style>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<!-- Background Glow Effects -->
<div class="glow glow-1"></div>
<div class="glow glow-2"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('plasticwear.home') }}">
        PlasticWear
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" 
            aria-label="Toggle navigation" style="border: none; color: var(--primary-gold);">
      <i class="bi bi-list" style="font-size: 1.8rem;"></i>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('plasticwear.home') ? 'active' : '' }}"
               href="{{ route('plasticwear.home') }}">
               <i class="bi bi-house-door me-2"></i>Home
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('plasticwear.about') ? 'active' : '' }}"
               href="{{ route('plasticwear.about') }}">
               <i class="bi bi-info-circle me-2"></i>About
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('plasticwear.product') ? 'active' : '' }}"
               href="{{ route('plasticwear.product') }}">
               <i class="bi bi-bag me-2"></i>Products
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('plasticwear.contact.create') ? 'active' : '' }}"
               href="{{ route('plasticwear.contact.create') }}">
               <i class="bi bi-envelope me-2"></i>Contact
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link admin-link"
               href="{{ route('plasticwear.admin.login') }}">
                <i class="bi bi-lock-fill"></i> Admin
            </a>
        </li>

        <!-- CART -->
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
<main class="page-offset">
    <div class="container">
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
</main>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ============================================================
   ENHANCED SCROLL EFFECT
============================================================ */
let lastScrollTop = 0;
const navbar = document.querySelector('nav.navbar');

window.addEventListener('scroll', function() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    // Add/remove scrolled class
    if (scrollTop > 10) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
    
    // Hide navbar on scroll down, show on scroll up
    if (scrollTop > lastScrollTop && scrollTop > 100) {
        // Scroll down
        navbar.style.transform = 'translateY(-100%)';
    } else {
        // Scroll up
        navbar.style.transform = 'translateY(0)';
    }
    
    lastScrollTop = scrollTop;
});

/* ============================================================
   ENHANCED CART SYSTEM
============================================================ */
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
    
    // Initial update
    updateCartCount();
    
    // Listen for storage changes
    window.addEventListener('storage', function(e) {
        if (e.key === 'pw_cart_v1') {
            updateCartCount();
        }
    });
    
    // Listen for custom events
    window.addEventListener('cartUpdated', updateCartCount);
    
    // Cart button click effect
    const cartBtn = document.querySelector('.cart-btn');
    if (cartBtn) {
        cartBtn.addEventListener('click', function(e) {
            // Add ripple effect
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.5);
                transform: scale(0);
                animation: ripple 0.6s linear;
                width: ${size}px;
                height: ${size}px;
                top: ${y}px;
                left: ${x}px;
            `;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    }
});

/* NAVBAR HOVER EFFECTS */
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
    });
    
    link.addEventListener('mouseleave', function() {
        if (!this.classList.contains('active')) {
            this.style.transform = 'translateY(0)';
        }
    });
});

/* AUTO-DISMISS ALERTS */ 
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

/* RIPPLE EFFECT CSS (injected) */
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

/* PAGE LOAD ANIMATION */
window.addEventListener('load', function() {
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});
</script>

@yield('scripts')

</body>
</html>