<?php
if (!defined('ROOFTOP_RENDER')) {
    header('Location: ./home');
    exit;
}
?>
<main>
  <section class="hero" id="home">
    <div class="hero-video-layer" aria-hidden="true"><video autoplay muted loop playsinline preload="metadata"><source src="assets/rooftop-hero.mp4" type="video/mp4"></video></div>
    <div class="container hero-copy">
      <div class="eyebrow hero-eyebrow">Coffee &amp; Angkringan &middot; Bakalan</div>
      <h1 class="hero-title">ROOFTOP<br>CAFE</h1>
      <p>Nikmati kopi pilihan, makanan yang dibuat dengan hati, dan suasana yang selalu membuatmu ingin kembali.</p>
      <div class="hero-actions"><a class="btn" href="menu">JELAJAHI MENU <span>&rarr;</span></a><a class="hero-link" href="about">CERITA KAMI <span>&rarr;</span></a></div>
    </div>
    <a class="scroll-cue" href="#welcome"><span></span> SCROLL TO EXPLORE</a>
    <div class="hero-index">01 / 03&nbsp;&nbsp; &middot; &nbsp;&nbsp;GOOD COFFEE &middot; GOOD COMPANY</div>
  </section>
  <section id="welcome" class="home-welcome">
    <div class="container home-story-grid">
      <div class="home-story-title"><div class="eyebrow">OUR STORY</div><h2>SEBUAH<br>PERJALANAN<br>RASA.</h2></div>
      <div class="home-story-copy">
        <p><strong>Rooftop Cafe</strong> berawal dari keinginan sederhana: menghadirkan tempat yang nyaman untuk menikmati kopi, berkumpul, dan meluangkan waktu bersama.</p>
        <p>Di Bakalan, kami menyajikan kopi dan hidangan dengan bahan pilihan serta perhatian pada setiap detail. Kami ingin setiap kunjungan terasa akrab—baik saat singgah sebentar maupun menghabiskan waktu lebih lama.</p>
        <div id="storyExtra" class="story-extra" hidden>
          <p>Nama Rooftop mengingatkan kami pada suasana terbuka, obrolan santai, dan momen yang terasa lebih dekat. Karena itu, setiap sudut kami siapkan agar nyaman untuk bertemu teman, bekerja, atau menikmati waktu sendiri.</p>
          <p>Kami terus bertumbuh bersama pelanggan dan lingkungan sekitar. Terima kasih sudah menjadi bagian dari perjalanan rasa Rooftop.</p>
        </div>
        <button id="storyToggle" class="story-toggle" type="button" aria-expanded="false" onclick="toggleStory()">TAMPILKAN LEBIH BANYAK <span>&darr;</span></button>
      </div>
    </div>
    <div class="home-social">
      <a class="follow-button" href="https://www.instagram.com/angkringanrooftop_bakalan/" target="_blank" rel="noopener noreferrer">FOLLOW @ANGKRINGANROOFTOPBAKALAN</a>
      <div class="container instagram-grid">
        <a class="instagram-card" href="https://www.instagram.com/angkringanrooftop_bakalan/" target="_blank" rel="noopener noreferrer" style="--post-image:url('assets/rooftop-moments.jpeg')" aria-label="Lihat suasana kopi Rooftop di Instagram"></a>
        <a class="instagram-card" href="https://www.instagram.com/angkringanrooftop_bakalan/" target="_blank" rel="noopener noreferrer" style="--post-image:url('assets/rooftop-meet-unwind.jpeg')" aria-label="Lihat suasana cafe Rooftop di Instagram"></a>
        <a class="instagram-card" href="https://www.instagram.com/angkringanrooftop_bakalan/" target="_blank" rel="noopener noreferrer" style="--post-image:url('assets/rooftop-good-company.jpeg')" aria-label="Lihat suasana Rooftop di Instagram"></a>
        <a class="instagram-card" href="https://www.instagram.com/angkringanrooftop_bakalan/" target="_blank" rel="noopener noreferrer" style="--post-image:url('assets/rooftop-see-you.jpeg')" aria-label="Lihat kabar Rooftop di Instagram"></a>
      </div>
    </div>
  </section>
</main>
