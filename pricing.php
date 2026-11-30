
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
						<div class="col-xl-4 col-md-6">
							<div class="pricing-box wow fadeInUp" data-wow-delay=".5s">
								    <!-- 🖼️ Image before header -->
								<!-- Added image -->
								<div class="pricing-image mb-3 text-center">
								   <img src="./assets/images/service/doc01.png" alt="Basic Plan" class="img-fluid rounded">
								</div>
								<div class="pricing-header">
									<h4 class="package-name">Hamdard Products</h4>
									<div class="package-desc">
									<p>Worldbest Products we offer...</p>
									</div>
									<div class="pricing-btn mt-2">
										<a class="text-btn" href="http://157.245.155.94/hamdard-demo/product">
											<span class="btn-text"><span>Explore the Service</span></span>
											<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
										</a>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-4 col-md-6">
							<div class="pricing-box active wow fadeInUp" data-wow-delay=".7s"><!-- Added image -->
								<div class="pricing-image mb-3 text-center">
								   <img src="/assets/images/service/doc01.png" alt="Basic Plan" class="img-fluid rounded">
								</div>
								<div class="pricing-header">
									<h4 class="package-name">Hamdard HealthCare</h4>
									<div class="package-desc">
									<p>24x7 Healthcare service...</p>
									</div>
									<div class="pricing-btn mt-2">
									<a class="text-btn" href="http://157.245.155.94/hamdard-demo/healthcare-center">
										<span class="btn-text"><span>Explore the Service</span></span>
										<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
									</a>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-4 col-md-6">
							<div class="pricing-box wow fadeInUp" data-wow-delay=".9s">
																<!-- Added image -->
								<div class="pricing-image mb-3 text-center">
								   <img src="./assets/images/service/doc01.png" alt="Basic Plan" class="img-fluid rounded">
								</div>
								<div class="pricing-header">
									<h4 class="package-name">Hamdard Physician</h4>
									<div class="package-desc">
									<p>Qualified Physicians are serving...</p>
									</div>
									<div class="pricing-btn mt-2">
									<a class="text-btn" href="http://157.245.155.94/hamdard-demo/Physician">
										<span class="btn-text"><span>Explore the Service</span></span>
										<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
									</a>
									</div>
								</div>
							</div>
						</div>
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
