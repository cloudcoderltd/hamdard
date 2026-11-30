
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/Factory.php"); ?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

		    <!-- start: Team Details Section -->
        <section class="team-details slidebar-stickiy-container">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-12 col-md-8 col-lg-5">
                <div class="team-details__img slidebar-stickiy wow fadeInUp" data-wow-delay=".1s">
                  <img id="mainImage" src="<?php echo $IMAGE_URL . $factory_gallery[0]['values']['mainPhoto']; ?>" alt="Main Image" class="img-fluid">

                  <!-- Thumbnails -->
                  <div class="team-thumbnails d-flex justify-content-between gap-2 mt-4">
                    <?php if (!empty($factory_gallery[0]['values']['thumbnail'])): 
                        foreach ($factory_gallery[0]['values']['thumbnail'] as $image) { ?>
                          <div class="thumb-item">
                            <img src="<?php echo $IMAGE_URL . $image['image']; ?>" alt="Thumbnail" data-large="<?php echo $IMAGE_URL . $image['image']; ?>">
                          </div>
                    <?php  } 
                    endif;
                    ?>
                  </div>
                </div>
              </div>
              <!-- right -->
              <div class="col-12 col-lg-7 ">
                <div class="team-details__content">
                  <h2 class="team-details__name title-anim"><?php echo $factory_overview[0]['values']['mainTitle']; ?></h2>
                  <span class="team-details__desig wow fadeInUp" data-wow-delay=".1s"></span>
                  <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $factory_overview[0]['values']['mainDescription']; ?></p>
                  <?php foreach ($factory_overview[0]['values']['items'] as $item) { ?>
                    <div class="team-details__experience">
                      <h4 class="team-details__subtitle wow fadeInUp" data-wow-delay=".3s"><?php echo $item['subHeader']; ?></h4>
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $item['subDescription']; ?></p>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Team Details Section -->

		<!-- start: Faq Section -->
        <section class="tj-faq-section section-gap" style="padding-top: 0;">
          <div class="container">
            <div class="row">
              <div class="row justify-content-center">
                <div class="col-lg-12">
                  <div class="accordion tj-faq style-2 mt-4" id="faqTwo">
                    <?php foreach ($factory_questionAnswer[0]['values']['items'] as $item) { ?> 
                      <div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
                        <button class="faq-title collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqTwo-<?php echo $item['order']; ?>" aria-expanded="false"><?php echo $item['question']; ?></button>
                        <div id="faqTwo-<?php echo $item['order']; ?>" class="collapse" data-bs-parent="#faqTwo">
                          <div class="accordion-body faq-text">
                            <p><?php echo $item['answer']; ?></p>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Faq Section -->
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
