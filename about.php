
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/About_Us.php"); ?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

		<section class="team-details">
			<div class="container">
				<div class="row justify-content-center">
				<div class="col-12 col-lg-12">
					<div class="team-details__content">
						<h3 class=" text-center mb-4 wow fadeInUp" data-wow-delay=".2s"><?= $about_us_intro['title'] ?? 'History Of Hamdard Laboratories (WAQF) Bangladesh' ?></h3>
            <?php
              if (!empty($about_us_intro['items']) && is_array($about_us_intro['items'])) {
                usort($about_us_intro['items'], function($a, $b) {
                  return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                });
              }
              foreach ($about_us_intro['items'] as $intro) { ?>  
                <div class="mb-4 pt-4 wow fadeInUp" data-wow-delay=".3s">
                  <h5 class="fw-semibold"><?= $intro['title'] ?? '' ?></h5>
                  <p>
                    <?= $intro['shortDetails'] ?? '' ?>
                  </p>
                </div>
            <?php } ?>


						<!-- <div class="mb-4 wow fadeInUp" data-wow-delay=".4s">
							<h5 class="fw-semibold">Factories, research & growth</h5>
							<p>
							The company has its head office in Rupayan Trade Center, Dhaka, farms for medicinal plants (hundreds of acres in Chittagong area)
							and runs research labs. A major new factory in Meghna Ghat (Sonargaon Upazila, Narayanganj) was constructed in the 2000s
							and inaugurated in June 2005. Hamdard produces hundreds of herbal formulations (Unani, Ayurvedic & Herbal products)
							and consumer items like Rooh Afza syrup, soaps, and honey.
							</p>
						</div>

						<div class="mb-4 wow fadeInUp" data-wow-delay=".5s">
							<h5 class="fw-semibold">Education & healthcare institutions (foundation’s work)</h5>
							<p>
							Using waqf earnings the foundation established medical colleges and hospitals (Hamdard Unani Medical College & Hospital — 1990;
							Hakim Said Eastern Medical College & Hospital — 2006; others), Hamdard Public College (2010) and Hamdard University Bangladesh
							(formally set up 29 November 2012). A Hamdard Museum opened in January 2022.
							</p>
						</div> -->

					</div>
				</div>
				</div>
			</div>
		</section>
        <!-- end: Team Details Section -->

		<!-- start: Choose Section -->
		<section id="choose" class="tj-choose-section section-gap" style="padding-top: 0px !important">
			<div class="container">
				<div class="row">
				<div class="col-12 mb-4">
					<div class="sec-heading-wrap">
						<span class="sub-title">Choose the Best</span>
						<h2 class="sec-title">Empowering the Medical Industry <br>with <span>Expertise.</span></h2>
					</div>
				</div>
				</div>

				<div class="row g-4">
          <?php foreach ($about_us_services['items'] as $item) { ?>
            <!-- Box 1 -->
            <div class="col-lg-3 col-md-6">
              <div class="choose-box">
                <div class="icon-wrap">
                  <img src="<?php echo $IMAGE_URL . $item['logo']; ?>" alt="<?php echo $item['title']; ?>" />
                </div>
                <h4 class="title"><?php echo $item['title']; ?></h4>
                <p class="desc"><?php echo $item['shortDetails']; ?></p>
                <a href="./<?php echo $item['url']; ?>" class="explore-btn mt-3">Explore</a>
              </div>
            </div>
          <?php } ?>
				</div>
			</div>
		</section>
		<!-- end: Choose Section -->

        <!-- start: About Section -->
        <section class="tj-about-section-2 section-gap section-gap-x" >
          <div class="container">
            <div class="row">
              <div class="col-xl-6 col-lg-6 order-lg-1 order-2">
                <div class="about-img-area style-2 wow fadeInLeft" data-wow-delay=".3s">
                  <div class="about-img overflow-hidden">
                    <img data-speed=".8" src="<?php echo $IMAGE_URL . $about_us_knowus['photo']; ?>" alt="">
                  </div>
                  <div class="box-area style-2">

                  </div>
                </div>
              </div>
              <div class="col-xl-6 col-lg-6 order-lg-2 order-1">
                <div class="about-content-area">
                  <div class="sec-heading">
                    <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>Get to Know Us</span>
                    <h6 class="sec-title title-anim"><?php echo $about_us_knowus['title']; ?></h6>
                  </div>
                </div>
                <div class="about-bottom-area">
                  <div class="mission-vision-box wow fadeInLeft" data-wow-delay=".5s">
                    <h4 class="title"><?php echo $about_us_knowus['missionTitle']; ?></h4>
                    <p class="desc"><?php echo $about_us_knowus['missionDetails']; ?></p>
                    <ul class="list-items">
                      <?php foreach ($about_us_knowus['missionBullets'] as $item) { ?>
                        <li><i class="tji-list"></i><?php echo $item['text']; ?></li>
                      <?php } ?>
                    </ul>
                  </div>
                  <div class="mission-vision-box wow fadeInRight" data-wow-delay=".5s">
                    <h4 class="title"><?php echo $about_us_knowus['visionTitle']; ?></h4>
                    <p class="desc"><?php echo $about_us_knowus['visionDetails']; ?></p>
                    <ul class="list-items">
                      <?php foreach ($about_us_knowus['visionBullets'] as $item) { ?>
                        <li><i class="tji-list"></i><?php echo $item['text']; ?></li>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-shape-1">
            <img src="assets/images/shape/pattern-2.svg" alt="">
          </div>
          <div class="bg-shape-2">
            <img src="assets/images/shape/pattern-3.svg" alt="">
          </div>
        </section>
        <!-- end: About Section -->

        <!-- start: Testimonial Section -->
        <section class="tj-testimonial-section-2 section-gap section-bottom-gap">
          <div class="container">
            <div class="row row-gap-3">
              <div class="col-lg-6 order-lg-2">
                <div class="testimonial-img-area wow fadeInUp" data-wow-delay=".3s">
                  <div class="testimonial-img">
                    <img src="<?php echo $IMAGE_URL . $g_testimonial[0]['values']['photo']; ?>" alt="">
                    <div class="sec-heading style-2">
                      <h2 class="sec-title title-anim"><?php echo $g_testimonial[0]['values']['title']; ?></h2>
                    </div>
                  </div>
                  <div class="box-area">
                    <div class="rating-box wow fadeInUp" data-wow-delay=".5s">
                      <h2 class="title">5.0</h2>
                      <div class="rating-area">
                        <div class="star-ratings">
                          <div class="fill-ratings" style="width: 100%">
                            <span>★★★★★</span>
                          </div>
                          <div class="empty-ratings">
                            <span>★★★★★</span>
                          </div>
                        </div>
                      </div>
                      <span class="rating-text">(1000+ Clients Reviews)</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 order-lg-1">
                <div class="testimonial-wrapper wow fadeInUp" data-wow-delay=".5s">
                  <div class="swiper testimonial-slider-2">
                    <div class="swiper-wrapper">
                      <?php foreach ($g_testimonial[0]['values']['comments'] as $item) { ?>
                        <div class="swiper-slide">
                          <div class="testimonial-item">
                            <span class="quote-icon"><i class="tji-quote"></i></span>
                            <div class="desc">
                              <p><?= $item['comment'] ?></p>
                            </div>
                            <div class="testimonial-author">
                              <div class="author-inner">
                                <div class="author-img">
                                  <img src="<?= $IMAGE_URL . $item['photo'] ?>" alt="">
                                </div>
                                <div class="author-header">
                                  <h4 class="title"><?= $item['name'] ?></h4>
                                  <span class="designation"><?= $item['designation'] ?></span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      <?php } ?>
                    </div>
                    <div class="swiper-pagination-area"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Testimonial Section -->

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
