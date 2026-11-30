<?php include("Controllers/BlogDetails.php"); ?>
<?php
	// Example product data from DB
	$blogTitle =  $blog_details['title'];
	$blogDesc = 'Check out this Blog on our website.';
	$blogImage = $IMAGE_URL . $blog_details['mainPhoto'];
	$blogUrl   = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <meta property="og:type" content="product" />
  <meta property="og:title" content="<?= htmlspecialchars($blogTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($blogDesc) ?>" />
  <meta property="og:image" content="<?= $blogImage ?>" />
  <meta property="og:url" content="<?= $blogUrl ?>" />
	<!-- X -->
	<meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($blogTitle) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($blogDesc) ?>">
  <meta name="twitter:image" content="<?= $blogImage ?>">
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container" style="padding-bottom: 20px !important">
          <div class="container">
            <div class="row row-gap-5">
              <div class="col-lg-8">
                <div class="post-details-wrapper">
                  <div class="blog-images wow fadeInUp" data-wow-delay=".1s">
                    <img src="<?php echo $IMAGE_URL . $blog_details['mainPhoto']; ?>" alt="Images">
                  </div>
                  <h3 class=""><?php echo $blog_details['title']; ?></h3>
                  <div class="blog-category-two wow fadeInUp" data-wow-delay=".3s">
                    <div class="category-item" style="width : 50%;">
                      <div class="cate-images">
                        <img src="<?php echo $IMAGE_URL . $blog_details['authorPhoto']; ?>" alt="Images">
                      </div>
                      <div class="cate-text">
                        <span class="degination">Authored by</span>
                        <h6 class="title"><a href="#"><?=$blog_details['authoredBy']?></a></h6>
                      </div>
                    </div>
                    <div class="category-item" style="width : 50%;">
                      <div class="cate-icons">
                        <i class="tji-calendar"></i>
                      </div>
                      <div class="cate-text">
                        <span class="degination">Date Released</span>
                        <h6 class="text"><?php echo $blog_details['releaseDate'] ? date('j F, Y', strtotime($blog_details['releaseDate'])) : "";?></h6>
                      </div>
                    </div>
                    <!-- <div class="category-item">
                      <div class="cate-icons">
                        <i class="tji-comment"></i>
                      </div>
                      <div class="cate-text">
                        <span class="degination">Comments</span>
                        <h6 class="text"><?= $blog_details['totalComments'];?> Comments</h6>
                      </div>
                    </div> -->
                  </div>
                  <div class="blog-text">
                    <!-- <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['description1'];?></p>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['description2'];?></p>

                    <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['heading1'];?></h3>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['heading1Description1'];?></p> -->

                    <?php for ($i=0; $i < count($blog_details['topSection']); $i++) { ?>
                      <h4 class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['topSection'][$i]['header'];?></h4>
                      <?php for ($j=0; $j < count($blog_details['topSection'][$i]['description']); $j++) { ?>
                        <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['topSection'][$i]['description'][$j];?></p>
                      <?php } ?>
                    <?php } ?>
                    <div class="images-wrap">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                            <img src="<?php echo $IMAGE_URL . $blog_details['innerPhoto2']; ?>" alt="Image">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".5s">
                            <img src="<?php echo $IMAGE_URL . $blog_details['innerPhoto2']; ?>" alt="Image">
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['heading1Description2'];?></p> -->
                    <ul class="wow fadeInUp" data-wow-delay=".3s">
                      <?php for ($i=0; $i < count($blog_details['bullets']); $i++) { ?>
                        <li><span><i class="tji-check"></i></span><?= $blog_details['bullets'][$i]; ?></li>
                      <?php } ?>
                    </ul>
                    <?php
                      $video_src = '';
                      if (!empty($blog_details['video'])) {
                        if (preg_match('/^https?:\/\//', $blog_details['video'])) {
                          $video_src = $blog_details['video'];
                        } else {
                          $video_src = $IMAGE_URL . $blog_details['video'];
                        }
                      }
                    ?>
                    <?php if (!empty($video_src)) { ?>
                      <div class="blog-video wow fadeInUp" data-wow-delay=".3s">
                        <img src="<?php echo $IMAGE_URL . $blog_details['mainPhoto']; ?>" alt="Video">
                        <a class="video-btn video-popup" data-autoplay="true" data-vbtype="video" data-maxwidth="1200px"
                          href="<?php echo htmlspecialchars($video_src); ?>">
                          <span><i class="tji-play"></i></span>
                        </a>
                      </div>
                    <?php } ?>
                    <!-- <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['heading2'];?></h3>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['heading2Description1'];?></p>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['heading2Description2'];?></p> -->
                    <?php for ($i=0; $i < count($blog_details['bottomSection']); $i++) { ?>
                      <h3 class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['bottomSection'][$i]['header'];?></h3>
                      <?php for ($j=0; $j < count($blog_details['bottomSection'][$i]['description']); $j++) { ?>
                        <p class="wow fadeInUp" data-wow-delay=".3s"><?= $blog_details['bottomSection'][$i]['description'][$j];?></p>
                      <?php } ?>
                    <?php } ?>
                  </div>
                  <div class="tj-tags-post wow fadeInUp" data-wow-delay=".3s">

                    <div class="post-share">
                      <ul>
                        <li> Share:</li>
                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($blogUrl) ?>" target="_blank" title="Facebook"><i
												  class="fa-brands fa-facebook-f"></i></a>
                        </li>
                        <li><a href="https://twitter.com/intent/tweet?text=<?= urlencode($blogTitle) ?>&url=<?= urlencode($blogUrl) ?>" target="_blank" title="Twitter">
												<i class="fab fa-x-twitter"></i></a></li>
                        <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($blogUrl) ?>" target="_blank" title="Linkedin"><i
                            class="fa-brands fa-linkedin-in"></i>
                          </a>
                        </li>
                        <li><a href="https://wa.me/?text=<?= urlencode($blogTitle . ' ' . $blogUrl) ?>" target="_blank" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="tj-post__navigation wow fadeInUp" data-wow-delay=".3s">
                    <!-- previous post -->
                    <div class="tj-nav__post previous">
                      <div class="tj-nav-post__nav prev_post">
                        <?php if($data['data']['prevId']) { ?>
                          <a href="./blog-details?id=<?php echo $data['data']['prevId']; ?>"><span><i class="tji-arrow-left"></i></span>Previous</a>
                        <?php } ?>
                      </div>
                    </div>
                    <div class="tj-nav-post__grid">
                      <a href="./blog"><i class="tji-window"></i></a>
                    </div>
                    <!-- next post -->
                    <div class="tj-nav__post next">
                      <div class="tj-nav-post__nav next_post">
                        <?php if($data['data']['nextId']) { ?>
                          <a href="./blog-details?id=<?php echo $data['data']['nextId']; ?>">Next<span><i class="tji-arrow-right"></i></span></a>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                  <div class="tj-comments-container">
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="tj-main-sidebar slidebar-stickiy">
                  <!-- <div class="tj-sidebar-widget widget-search wow fadeInUp" data-wow-delay=".1s">
                    <h4 class="widget-title">Search here</h4>
                    <div class="search-box">
											<form action="./blog" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
													<i class="tji-search"></i>
												</button>
											</form>
										</div>
                  </div> -->
                  <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="widget-title">Categories</h4>
                    <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                      <?php foreach ($bg_categoryCounts as $bg_category) { ?>
                       <li><a href="./blog?id=<?php echo $bg_category['categoryId']; ?>"><?=$bg_category['name'];?><span class="number">(<?=$bg_category['count'];?>)</span></a></li>
                      <?php } ?>
                    </ul>
                  </div>
                  <div class="tj-sidebar-widget tj-recent-posts wow fadeInUp" data-wow-delay=".3s">
                    <h4 class="widget-title">Pin post</h4>
                    <ul>
                      <?php $c=0; foreach ($bg_latestBlogs as $bg_latest) { $c++;?>
                        <li>
                          <div class="post-thumb">
                            <a href="./blog-details?id=<?php echo $bg_latest['_id']; ?>"> <img src="<?php echo $bg_latest['thumbnail'] ? $IMAGE_URL . $bg_latest['thumbnail'] : 'assets/images/photos/s1.png'; ?>" alt="<?=$bg_latest['title'];?>"></a>
                          </div>
                          <div class="post-content">
                            <h6 class="post-title">
                              <a href="./blog-details?id=<?php echo $bg_latest['_id']; ?>"><?=$bg_latest['title'];?></a>
                            </h6>
                            <div class="blog-meta">
                              <ul>
                                <li><?=date('d M Y', strtotime($bg_latest['releaseDate'])); ?></li>
                              </ul>
                            </div>
                          </div>
                        </li>
                      <?php if ($c>=3) break; } ?>
                    </ul>
                  </div>
                  <?php if (count($bg_uniqueTags) > 0) { ?>
                    <div class="tj-sidebar-widget widget-tag-cloud wow fadeInUp" data-wow-delay=".7s">
                      <h4 class="widget-title">Tags</h4>
                      <nav>
                        <div class="tagcloud">
                          <?php foreach ($bg_uniqueTags as $tag) { ?>
                            <a href="./blog?<?= $cate_id . 'tag='. urlencode($tag); ?>"><?= htmlspecialchars($tag); ?></a>
                          <?php } ?>
                        </div>
                      </nav>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
        <?php if (count($bg_similarBlogs) > 0) { ?>
          <!-- start: Blog Section -->
          <section class="tj-blog-section section-gap" style="padding-top: 0 !important;">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <div class="sec-heading text-start mb-4">
                    <h2 class="sec-title title-anim">Read Similar&nbsp;&nbsp;Blog</h2>
                  </div>
                </div>
              </div>
              <div class="row g-4">
                <?php $c=0; foreach ($bg_similarBlogs as $similar_blog) { $c++; ?>
                  <!-- Blog Card 1 -->
                  <div class="col-lg-4 col-md-6">
                    <div class="blog-card">
                      <div class="blog-thumb">
                        <a href="./blog-details?id=<?= $similar_blog['_id']; ?>">
                        <img src="assets/images/blog/BLGD01.png" alt="Blog Image">
                        </a>
                        <div class="blog-date">
                          <span class="date"><?= date('d', strtotime($similar_blog['releaseDate'])); ?></span>
                          <span class="month"><?= date('M', strtotime($similar_blog['releaseDate'])); ?></span>
                        </div>
                      </div>
                      <div class="blog-content">
                        <div class="blog-meta">
                        <span class="./blog?id=<?= $similar_blog['category']['_id']; ?>"><?= $similar_blog['category']['name']; ?></span>
                        <!-- <span class="author">by Admin • Hamdard</span> -->
                        </div>
                        <h4 class="blog-title">
                          <a href="./blog-details?id=<?= $similar_blog['_id']; ?>"><?= $similar_blog['title']; ?></a>
                        </h4>
                        <p class="blog-desc"><?= $similar_blog['frontDescription']; ?></p>
                        <a href="./blog-details?id=<?= $similar_blog['_id']; ?>" class="read-more">Read More</a>
                      </div>
                    </div>
                  </div>
                  <?php if ($c>=3) break; } ?>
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
