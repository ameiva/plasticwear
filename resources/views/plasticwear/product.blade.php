@extends('plasticwear.layout')

@section('title','Product')

@section('content')

@php
    $products = \App\Models\Product::latest()->get();
    echo "\n";
@endphp

<style>
/* GLOBAL  */
.container-products {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* HEADER SECTION */
.header-section {
    text-align: center;
    margin-bottom: 50px;
    padding: 0 20px;
}

.header-section h1 {
    font-weight: 800;
    font-size: 2.5rem;
    letter-spacing: -0.5px;
    color: #1b1b1b;
    margin-bottom: 10px;
}

.header-section .subtitle {
    color: #666;
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* SEPARATOR */
.separator {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e0e0e0, transparent);
    margin: 25px 0;
}

/* PRODUCT GRID */
.product-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 30px;
}

@media (max-width: 992px) {
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
}

/* PRODUCT CARD — WITH ELECTRIC BORDER & GLOW */
.product-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 0;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #f0f0f0;
    display: flex;
    flex-direction: column;
    height: 100%;
}

/* ELECTRIC BORDER ANIMATION */
.product-card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 16px;
    padding: 2px;
    background: linear-gradient(135deg, #4d8dff, #ffe066, #4d8dff);
    background-size: 300%;
    animation: electricBorder 6s linear infinite;
    -webkit-mask:
         linear-gradient(#fff 0 0) content-box,
         linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
            mask-composite: exclude;
    opacity: 0.8;
    pointer-events: none;
}

/* HOVER GLOW */
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12),
                0 0 35px rgba(80,140,255,0.35),
                0 0 55px rgba(255,230,100,0.35);
}

@keyframes electricBorder {
    0% { background-position: 0%; }
    100% { background-position: 300%; }
}

/* PRODUCT IMAGE - FIXED */
.product-image {
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

/* PRODUCT INFO */
.product-info {
    padding: 24px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-name {
    font-weight: 700;
    font-size: 1.3rem;
    color: #222;
    margin-bottom: 8px;
    line-height: 1.3;
}

.product-desc {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 16px;
    flex-grow: 1;
}

.product-price {
    font-weight: 800;
    font-size: 1.4rem;
    color: #1b5e20;
    margin: 16px 0;
}

/* ADD TO CART BUTTON */
.add-btn-container {
    margin-top: auto;
}

.add-btn {
    display: block;
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #4CAF50, #2E7D32);
    color: white;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-align: center;
}

.add-btn:hover {
    background: linear-gradient(135deg, #43A047, #1B5E20);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
}

.add-btn.added {
    background: linear-gradient(135deg, #4CAF50, #2E7D32);
    color: white;
}

/* NO PRODUCTS */
.no-products {
    text-align: center;
    padding: 60px 20px;
    color: #666;
    font-size: 1.1rem;
    grid-column: 1 / -1;
}

/* CART PANEL ELECTRIC STYLE */
#cartPanel {
    top: 0;
    right: -400px;
    width: 320px;
    height: 100%;
    background: #fff;
    padding: 22px;
    box-shadow: -3px 0 20px rgba(100,150,255,0.25);
    border-left: 2px solid transparent;
    border-radius: 16px 0 0 16px;
    position: fixed;
    transition: 0.35s ease;
    overflow-y: auto;
    z-index: 999;
}

#cartPanel::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 16px 0 0 16px;
    padding: 2px;
    background: linear-gradient(135deg, #4d8dff, #ffe066, #4d8dff);
    background-size: 300%;
    animation: electricBorder 6s linear infinite;
    -webkit-mask:
       linear-gradient(#fff 0 0) content-box,
       linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
            mask-composite: exclude;
    opacity: 0.8;
    pointer-events: none;
}

#cartPanel.open {
    right: 0;
}

/* CART HEADER */
#cartPanel .cart-header {
  display: flex; 
  justify-content: space-between; 
  align-items: center; 
  margin-bottom: 20px;
}
#cartPanel .cart-header h4 { 
  color: #f26a1b; 
  margin: 0; 
  font-size: 1.2rem; 
  font-weight: 800; 
}
#cartPanel .cart-count { 
  color: #666; 
  font-size: 0.9rem; 
}

/* CART ITEMS */
.cart-item {
    background: #f8faff;
    padding: 12px 14px;
    margin-bottom: 12px;
    border-radius: 12px;
    border: 1px solid #dfe6ff;
    display: flex;
    gap: 10px;
    align-items: center;
    position: relative;
    box-shadow: 0 0 10px rgba(100,150,255,0.15);
}

.cart-item img {
    width: 64px;
    height: 64px;
    object-fit: cover;
    border-radius: 8px;
}

.cart-item .remove {
    border: none;
    background: none;
    font-size: 18px;
    color: #ff6b6b;
    cursor: pointer;
    padding: 0;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-item .info {
    flex-grow: 1;
}

.cart-item .name {
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 4px;
}

.cart-item .meta {
    color: #666;
    font-size: 0.85rem;
}

/* TOTAL + CHECKOUT */
.cart-footer {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.cart-total {
    font-weight: 800;
    font-size: 1.1rem;
    color: #222;
    margin-bottom: 15px;
}

.checkout-btn {
    width: 100%;
    background: linear-gradient(135deg, #4d8dff, #ffe066);
    color: #111;
    padding: 14px;
    font-weight: 800;
    border-radius: 12px;
    border: none;
    transition: .25s ease;
    box-shadow: 0 0 18px rgba(255,230,100,0.55);
    cursor: pointer;
}

.checkout-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 30px rgba(255,230,100,0.75);
}

/* EMPTY CART */
.empty-note {
    text-align: center;
    padding: 40px 20px;
    color: #666;
    font-size: 0.95rem;
}

</style>


<!-- PRODUCT GRID HTML -->
<div class="container-products">
    <!-- HEADER -->
    <div class="header-section">
        <h1>PlasticWear.</h1>
        <p class="subtitle">Produk ramah lingkungan hasil daur ulang plastik</p>
    </div>

    <!-- SEPARATOR -->
    <div class="separator"></div>

    <!-- PRODUCT GRID 3 KOLOM -->
    <div class="product-grid">
        @forelse ($products as $product)
            <div class="product-card"
                data-id="{{ $product->id }}"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}"
                data-image="{{ $product->image }}"
                data-description="{{ $product->description }}">

                <!-- PRODUCT IMAGE - SIMPLE FIX -->
                <div class="product-image">
                    @php
                        // Tentukan source gambar
                        $imageSrc = '';
                        
                        // Jika ada path 'products/' di awal, itu dari storage
                        if (strpos($product->image, 'products/') === 0) {
                            $imageSrc = asset('storage/' . $product->image);
                        }
                        // Jika tidak, coba di folder images
                        elseif ($product->image && file_exists(public_path('images/' . $product->image))) {
                            $imageSrc = asset('images/' . $product->image);
                        }
                        // Jika tidak ada, gunakan placeholder online
                        else {
                            $colors = ['4CAF50', '2196F3', 'FF9800', '9C27B0', 'F44336'];
                            $color = $colors[array_rand($colors)];
                            $imageSrc = "https://via.placeholder.com/300x200/{$color}/FFFFFF?text=" . 
                                       urlencode(substr($product->name, 0, 15));
                        }
                    @endphp
                    
                    <img src="{{ $imageSrc }}" 
                         alt="{{ $product->name }}"
                         onerror="this.src='https://via.placeholder.com/300x200/cccccc/666666?text=No+Image'">
                </div>

                <!-- PRODUCT INFO -->
                <div class="product-info">
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-desc">{{ $product->description }}</div>
                    <div class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                    
                    <!-- ADD TO CART BUTTON -->
                    <div class="add-btn-container">
                        <button class="add-btn">+ Add to Cart</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-products">
                <div style="font-size: 4rem; color: #ddd; margin-bottom: 15px;">
                    📦
                </div>
                <h4 class="text-muted">Belum ada produk di database</h4>
                <p class="text-muted">
                    Jalankan: <code>php artisan db:seed --class=ProductsSeeder</code>
                </p>
            </div>
        @endforelse
    </div>
</div>

<!-- Hidden form to also submit to server cart -->
<form id="cartAddForm" action="{{ route('plasticwear.cart.add') }}" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="id" value="">
    <input type="hidden" name="name" value="">
    <input type="hidden" name="price" value="">
    <input type="hidden" name="image" value="">
    <input type="hidden" name="description" value="">
</form>

<!-- CART PANEL -->
<div id="cartPanel">
    <div class="cart-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <h4>Keranjang</h4>
        <div class="cart-count">0 item</div>
    </div>

    <div class="cart-items"></div>

    <div class="cart-footer">
        <div class="cart-total">Total: Rp0</div>
        <button class="checkout-btn">Checkout</button>
    </div>

    <div class="empty-note" style="display:none;">Keranjang masih kosong.</div>
</div>

<!-- ============================================================
     JAVASCRIPT CART SYSTEM
============================================================ -->
<script>
(function(){
    const STORAGE_KEY = 'pw_cart_v1';
    const cartPanel = document.getElementById('cartPanel');
    const cartItemsEl = cartPanel.querySelector('.cart-items');
    const cartCountEl = cartPanel.querySelector('.cart-count');
    const cartTotalEl = cartPanel.querySelector('.cart-total');
    const emptyNote = cartPanel.querySelector('.empty-note');
    const checkoutBtn = cartPanel.querySelector('.checkout-btn');

    const cartAddForm = document.getElementById('cartAddForm');

    const layoutCartBtn = document.querySelector('.cart-btn');
    if (layoutCartBtn) {
        layoutCartBtn.addEventListener('click', function(ev){
            ev.preventDefault();
            toggleCartPanel();
        });
    }

    let cart = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');

    function fmt(n){
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function renderCart(){
        cartItemsEl.innerHTML = '';

        if (cart.length === 0) {
            emptyNote.style.display = 'block';
            cartItemsEl.style.display = 'none';
            cartTotalEl.textContent = 'Total: Rp0';
            cartCountEl.textContent = '0 item';
            return;
        }

        emptyNote.style.display = 'none';
        cartItemsEl.style.display = 'block';

        let total = 0;

        cart.forEach((item, idx)=>{
            total += Number(item.price);

            let imageSrc;
            if (item.image && item.image.startsWith('products/')) {
                imageSrc = window.location.origin + '/storage/' + item.image;
            } else if (item.image) {
                imageSrc = window.location.origin + '/images/' + item.image;
            } else {
                // Fallback ke placeholder online
                imageSrc = 'https://via.placeholder.com/64x64/cccccc/666666?text=Img';
            }

            const el = document.createElement('div');
            el.className = 'cart-item';
            el.innerHTML = `
                <img src="${imageSrc}" alt="${item.name}" 
                     onerror="this.src='https://via.placeholder.com/64x64/cccccc/666666?text=Img'">
                <div class="info" style="flex:1">
                    <div class="name" style="font-weight: 600; margin-bottom: 4px;">${item.name}</div>
                    <div class="meta" style="color: #666; font-size: 0.9rem;">x1 — Rp${fmt(item.price)}</div>
                    <div class="desc" style="color: #888; font-size: 0.8rem; margin-top: 2px;">${item.description || ''}</div>
                </div>
                <button class="remove" data-index="${idx}" style="border:none;background:none;color:#ff6b6b;font-size:18px;cursor:pointer;padding:5px;">✕</button>
            `;
            cartItemsEl.appendChild(el);
        });

        cartTotalEl.textContent = 'Total: Rp' + fmt(total);
        cartCountEl.textContent = cart.length + ' item';
        
        const headerCartCount = document.querySelector('.cart-count-badge');
        if (headerCartCount) {
            headerCartCount.textContent = cart.length;
            headerCartCount.style.display = cart.length > 0 ? 'flex' : 'none';
        }
    }

    function saveCart(){
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
    }

    function initAddButtons(){
        document.querySelectorAll('.product-card .add-btn').forEach(btn=>{
            btn.addEventListener('click', ()=>{
                const card = btn.closest('.product-card');

                const id = card.dataset.id;
                const name = card.dataset.name;
                const price = card.dataset.price;
                const image = card.dataset.image;
                const description = card.dataset.description || '';

                cart.push({ id, name, price, image, description });
                saveCart();
                renderCart();
                openCartPanel();

                btn.textContent = '✓ Added!';
                btn.classList.add('added');
                setTimeout(() => {
                    btn.textContent = '+ Add to Cart';
                    btn.classList.remove('added');
                }, 1500);

                if (cartAddForm) {
                    cartAddForm.querySelector('input[name="id"]').value = id;
                    cartAddForm.querySelector('input[name="name"]').value = name;
                    cartAddForm.querySelector('input[name="price"]').value = price;
                    cartAddForm.querySelector('input[name="image"]').value = image;
                    cartAddForm.querySelector('input[name="description"]').value = description;
                    cartAddForm.submit();
                }
            });
        });
    }

    cartItemsEl.addEventListener('click', function(ev){
        if (ev.target.classList.contains('remove')) {
            const idx = Number(ev.target.dataset.index);
            cart.splice(idx, 1);
            saveCart();
            renderCart();
        }
    });

    checkoutBtn.addEventListener('click', function(){
        if (cart.length === 0) return alert("Keranjang masih kosong!");

        const total = cart.reduce((s,i)=>s + Number(i.price), 0);
        if (confirm("Lanjut checkout? Total: Rp"+fmt(total))) {
            alert("Checkout berhasil!\nTotal pembayaran: Rp"+fmt(total));
            cart = [];
            saveCart();
            renderCart();
            closeCartPanel();
        }
    });

    function openCartPanel(){ 
        cartPanel.classList.add('open'); 
    }
    
    function closeCartPanel(){ 
        cartPanel.classList.remove('open'); 
    }
    
    function toggleCartPanel(){ 
        cartPanel.classList.toggle('open'); 
    }

    document.addEventListener('click', function(ev){
        if (!cartPanel.contains(ev.target) && !(layoutCartBtn && layoutCartBtn.contains(ev.target))) {
            if (cartPanel.classList.contains('open')) closeCartPanel();
        }
    });

    initAddButtons();
    renderCart();
})();
</script>

@endsection