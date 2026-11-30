
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<style>

.project-text p {
  font-size: 14px;
  color: #555;
  line-height: 1.5;
  margin-bottom: 12px;
}

.read-btn {
  color: #00984A;
  font-weight: 600;
  text-decoration: none;
  font-size: 14px;
}

.read-btn:hover {
  text-decoration: underline;
}

.short-desc {
  font-size: 14px;
  color: #555;
  line-height: 1.5;
  margin-bottom: 0;
  display: -webkit-box;
  -webkit-line-clamp: 3; /* ✅ limit to 3 lines */
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

	    .cv-box {
			background-color: #9ed5c7;
			border-radius: 12px;
			overflow: hidden;
			padding: 0;
			text-align: center;
		}

		.cv-box img {
			width: 100%;
			border-radius: 12px;
		}
	    @media (max-width: 991px) {
			.cv-box {
				margin-top: 20px;
			}
		}
		.project-item {
			transition: transform 0.3s ease;
		}

		.project-item:hover {
			transform: translateY(-4px);
		}

		/* Image container */
		.project-img {
			overflow: hidden;          /* prevents image from spilling */
			border-radius: 6px;        /* optional */
		}

		/* Image default state */
		.project-img img {
			width: 100%;
			height: auto;
			transform: scale(1);
			transition: transform 0.4s ease;
		}

		/* Zoom image on card hover */
		.project-item:hover .project-img img {
			transform: scale(1.2);
		}

</style>
<body>

	<?php include("layouts/header.php"); ?>
	<?php include("Controllers/Hospital.php"); ?>

	<div id="smooth-wrapper">
		<div id="smooth-content">
		<main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

			<!-- start: Project Section -->
			<section class="tj-project-section section-gap">
				<div class="container">
					<div class="row">

						<div class="col-lg-8">
							<h3 class="">Our Hospitals</h3>
							<div class="blog-text mt-4">
								<p class="wow fadeInUp" data-wow-delay=".3s">Recognize that exceptional customer experiences are at
									the heart of every successful business. Our Customer Experience Solutions are crafted to help you transform every interaction your customers
									have with your brand into a meaningful and positive experience. We believe that understanding the
									customer journey and providing personalized, seamless experiences can significantly enhance customer
									loyalty, satisfaction, and lifetime value.Our approach to customer experience is comprehensive and
									data-driven.
								</p>
								<p class="wow fadeInUp" data-wow-delay=".3s">Our approach to customer experience is comprehensive
									and data-driven. We begin by assessing your current customer touchpoints, identifying areas for improvement, and using insights to develop
									strategies that meet your customers’ evolving needs. From optimizing digital platforms.</p>
							</div>

							<div class="row row-gap-4 mt-4">
								<h3 class="text-center">Our Hospitals</h3>
								<?php foreach ($hospitals as $hospital) : ?>
									<div class="col-xl-4 col-md-6">
										<div class="project-item wow fadeInUp" data-wow-delay=".5s">
										<div class="project-img">
											<a href="./hospital-details?id=<?php echo $hospital['_id']; ?>">
												<img src="<?= $IMAGE_URL.$hospital['logoUrl']; ?>" alt="">
											</a>
										</div>
										<div class="project-content">
											<span class="categories"><a href="./hospital?id=<?php echo $hospital['categoryId']['_id']; ?>"><?php echo $hospital['categoryId']['name']; ?></a></span>
											<div class="project-text">
											<h6 class="title" style="width:-webkit-fill-available;"><a href="./hospital-details?id=<?php echo $hospital['_id']; ?>"><?php echo $hospital['title']; ?></a></h6>
											<p class="short-desc mt-2">
												<?= $hospital['description']; ?>
											</p>
											<a class="read-btn" href="./hospital-details?id=<?php echo $hospital['_id']; ?>">Read More</a>
											</div>
										</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>

							<div class="tj-pagination d-flex justify-content-center">
								<ul>
									<?php
										if ($total_pages > 1) {
											// Prev
											if ($page > 1) {
												echo '<li><a class="prev page-numbers" href="?'.($cate_id ? $cate_id : '').'page='.($page-1).'">&lt;</a></li>';
											}
											$max_visible = 7; // total link slots including first and last
											if ($total_pages <= $max_visible) {
												// show all pages
												for ($i = 1; $i <= $total_pages; $i++) {
												$cls = ($i == $page) ? 'current' : '';
												echo '<li><a class="page-numbers '.$cls.'" href="?'.($cate_id ? $cate_id : '').'page='.$i.'">'.$i.'</a></li>';
												}
											} else {
												$middle = $max_visible - 2; // reserve slots for first and last
												$start = max(2, $page - floor($middle / 2));
												$end = min($total_pages - 1, $start + $middle - 1);
												if (($end - $start + 1) < $middle) {
												$start = max(2, $end - $middle + 1);
												}
												// first page
												echo '<li><a class="page-numbers '.($page==1?'current':'').'" href="?'.($cate_id ? $cate_id : '').'page=1">1</a></li>';
												// left ellipsis
												if ($start > 2) {
												echo '<li><span class="dots text-primary">. &nbsp;.&nbsp; .</span></li>';
												}
												// middle range
												for ($i = $start; $i <= $end; $i++) {
												echo '<li><a class="page-numbers '.($i==$page?'current':'').'" href="?'.($cate_id ? $cate_id : '').'page='.$i.'">'.$i.'</a></li>';
												}
												// right ellipsis
												if ($end < $total_pages - 1) {
												echo '<li><span class="dots text-primary">. &nbsp;.&nbsp; .</span></li>';
												}
												// last page
												echo '<li><a class="page-numbers '.($page==$total_pages?'current':'').'" href="?'.($cate_id ? $cate_id : '').'page='.$total_pages.'">'.$total_pages.'</a></li>';
											}
											// Next
											if ($page < $total_pages) {
												echo '<li><a class="next page-numbers" href="?'.($cate_id ? $cate_id : '').'page='.($page+1).'">&gt;</a></li>';
											}
										}
									?>
								</ul>
							</div>
						</div>
						<!-- RIGHT SIDEBAR -->
						<!-- <div class="col-lg-4">
							<div class="tj-sidebar-widget widget-feature-item wow fadeInUp" data-wow-delay=".3s" style="padding: 0px !important;">
								<div class="feature-box">
									<div class="feature-content">
										<h2 class="title">Modern</h2>
										<span>Home Makeover</span>
										<a class="read-more feature-contact" href="tel:8321890640">
										<i class="tji-phone-3"></i>
										<span>+8 (321) 890-640</span>
										</a>
									</div>
									<div class="feature-images" style="margin-bottom: 20px !important;">
										<img src="<?php echo $rightBanner[0]['values']['banner1'] ? $IMAGE_URL. $rightBanner[0]['values']['banner1'] : './assets/images/service/service-ad.webp'; ?>" alt="">
									</div>
								</div>
							</div>

							<div class="tj-sidebar-widget widget-feature-item wow fadeInUp" data-wow-delay=".3s" style="padding: 0px !important;">
								<div class="feature-box">
									<div class="feature-content">
										<h2 class="title">Modern</h2>
										<span>Home Makeover</span>
										<a class="read-more feature-contact" href="tel:8321890640">
										<i class="tji-phone-3"></i>
										<span>+8 (321) 890-640</span>
										</a>
									</div>
									<div class="feature-images" style="margin-bottom: 20px !important;">
										<img src="<?php echo $rightBanner[0]['values']['banner2'] ? $IMAGE_URL. $rightBanner[0]['values']['banner2'] : './assets/images/product/pp5.png'; ?>" alt="">
									</div>
								</div>
							</div>
						</div> -->
						<div class="col-lg-4">
							<div class="cv-box shadow-sm">
								<img src="<?php echo $rightBanner[0]['values']['banner1'] ? $IMAGE_URL. $rightBanner[0]['values']['banner1'] : './assets/images/service/service-ad.webp'; ?>" alt="">
							</div>
							<div class="cv-box shadow-sm mt-4">
								<img src="<?php echo $rightBanner[0]['values']['banner2'] ? $IMAGE_URL. $rightBanner[0]['values']['banner2'] : './assets/images/product/pp5.png'; ?>" alt="">
							</div>
						</div>

					</div>
				</div>
			</section>
			<!-- end: Project Section -->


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
