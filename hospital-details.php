<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

    <?php include("layouts/header.php"); ?>
    <?php include("Controllers/HospitalDetails.php"); ?>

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
                      <img src="<?= $IMAGE_URL.$hospital_details['mainPhoto'] ?>" alt="Images">
                    </div>

                    <!-- <div class="blog-category-two wow fadeInUp" data-wow-delay=".3s">
                      <div class="category-item">
                        <div class="cate-images">
                          <img src="<?= $IMAGE_URL.$hospital_details['authoredByImage'] ?>" alt="Images">
                        </div>
                        <div class="cate-text">
                          <span class="degination">Authored by</span>
                          <h6 class="title"><a href="#"><?= $hospital_details['authoredBy'] ?></a></h6>
                        </div>
                      </div>
                      <div class="category-item">
                        <div class="cate-icons">
                          <i class="tji-calendar"></i>
                        </div>
                        <div class="cate-text">
                          <span class="degination">Date Released</span>
                          <h6 class="text"><?php echo $hospital_details['dateOfRelease'] ? date('j F, Y', strtotime($hospital_details['dateOfRelease'])) : "";?></h6>
                        </div>
                      </div>
                      <div class="category-item">
                        <div class="cate-icons">
                          <i class="tji-comment"></i>
                        </div>
                        <div class="cate-text">
                          <span class="degination">Comments</span>
                          <h6 class="text"><?= $hospital_details['comments'];?> Comments</h6>
                        </div>
                      </div>
                    </div> -->

                    <h2 class="title title-anim"><?= $hospital_details['heading1'] ?></h2>
                    <div class="blog-text">
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?= $hospital_details['heading1Description1'] ?></p>
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?= $hospital_details['heading1Description2'] ?></p>
                      <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $hospital_details['heading2'] ?></h3>
                      <p class="wow fadeInUp" data-wow-delay=".3s"><?= $hospital_details['heading2Description'] ?></p>
                      <ul class="wow fadeInUp" data-wow-delay=".3s">
                        <?php for ($i=0; $i < count($hospital_details['heading2Bullets']); $i++) { ?>
                          <li><span><i class="tji-check"></i></span><?= $hospital_details['heading2Bullets'][$i] ?></li>
                        <?php } ?>
                      </ul>
                      <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $hospital_details['heading3'] ?></h3>
                      <P class="wow fadeInUp" data-wow-delay=".3s"><?= $hospital_details['heading3Description'] ?></P>
                      <div class="images-wrap">
                        <div class="row">
                          <div class="col-sm-12">
                            <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                              <a class="gallery" data-gall="gallery"
                                href="<?= $IMAGE_URL.$hospital_details['galleryPhoto1']; ?>"><img
                                  src="<?= $IMAGE_URL.$hospital_details['galleryPhoto1']; ?>" alt="Image"></a>
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                              <a class="gallery" data-gall="gallery"
                                href="<?= $IMAGE_URL.$hospital_details['galleryPhoto2']; ?>"><img
                                  src="<?= $IMAGE_URL.$hospital_details['galleryPhoto2']; ?>" alt="Image"></a>
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="image-box wow fadeInUp" data-wow-delay=".5s">
                              <a class="gallery" data-gall="gallery"
                                href="<?= $IMAGE_URL.$hospital_details['galleryPhoto3']; ?>"><img
                                  src="<?= $IMAGE_URL.$hospital_details['galleryPhoto3']; ?>" alt="Image"></a>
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
                            <a href="./hospital-details?id=<?php echo $data["data"]['prevId']; ?>"><span><i class="tji-arrow-left"></i></span>Previous</a>
                          <?php } ?>
                        </div>
                      </div>
                      <div class="tj-nav-post__grid">
                        <a href="./hospital"><i class="tji-window"></i></a>
                      </div>
                      <!-- next post -->
                      <div class="tj-nav__post next">
                        <div class="tj-nav-post__nav next_post">
                          <?php if ($data["data"]['nextId']) { ?>
                            <a href="./hospital-details?id=<?php echo $data["data"]['nextId']; ?>"><span><i class="tji-arrow-left"></i></span>Next</a>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="tj-main-sidebar slidebar-stickiy">
                    <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                      <h4 class="widget-title">Hospitals</h4>
                      <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                        <?php foreach ($hos_categoryCounts as $category) : ?>
                          <li><a href="./hospital?id=<?= $category['categoryId']; ?>"><?= $category['name']; ?><span class="number">(<?= $category['count']; ?>)</span></a></li>
                        <?php  endforeach; ?>
                      </ul>
                    </div>
                    <div class="tj-sidebar-widget widget-feature-item wow fadeInUp" data-wow-delay=".3s">
                      <div class="feature-box">
                        <div class="feature-content">
                          <h2 class="title">Hamdard</h2>
                          <span>Social Activities</span>
                          <a class="read-more feature-contact" href="tel:+8801700000000">
                            <i class="tji-phone-3"></i>
                            <span>+8801700000000</span>
                          </a>
                        </div>
                        <div class="feature-images">
                          <img src="<?php echo $rightBanner[0]['values']['banner'] ? $IMAGE_URL. $rightBanner[0]['values']['banner'] : './assets/images/haphoto/ha04.png'; ?>" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- end: Blog Section -->
          <!-- start: Blog Section -->
          <section class="tj-blog-section section-gap" style="padding-top: 15px !important;">
            <div class="container">
              <div class="row">
                <?php if (count($hos_similarHospitals ) > 0) { ?>
                  <div class="col-12">
                    <div class="sec-heading text-start mb-4">
                      <h2 class="sec-title title-anim">Read Similar&nbsp;&nbsp;Hospitals</h2>
                    </div>
                  </div>
                <?php } ?>
              </div>
              <div class="row g-4">
                <?php $c=0; foreach ($hos_similarHospitals as $hospital) : $c++;?>
                  <div class="col-lg-4 col-md-6">
                    <div class="blog-card">
                      <div class="blog-thumb">
                        <a href="./hospital-details?id=<?php echo $hospital['_id']; ?>">
                          <img src="<?php echo $IMAGE_URL . $hospital['logoUrl']; ?>" alt="Hospital Image">
                        </a>
                      </div>
                      <div class="blog-content">
                        <span class="categories"><a href="./hospital?id=<?php echo $hospital['categoryId']['_id']; ?>"><?php echo $hospital['categoryId']['name']; ?></a></span>
                        <!-- <div class="blog-meta">
                          <span class="badge">Gaza</span>
                          <span class="author">by Admin • Hamdard</span>
                        </div> -->
                        <h4 class="blog-title">
                          <a href="./hospital-details?id=<?php echo $hospital['_id']; ?>"><?php echo $hospital['title']; ?></a>
                        </h4>
                        <p class="blog-desc">
                          <?php echo $hospital['description']; ?>
                        </p>
                        <a href="./hospital-details?id=<?php echo $hospital['_id']; ?>" class="read-more">Read More</a>
                      </div>
                    </div>
                  </div>
                <?php if($c>=3) break; endforeach; ?>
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