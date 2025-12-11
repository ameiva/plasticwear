@extends('plasticwear.layout')

@section('title','Kirim Pesan')

@section('content')

<style>
.contact-wrapper {
    max-width: 520px;          
    margin: 40px auto;
    padding: 28px 32px;
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 0 18px rgba(255,220,90,0.25),
                0 0 28px rgba(90,140,255,0.18);
    border: 2px solid transparent;

    /* ELECTRIC BORDER */
    position: relative;
    overflow: hidden;
}
.contact-wrapper::before {
    content: "";
    position: absolute;
    inset: 0;
    padding: 2px;
    border-radius: 18px;
    background: linear-gradient(135deg, #4d8dff, #ffe066, #4d8dff);
    background-size: 300%;
    animation: electricBorder 6s linear infinite;
    -webkit-mask:
       linear-gradient(#fff 0 0) content-box,
       linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
            mask-composite: exclude;
    pointer-events: none;
    opacity: 0.75;
}

/* ELECTRIC ANIMATION  */
@keyframes electricBorder {
    0% { background-position: 0%; }
    100% { background-position: 300%; }
}

/* TITLE */
.contact-title {
    font-weight: 800;
    text-align: center;
    color: #f5b100;
    font-size: 1.7rem;
    margin-bottom: 15px;
}

/*  FORM */
label {
    font-weight: 700;
    color: #333;
}

.form-control {
    border-radius: 12px;
    padding: 10px 14px;
    border: 1.7px solid #d9e3ff;
    transition: .25s;
}
.form-control:focus {
    border-color: #ffd84d;
    box-shadow: 0 0 12px rgba(255,220,90,0.55);
}

/* BUTTON */
.send-btn {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #ffe066, #ffb800);
    color: #111;
    font-weight: 800;
    font-size: 1rem;
    box-shadow: 0 0 18px rgba(255,200,90,0.55);
    transition: .25s;
}
.send-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 28px rgba(255,200,90,0.75);
}

</style>

<div class="contact-wrapper">

    <h3 class="contact-title">Kirim Pesan</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('plasticwear.contact.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label>Pesan</label>
            <textarea class="form-control" name="message" rows="3" required>{{ old('message') }}</textarea>
        </div>

        <button class="send-btn" type="submit">Kirim</button>

    </form>
</div>

@endsection