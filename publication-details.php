<?php include("Controllers/PublicationDetails.php");?>
<?php
	// Example product data from DB
	$publicationTitle =  $publication_details['title'];
	$publicationDesc = $publication_details['description1'] ?? 'Check out this Publication on our website.';
	$publicationImage = $IMAGE_URL . $publication_details['coverPhoto'];
	$publicationUrl   = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <meta property="og:type" content="product" />
  <meta property="og:title" content="<?= htmlspecialchars($publicationTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($publicationDesc) ?>" />
  <meta property="og:image" content="<?= $publicationImage ?>" />
  <meta property="og:url" content="<?= $publicationUrl ?>" />
	<!-- X -->
	<meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($publicationTitle) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($publicationDesc) ?>">
  <meta name="twitter:image" content="<?= $publicationImage ?>">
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
                    <img src="<?php echo $publication_details['coverPhoto'] ? $IMAGE_URL . $publication_details['coverPhoto']: "";?>" alt="Images">
                  </div>
                  <h3 class=""><?php echo $publication_details['title'];?> - by <?php echo $publication_details['writer'];?>
                  </h3>
                  <div class="blog-category-two wow fadeInUp" data-wow-delay=".3s">
                    <div class="category-item" style="width : 50%;">
                      <div class="cate-images">
                        <img src="<?php echo $IMAGE_URL .$publication_details['authorPhoto1'] ? $IMAGE_URL . $publication_details['authorPhoto1']: "";?>" alt="Images">
                      </div>
                      <div class="cate-text">
                        <span class="degination">Authored by</span>
                        <h6 class="title"><a href="#"><?php echo $publication_details['writer'];?></a></h6>
                      </div>
                    </div>
                    <div class="category-item" style="width : 50%;">
                      <div class="cate-icons">
                        <i class="tji-calendar"></i>
                      </div>
                      <div class="cate-text">
                        <span class="degination">Date Released</span>
                        <h6 class="text"> <?php echo $publication_details['releasedDate'] ? date('j F, Y', strtotime($publication_details['releasedDate'])) : "";?></h6>
                      </div>
                    </div>
                    <!-- <div class="category-item">
                      <div class="cate-icons">
                        <i class="tji-comment"></i>
                      </div>
                      <div class="cate-text">
                        <span class="degination">Comments</span>
                        <h6 class="text"><?php echo $publication_details['comments'] ? $publication_details['comments'] : "0";?> Comments</h6>
                      </div>
                    </div> -->
                  </div>
                  <div class="blog-text">
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $publication_details['description1'];?></p>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $publication_details['description2'];?></p>

                    <h4 class="wow fadeInUp" data-wow-delay=".3s"><?php echo $publication_details['heading1'];?></h4>
                    <p class="wow fadeInUp" data-wow-delay=".3s"><?php echo $publication_details['heading1Description'];?>
                    </p>
                    <div class="images-wrap">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".3s">
                            <img src="<?php echo $IMAGE_URL . $publication_details['authorPhoto1'];?>" alt="Author Image">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="image-box wow fadeInUp" data-wow-delay=".5s">
                            <img src="<?php echo $IMAGE_URL . $publication_details['authorPhoto2'];?>" alt="Author Image">
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="blog-video wow fadeInUp" data-wow-delay=".3s">
                      <img src="<?php echo $IMAGE_URL . $publication_details['coverPhoto'];?>" alt="Video">
                      <a class="video-btn" data-autoplay="false" data-maxwidth="1200px"
                        href="<?php echo $IMAGE_URL .$publication_details['pdf'];?>" target="_blank" rel="noopener noreferrer">
                        <span><i class="tji-play"></i></span>
                      </a>
                    </div>

                  </div>
                  <div class="tj-tags-post wow fadeInUp" data-wow-delay=".3s">

                    <div class="post-share">
                      <ul>
                        <li> Share:</li>
                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($publicationUrl) ?>" target="_blank" title="Facebook"><i
												  class="fa-brands fa-facebook-f"></i></a>
                        </li>
                        <li><a href="https://twitter.com/intent/tweet?text=<?= urlencode($pulicationTitle) ?>&url=<?= urlencode($publicationUrl) ?>" target="_blank" title="Twitter">
												<i class="fab fa-x-twitter"></i></a></li>
                        <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($publicationUrl) ?>" target="_blank" title="Linkedin"><i
                            class="fa-brands fa-linkedin-in"></i>
                          </a>
                        </li>
                        <li><a href="https://wa.me/?text=<?= urlencode($pulicationTitle . ' ' . $publicationUrl) ?>" target="_blank" title="WhatsApp">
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
                        <?php if ($data['data']['prevId']) { ?>
                          <a href="publication-details.php?id=<?php echo $data['data']['prevId']; ?>"><span><i class="tji-arrow-left"></i></span>Previous</a>
                        <?php } ?>
                      </div>
                    </div>
                    <div class="tj-nav-post__grid">
                      <a href="./publication"><i class="tji-window"></i></a>
                    </div>
                    <!-- next post -->
                    <div class="tj-nav__post next">
                      <div class="tj-nav-post__nav next_post">
                        <?php if ($data['data']['nextId']) { ?>
                          <a href="publication-details.php?id=<?php echo $data['data']['nextId']; ?>">Next<span><i class="tji-arrow-right"></i></span></a>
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
											<form action="./publication" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
												<i class="tji-search"></i>
												</button>
											</form>
                    </div>
                  </div> -->
                  <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="widget-title">Categories</h4>
                    <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                      <?php foreach ($pub_categoryCounts as $pub_category) { ?>
                        <li><a href="./publication?id=<?php echo $pub_category['categoryId']; ?>"><?php echo htmlspecialchars($pub_category['name']); ?><span class="number">(<?php echo $pub_category['count']; ?>)</span></a></li>
                      <?php } ?>
                    </ul>
                  </div>
                  <div class="tj-sidebar-widget tj-recent-posts wow fadeInUp" data-wow-delay=".3s">
                    <h4 class="widget-title">New Publication Information</h4>
                    <ul>
                      <?php $c=0; foreach ($pub_latestPublications as $pub_latest) { $c++;?>
                        <li>
                          <div class="post-thumb">
                            <a href="publication-details?id=<?php echo $pub_latest['_id']; ?>"> <img src="<?php echo ($pub_latest['thumbnail']) ? $IMAGE_URL . $pub_latest['thumbnail'] : 'assets/images/blog/4202.png'; ?>" alt="Publication"></a>
                          </div>
                          <div class="post-content">
                            <h6 class="post-title">
                              <a href="publication-details?id=<?php echo $pub_latest['_id']; ?>"><?php echo $pub_latest['title']; ?></a>
                            </h6>
                            <div class="blog-meta">
                              <ul>
                                <li><?php echo date('d M Y', strtotime($pub_latest['releasedDate'])); ?></li>
                              </ul>
                            </div>
                          </div>
                        </li>
										  <?php if ($c>=3) break; } ?>
                    </ul>
                  </div>
                  <?php if (count($pub_uniqueTags) > 0) : ?>
                    <div class="tj-sidebar-widget widget-tag-cloud wow fadeInUp" data-wow-delay=".7s">
                      <h4 class="widget-title">Tags</h4>
                      <nav>
                        <div class="tagcloud">
                          <?php foreach ($pub_uniqueTags as $tag) { ?>
                            <a href="./publication?<?= 'tag='. urlencode($tag); ?>"><?= htmlspecialchars($tag); ?></a>
                          <?php } ?>
                        </div>
                      </nav>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
        <?php if (count($pub_similarPublications) > 0) : ?>
          <!-- start: Blog Section -->
          <section class="tj-blog-section section-gap" style="padding-top: 0 !important;">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <div class="sec-heading text-start mb-4">
                  <h2 class="sec-title title-anim">Read Similar&nbsp;&nbsp;Publication</h2>
                  </div>
                </div>
              </div>
              <div class="row g-4">
                <?php $c=0; foreach ($pub_similarPublications as $similar_pub) { $c++; ?>
                  <div class="col-lg-4 col-md-6">
                    <div class="blog-card">
                      <div class="blog-thumb">
                        <a href="./publication-details.php?id=<?= $similar_pub['_id']; ?>">
                          <img src="<?php echo ($similar_pub['thumbnail']) ? $IMAGE_URL . $similar_pub['thumbnail'] : 'assets/images/blog/4202.png'; ?>" alt="Image">
                        </a>
                        <div class="blog-date">
                          <span class="date"><?= date('d', strtotime($similar_pub['releasedDate'])); ?></span>
                          <span class="month"><?= date('M', strtotime($similar_pub['releasedDate'])); ?></span>
                        </div>
                      </div>
                      <div class="blog-content">
                        <div class="blog-meta">
                        <span class="badge">Business</span>
                        <span class="author">by <?= $similar_pub['writer']; ?></span>
                        </div>
                        <h4 class="blog-title">
                        <a href="./publication-details.php?id=<?= $similar_pub['_id']; ?>"><?= $similar_pub['title']; ?></a>
                        </h4>
                        <p class="blog-desc">
                          <?= $similar_pub['details']; ?>
                        </p>
                        <a href="./publication-details.php?id=<?= $similar_pub['_id']; ?>" class="read-more">Read More</a>
                      </div>
                    </div>
                  </div>
                <?php if ($c>=3) break; } ?>
              </div>
            </div>
          </section>
          <!-- end: Blog Section -->
        <?php endif; ?>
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
