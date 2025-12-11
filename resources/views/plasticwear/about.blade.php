@extends('plasticwear.layout')

@section('title','About')

@section('content')

<style>
<style>
body .container.mt-4 {
    margin-top: 0 !important;
}

/* ABOUT SECTION */
.about {
  width: 100%;
  padding: 2.5rem 8% 6rem;
  position: relative;
  overflow: hidden;
  background: #ffffff;
}

/* Glow background */
.about::before,
.about::after {
  content: "";
  position: absolute;
  width: 330px;
  height: 330px;
  border-radius: 50%;
  filter: blur(110px);
  opacity: 0.33;
}

.about::before {
  background: #89c4ff;
  top: -60px;
  left: -40px;
}

.about::after {
  background: #ffe27b;
  bottom: -70px;
  right: -40px;
}

.about-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 4rem;
  flex-wrap: wrap;
  z-index: 2;
}

.about-img img {
  width: 350px;
  border-radius: 16px;
  filter: drop-shadow(0 0 28px rgba(90,150,255,0.32));
  transition: 0.3s ease;
}

.about-img img:hover {
  transform: scale(1.03);
  filter: drop-shadow(0 0 40px rgba(90,150,255,0.55));
}

.about-info {
  max-width: 450px;
}

.about-title {
  font-size: 2.65rem;
  font-weight: 800;
  color: #373737;
  line-height: 1.2;
}

.about-title span {
  color: #373737;
  text-shadow: 0 0 10px rgba(100,160,255,0.4);
}

.about-desc {
  font-size: 1.15rem;
  color: #373737;
  margin: 1.3rem 0 1.8rem;
  line-height: 1.65;
  text-align: justify;
}

.resume-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 0.85rem 2.2rem;
  background: #ffd84d;
  color: #111;
  border-radius: 40px;
  font-size: 1.1rem;
  font-weight: 600;
  box-shadow: 0 0 18px rgba(255,216,77,0.45);
  transition: 0.3s ease;
}

.resume-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 0 28px rgba(255,216,77,0.65);
}

@media (max-width: 1000px) {
  .about-container {
    flex-direction: column;
    text-align: center;
  }

  .about-img img {
    width: 70%;
    max-width: 300px;
    margin: 0 auto 1.3rem;
  }

  .about-title {
    font-size: 2.4rem;
  }

  .about-desc {
    text-align: center;
  }
}
</style>

<section id="about" class="about">
    <div class="about-container">

        <div class="about-img">
            <img src="{{ asset('images/about2.jpg') }}">
        </div>

        <div class="about-info">
            <h1 class="about-title"><span>About</span><br>Plasticwear</h1>

            <p class="about-desc">
                <strong>Plastic Wear</strong> memproduksi tas ramah lingkungan dari 
                <strong>plastik bekas seperti sachet, kresek, dan botol plastik.</strong>
                Limbah dipress menjadi lembaran kuat yang unik, kemudian dijahit menjadi
                tas modern yang fungsional dan estetik.
            </p>

            <a href="mailto:rvniameia@gmail.com" class="resume-btn">
                Contact me <i class="bi bi-envelope-fill"></i>
            </a>
        </div>

    </div>
</section>

@endsection