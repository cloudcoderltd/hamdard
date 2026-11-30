
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>

  <style>
	/* product featured slide */

		.map {
			position: relative;
		}
		#hamdard-lives {
			background: linear-gradient(to bottom, #f4fdf8, #e2f8e7);
			padding: 60px 0;
			font-family: "Poppins", sans-serif;
		}
		#hamdard-lives .container {
			margin: 0 auto;
			text-align: center;
		}
		#hamdard-lives h2 {
			color: #1b5e20;
			font-size: 28px;
			font-weight: 700;
			margin-bottom: 10px;
		}
		#hamdard-lives .intro {
			color: #333;
			font-size: 15px;
			max-width: 850px;
			margin: 0 auto 50px;
			line-height: 1.6;
		}
		.event-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
			gap: 30px;
		}
		.event-card {
			background: #fff;
			border-radius: 12px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.05);
			display: flex;
			align-items: center;
			overflow: hidden;
			text-align: left;
			transition: transform 0.3s ease, box-shadow 0.3s ease;
		}
		.event-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 4px 12px rgba(0,0,0,0.08);
		}
		.event-card img {
			width: 40%;
			height: 100%;
			object-fit: cover;
		}
		.event-content {
			padding: 25px;
			flex: 1;
		}
		.event-content h3 {
			font-size: 17px;
			font-weight: 600;
			color: #1b5e20;
			margin-bottom: 10px;
		}
		.event-content p {
			font-size: 14px;
			color: #555;
			line-height: 1.6;
			margin-bottom: 15px;
		}
		.event-content a {
			color: #2e7d32;
			font-size: 14px;
			font-weight: 600;
			text-decoration: none;
		}
		/* @media (max-width: 768px) {
			.event-card {
				flex-direction: column;
			}
			.event-card img {
				width: 100%;
				height: 200px;
			}
		} */
			@media (max-width: 768px) {

    /* Fix grid for small screens */
    .event-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    /* Stack image and content */
    .event-card {
        flex-direction: column;
    }

    /* Make image full width and proportional */
    .event-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    /* Reduce padding for mobile */
    .event-content {
        padding: 18px;
    }

    /* Adjust text sizes for small screens */
    .event-content h3 {
        font-size: 16px;
    }

    .event-content p {
        font-size: 13px;
    }

    .event-content a {
        font-size: 13px;
    }
}
		#hamdard-gallery {
			background: #ffffff;
			padding: 40px 0;
		}
		.gallery-container {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
			gap: 10px;
			/* max-width: 1200px; */
			margin: 0 auto;
			overflow: hidden;
		}
		.gallery-container img {
			width: 100%;
			height: 220px;
			object-fit: cover;
			border-radius: 8px;
			transition: transform 0.3s ease, box-shadow 0.3s ease;
		}
		.gallery-container img:hover {
			transform: scale(1.03);
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
		}
		@media (max-width: 768px) {
		.gallery-container img {
			height: 180px;
		}
		}
		#branch-location {
			background: linear-gradient(to bottom, #f4fdf8, #e2f8e7);
			padding: 80px 0;
			font-family: "Poppins", sans-serif;
		}
		#branch-location .container {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 200px;
			flex-wrap: wrap;
			/* max-width: 1100px; */
			margin: 0 auto;
		}
		#branch-location .map img {
			width: 600px;
			max-width: 100%;
			height: auto;
		}
		#branch-location .info {
			text-align: center;
		}
		#branch-location .icon {
			margin-bottom: 25px;
		}
		#branch-location .icon i {
			color: #000;
			font-size: 38px;
			margin: 0 4px;
		}
		.branch-btn {
			background: #2e7d32;
			color: #fff;
			border: none;
			padding: 12px 40px;
			border-radius: 5px;
			font-size: 18px;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.3s ease;
		}
		.branch-btn:hover {
			background: #256628;
		}
		@media (max-width: 768px) {
		#branch-location .container {
			flex-direction: column;
			gap: 40px;
		}
		.branch-btn {
			font-size: 16px;
			padding: 10px 30px;
		}
		}
		#export-area {
			/* background: linear-gradient(to bottom, #f4fdf8, #e2f8e7); */
			padding: 80px 0;
			font-family: "Poppins", sans-serif;
			padding-top: 0px;
		}
		.export-box {
			/* background: #fff; */
			/* border-radius: 12px; */
			/* border: 1px solid #d0e8d5; */
			/* box-shadow: 0 2px 8px rgba(0,0,0,0.05); */
			/* max-width: 900px; */
			margin: 0 auto;
			text-align: center;
			padding: 40px 30px;
			padding-bottom: 0px !important;
		}
		.export-box h2 {
			font-size: 20px;
			font-weight: 700;
			color: #000;
			margin-bottom: 15px;
		}
		.export-box p {
			font-size: 15px;
			color: #444;
			line-height: 1.6;
			margin-bottom: 25px;
		}
		/* .flags {
			display: flex;
			justify-content: center;
			flex-wrap: wrap;
			gap: 20px;
		}
		.flags img {
			width: 60px;
			height: 40px;
			object-fit: cover;
			border-radius: 4px;
			border: 1px solid #ccc;
			transition: transform 0.3s ease;
		}
		.flags img:hover {
			transform: scale(1.1);
		} */
		#slider-container {
			overflow: hidden;
			width: 1325px;          /* exactly 5 * (220 + 16) roughly */
			margin: auto;
			background: #f9fff900;
			border-radius: 15px;
		}
		#slider-track {
			display: flex;
			transition: transform 0.8s ease-in-out;
			will-change: transform;
		}
		.product {
			background: #fff;
			border-radius: 12px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.05);
			width: 250px;
			margin: 0 8px;
			padding: 15px;
			text-align: center;
			flex-shrink: 0;
		}
		.product img {
			width: 100%;
			height: 160px;
			object-fit: contain;
		}
		.product h3 {
			font-size: 14px;
			font-weight: 600;
			margin: 10px 0 5px;
		}
		.product .rating {
		color: #f4b400;
		}
		.tag {
			display: inline-block;
			font-size: 12px;
			padding: 3px 8px;
			border-radius: 5px;
			margin-bottom: 10px;
		}

		/* product featured ends */

		    /* ===== IMAGE GRID ===== */
		.career-images img {
		border-radius: 10px;
		width: 100%;
		height: 200px;
		object-fit: cover;
		transition: 0.3s ease;
		}

		.career-images img:hover {
		transform: scale(1.03);
		}
		.client-logo {
			width: 60px;
			height: 40px;
			margin: 0 auto;
			text-align: center;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
		}

		.client-logo img {
			max-width: 100%;
			/* max-height: 100px; */
			object-fit: contain;
		}

		.flag-name {
			margin-top: 8px;
			font-size: 14px;
			font-weight: 600;
		}

		.faq-img-stack {
		position: relative;
		width: 100%;
		/* max-width: 430px; */
		margin: 0 auto;
		}

		.faq-img-stack img {
		width: 100%;
		border-radius: 10px;
		box-shadow: 0 10px 20px rgba(0,0,0,0.1);
		object-fit: cover;
		}

		.faq-img-stack .img-front {
		position: absolute;
		top: 205px;
		right: -85px;
		width: 70%;
		z-index: 2;
		border: 5px solid #fff;
		}

		.faq-img-stack .img-back {
		position: relative;
		z-index: 1;
		width: 80%;
		}

		.tj-banner-section {
		position: relative;
		overflow: hidden;
		}

		.banner-slider {
			position: relative;
			width: 100%;
			height: 100vh;
		}

		.banner-slide {
			position: absolute;
			top: 0;
			left: 100%;
			width: 100%;
			height: 100%;
			background-size: cover;
			background-position: center;
			transition: all 1s ease-in-out;
			opacity: 0;
		}

		.banner-slide.active {
			left: 0;
			opacity: 1;
		}

		.overlay-text {
			position: absolute;
			top: 35%;
			left: 8%;
			transform: translateY(-50%);
			color: #fff;
			max-width: 600px;
			opacity: 0;
		}

		.overlay-text h2 {
			font-size: 54px;
			margin-bottom: 20px;
			line-height: 1.2;
			font-weight: 700;
		}

		.overlay-text p {
			font-size: 20px;
			line-height: 1.6;
		}

		/* === Animation: Slide from Right === */
		@keyframes slideInFromRight {
		from {
			opacity: 0;
			transform: translate(120px, -50%);
		}
		to {
			opacity: 1;
			transform: translate(0, -50%);
		}
		}

		.animate-slide {
			animation: slideInFromRight 1s ease forwards;
		}

		/* === Scroll Down styling === */
		.banner-scroll {
			position: absolute;
			bottom: 30px;
			left: 50%;
			transform: translateX(-50%);
			text-align: center;
			z-index: 5;
		}

		.scroll-down {
			color: #fff;
			text-decoration: none;
			font-size: 16px;
			opacity: 0.9;
		}

		.scroll-down span {
			display: block;
			margin-bottom: 5px;
		}

		.header-button {
			display: flex;
			flex-direction: column; /* stack vertically */
			align-items: center;    /* center horizontally */
			gap: 12px;               /* space between image and button */
		}

		.header-button img {
			display: block;
		}

		.banner-head {
			color: #00984A; /* white text */
			/* background: rgba(0, 0, 0, 0.21); */
			padding: 15px 0px;
			border-radius: 8px;
			display: inline-block;
			font-weight: 600;
			font-size: 1.8rem;
			line-height: 1.4;
		}

		.banner-para {
			color: #fff; /* soft gold tone for contrast */
			background: rgba(0, 0, 0, 0.5);
			padding: 8px 16px;
			border-radius: 5px;
			display: inline-block;
			margin-top: 10px;
			font-size: 1.1rem;
			/* font-style: italic; */
		}
	</style>
	<style>
		/* Force the faq/accordion items and buttons to use full width
		   and avoid unexpected 20% widths from theme CSS */
		.accordion.tj-faq,
		.accordion.tj-faq .accordion-item {
			/* display: block !important; */
			width: 100% !important;
			margin-bottom: 20px;
			padding: 0 30px;
			border-radius: 8px;
			border: 0;
			position: relative;
		}
		.accordion.tj-faq .faq-title {
			font-size: 18px;
				text-align: start;
				color: var(--tj-color-heading-primary);
				font-family: var(--tj-ff-heading);
				font-weight: var(--tj-fw-sbold);
				padding: 27px 60px 27px 0;
				width: 100%;
				position: relative;
				z-index: 2;
				-webkit-transition: none;
				transition: none;
		}
		@media (max-width: 768px) {
			.banner-slider {
				/* position: relative;
				width: 100%; */
				height: 50vh;
				margin-top: 15vh;
			}
			.overlay-text  {
				left : 2%;
				padding-left: 0px;
				top : 50%;
			}
			.banner-head {
				padding: 15px 0px;
			}
			.overlay-text h2 {
				font-size: 28px;
			}
			
			.faq-img-stack .img-front {
				top: 20px;
				right: -20px;
			}
		}
/* Make the row a flex container and align items stretch */
/* Make row flex so columns are equal height */
@media (min-width: 992px) {
    .row.custom-equal-height {
        display: flex;
        align-items: stretch;
    }

    .row.custom-equal-height > [class*="col-"] {
        display: flex;
        flex-direction: column;
    }

    /* Push about-bottom-area to bottom */
    .about-content-area {
        display: flex;
        flex-direction: column;
		margin-bottom : 15px;
    }

    .about-bottom-area {
        margin-top: auto;
    }
}

/* Make the inner content fill the column height */
/* .about-img-area,
.about-content-area {
    flex: 1 1 auto;
} */

.about-bottom-area {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
}


/* Desktop layout */
.about-bottom-area .client-review-cont {
    flex: 1;               /* Equal width */
    max-width: 65%;
    display: flex;
    flex-direction: column;
}
.about-bottom-area .video-img {
    flex: 1;               /* Equal width */
    max-width: 35%;
    display: flex;
    flex-direction: column;
}

/* Make image fill full height */
.about-bottom-area .video-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;     /* Keeps image ratio */
}

/* Mobile layout */
@media (max-width: 768px) {
    .about-bottom-area {
        flex-direction: column;
    }

    .about-bottom-area .client-review-cont,
    .about-bottom-area .video-img {
        max-width: 100%;
    }

    .about-bottom-area .client-review-cont {
        margin-bottom: 30px;
    }
} */
.vision-row{
    display:flex;
    align-items:stretch;
}
.h6-about-img{
    height:96%;
    display:flex;
    flex-direction:column;
}

.h6-about-img .about-img{
    height:100%;
}

/* .h6-about-img .about-img img{
    height:100%;
    width:auto;        
    max-width:100%;   
    object-fit:cover;
} */
.h6-about-img .about-img img{
    height:100%;
    width:100%;
    object-fit:fill;
}
	</style>
</head>
<body>

	<?php include("layouts/header.php"); ?>
	<?php include("Controllers/Home.php"); ?>

	<div id="smooth-wrapper">
		<div id="smooth-content">
		<main id="primary" class="site-main">
			<div class="space-for-header"></div>

			<!-- start: Banner Section -->
			<section class="tj-banner-section section-gap-x">
				<div class="banner-slider">
					<?php foreach ($banners['slides'] as $banner): if (!$banner['photo']) {
						continue;
					}
					?>
						<div class="banner-slide active" style="background-image: url('<?php echo $IMAGE_URL.$banner['photo']; ?>');">
							<div class="overlay-text animate-slide">
								<h2 class= "banner-head"><?php echo $banner['title']; ?></h2>
								<p class= "banner-para"><?php echo $banner['shortDetails']; ?></p>
							</div>
						</div>
					<?php endforeach; ?>
					<!-- Add more slides here -->
				</div>
			</section>
			<!-- end: Banner Section -->

			<!-- start: Certificate Section -->
			<section class="h5-about section-gap-x" style="padding: 10px !important; background-color: #42575b00 !important">
				<div class="container" style="max-width: 100% !important">
					<div class="row">
					<!-- <div class="col-12"> -->
						<div class="swiper client-slider client-slider-3">
							<div class="swiper-wrapper">
								<?php foreach ($certifications['items'] as $certification): ?>
									<div class="swiper-slide client-item h5-client-item">
									<div class="client-logo">
									<img src="<?php echo $IMAGE_URL.$certification['logo']; ?>" alt="<?php echo htmlspecialchars($certification['title']); ?>">
									</div>
								</div>
								<?php endforeach; ?>
							</div>
						</div>
					<!-- </div> -->
					</div>
				</div>
			</section>
			<!-- end: Certificate Section -->

			<!-- start: Vision Section -->
			<section class="tj-about-section h6-about section-gap section-gap-x" style="padding: 10px !important; background-color: #42575b00 !important">
				<div class="container">
					<div class="team-details__content">
							<h2 class=" text-center mb-4 wow fadeInUp" style="color:#1b5e20; font-size:48px; font-weight:1000; margin-bottom:10px;">Our Vision</h2>
					</div>
					<div class="row vision-row">
						<div class="col-xl-6 col-lg-6">
							<div class="about-content-area  h6-about-content  style-1 wow fadeInLeft" data-wow-delay=".2s">
								<div class="sec-heading style-2 style-6">
									<h2 class="sec-title title-anim" style="color: #00984a;"><?php	echo $vision['title']; ?>
									</h2>
									<p class="desc  wow fadeInUp" data-wow-delay=".8s" style="color: #000;"><?php echo $vision['details']; ?></p>
								</div>
								<div class="btn-area wow fadeInUp" data-wow-delay=".8s">
									<a class="tj-primary-btn" href="./about">
									<span class="btn-text"><span>Know More Us</span></span>
									<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
									</a>
								</div>
								<div class="accordion tj-faq style-2 mt-4" id="faqTwo">
									<?php foreach ($home_questionAnswer['items'] as $index => $item): if (!$item['question'] || !$item['answer']) continue; if ($index>=5)break;?>
										<div class="accordion-item <?php echo $index === 0 ? 'active' : ''; ?> wow fadeInUp" data-wow-delay=".3s">
											<button class="faq-title <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo-<?php echo $index + 1; ?>"
											aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"><?php echo $item['question']; ?></button>
											<div id="faqTwo-<?php echo $index + 1; ?>" class="collapse <?php echo $index === 0 ? 'show' : ''; ?>" data-bs-parent="#faqTwo">
												<div class="accordion-body faq-text">
													<p><?php echo $item['answer']; ?></p>
												</div>
											</div>
										</div>
									<?php endforeach; ?>
									<!-- <div class="accordion-item active wow fadeInUp" data-wow-delay=".3s">
										<button class=" faq-title" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo-1"
										aria-expanded="true">To preserve</button>
										<div id="faqTwo-1" class="collapse show" data-bs-parent="#faqTwo">
											<div class="accordion-body faq-text">
												<p>To preserve & promote the Eastern System of Medicine as a science. </p>
											</div>
										</div>
									</div>
									<div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
										<button class="faq-title collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#faqTwo-2" aria-expanded="false">To establish</button>
										<div id="faqTwo-2" class="collapse" data-bs-parent="#faqTwo">
											<div class="accordion-body faq-text">
												<p></p>
											</div>
										</div>
									</div>
									<div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
										<button class="faq-title collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#faqTwo-3" aria-expanded="false">To supply</button>
										<div id="faqTwo-3" class="collapse" data-bs-parent="#faqTwo">
											<div class="accordion-body faq-text">
												<p></p>
											</div>
										</div>
									</div>
									<div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
										<button class="faq-title collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#faqTwo-4" aria-expanded="false">To teach</button>
										<div id="faqTwo-4" class="collapse" data-bs-parent="#faqTwo">
											<div class="accordion-body faq-text">
												<p></p>
											</div>
										</div>
									</div>
									<div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
										<button class="faq-title collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#faqTwo-5" aria-expanded="false">To serve</button>
										<div id="faqTwo-5" class="collapse" data-bs-parent="#faqTwo">
											<div class="accordion-body faq-text">
												<p>To serve the people selflessly.</p>
											</div>
										</div>
									</div> -->
								</div>
							</div>
						</div>
						<div class="col-xl-6 col-lg-6">
							<div class="about-img-area h6-about-img wow fadeInLeft" data-wow-delay=".2s">
								<div class="about-img overflow-hidden  wow fadeInRight" data-wow-delay=".8s">
									<img data-speed=".8" src="<?php echo $IMAGE_URL . $vision['thumbnail'][0]['image']; ?>" alt="">
								</div>
								<div class="box-area h6-about-box  ">
									<div class="customers-box wow fadeInUp" data-wow-delay="1s">
										<div class="customers">
											<ul>
												<li class="wow fadeInLeft" data-wow-delay=".5s"><img
													src="<?php echo $IMAGE_URL . $vision['thumbnail'][1]['image']; ?>" alt=""></li>
												<li class="wow fadeInLeft" data-wow-delay=".6s"><img
													src="<?php echo $IMAGE_URL . $vision['thumbnail'][2]['image']; ?>" alt=""></li>
												<li class="wow fadeInLeft" data-wow-delay=".7s"><img
													src="<?php echo $IMAGE_URL . $vision['thumbnail'][3]['image']; ?>" alt=""></li>
												<li class="wow fadeInLeft" data-wow-delay=".8s"><span><i class="tji-plus"></i></span></li>
											</ul>
										</div>
										<h5 class="customers-text wow fadeInUp" data-wow-delay=".5s">We have 100000+ happy client.</h5>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- <div class="bg-shape-1">
					<img src="assets/images/shape/pattern-2.svg" alt="">
				</div>
				<div class="bg-shape-2">
					<img src="assets/images/shape/pattern-3.svg" alt="">
				</div>
				<div class="bg-shape-3">
					<img src="assets/images/shape/shape-blur.svg" alt="">
				</div> -->
			</section>
			<!-- end: Vision Section -->

			<!-- start: About Section -->
			<section class="tj-about-section section-gap" style="padding-top: 60px;">
				<div class="container">
					<div class="row custom-equal-height">
						<div class="col-xl-6 col-lg-6 order-lg-1 order-2">
							<div class="about-img-area wow fadeInLeft" data-wow-delay=".2s">
								<div class="about-img overflow-hidden">
									<img data-speed="0.8" src="<?php echo $IMAGE_URL . $founder_message	['banner']; ?>" alt="">
								</div>
								<!-- <div class="box-area">
									<div class="experience-box wow fadeInUp" data-wow-delay=".3s">
									<H3><span class="sub-title"><H3>Experiences</H3></span>
									<div class="customers-number">50+</div>
									<h6 class="customers-text">Decades of Experience, Endless Innovation</h6>
									</div>
								</div> -->
							</div>
						</div>
						<div class="col-xl-6 col-lg-6 order-lg-2 order-1">
							<div class="about-content-area style-1 wow fadeInLeft" data-wow-delay=".2s" style="min-height: 0px !important">
								<div class="sec-heading">
									<h2 class="sec-title title-anim">The man behind the success of <span>Modern Hamdard</span>
									</h2>
								</div>
								<div class="wow fadeInUp" data-wow-delay=".5s">
									<a class="text-btn" href="./leader-details?id=694537bae2ca496010bb15d2">
									<span class="btn-text"><span>Know More</span></span>
									<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
									</a>
								</div>
							</div>
							<div class="about-bottom-area">
								<div class="client-review-cont wow fadeInUp" data-wow-delay=".7s">
									<p><?php echo $founder_message['details']; ?></p>
									<div class="client-info-area">
									<div class="client-info">
										<h6 class="title"><?php echo $founder_message['name']; ?></h6>
										<span class="designation">Managing Director and Chief Mutawalli</span>
									</div>
									<span class="quote-icon"><i class="tji-quote"></i></span>
									</div>
								</div>
								<div class="video-img  wow fadeInUp" data-wow-delay=".9s">
									<img src="<?php echo $IMAGE_URL . $founder_message['thumbnail']; ?>" alt="">
									<a class="video-btn video-popup" data-autoplay="true" data-vbtype="video" data-maxwidth="1200px"
									href="<?php echo $founder_message['videoUrl'] ?? 'https://www.youtube.com/watch?v=MLpWrANjFbI&amp;ab_channel=eidelchteinadvogados'; ?>">
									<span><i class="tji-play"></i></span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- end: About Section -->
			
			<section id="what-we-offer" style="background:linear-gradient(to bottom,#f4fdf8,#e2f8e7); padding:20px 0px;">
				<div style="max-width:1000px; margin:0 auto; text-align:center;">
					<!-- Section Title -->
					<h2 style="color:#1b5e20; font-size:28px; font-weight:700; margin-bottom:10px;">What We Offer</h2>
					<p style="color:#333; font-size:15px; max-width:800px; margin:0 auto 50px; line-height:1.6;">
						Hamdard has an unwavering belief that man's quest for knowledge would one day, result in man's conquest of nature promising to the mankind a happier world and a society, free of disease, infirmity, superstition, illiteracy and poverty.
					</p>
					<!-- Three Offer Cards -->
					<div style="display:flex; flex-wrap:wrap; justify-content:center; gap:40px;">
						<?php foreach ($what_we_offers['items'] as $offer) { ?>
							<div style="flex:1 1 220px; max-width:240px; background:#fff; border-radius:12px; padding:25px; box-shadow:0 2px 8px rgba(0,0,0,0.05); text-align:center;">
								<div style="background:#e8f7ee; border-radius:50%; width:150px; height:150px; margin:0 auto 20px; display:flex; align-items:center; justify-content:center;">
									<img style="border-radius:50%; width:150px; height:150px;" src="<?= $IMAGE_URL . $offer['logo'] ?>" alt="<?= $offer['title'] ?>" style="width:80px;">
								</div>
								<h3 style="font-size:17px; font-weight:600; margin-bottom:8px;"><?= $offer['title']; ?></h3>
								<p style="font-size:14px; color:#555; margin-bottom:20px;"><?= $offer['shortDetails']; ?></p>
								<a href="<?= './'. $offer['url'] ?>" style="background:#2e7d32; color:#fff; padding:10px 20px; border-radius:5px; text-decoration:none; font-size:14px;">View More</a>
							</div>
						<?php } ?>
					</div>
				</div>
			</section>
			<!-- Featured Products Section -->
			<section id="featured-products" style="background:linear-gradient(to bottom,#f4fdf8,#e2f8e7); padding:60px 0;">
				<div style=" margin:0 auto; text-align:center;">
					<!-- Section Header -->
					<h2 style="color:#1b5e20; font-size:28px; font-weight:700; margin-bottom:10px;">Featured Products</h2>
					<p style="color:#333; font-size:15px; max-width:850px; margin:0 auto 50px; line-height:1.6;">
					The word "Hamdard" belongs to the Persian language which is a combination of "Ham" and "Dard".
					"Ham" means a companion and "Dard" means pain. Hamdard thus means a companion in pain.
					Such a person is one who deeply compassionate with someone in anguish.
					</p>
					<!-- Product Slider Wrapper -->
					<div id="slider-container">
						<div id="slider-track">
							<?php foreach ($home_products as $product) { ?>
								<div class="product">
									<span class="tag" style="background:#a5d6a7; color:#1b5e20;"><?php echo $product['category']['name']; ?></span>
									<a href="./product-details?id=<?php echo $product['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $product['title']), '-')); ?>"><img src="<?php echo $IMAGE_URL . $product['thumbnail']; ?>" alt="<?php echo $product['title']; ?>"> </a>
									<a href="./product-details?id=<?php echo $product['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $product['title']), '-')); ?>"><h3><?php echo $product['title']; ?></h3></a>
									<?php if ($product['priceHide'] == 0) { ?>
										<p>৳ <?php echo $product['price']; ?></p>
									<?php } ?>
									<?php
										$rating = isset($product['review']) ? (int)$product['review'] : 0;
										$fullStars = str_repeat('★', $rating);
										$emptyStars = str_repeat('☆', 5 - $rating);
									?>
									<p class="rating"><?php echo $fullStars . $emptyStars; ?></p>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</section>

			<section id="hamdard-lives">
				<div class="container">
					<h2>How Hamdard Changed Lives Naturally</h2>
					<p class="intro">
					The word "Hamdard" belongs to the Persian language which is a combination of "Ham" and "Dard".
					"Ham" means a companion and "Dard" means pain. Hamdard thus means a companion in pain.
					Such a person is one who deeply compassionate with someone in anguish.
					</p>
					<div class="event-grid">
						<?php foreach ($home_blogs as $blog): ?>
							<div class="event-card">
								<img src="<?php echo $IMAGE_URL . $blog['thumbnail']; ?>" alt="<?= $blog['title']; ?>">
								<div class="event-content">
									<h3><?= $blog['title']; ?></h3>
									<p><?= $blog['frontDescription']; ?></p>
									<a href="./blog-details?id=<?= $blog['_id']; ?>">Read More →</a>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section id="hamdard-lives">
				<div class="container">
					<!-- 2️⃣ Image Grid -->
					<div class="row g-3 career-images mb-5">
						<div class="text-center">
							<h2><?= $home_gallery['title'] ?></h2>
							<p class="intro">
								<?= $home_gallery['description'] ?>
							</p>
						</div>
						<?php foreach ($gallery as $image): ?>
							
							<div class="col-6 col-md-4">
								<a href="./gallery-details?id=<?= $image['_id']; ?>">
									<img src="<?php echo $IMAGE_URL . $image['thumbnail']; ?>" alt="<?=$image['title']?>">
								</a>
							</div>

						<?php endforeach; ?>
						<!-- <div class="col-6 col-md-4"><img src="./assets/images/career/hp01.png" alt=""></div>
						<div class="col-6 col-md-4"><img src="./assets/images/career/hp02.png" alt=""></div>
						<div class="col-6 col-md-4"><img src="./assets/images/career/hp03.png" alt=""></div>
						<div class="col-6 col-md-4"><img src="./assets/images/career/hp04.png" alt=""></div>
						<div class="col-6 col-md-4"><img src="./assets/images/career/hp05.png" alt=""></div>
						<div class="col-6 col-md-4"><img src="./assets/images/career/hp06.png" alt=""></div> -->
					</div>
				</div>
			</section>



			<section id="branch-location">
				<div class="container">
					<div class="map">
						<img src="./assets/images/home/m1.png" alt="Bangladesh Map">
					</div>
					<!-- Right: Icon + Button -->
					<div class="header-button">
						<img src="./assets/images/icon.png" alt="Bangladesh Map" width="100px" height="100px">
						<a class="tj-primary-btn" href="./healthcare-center">
							<span class="btn-text"><span>Explore Our Healthcare</span></span>
							<span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
						</a>
					</div>

				</div>
			</section>

			<!-- start: Testimonial Section -->
			<section class="tj-testimonial-section-2 section-gap">
				<div class="container">
					<div class="row row-gap-3">
						<div class="col-lg-6">
							<div class="testimonial-wrapper wow fadeInUp" data-wow-delay=".5s">
								<div class="swiper testimonial-slider-2">
									<div class="swiper-wrapper">
										<?php foreach ($home_testimonials['comments'] as $testimonial): ?>
											<div class="swiper-slide">
												<div class="testimonial-item">
													<span class="quote-icon"><i class="tji-quote"></i></span>
													<div class="desc">
														<p><?php echo $testimonial['comment']; ?></p>
													</div>
													<div class="testimonial-author">
														<div class="author-inner">
															<div class="author-img">
																<img src="<?php echo $IMAGE_URL . $testimonial['photo']; ?>" alt="<?php echo htmlspecialchars($testimonial['name']); ?>">
															</div>
															<div class="author-header">
																<h4 class="title"><?php echo $testimonial['name']; ?></h4>
																<span class="designation"><?php echo $testimonial['designation']; ?></span>
															</div>
														</div>
													</div>
												</div>
											</div>
										<?php endforeach; ?>
									</div>
									<div class="swiper-pagination-area"></div>
								</div>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="testimonial-img-area wow fadeInUp" data-wow-delay=".3s">
							<div class="testimonial-img">
								<img data-speed=".8" src="<?php echo $IMAGE_URL . $home_testimonials['photo']; ?>" alt="">
								<div class="sec-heading style-2">
								<h2 class="sec-title text-anim"><?php echo $home_testimonials['title']; ?></h2>
								</div>
							</div>
							<div class="box-area">
								<div class="rating-box wow fadeInUp" data-wow-delay=".3s">
								<h2 class="title">4.9</h2>
								<div class="rating-area">
									<div class="star-ratings">
									<div class="fill-ratings" style="width: 100%">
										<span>★★★★★</span>
									</div>
									<div class="empty-ratings">
										<span>★★★★★</span>
									</div>
									</div>
								</div>
								<span class="rating-text">(80+ Clients Reviews)</span>
								</div>
							</div>
						</div>
					</div>

					</div>
				</div>
			</section>
			<!-- end: Testimonial Section -->

			<section id="export-area">
				<div class="container">
					<div class="export-box">
						<h2 style="color:#1b5e20; font-size:28px; font-weight:700; margin-bottom:10px;">Our Global Presence</h2>
						<p>
						At present we export our product to
						— all of these countries.
						</p>
						<div class="swiper client-slider client-slider-3">
							<div class="swiper-wrapper">
								<?php foreach ($home_flags['images'] as $country): ?>
									<div class="swiper-slide client-item h5-client-item">
										<div class="client-logo">
											<img src="<?php echo $IMAGE_URL.$country['image']; ?>" 
												alt="<?= $country['title']; ?>">
											<p class="flag-name"><?= $country['title']; ?></p>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>

					</div>
				</div>
			</section>

			<?php include("layouts/footer-top-banner.php"); ?>

		</main>

		<!-- start: Footer Section -->
		<?php include("layouts/footer.php"); ?>
		<!-- end: Footer Section -->

		</div>
	</div>

    <script>
	fetch("./assets/json/location.json")
		.then(res => res.json())
		.then(locations => {
			const map = document.querySelector(".map");

			locations.forEach(loc => {

				// Create indicator
				const indicator = document.createElement("div");
				indicator.classList.add("location-indicator");

				// Apply coordinates
				indicator.style.top = loc.top;
				indicator.style.insetInlineStart = loc.left;

				// Tooltip HTML
				indicator.innerHTML = `
					<div class="location-tooltip">
						<span>${loc.name}</span>
						<p>${loc.address}</p>
						<a href="tel:${loc.phone}">P: ${loc.phone}</a>
						<a href="mailto:${loc.email}">M: ${loc.email}</a>
					</div>
				`;

				// Add to map
				map.appendChild(indicator);
			});
	    }).catch(err => console.error("Error loading location.json:", err));


	</script>

	<script>
		const track = document.getElementById('slider-track');
		const products = track.children;
		const cardWidth = products[0].offsetWidth + 16; // width + margin gap
		let index = 0;

		setInterval(() => {
		// slide one card to left
		track.style.transition = 'transform 0.8s ease-in-out';
		track.style.transform = `translateX(-${cardWidth}px)`;

		// after transition completes
		setTimeout(() => {
			track.appendChild(products[0]); // move first to end
			track.style.transition = 'none';
			track.style.transform = 'translateX(0)';
		}, 800);
		}, 5000);


	</script>

	<!-- ======= Script ======= -->
	<script>
		let currentSlide = 0;
		const slides = document.querySelectorAll('.banner-slide');
		const totalSlides = slides.length;

		function showSlide(index) {
			slides.forEach((slide, i) => {
				slide.classList.remove('active');
				const text = slide.querySelector('.overlay-text');
				text.style.opacity = 0; // reset text
				if (i === index) {
				slide.classList.add('active');
				// restart text animation
				text.classList.remove('animate-slide');
				void text.offsetWidth; // reflow
				text.classList.add('animate-slide');
				}
			});
		}
		setInterval(() => {
		currentSlide = (currentSlide + 1) % totalSlides;
		showSlide(currentSlide);
		}, 5000);
	</script>

  <?php include("layouts/script.php"); ?>
</body>
</html>
