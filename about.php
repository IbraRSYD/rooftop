<?php
if (!defined('ROOFTOP_RENDER')) {
    header('Location: ./about');
    exit;
}
?>
<main class="inner-page about-page">
  <div class="container">
    <header class="page-heading"><div><div class="eyebrow">CERITA ROOFTOP</div><h1>About <em>us.</em></h1></div><p>Ruang nyaman di Kalinyamatan untuk menikmati kopi, makanan, dan percakapan yang baik.</p></header>
    <section class="story-grid">
      <div class="story-photo" role="img" aria-label="Suasana cafe Rooftop"></div>
      <div class="story-copy"><div class="eyebrow">OUR STORY</div><h2>Sebuah perjalanan rasa.</h2><p>Rooftop Cafe lahir dari kecintaan pada kopi dan keinginan menghadirkan tempat singgah yang hangat. Kami meracik setiap minuman dengan biji pilihan dan menyajikan makanan yang dibuat segar setiap hari.</p><p>Datang untuk bekerja, bertemu teman, atau sekadar menikmati jeda. Selalu ada tempat untukmu di Rooftop.</p><a class="text-link" href="menu">LIHAT MENU <span>&rarr;</span></a></div>
    </section>
  </div>
  <section class="contact-section" id="contact">
    <div class="contact-inner">
      <div class="contact-title"><div class="eyebrow">GET IN TOUCH</div><h2>Kami senang<br><em>mendengar darimu.</em></h2></div>
      <div class="contact-grid">
        <div class="contact-information">
          <h3>Lokasi &amp; dukungan</h3>
          <a class="contact-item" href="https://maps.app.goo.gl/91UhzMn9bvM8oL3S9" target="_blank" rel="noopener noreferrer"><span class="contact-icon" aria-hidden="true">⌖</span><span><strong>OUTLET KALINYAMATAN</strong><span>Jl. Gotri - Welahan No. 142, Bakalan,<br>Kec. Kalinyamatan, Kabupaten Jepara</span><small>Buka Google Maps &rarr;</small></span></a>
          <div class="contact-item"><span class="contact-icon" aria-hidden="true">✉</span><span><strong>JAM OPERASIONAL</strong><span>Setiap hari &middot; 17.00&ndash;23.00 WIB</span></span></div><div><span><strong>HARI KAMIS LIBUR</strong></span></div>
          <div class="contact-social"><strong>IKUTI PERJALANAN KAMI</strong><div><a href="https://www.instagram.com/angkringanrooftop_bakalan/" target="_blank" rel="noopener noreferrer">INSTAGRAM &rarr;</a><a href="https://www.tiktok.com/@rooftopangkringan" target="_blank" rel="noopener noreferrer">TIKTOK &rarr;</a></div></div>
        </div>
        <div class="contact-form-wrap"><h3>Kritik &amp; saran</h3><form class="feedback contact-form" onsubmit="event.preventDefault();toast('Terima kasih. Form demo ini belum mengirim pesan ke server.');this.reset()"><label>Nama<input required name="name" autocomplete="name" placeholder="Nama kamu"></label><label>Email<input name="email" type="email" autocomplete="email" placeholder="nama@email.com"></label><label>Pesan<textarea required name="message" placeholder="Tuliskan pesan, kritik, atau saran kamu..."></textarea></label><label class="attachment-label">Lampiran foto / video <span>Opsional</span><input type="file" name="attachment" accept="image/*,video/*"></label><button class="btn contact-submit" type="submit">KIRIM PESAN <span>&rarr;</span></button><p class="contact-form-note">Formulir ini masih berupa demo dan belum mengirim data.</p></form></div>
      </div>
    </div>
  </section>
</main>
