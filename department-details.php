<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/DepartmentDetails.php"); ?>
  <!-- end: Header Area -->
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container" style="padding-bottom: 0 !important">
          <div class="container">
            <div class="row row-gap-5">
              <div class="col-lg-8">
                <div class="post-details-wrapper">
                  <div class="blog-images wow fadeInUp" data-wow-delay=".1s">
                    <img src="<?php echo $IMAGE_URL . $department_details['coverImage']; ?>" alt="Images">
                  </div>
                  <h2 class=""><?php echo $department_details['introHeader']; ?></h2>
                  <div class="blog-text">
                    <!-- <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['introParagraph1']; ?></p>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['introParagraph2']; ?></p> -->
                    <?php for ($i=0; $i < count($department_details['introParagraph']); $i++) { ?>
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['introParagraph'][$i]; ?></p>
                    <?php } ?>
                    <h4  class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['overviewHeader']; ?></h4>
                    <!-- <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['overviewParagraph']; ?></p> -->
                    <?php for ($i=0; $i < count($department_details['overviewParagraph']); $i++) { ?>
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['overviewParagraph'][$i]; ?></p>
                    <?php } ?>
                    <ul class="wow fadeInUp" data-wow-delay=".3s">
                      <?php for ($i=0; $i < count($department_details['overviewBullets']); $i++) { ?>
                        <li><span><i class="tji-check"></i></span><?php echo $department_details['overviewBullets'][$i]; ?></li>
                      <?php } ?>
                    </ul>
                    <h4 class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['galleryHeader']; ?></h4>
                    <!-- <P class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['galleryParagraph']; ?></P> -->
                    <?php for ($i=0; $i < count($department_details['galleryParagraph']); $i++) { ?>
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $department_details['galleryParagraph'][$i]; ?></p>
                    <?php } ?>
                    <div class="images-wrap">
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                            <a class="gallery" data-gall="gallery"
                              href="<?php echo $IMAGE_URL . $department_details['coverImage']; ?>"><img
                                src="<?php echo $IMAGE_URL . $department_details['coverImage']; ?>" alt="Image"></a>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                            <a class="gallery" data-gall="gallery"
                              href="<?php echo $IMAGE_URL . $department_details['galleryImage1']; ?>"><img
                                src="<?php echo $IMAGE_URL . $department_details['galleryImage1']; ?>" alt="Image"></a>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".5s">
                            <a class="gallery" data-gall="gallery"
                              href="<?php echo $IMAGE_URL.$department_details['galleryImage2']; ?>"><img
                                src="<?php echo $IMAGE_URL.$department_details['galleryImage2']; ?>" alt="Image"></a>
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
                          <a href="./department-details?id=<?php echo $data["data"]['prevId']; ?>"><span><i class="tji-arrow-left"></i></span>Previous</a>
                        <?php } ?>
                      </div>
                    </div>
                    <div class="tj-nav-post__grid">
                      <a href="./department"><i class="tji-window"></i></a>
                    </div>
                    <!-- next post -->
                    <div class="tj-nav__post next">
                      <div class="tj-nav-post__nav next_post">
                        <?php if ($data["data"]['nextId']) { ?>
                          <a href="./department-details?id=<?php echo $data["data"]['nextId']; ?>">Next<span><i class="tji-arrow-right"></i></span></a>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="tj-main-sidebar slidebar-stickiy">
                  <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="widget-title">Others Department</h4>
                    <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                      <?php foreach ($department_summaries as $dept) { ?>
                        <li><a href="./department?id=<?php echo $dept['_id']; ?>"><?php echo $dept['name']; ?><span class="number">(<?php echo $dept['count']; ?>)</span></a></li> 
                      <?php } ?>
                      <!-- <li><a href="blog-details.html">Disaster relief 101<span class="number">(03)</span></a></li>
                      <li><a href="blog-details.html">Free Medical Camp 98<span class="number">(02)</span></a></li>
                      <li><a href="blog-details.html">Education 03<span class="number">(03)</span></a></li>
                      <li><a href="blog-details.html">Blood donation 04<span class="number">(06)</span></a></li>
                      <li><a href="blog-details.html">Awareness campaigns 05<span class="number">(04)</span></a></li> -->
                    </ul>
                  </div>
                  <div class="tj-sidebar-widget widget-feature-item wow fadeInUp" data-wow-delay=".3s" style="padding: 0px !important;">
                    <!-- <div class="feature-box">
                      <div class="feature-content">
                        <h2 class="title">Hamdard</h2>
                        <span>Social Activities</span>
                        <a class="read-more feature-contact" href="tel:+8801700000000">
                          <i class="tji-phone-3"></i>
                          <span>+8801700000000</span>
                        </a>
                      </div> -->
                      <!-- <div class="feature-images"> -->
                        <!-- <img src="assets/images/haphoto/ha04.png" alt=""> -->
                      <!-- </div> -->
                    <!-- </div> -->
                    	<div class="cv-box shadow-sm">
                        <img src="<?php echo $rightBanner[0]['values']["banner"] !== ""  ? $IMAGE_URL. $rightBanner[0]['values']["banner"] : 'assets/images/haphoto/ha04.png'; ?>" alt="">
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
        <?php  if(count($similarDepartments) > 0) { ?>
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
                <?php foreach ($similarDepartments as $dept) { ?>
                  <div class="col-lg-4 col-md-6">
                    <div class="blog-card">
                      <div class="blog-thumb">
                        <a href="./department-details?id=<?php echo $dept['_id']; ?>">
                          <img src="<?php echo $IMAGE_URL . $dept['thumbnail']; ?>" alt="Image">
                        </a>
                        <!-- <div class="blog-date">
                          <span class="date">28</span>
                          <span class="month">FEB</span>
                        </div> -->
                      </div>
                      <div class="blog-content">
                        <!-- <div class="blog-meta">
                          <span class="badge">Gaza</span>
                          <span class="author">by Admin • Hamdard</span>
                        </div> -->
                        <h4 class="blog-title">
                          <a href="./department-details?id=<?php echo $dept['_id']; ?>"><?php echo $dept['title']; ?></a>
                        </h4>
                        <!-- <p class="blog-desc"></p> -->
                        <a href="./department-details?id=<?php echo $dept['_id']; ?>" class="read-more">Read More</a>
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