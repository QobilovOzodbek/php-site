<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section id="hero" class="hero">
  <div class="text-white">
    <h1>Bizning Kompaniya</h1>
    <p>Sifatli xizmatlar va ishonchli hamkorlik!</p>
  </div>
</section>

<!-- Carousel Section -->
<section class="container py-5" id="services">
  <h2 class="text-center">Xizmatlar</h2>
  <div id="serviceCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner rounded">
      <div class="carousel-item active">
        <img src="assets/img/service1.webp" class="d-block w-100" alt="Xizmat 1">
      </div>
      <div class="carousel-item">
        <img src="assets/img/service2.png" class="d-block w-100" alt="Xizmat 2">
      </div>
      <div class="carousel-item">
        <img src="assets/img/service3.webp" class="d-block w-100" alt="Xizmat 3">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>

<!-- About Section -->
<section class="container py-5" id="about">
  <h2>Biz haqimizda</h2>
  <p>Kompaniyamiz 2020 yildan buyon ... (tavsif)</p>
</section>

<!-- Contact Section -->
<section class="container py-5" id="contact">
  <h2>Aloqa</h2>
  <p>Email: info@kompaniya.uz</p>
  <p>Telefon: +998 90 123 45 67</p>
</section>

<?php include 'includes/modal.php'; ?>
<?php include 'includes/footer.php'; ?>
