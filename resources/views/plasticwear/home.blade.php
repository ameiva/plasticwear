@extends('plasticwear.layout')

@section('title','Home')

@section('content')

<style>
<style>
/* HERO WRAPPER */
.hero {
    padding: 40px 0;
    margin-top: -40px;
}

/* TITLE */
.title-text {
    font-weight: 900;
    font-size: 3.4rem;
    line-height: 1.2;
    color: #111;
    transition: .3s ease;
}
.title-text:hover {
    text-shadow: 0 0 12px rgba(255, 199, 39, 0.5);
}

/* SUBTEXT */
.subtext {
    font-size: 1.15rem;
    color: #444;
    margin-top: 15px;
    transition: .3s ease;
}
.subtext:hover {
    color: #222;
}

/* BUTTON ORDER */
.order-btn {
    background: #ffc727;
    color: #111;
    border-radius: 14px;
    padding: 12px 28px;
    font-weight: 700;
    border: none;
    font-size: 1.05rem;
    transition: .3s;
    box-shadow: 0px 4px 12px rgba(255, 180, 0, 0.2);
}
.order-btn:hover {
    background: #ffb300;
    transform: translateY(-5px);
    box-shadow: 0px 8px 18px rgba(255, 180, 0, 0.45),
                0 0 12px rgba(255, 200, 50, 0.7);
}

/* SOCIAL ICONS */
.hero-social i {
    font-size: 1.4rem;
    margin-right: 16px;
    background: #fff;
    border-radius: 50%;
    padding: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.12);
    cursor: pointer;
    transition: .35s;
}
.hero-social i:hover {
    transform: translateY(-6px) scale(1.15);
    background: #fff7cf;
    box-shadow: 0 6px 18px rgba(255, 200, 50, 0.5),
                0 0 12px rgba(255, 200, 40, 0.7);
}

/* IMAGE */
.hero-img {
    width: 90%;
    max-width: 420px;
    filter: drop-shadow(0px 12px 25px rgba(0,0,0,0.18));
    transition: .45s ease;
}
.hero-img:hover {
    transform: scale(1.06) rotate(-1deg);
    filter: drop-shadow(0 0 22px rgba(255, 193, 7, 0.6));
}
</style>

<div class="container hero">
    <div class="row align-items-center">
        <div class="col-md-6 mb-5">
            <h1 class="title-text">
                KREASI DARI<br>SAMPAH, CINTA<br>UNTUK BUMI
            </h1>
            <p class="subtext">
                Dari barang tak terpakai menjadi produk berguna.<br>
                Karena bumi butuh aksi, bukan sekadar janji.
            </p>

            <!-- BUTTON + SOSMED ROW -->
            <div class="d-flex align-items-center mt-4">
                <a href="{{ route('plasticwear.contact.create') }}" 
                   class="order-btn me-4">
                    Kirim Pesan / Order
                </a>

                <!-- SOSMED -->
                <div class="hero-social d-flex">
                    <i class="bi bi-instagram"></i>
                    <i class="bi bi-facebook"></i>
                    <i class="bi bi-google"></i>
                </div>

            </div>

        </div>

        <div class="col-md-6 text-center">
            <img src="{{ asset('images/tas.png') }}" 
                 class="hero-img" 
                 alt="Tas Daur Ulang">
        </div>

    </div>
</div>

@endsection