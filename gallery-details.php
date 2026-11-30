<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <style>
 

.gallery-inner {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
  width: 100%;
}
.gallery-inner .gallery {
  aspect-ratio: 4 / 3;
  overflow: hidden;
}

.gallery-inner .gallery img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
/* Desktop */
@media (min-width: 768px) {
  .gallery-inner {
    grid-template-columns: repeat(3, 1fr);
  }
}

/* Image wrapper control */
.gallery-inner .gallery {
  width: 100%;
  overflow: hidden;
  border-radius: 8px;
}

/* Image styling */
.gallery-inner .gallery img {
  width: 100%;
  max-height: 250px; /* limit height */
  object-fit: cover; /* crop nicely */
  display: block;
}

/* Bigger screens can allow slightly more height */
@media (min-width: 992px) {
  .gallery-inner .gallery img {
    max-height: 320px;
  }
}

  </style>
</head>
<body>
  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/Gallery.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
          <div class="container">
            <!-- 2️⃣ Image Grid -->
            <div class="row g-3 career-images mb-5">
              <div class="text-center">
                <h2><?= $gallery_details['title'] ?></h2>
                <p class="intro">
                  <?= $gallery_details['description'] ?>
                </p>
              </div>
              <div class="gallery-inner wow fadeInUp">
                <?php foreach ($gallery_details['photo'] as $image):?>
                  <a class="gallery" data-gall="gallery" href="<?php echo $IMAGE_URL . $image; ?>"><img src="<?php echo $IMAGE_URL . $image; ?>" alt="<?= $gallery_details['title']?>"></a>
                <?php endforeach; ?>
              </div>
                <!-- <div class="gallery-inner wow fadeInUp">
                  <a class="gallery" data-gall="gallery" href="https://hamdard.aimanager24.com/images/page-content/ce85ecbd-b663-4b4d-82d6-1be0120ccd7b.jpg"><img src="https://hamdard.aimanager24.com/images/page-content/ce85ecbd-b663-4b4d-82d6-1be0120ccd7b.jpg" alt="history"></a>
                  <a class="gallery" data-gall="gallery" href="./assets/images/career/hp01.png"><img src="./assets/images/career/hp01.png" alt="history"></a>
                  <a class="gallery" data-gall="gallery" href="./assets/images/career/hp01.png"><img src="./assets/images/career/hp01.png" alt="history"></a>
                  <a class="gallery" data-gall="gallery" href="./assets/images/career/hp02.png"><img src="./assets/images/career/hp02.png" alt="history"></a>
                  <a class="gallery" data-gall="gallery" href="./assets/images/career/hp03.png"><img src="./assets/images/career/hp03.png" alt="history"></a>
                  <a class="gallery" data-gall="gallery" href="./assets/images/career/hp04.png"><img src="./assets/images/career/hp04.png" alt="history"></a>
                </div> -->
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
        <?php include("layouts/footer-top-banner.php"); ?>
      </main>
      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->
    </div>
  </div>

  <?php include("layouts/script.php"); ?>
</body>
</html>
