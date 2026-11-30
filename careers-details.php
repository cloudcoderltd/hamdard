<?php include("Controllers/JobDetails.php"); ?>
<?php
	// Example product data from DB
	$jobTitle = $job_details['title'];
	$jobDescription = $job_details['title'] ? $job_details['title'] . ' ' .$job_details['position'] . ' '. $job_details['description'] : 'Check out this job on our careers page.';
	// $productImage = $IMAGE_URL.$job_details['thumbnail'];
	$jobUrl   = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <meta property="og:type" content="job" />
  <meta property="og:title" content="<?= htmlspecialchars($jobTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($jobDescription) ?>" />
  <meta property="og:image" content="<?=$IMAGE_URL . $header_data[0]['values']['logo'];?>" />
  <meta property="og:url" content="<?= $jobUrl ?>" />
	<!-- X -->
	<meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($jobTitle) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($jobDescription) ?>">
  <!-- <meta name="twitter:image" content="<= $productImage ?>"> -->
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

        <!-- start: Careers Section -->
        <section class="tj-careers-details section-gap">
          <div class="container">
            <div class="row rg-50">
              <div class="col-lg-8">
                <div class="tj-post-wrapper">
                  <div class="tj-post-single-post">
                    <!-- top content -->
                    <div class="tj-careers-top mb-30">
                      <div class="tj-careers-top-icon">
                        <i class="tji-manage"></i>
                      </div>
                      <div class="tj-careers-top-content">
                        <div class="tj-careers-tag">
                          <span><?php echo $job_details['employmentType']; ?></span> <span><?php echo $job_details['priorityType']; ?></span>
                        </div>
                        <h4 class="tj-careers-top-title text-anim"><?php echo $job_details['title']; ?></h4>
                        <span class="location"><?php echo $job_details['position']; ?></span>
                      </div>
                    </div>
                    <!-- content -->
                    <div class="tj-entry-content">
                      <h4 class="text-anim">Job Description</h4>
                      <p class="wow fadeInUp" data-wow-delay="0.1s">
                        <?php echo $job_details['description']; ?>
                      </p>
                      <div class="tj-check-list">
                        <h4 class="text-anim">Requirements</h4>
                        <ul class="wow fadeInUp" data-wow-delay="0.3s">
                          <BR>
                          <?php foreach ($job_details['requirements'] as $requirement): ?>
                            <li><span><i class="tji-check"></i></span><?php echo $requirement['header']; ?></li>
                            <p class="wow fadeInUp" data-wow-delay="0.1s">
                            <?php echo $requirement['description']; ?>
                            </p><BR>
                          <?php endforeach; ?>
                        </ul>
                      </div>
                      <div class="team-details__experience__list service-check-list mt-4 mb-4 wow fadeInUp"
                        data-wow-delay="0.3s">

                      </div>

                      <div class="tj-check-list">
                        <h4 class="text-anim">Responsibilities</h4>
                        <p class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $job_details['responsibilityDescription']; ?></p>
                        <ul class="wow fadeInUp" data-wow-delay="0.3s">
                          <BR>
                          <?php foreach ($job_details['responsibility'] as $responsibility): ?>
                            <li><span><i class="tji-check"></i></span><?php echo $responsibility['header']; ?></li>
                            <p class="wow fadeInUp" data-wow-delay="0.1s">
                              <?php echo $responsibility['description']; ?>
                            </p><BR>
                          <?php endforeach; ?>
                        </ul>
                        <ul class="wow fadeInUp" data-wow-delay="0.3s">
                          <?php foreach ($job_details['responsibilityBullets'] as $responsibilityBullet): ?>
                            <li><span><i class="tji-check"></i></span> <?php echo $responsibilityBullet; ?></li>
                          <?php endforeach; ?>
                        </ul>
                        <div class="team-details__experience__list service-check-list mt-4 mb-4 wow fadeInUp"
                        data-wow-delay="0.3s">
                      </div>
                      <div class="tj-check-list">
                        <ul class="wow fadeInUp" data-wow-delay="0.3s">
                          <BR>
                          <li><span><i class="tji-check"></i></span> Location</li>
                          <p class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $job_details['location']; ?></p><BR>
                          <li><span><i class="tji-check"></i></span> Salary</li>
                          <p class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $job_details['salary']; ?></p><BR>
                          <li><span><i class="tji-check"></i></span> Benifits</li>
                        </ul>
                        <p class="wow fadeInUp" data-wow-delay="0.1s">
                          Formulating and implementing business goals. We begin with an in-depth analysis of your
                          business and market to identify opportunities and challenges. From there, we work with
                          you to define clear, actionable.
                        </p><BR>
                        <div class="tj-careers-button">
                          <a href="./career-form?id=<?php echo $job_details['_id']; ?>" class="tj-primary-btn">
                            <span class="btn-text"><span>Apply Now</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                          </a>
                        </div>
                      </div>
                      </div>
                    </div>
                    <!-- post tag and share -->
                    <div class="tj-tags-post tj-post-details_tags_share wow fadeInUp" data-wow-delay=".1s"
                      style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                      <?php if ($job_details['tags'] && count($job_details['tags']) > 0) { ?>
                        <div class="tagcloud">
                          <span>Tags:</span>
                              <?php for ($i=0; $i < count($job_details['tags']); $i++) { ?>
                                <a href="#"><?php  echo $job_details['tags'][$i]; ?></a>
                              <?php } ?>
                        </div>
                      <?php } ?> 
                      <div class="post-share">
                        <ul>
                          <li> Share:</li>
                          <li> 
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($jobUrl) ?>" target="_blank" title="Facebook"><i
                                class="fa-brands fa-facebook-f"></i></a>
                          </li>
                          <li> <a href="https://twitter.com/intent/tweet?text=<?= urlencode($jobTitle) ?>&url=<?= urlencode($jobUrl) ?>" target="_blank" title="Twitter"><i class="fab fa-x-twitter"></i></a></li>
                          <li> <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($jobUrl) ?>" target="_blank" title="Linkedin"><i
                                class="fa-brands fa-linkedin-in"></i></a>

                          </li>
                          <li> <a href="https://wa.me/?text=<?= urlencode($jobTitle . ' ' . $jobUrl) ?>" target="_blank" title="WhatsApp"><i
                                class="fab fa-whatsapp"></i></a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <!-- post navigation -->
                  <!-- <div class="tj-post__navigation mb-0 wow fadeInUp" data-wow-delay=".3s"
                    style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="tj-nav__post previous">
                      <div class="tj-nav-post__nav prev_post">
                        <a href="careers-details.html"><span><i class="tji-arrow-left"></i></span>Previous</a>
                      </div>
                    </div>
                    <div class="tj-nav-post__grid">
                      <a href="careers.html"><i class="tji-window"></i></a>
                    </div>
                    <div class="tj-nav__post next">
                      <div class="tj-nav-post__nav next_post">
                        <a href="careers-details.html">Next<span><i class="tji-arrow-right"></i></span></a>
                      </div>
                    </div>
                  </div> -->
                  <div class="tj-post__navigation wow fadeInUp" data-wow-delay=".3s">
                    <!-- previous post -->
                    <div class="tj-nav__post previous">
                      <div class="tj-nav-post__nav prev_post">
                        <?php if ($job_details['prevId']) { ?>
                          <a href="careers-details.php?id=<?php echo $job_details['prevId']; ?>"><span><i class="tji-arrow-left"></i></span>Previous</a>
                        <?php } ?>
                      </div>
                    </div>
                    <div class="tj-nav-post__grid">
                      <a href="./career"><i class="tji-window"></i></a>
                    </div>
                    <!-- next post -->
                    <div class="tj-nav__post next">
                      <div class="tj-nav-post__nav next_post">
                        <?php if ($job_details['nextId']) { ?>
                          <a href="careers-details.php?id=<?php echo $job_details['nextId']; ?>">Next<span><i class="tji-arrow-right"></i></span></a>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <aside class="tj-blog-sidebar">
                  <!-- Job information  -->
                  <div class="tj-sidebar-widget wow fadeInUp" data-wow-delay="0.1s">
                    <h4 class="widget-title">Job Information</h4>
                    <div class="project_catagory">
                      <ul>
                        <li><span class="first-child">Category</span><span><?=$job_details['jobCategory']?></span></li>
                        <li><span class="first-child">Location</span><span><?=$job_details['location']?></span></li>
                        <li><span class="first-child">Job Type</span><span><?=$job_details['employmentType']?></span></li>
                        <li><span class="first-child">Work Days</span><span><?=$job_details['workDays']?></span></li>
                        <li><span class="first-child">Salary</span><span><?=$job_details['salary']?></span></li>
                        <li><span class="first-child">Vacancy</span><span><?=$job_details['vacancy']?></span></li>
                        <li><span class="first-child">Apply Before</span><span><?= date('j F, Y', strtotime($job_details['deadline'])) ?></span></li>
                      </ul>
                    </div>

                  </div>
                  <!-- apply form -->
                  <!-- <div class="tj-sidebar-widget wow fadeInUp" data-wow-delay="0.3s">
                    <h4 class="widget-title">Apply Online</h4>
                    <div class="tj-careers-form">
                      <form action="#">
                        <div class="form-input">
                          <input type="text" name="cr_name" placeholder="Full name*">
                        </div>
                        <div class="form-input">
                          <input type="email" name="cr_email" placeholder="Enter email*">
                        </div>
                        <div class="form-input">
                          <input type="text" name="cr_phone" placeholder="Phone number*">
                        </div>
                        <div class="form-input">
                          <input type="text" name="cr_phone" placeholder="Subject*">
                        </div>
                        <div class="form-input">
                          <textarea name="cr_cover_letter" placeholder="Cover letter*"></textarea>
                        </div>
                        <div class="form-input reduce">
                          <label class="label" for="inputFile">Attach Resume*</label>
                          <input type="file" id="inputFile">
                        </div>
                        <div class="tj-careers-button">
                          <button type="submit" class="tj-primary-btn">
                            <span class="btn-text"><span>Submit Now</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                          </button>
                        </div>
                      </form>
                    </div>
                  </div> -->
                <div class="cv-box shadow-sm">
                    <a href="./career-form"><img src="<?php echo $rightBanner[0]['values']['banner'] ? $IMAGE_URL. $rightBanner[0]['values']['banner'] : './assets/images/career/sb01.png'; ?>" alt="Drop your CV"></a>
                </div>
                </aside>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Careers Section -->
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
