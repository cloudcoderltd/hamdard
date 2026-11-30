
<!doctype html>
<html class="no-js" lang="en">
<head>
    <?php include("layouts/head.php"); ?>
	<style>
		/* 🌿 HEALTH TAB STYLING */
		.health-section {
			margin: 40px auto;
		}

		.health-section .nav-tabs.tab-wrapper {
			display: flex;
			justify-content: center;
			align-items: stretch;
			/* background: linear-gradient(180deg, #b9e7c9 0%, #d8f3dc 100%); */
			border-radius: 12px;
			padding: 6px;
			border: none;
			gap: 10px;
		}

		.health-section .nav-tabs.tab-wrapper .nav-item {
			flex: 1;
		}

		.health-section .nav-tabs.tab-wrapper .nav-link.tab-btn {
			width: 100%;
			background: #028624;
			color: #fff;
			font-weight: 600;
			border-radius: 10px;
			border: none;
			padding: 10px 0;
			font-size: 14px;
			letter-spacing: 0.3px;
			text-align: center;
			transition: all 0.3s ease;
		}

		.health-section .nav-tabs.tab-wrapper .nav-link.tab-btn.active {
			background: #03C033;
			color: #fff;
			box-shadow: inset 0 0 4px rgba(255, 255, 255, 0.3);
		}

		.health-section .nav-tabs.tab-wrapper .nav-link.tab-btn:hover {
			background: #388e3c;
			color: #fff;
			transform: translateY(-1px);
		}

		.health-section .nav-tabs {
			border: none !important;
		}
		.health-section .nav-tabs .nav-link {
			border: none !important;
		}

		/* Fade animation for content */
		.health-section .tab-content > .tab-pane {
			animation: fadeIn 0.4s ease-in-out;
		}
		@keyframes fadeIn {
			from {opacity: 0; transform: translateY(5px);}
			to {opacity: 1; transform: translateY(0);}
		}

		/* 🩺 Tab content box */
		.health-section .tab-content {
			background: #e8f5e9;
			padding: 30px;
			border-radius: 12px;
			border: 1px solid #c8e6c9;
			margin-top: 15px;
		}

		/* 🧑‍⚕️ Review card */
		.review-box {
			background: #f7fff8;
			border: 1px solid #c8e6c9;
			border-radius: 12px;
			padding: 18px;
			display: flex;
			align-items: flex-start;
			gap: 15px;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
		}
		.review-box img {
			width: 55px;
			height: 55px;
			border-radius: 50%;
		}
		.review-content {
			flex: 1;
		}
		.review-stars {
			color: #2e7d32;
			font-size: 14px;
			margin-bottom: 5px;
		}
		.review-meta {
			font-weight: 600;
			color: #2e7d32;
		}
		.review-date {
			color: #6b6b6b;
			font-size: 14px;
			margin-left: 4px;
		}
		.review-text {
			font-size: 15px;
			color: #333;
		}

		/* ✍️ Comment form */
		.comment-wrapper {
			background: #e8f5e9;
			padding: 30px;
			border-radius: 12px;
			margin-top: 25px;
		}
		.comment-wrapper h3 {
			font-weight: 700;
			color: #1b5e20;
			margin-bottom: 20px;
		}
		.comment-wrapper label {
			font-weight: 500;
			margin-bottom: 5px;
			display: block;
			color: #1b5e20;
		}
		.comment-wrapper input,
		.comment-wrapper textarea {
			width: 100%;
			background: #f1faf3;
			border: 1px solid #c8e6c9;
			border-radius: 8px;
			padding: 10px;
			font-size: 14px;
			color: #333;
			transition: 0.3s;
		}
		.comment-wrapper input:focus,
		.comment-wrapper textarea:focus {
			border-color: #43a047;
			background: #ffffff;
			outline: none;
		}

		.comment-rating {
			display: flex;
			align-items: center;
			gap: 10px;
			margin-bottom: 20px;
		}
		.rating-stars {
			position: relative;
			display: inline-block;
			font-size: 22px;
			color: #c8e6c9;
		}
		.rating-stars .fill {
			color: #4caf50;
			position: absolute;
			top: 0;
			left: 0;
			overflow: hidden;
		}
		textarea {
			resize: vertical;
			min-height: 120px;
		}

		.submit-btn {
			background: #43a047;
			border: none;
			color: #fff;
			border-radius: 30px;
			padding: 10px 30px;
			font-weight: 600;
			transition: 0.3s ease;
		}
		.submit-btn:hover {
			background: #2e7d32;
		}
		.form-submit {
			text-align: right;
		}

		@media (max-width: 768px) {
			.review-box {flex-direction: column;}
		}
		.map-icon{
			bottom: 3.5rem !important;
		}
.comment-wrapper .rating-stars {
    display: inline-flex !important;
    gap: 6px !important;
    cursor: pointer !important;
}

.comment-wrapper .rating-stars span {
    font-size: 30px !important;
    color: #ccc !important;
    cursor: pointer !important;
    user-select: none !important;
    display: inline-block !important;
}

.comment-wrapper .rating-stars span.active {
    color: #f5b301 !important;
}
	</style>
</head>
<body>
	<?php
		$isLoggedIn = isset($_SESSION['user']);
		$token = $isLoggedIn ? $_SESSION['user']['token'] : '';
	?>
	<?php include("layouts/header.php"); ?>
	<?php include("Controllers/HealthCareDetails.php"); ?>
	<div id="smooth-wrapper">
		<div id="smooth-content">
			<main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


				<!-- start: Product Section -->
				<section class="tj-product-area section-gap">
					<div class="container">
						<div class="row">
							<div class="col-12">
								<div class="row section-bottom-gap product">
									<div class="col-xl-6 col-lg-6">
										<div class="team-details__img slidebar-stickiy wow fadeInUp" data-wow-delay=".1s">
											<?php
											    $main_image = $healthcare_details['thumbnail'] ? $IMAGE_URL . $healthcare_details['thumbnail'] : './assets/images/office/sp1001.png';
											?>
											<img id="mainImage" src="<?php echo $main_image; ?>" alt="Main Image" class="img-fluid" style="height: 500px !important;">
											<!-- Thumbnails -->
											<div class="team-thumbnails d-flex justify-content-between gap-2 mt-4">
												<?php
												$images = $healthcare_details['mainPhotos'] ?? [];
												$i=0;
												foreach ($images as $image) {
												    $image_url = $IMAGE_URL . $image;
													$i++;
													?>
													<div class="thumb-item">
														<img src="<?php echo $image_url; ?>" alt="Thumbnail <?php echo $i; ?>" data-large="<?php echo $image_url; ?>">
													</div>
												<?php } ?>
											</div>
										</div>
									</div>
									<div class="col-xl-6 col-lg-6">
										<div class="tj-product-details-wrapper">
											<h3 class="tj-product-details-title"><?php echo $healthcare_details['centerName']; ?></h3>
											<!-- price -->
											<div class="product-details__short-description">
												<p><?php echo nl2br(htmlspecialchars($healthcare_details['description'])); ?></p>
											</div>
											<!-- actions -->
											<div class="tj-product-details-query">
													<h6 class="tj-product-details-query-title">Branch Info</h6>
													<div class="tj-product-details-query-item d-flex">
													<span>Address </span> <div><?php echo $healthcare_details['address']; ?> &nbsp;<a target="_blank" href="<?php echo $healthcare_details['mapUrl']; ?>"  class="btn btn-sm btn-success ms-2">MAP</a></div>
													<!-- <p></p> -->
													</div>
													<div class="tj-product-details-query-item d-flex align-items-center">
													<span>Office Phone </span> <a href="tel:<?php echo $healthcare_details['mobileNumber1']; ?>"><?php echo $healthcare_details['mobileNumber1']; ?></a>,<a href="tel:<?php echo $healthcare_details['mobileNumber2']; ?>"><?php echo $healthcare_details['mobileNumber2']; ?></a>
													</div>
													<div class="tj-product-details-query-item d-flex align-items-center">
													<span>BM phone </span> <a href="tel:<?php echo $healthcare_details['bmPhone']; ?>"><?php echo $healthcare_details['bmPhone']; ?></a>
													</div>
											</div>
											<?php if (count($hd_doctors)>0) { ?>
												<div class="my-5">
													<h5 class="fw-bold mb-4">Get free Consultation from our Specialist</h5>
													<div class="row justify-content-center g-4">
														<?php $i=0; foreach ($hd_doctors as $doctor) { ?>
															<div class="col-md-6 col-sm-6">
																<div class="card doctor-card">
																	<div class="image-container">
																		<a href="./doctor-details?id=<?= $doctor['_id'] ?>"><img src="<?php echo $IMAGE_URL . $doctor['thumbnail']; ?>" alt="<?=$doctor['name']?>"></a>
																		<!-- <div class="stars">
																			<i class="fa-solid fa-star"></i>
																			<i class="fa-solid fa-star"></i>
																			<i class="fa-solid fa-star"></i>
																			<i class="fa-solid fa-star"></i>
																			<i class="fa-regular fa-star"></i>
																		</div> -->
																	</div>
																	<div class="doctor-info">
																		<a href="./doctor-details?id=<?= $doctor['_id'] ?>"><div class="doctor-name"><?=$doctor['name']?></div></a>
																		<div class="degree"><?=$doctor['degree']?></div>
																	</div>
																</div>
															</div>
														<?php
															$i++;
															if ($i==2) {
																break;
															}
															} ?>
													</div>
												</div>
											<?php } ?>
										</div>
									</div>
								</div>

								<div class="health-section">
									<!-- 🌿 TAB BUTTONS -->
									<ul class="nav nav-tabs tab-wrapper" id="healthTab" role="tablist">
										<!-- <li class="nav-item" role="presentation">
											<button class="nav-link tab-btn" id="avail-tab"
												data-bs-toggle="tab" data-bs-target="#avail" type="button" role="tab">
												Availability
											</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link tab-btn" id="appoint-tab"
												data-bs-toggle="tab" data-bs-target="#appoint" type="button" role="tab">
												Make Appointment
											</button>
										</li> -->
										<li class="nav-item" role="presentation">
											<button class="nav-link tab-btn active" id="reviews-tab"
												data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
												Reviews
											</button>
										</li>
									</ul>

									<!-- 🌿 TAB CONTENT -->
									<div class="tab-content" id="healthTabContent">
										<!-- Availability -->
										<!-- <div class="tab-pane fade" id="avail" role="tabpanel">
											<p>
												আমাদের এই হেলথ কেয়ার সেন্টারে দীর্ঘ ৫ বছর ধরে ফ্রী  মেডিক্যাল কনসাল্টেন্সি দেয়া হচ্ছে।
												পুরুষ ও মহিলা রোগীদের আলাদা ভাবে যত্ন সহকারে চিকিৎসা প্রদান করা হয়ে থাকে।
											</p>
											<p>
												আমাদের হেলথ কেয়ার সেন্টারটি সপ্তাহে ৭ দিন সকাল ৮টা  থেকে রাত ১০টা পর্যন্ত খোলা থাকে এবং হাকিম সাহেব বিকেল ৩টা  থেকে রাত ১০টা পর্যন্ত প্রতিদিন উপস্থিত থাকেন।
											</p>
										</div> -->
										<!-- Appointment -->
										<!-- <div class="tab-pane fade" id="appoint" role="tabpanel">
											<p>আপনার অ্যাপয়েন্টমেন্টের জন্য কল করুন অথবা নিচের ফর্মটি পূরণ করুন।</p>
										</div> -->
										<!-- Reviews -->
										<div class="tab-pane fade  show active " id="review" role="tabpanel">
											<div id="review_list" style="max-height: 400px; overflow-y: auto;">
											</div>
												<!-- Reviews will be loaded here via AJAX -->
											<!-- <div class="review-box">
												<img src="https://i.ibb.co/bRzsq0N/doc1.jpg" alt="avatar">
												<div class="review-content">
													<div class="review-stars">★★★★★</div>
													<div class="review-meta">Berlee Hopper – <span class="review-date">June 30, 2025</span></div>
													<p class="review-text">
														“I’ve been using these earbuds daily for a few weeks, and they’ve truly exceeded my expectations.
														The sound quality is crisp, with deep bass and clear highs – perfect for music, calls, or podcasts.
														The Bluetooth connection is stable, and pairing was super easy.”
													</p>
												</div>
											</div> -->
											<div class="comment-wrapper mt-4">
												<h3>Leave a Comment</h3>
												<div class="comment-rating mt-3">
													<label>Rating *</label>
													<div class="rating-stars" id="ratingStars" data-rating="0">
														<span data-value="1">★</span>
														<span data-value="2">★</span>
														<span data-value="3">★</span>
														<span data-value="4">★</span>
														<span data-value="5">★</span>
													</div>
												</div>
												<label>Type your Review *</label>
												<textarea id="reviewComment" required></textarea>
												<div class="form-submit mt-3">
													<button class="submit-btn" id="submitReview">Submit</button>
												</div>
												<div id="reviewMessage" style="margin-top:10px;"></div>
											</div>
										</div>
									</div>
								</div>
								<?php 
									if (count($similarHealthcares)>0) { ?>
										<!-- Related Health Centers -->
										<div class="related-products has-border">
											<div class="sec-heading text-center">
												<span class="sub-title wow fadeInUp" data-wow-delay="0.1s"><i class="tji-box"></i> Related
													Healthcare Centers</span>
												<h2 class="sec-title text-anim">Customers also visit</h2>
											</div>
											<div class="row rg-30 row-cols-xl-4 row-cols-lg-4 row-cols-md-2 row-cols-1">
												<?php $c=0; foreach ($similarHealthcares as $similar): ?>
													<div class="tj-product">
														<div class="tj-product-item health-card">
															<div class="health-card-header d-flex flex-column align-items-start">
																<span class="upazila mb-1"><?php echo $similar['area']; ?></span>
																<span class="thana"><?php echo $similar['thana']['name']; ?></span>
															</div>
															<!-- Image -->
															<div class="health-card-thumb">
																<a href="./health-center-details?id=<?php echo $similar['_id']; ?>">
																	<img src="<?php echo $IMAGE_URL . $similar['thumbnail']; ?>" alt="<?php echo $similar['centerName']; ?>" />
																</a>
															</div>
															<div class="health-card-footer">
																<!-- 🔗 Branch Name (clickable link) -->
																<h3 class="branch-name">
																	<a href="./health-center-details?id=<?php echo $similar['_id']; ?>">
																	<?php echo $similar['centerName']; ?>
																	</a>
																</h3>
																<!-- ☎️ Clickable phone numbers -->
																<p class="branch-phone">
																	<a style="color: rgb(85, 85, 85); " href="tel:<?php echo $similar['mobileNumber1']; ?>"><?php echo $similar['mobileNumber1']; ?></a>,
																	<a style="color: rgb(85, 85, 85); " href="tel:<?php echo $similar['mobileNumber2']; ?>"><?php echo $similar['mobileNumber2']; ?></a>
																</p>
																<!-- 📍 Map Icon (opens Google Maps) -->
																<div class="map-icon">
																	<a href="<?php echo $similar['mapUrl']; ?>" target="_blank">
																	<img src="./assets/images/location.jpeg" alt="location" />
																	</a>
																</div>
															</div>
														</div>
													</div>
												<?php $c++;
													if ($c >= 4) break;
													endforeach; ?>
											</div>
										</div>
								<?php } ?>
							</div>
						</div>
					</div>
				</section>
				<!-- end: Product Section -->
				<?php include("layouts/footer-top-banner.php"); ?>
			</main>

		<!-- start: Footer Section -->
		<?php include("layouts/footer.php"); ?>
		<!-- end: Footer Section -->

		</div>
	</div>

	<?php include("layouts/script.php"); ?>
	<script>
		
		function formatReviewDate(dateStr) {
			const d = new Date(dateStr);
			const month = d.toLocaleString('default', { month: 'long' });
			const day = String(d.getDate()).padStart(2, '0');
			const year = d.getFullYear();
			return `${month} ${day}, ${year}`;
		}
		const IS_LOGGED_IN = <?= $isLoggedIn ? 'true' : 'false' ?>;
		const USER_TOKEN = <?= $isLoggedIn ? json_encode($token) : 'null' ?>;
		$(function () {
			$.ajax({
				url: '<?=$API_URL;?>/api/reviews?limit=100&referenceId=<?php echo $healthcare_details['_id']; ?>&referenceType=healthcare',
				type: 'GET',
				success: function (res) {
					
					var reviews = res.data.items; // Assuming the API response has a 'data' property containing the reviews array
					if (reviews.length === 0) {
						$('#review_list').append('<p>No reviews yet. Be the first to review!</p>');
						return;
					}
					reviews.forEach(function (review) {
						const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
														// <img src="${review.user?.avatar ? '<?=$IMAGE_URL;?>' + review.user.avatar : 'https://i.ibb.co/bRzsq0N/doc1.jpg'}" alt="avatar">

                    const reviewHtml = `
                    	<div class="review-box" style="margin-bottom: 15px;">
                    		<div class="review-content">
                    			<div class="review-stars">${stars}</div>
                    			<div class="review-meta">${review.platformUser?.name || 'Anonymous'} – <span class="review-date">${formatReviewDate(review.createdAt)}</span></div>
                    			<p class="review-text">${review.comments}</p>
                    		</div>
                    	</div>
                    `;
						$('#review_list').append(reviewHtml);
					});
				}
			});
			let selectedRating = 0;
			// ⭐ Rating click
			$('#ratingStars span').on('click', function () {
				selectedRating = $(this).data('value');
					$('#ratingStars span').removeClass('active');
					$(this).prevAll().addBack().addClass('active');
			});

			// 📨 Submit review
			$('#submitReview').on('click', function (e) {
				e.preventDefault();

				// ❌ Not logged in
				if (!IS_LOGGED_IN) {
					Swal.fire({
						title: "Please login to submit a review.",
						icon: "info",
					});
					return;
				}
				const comment = $('#reviewComment').val().trim();
				if (!selectedRating || !comment) {
					Swal.fire({
						title: "Rating and comment are required.",
						icon: "error",
					});
					return;
				}
				$.ajax({
					url: '<?=$API_URL;?>/api/reviews',
					type: 'POST',
					contentType: 'application/json',
					headers: {
						'Authorization': 'Bearer ' + USER_TOKEN
					},
					data: JSON.stringify({
						comments: comment,
						rating: selectedRating,
						referenceId: '<?php echo $healthcare_details['_id']; ?>',
						referenceType: 'healthcare'
					}),
					success: function () {
						Swal.fire({
							title: "Review submitted successfully!",
							icon: "success",
						});
						$('#reviewComment').val('');
						selectedRating = 0;
						$('#ratingStars span').removeClass('active');
					},
					error: function (xhr) {
						swal.fire('Error', 'Failed to submit review: ' + (xhr.responseJSON?.message || 'Unknown error'), 'error');
						// alert(xhr.responseJSON?.message || 'Failed to submit review');
					}
				});
			});
		});
	</script>
</body>
</html>
