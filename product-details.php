<?php include("Controllers/ProductDetails.php"); ?>
<?php
	// Example product data from DB
	$productName = $product_details['title'];
	$productDesc = $product_details['description'] ?? 'Check out this product on our store.';
	$productImage = $IMAGE_URL.$product_details['thumbnail'];
	$productUrl   = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
    <meta property="og:type" content="product" />
    <meta property="og:title" content="<?= htmlspecialchars($productName) ?>" />
    <meta property="og:description" content="<?= htmlspecialchars($productDesc) ?>" />
    <meta property="og:image" content="<?= $productImage ?>" />
    <meta property="og:url" content="<?= $productUrl ?>" />
	<!-- X -->
	<meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($productName) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($productDesc) ?>">
    <meta name="twitter:image" content="<?= $productImage ?>">
	<style>
		.medicine-info {
			width: 100%;
			max-width: 900px;
			margin: 30px auto;
			font-family: "Inter", sans-serif;
		}

		.info-table {
			width: 100%;
			border-collapse: collapse;
			background-color: #f4faf5;
			border-radius: 6px;
			overflow: hidden;
		}

		.info-table th,
			.info-table td {
			text-align: left;
			padding: 12px 16px;
			vertical-align: top;

		}

		.info-table th {
			width: 180px;
			background-color: #e3f2e6;
			font-weight: 600;
			color: #222;
			justify-content: center;
		}

		.info-table td {
			color: #333;
			line-height: 1.5;
		}

		.info-table tr:nth-child(even) td,
		.info-table tr:nth-child(even) th {
			background-color: #edf8f0;
		}

		@media (max-width: 600px) {
			.info-table th {
				display: block;
				width: 100%;
				background-color: #e3f2e6;
				border-bottom: 1px solid #d8e6da;
			}

			.info-table td {
				display: block;
				width: 100%;
				background-color: #f4faf5;
				margin-bottom: 10px;
			}

			.info-table tr {
				display: block;
				margin-bottom: 10px;
			}
		}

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
		.rating-stars span {
			font-size: 24px;
			cursor: pointer;
			color: #ccc;
		}

		.rating-stars span.active {
			color: gold;
		}

	</style>
</head>
<body>
	<?php 
		$isLoggedIn = isset($_SESSION['user']);
		$token = $isLoggedIn ? $_SESSION['user']['token'] : ''; 
	?>
	<?php include("layouts/header.php"); ?>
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
										<img id="mainImage" src="<?php echo $IMAGE_URL.$product_details['thumbnail']; ?>" alt="Main Image" class="img-fluid">
										<!-- Thumbnails -->
										<div class="team-thumbnails d-flex justify-content-between gap-2 mt-4">
											<?php for ($i=0; $i < count($product_details['mainPhotos']); $i++) { ?>
												<div class="thumb-item">
													<img src="<?php echo $IMAGE_URL.$product_details['mainPhotos'][$i]; ?>" alt="Thumbnail <?php echo $i+1; ?>" data-large="<?php echo $IMAGE_URL.$product_details['mainPhotos'][$i]; ?>">
												</div>
											<?php }?>
										</div>
									</div>
								</div>
								<div class="col-xl-6 col-lg-6">
									<div class="tj-product-details-wrapper">
										<h3 class="tj-product-details-title"><?php echo $product_details['title']; ?></h3>
										<!-- price -->
										<div class="product-details__short-description">
											<p> <?php echo $product_details['description']; ?></p>
										</div>
										<!-- actions -->
										<div class="tj-product-details-query">
											<h6 class="tj-product-details-query-title">Product Info</h6>
											<?php if($product_details['genericName']) { ?>
												<div class="tj-product-details-query-item d-flex align-items-center">
													<span>Generic Name : </span> <?php echo $product_details['genericName'] ?? 'N/A'; ?>
												</div>
											<?php	} ?>
											<div class="tj-product-details-query-item d-flex align-items-center">
												<span>Brand Name : </span> <?php echo $product_details['brand'] ?? 'N/A'; ?>
												<!-- <p> &nbsp; <?php echo $product_details['presentation']; ?></p> -->
											</div>
											<div class="tj-product-details-query-item d-flex align-items-center">
												<span>Slogan : </span> <?php echo $product_details['slogan'] ?? 'N/A'; ?>
											</div>
											<?php if ($product_details['priceHide']==0) {?>
												<div class="tj-product-details-query-item d-flex align-items-center">
													<span>Price : </span>৳ <?php echo $product_details['price'] ?? 'N/A'; ?>
												</div>
											<?php } ?>
											<div class="tj-product-details-query-item d-flex align-items-center">
												<span>Presentation : </span> <?php echo $product_details['presentation'] ?? 'N/A'; ?>
											</div>
										</div>
										<div class="medicine-info">
											<table class="info-table">
												<?php if (!empty($product_details['ingredients'])) { ?>
													<tr>
														<th class="text-center">Ingredients</th>
														<td>
															<?php echo $product_details['ingredients'] ?? 'N/A'; ?>
														</td>
													</tr>
												<?php } ?>
												<?php if (!empty($product_details['indication'])) { ?>
													<tr>
														<th class="text-center">Indication</th>
														<td>
															<?php echo $product_details['indication'] ?? 'N/A'; ?>
														</td>
													</tr>
												<?php } ?>
												<?php if (!empty($product_details['dosage'])) { ?>
													<tr>
														<th class="text-center">Dosage & Administration</th>
														<td>
															<?php echo $product_details['dosage'] ?? 'N/A'; ?>
														</td>
													</tr>
												<?php } ?>
												<?php if (!empty($product_details['contraindications'])) { ?>
													<tr>
														<th class="text-center">Contraindications</th>
														<td><?php echo $product_details['contraindications'] ?? 'N/A'; ?></td>
													</tr>
												<?php } ?>
												<?php if (!empty($product_details['sideEffects'])) { ?>
													<tr>
														<th class="text-center">Side effects</th>
														<td><?php echo $product_details['sideEffects'] ?? 'N/A'; ?></td>
													</tr>
												<?php } ?>
												<?php if (!empty($product_details['precaution'])) { ?>
													<tr>
														<th class="text-center">Precaution</th>
														<td><?php echo $product_details['precaution'] ?? 'N/A'; ?></td>
													</tr>
												<?php } ?>
												<?php if (!empty($product_details['storage'])) { ?>
													<tr>
														<th class="text-center">Storage</th>
														<td><?php echo $product_details['storage'] ?? 'N/A'; ?></td>
													</tr>
												<?php } ?>
											</table>
										</div>
										<div class="tj-product-details-share">
											<h6>Share:</h6>
											<a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($productUrl) ?>" target="_blank" title="Facebook"><i
												class="fa-brands fa-facebook-f"></i></a>
											<a href="https://twitter.com/intent/tweet?text=<?= urlencode($productName) ?>&url=<?= urlencode($productUrl) ?>" target="_blank" title="Twitter">
												<i class="fab fa-x-twitter"></i></a>
											<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($productUrl) ?>" target="_blank" title="Linkedin"><i
												class="fa-brands fa-linkedin-in"></i>
											</a>
											<a href="https://wa.me/?text=<?= urlencode($productName . ' ' . $productUrl) ?>" target="_blank" title="WhatsApp">
												<i class="fab fa-whatsapp"></i>
											</a>
										</div>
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
									<div class="tab-pane fade  show active" id="reviews" role="tabpanel">
										<div id="review_list" style="max-height: 400px; overflow-y: auto;">
										</div>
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
											<!-- <div class="row g-3">
												<div class="col-md-6">
													<label>Name *</label>
													<input type="text" required>
												</div>
												<div class="col-md-6">
													<label>Email *</label>
													<input type="email" required>
												</div>
											</div> -->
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
							<!-- Reletade products -->
							<div class="related-products has-border">
								<div class="sec-heading text-center">
									<span class="sub-title wow fadeInUp" data-wow-delay="0.1s"><i class="tji-box"></i> Related
										products</span>
									<h2 class="sec-title text-anim">Customers also bought</h2>
								</div>
								<div class="row rg-30 row-cols-xl-4 row-cols-lg-4 row-cols-md-2 row-cols-1">
									<?php $c=0; foreach ($similar_products as $product) { ?>
										<div class="tj-product" style="padding-left: 0px !important">
											<div class="tj-product-item health-card">
												<div class="tj-product-thumb" style="margin-bottom: 10px">
													<a href="./product-details?id=<?php echo $product['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $product['title']), '-')); ?>">
														<img src="<?php echo $IMAGE_URL . $product['thumbnail']; ?>" alt="<?php echo $product['title']; ?>" style="margin-top: 20px">
													</a>
													<div class="tj-product-badge product-on-sale">
														<span class="onsale" style="background:#a5d6a7; color:#1b5e20;"><?php echo $product['category']['name']; ?></span>
													</div>
												</div>
												<div class="health-card-footer">
													<h3 class="tj-product-title">
														<a href="./product-details?id=<?php echo $product['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $product['title']), '-')); ?>"><?php echo $product['title']; ?></a>
													</h3>
													<p class="tj-product-generic"><?php echo $product['genericName']; ?></p>
													<div class="tj-product-rating">
														<?php $rating = $product['review'] ?? 0;
															for ($i = 1; $i <= 5; $i++) {
																if ($i <= $rating) {
																	echo '<span>★</span>';
																} else {
																	echo '<span>☆</span>';
																}
															} 
														?>
													</div>
													<?php if ($product['priceHide']==0) {?>
														<div class="tj-product-price-card">
															<span class="price">৳<?php echo $product['price']; ?></span>
														</div>
													<?php } ?>

												</div>
											</div>
										</div>
									<?php $c++;
										if ($c >= 4) break;
										} 
									?>
								</div>
							</div>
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
	const IS_LOGGED_IN = <?= $isLoggedIn ? 'true' : 'false' ?>;
    const USER_TOKEN = <?= $isLoggedIn ? json_encode($token) : 'null' ?>;
	function formatReviewDate(dateStr) {
		const d = new Date(dateStr);
		const month = d.toLocaleString('default', { month: 'long' });
		const day = String(d.getDate()).padStart(2, '0');
		const year = d.getFullYear();
		return `${month} ${day}, ${year}`;
	}
	$(function () {
		$.ajax({
			url: '<?=$API_URL;?>/api/reviews?limit=100&referenceId=<?php echo $product_details['_id']; ?>&referenceType=product',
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
					referenceId: '<?php echo $product_details['_id']; ?>',
					referenceType: 'product'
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
					// Swal.fire({
					// 	title: "Review submitted successfully!",
					// 	icon: "error",
					// });
					swal.fire('Error', 'Failed to submit review: ' + (xhr.responseJSON?.message || 'Unknown error'), 'error');
					// alert(xhr.responseJSON?.message || 'Failed to submit review');
				}
			});
		});
	});
</script>
</body>
</html>
