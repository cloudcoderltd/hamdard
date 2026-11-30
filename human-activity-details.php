<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/HumanitarianDetails.php"); ?>
  <!-- end: Header Area -->
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container" style="padding-bottom: 10px; !important">
          <div class="container">
            <div class="row row-gap-5">
              <div class="col-lg-8">
                <div class="post-details-wrapper">
                  <div class="blog-images wow fadeInUp" data-wow-delay=".1s">
                    <img src="<?= $IMAGE_URL.$humanitarian_details['coverPhoto']; ?>" alt="Images">
                  </div>
                  <h2 class="title title-anim"><?= $humanitarian_details['heading1']; ?></h2>
                  <div class="blog-text">
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $humanitarian_details['heading1Description1']; ?></p>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $humanitarian_details['heading1Description2']; ?></p>
                    <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $humanitarian_details['heading2']; ?></h3>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $humanitarian_details['heading2Description']; ?></p>
                    <ul class="wow fadeInUp" data-wow-delay=".3s">
                      <?php for ($i=0; $i < count($humanitarian_details['heading2Bullets']); $i++) { 
                        echo '<li><span><i class="tji-check"></i></span>'.$humanitarian_details['heading2Bullets'][$i].'</li>';
                      } ?>
                    </ul>
                    <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $humanitarian_details['heading3']; ?></h3>
                    <P class="wow fadeInUp" data-wow-delay=".3s"><?= $humanitarian_details['heading3Description']; ?></P>
                    <div class="images-wrap">
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                            <a class="gallery" data-gall="gallery"
                              href="<?= $IMAGE_URL.$humanitarian_details['galleryPhoto1']; ?>"><img
                                src="<?= $IMAGE_URL.$humanitarian_details['galleryPhoto1']; ?>" alt="Image"></a>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                            <a class="gallery" data-gall="gallery"
                              href="<?= $IMAGE_URL.$humanitarian_details['galleryPhoto2']; ?>"><img
                                src="<?= $IMAGE_URL.$humanitarian_details['galleryPhoto2']; ?>" alt="Image"></a>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".5s">
                            <a class="gallery" data-gall="gallery"
                              href="<?= $IMAGE_URL.$humanitarian_details['galleryPhoto3']; ?>"><img
                                src="<?= $IMAGE_URL.$humanitarian_details['galleryPhoto3']; ?>" alt="Image"></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tj-post__navigation mb-0 wow fadeInUp" data-wow-delay=".3s">
                    <!-- previous post -->
                    <div class="tj-nav__post previous">
                      <div class="tj-nav-post__nav prev_post">
                        <?php if ($data["data"]['prevId']) { ?>
                          <a href="./human-activity-details?id=<?= $data["data"]['prevId'] ?>"><span><i class="tji-arrow-left"></i></span>Previous</a>
                        <?php } ?>
                      </div>
                    </div>
                    <div class="tj-nav-post__grid">
                      <a href="./humanitarian"><i class="tji-window"></i></a>
                    </div>
                    <!-- next post -->
                    <div class="tj-nav__post next">
                      <div class="tj-nav-post__nav next_post">
                        <?php if ($data["data"]['nextId']) { ?>
                          <a href="./human-activity-details?id=<?= $data["data"]['nextId'] ?>">Next <span><i class="tji-arrow-right"></i></span></a>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="tj-main-sidebar slidebar-stickiy">
                  <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="widget-title">Human Activities</h4>
                    <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                      <?php foreach ($hum_categoryCounts as $hum_category) { ?>
                        <li><a href="./human%20activity?id=<?php echo $hum_category['categoryId']; ?>"><?php echo $hum_category['name'] ?><span class="number">(<?php echo $hum_category['count'] ?>)</span></a></li>
                      <?php } ?>
                    </ul>
                  </div>
                  <div class="tj-sidebar-widget widget-feature-item wow fadeInUp" data-wow-delay=".3s">
                    <div class="feature-box">
                      <!-- <div class="feature-content">
                        <h2 class="title">Hamdard</h2>
                        <span>Social Activities</span>
                        <a class="read-more feature-contact" href="tel:+8801700000000">
                          <i class="tji-phone-3"></i>
                          <span>+8801700000000</span>
                        </a>
                      </div>
                      <div class="feature-images"> -->
                        <img src="<?= $IMAGE_URL . ($banner_data[0]['values']["banner"] ?? 'assets/images/haphoto/ha04.png') ?>" alt="">
                      <!-- </div> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
        
        <?php if (count($similarHumanitarians)>0) {?>
          <!-- start: Blog Section -->
          <section class="tj-blog-section section-gap" style="padding-top: 15px !important;">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <div class="sec-heading text-start mb-4">
                    <h2 class="sec-title title-anim">Read Similar&nbsp;&nbsp;Activities</h2>
                  </div>
                </div>
              </div>
              <div class="row g-4">
                <?php foreach ($similarHumanitarians as $similarHumanitarian) { ?>
                  <div class="col-lg-4 col-md-6">
                    <div class="blog-card">
                      <div class="blog-thumb">
                        <a href="./human-activity-details?id=<?= $similarHumanitarian['_id'] ?>">
                          <img src="<?= $IMAGE_URL . $similarHumanitarian['thumbnail'] ?>" alt="Image">
                        </a>
                        <div class="blog-date">
                          <span class="date"><?php echo date('d', strtotime($similarHumanitarian['createdAt'])); ?></span>
                          <span class="month"><?php echo date('M', strtotime($similarHumanitarian['createdAt'])); ?></span>
                        </div>
                      </div>
                      <div class="blog-content">
                        <div class="blog-meta">
                          <a  class="read-more" href="./human%20activity?id=<?= $similarHumanitarian['categoryId']['_id']; ?>"><?= $similarHumanitarian['categoryId']['name']; ?></a>
                        </div>
                        <h4 class="blog-title">
                        <a href="./human-activity-details?id=<?= $similarHumanitarian['_id'] ?>"><?= $similarHumanitarian['title'] ?></a>
                        </h4>
                        <p class="blog-desc">
                          <?= $similarHumanitarian['description'] ?>
                        </p>
                        <a href="./human-activity-details?id=<?= $similarHumanitarian['_id'] ?>" class="read-more">Read More</a>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              </div>
            </div>
          </section>
          <!-- end: Blog Section -->
        <?php } ?>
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