<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/History.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


        <!-- start: History title Section -->
        <section class="tj-history section-gap">
          <div class="container">
            <div class="row rg-30 justify-content-between">
              <div class="col-xl-5">
                <div class="sec-heading mb-0">
                  <span class="sub-title wow fadeInUp" data-wow-delay="0.1s"><i class="tji-box"></i> History of Hamdard
                  </span>
                  <h2 class="sec-title text-anim">
                    Discover how we have Evolved our Company’s on <span>Legacy.</span>
                  </h2>

                </div>
              </div>
              <div class="col-xl-5">
                <div class="desc wow fadeInUp" data-wow-delay="0.3s">
                  <p>
                    At Hamdard Bangladesh, our mission is to empower people to lead healthier, more fulfilling lives. We are dedicated to delivering exceptional value through trusted herbal remedies, scientific research, and innovative healthcare solutions.
                  </p>
                  <p>
                    Guided by tradition and strengthened by modern insights, we remain committed to improving well-being and contributing to the nation’s health.
                  </p>
                </div>
                <div class="history-btn mt-30 wow fadeInUp" data-wow-delay="0.5s">
                  <a class="tj-primary-btn" href="./about">
                    <span class="btn-text"><span>Know more about Hamdard</span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: History tile Section -->

        <!-- start: History Section -->
        <section class="tj-history-area section-bottom-gap">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="timeline">
                  <?php
                    $i = 0.1;
                    if (isset($timelines["items"]) && is_array($timelines["items"])) {
                      usort($timelines["items"], function($a, $b) {
                        return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                      });
                    }
                    foreach ($timelines["items"] as $history) { $i+=0.2; ?>
                      <div class="timeline-inner wow fadeInUp" data-wow-delay="<?php echo $i; ?>s">
                        <div class="date"><?php echo $history['year']; ?></div>
                        <div class="content">
                          <div class="top">
                            <span><?php echo $history['order'] > 9 ? $history['order'] : '0' . $history['order']; ?>.</span>
                            <a href="#"><h4 class="title"><?php echo $history['title']; ?></h4> </a>
                            <p><?php echo $history['shortDetails']; ?></p>
                          </div>
                          <div class="bottom">
                            <a class="gallery" data-gall="gallery" href="<?php echo $IMAGE_URL . $history['photo1']; ?>"><img src="<?php echo $IMAGE_URL . $history['photo1']; ?>" alt="history"></a>
                            <a class="gallery" data-gall="gallery" href="<?php echo $IMAGE_URL . $history['photo2']; ?>"><img src="<?php echo $IMAGE_URL . $history['photo2']; ?>" alt="history"></a>
                          </div>
                        </div>
                      </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: History Section -->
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
