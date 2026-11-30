
<!doctype html>
<html class="no-js" lang="en">
<head>
    <?php include("layouts/head.php"); ?>
	<style>
		.pricing-image img {
			border-radius: 10px;
			width: 100%;
			height: auto;
			object-fit: cover;
		}

		/* Active (selected) look */
		.pricing-box.active {
			border-color: #2e7d32;
			box-shadow: 0 0 10px rgba(46, 125, 50, 0.3);
			transform: translateY(-3px);
		}
    </style>
</head>
<body>

  <?php include("layouts/header.php"); ?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
         <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


			<!-- start: Pricing Section -->
			<section class="tj-pricing-section-2 section-gap">
				<div class="container">
					<div class="row">
						<div class="col-12">
							<div class="sec-heading text-center">
								<span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-box"></i>Hamdard Services</span>
								<h2 class="sec-title title-anim">Our Services <span>for Everyone</span></h2>
							</div>
						</div>
					</div>
					<div class="row row-gap-4">
						<?php foreach ($offer_services[0]['values']['items'] as $offer): ?>
							<div class="col-xl-3 col-md-6">
								<div class="pricing-box wow fadeInUp" data-wow-delay=".5s">
									<div class="pricing-image mb-3 text-center">
										<img src="<?= $IMAGE_URL . $offer['logo']; ?>" alt="<?= $offer['title']; ?>" class="img-fluid rounded">
									</div>
									<div class="pricing-header">
										<h4 class="package-name"><?= $offer['title']; ?></h4>
										<div class="package-desc">
											<p><?= $offer['shortDetails']; ?></p>
										</div>
										<div class="pricing-btn mt-2">
											<a class="text-btn" href="./<?= $offer['url']; ?>">
												<span class="btn-text"><span>Explore the Service</span></span>
												<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
											</a>
										</div>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<!-- end: Pricing Section -->

            <?php include("layouts/footer-top-banner.php"); ?>
         </main>

      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const boxes = document.querySelectorAll(".pricing-box");

  boxes.forEach(box => {
    box.addEventListener("click", () => {
      // Remove active from all boxes
      boxes.forEach(b => b.classList.remove("active"));
      // Add to clicked box
      box.classList.add("active");
    });
  });
});
</script>
    </div>
  </div>

  <?php include("layouts/script.php"); ?>
</body>
</html>
