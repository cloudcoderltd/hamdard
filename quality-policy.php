
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/QualityPolicy.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">

      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
        <!-- start: History Section -->
        <section class="terms-and-conditions section-gap" style="padding-top: 60px;">
          <div class="container">
			<div class="row justify-content-center">
			  <h2 class="title title-anim mb-4 wow fadeInUp text-center" data-wow-delay=".2s">Quality Policy</h2>
              <!--  left -->
              <div class="col-12 col-md-8 col-lg-3 mt-4">
                <div class="team-details__img slidebar-stickiy wow fadeInUp" data-wow-delay=".1s">
                  <img src="<?php echo isset($policy_data['photo']) ? $IMAGE_URL .$policy_data['photo'] : './assets/images/team/team-1-big.webp'; ?>" alt="">
                </div>
              </div>
              <!-- right -->
              <div class="col-12 col-lg-9 mt-4">
                <div class="team-details__content">
                  <h4 style="color: #00984A"><?php echo $policy_data['title']; ?></h4>
                  <p class="wow fadeInUp" data-wow-delay=".3s">
                    <?php echo $policy_data['description']; ?>
				          </p>
                </div>
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-12">
                <div class="terms-and-conditions-wrapper">
                  <div class="team-details__content">
                    <?php
                      if (!empty($policy_data['items']) && is_array($policy_data['items'])) {
                        usort($policy_data['items'], function($a, $b) {
                          return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                        });
                      }
                      foreach ($policy_data['items'] as $intro) { ?>  
                        <div class="mb-4 pt-4 wow fadeInUp" data-wow-delay=".3s">
                          <h5  style="color: #00984A"><?php echo $intro['title']; ?></h5>
                          <p>
                            <?php echo $intro['shortDetails']; ?>
                          </p>
                        </div>
                    <?php } ?>
                  </div>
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
