
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  	<style>
		.tj-product-title a {
			display: block;
			width: 100%;
			overflow: hidden;
			white-space: nowrap;
			text-overflow: ellipsis;
		}

		.tj-product-generic {
			font-size: 13px;
			color: #888;
			margin: 6px 0 0px;
		}

		/* Rating */
		.tj-product-rating {
			color: #ffb400;
			font-size: 16px;
			margin-bottom: 0px;
		}

		/* Price */
		.tj-product-price-card {
			background: #f3f9f4;
			display: inline-block;
			padding: 5px 10px;
			border-radius: 6px;
			position: absolute;
			right: 10px;
			bottom: 5rem;
		}

		.tj-product-price-card .price {
			font-weight: 500;
			color: #222;
			font-size: 12px;
		}
		/* Badge style overrides: increase text opacity and make background thinner */
		.tj-product-badge span {
			font-weight: 600;
			font-size: 15px;
			line-height: 1;
			color: rgba(255, 255, 255, 0.99); /* higher text opacity */
			background-color: rgba(0, 152, 73, 0.94); /* thinner (more transparent) green */
			border-radius: 40px;
			display: inline-block;
			padding: 6px 10px;
		}
		/* 🌿 HEALTH TAB STYLING */
  	</style>
	<style>
		/* Search suggestions */
		.search-box { position: relative; }
		.search-suggestions {
			/* position: absolute; */
			left: 0;
			top: 48px;
			right: 0;
			background: #fff;
			border: 1px solid #e0e0e0;
			box-shadow: 0 4px 12px rgba(0,0,0,0.06);
			z-index: 9999;
			max-height: 260px;
			overflow-y: auto;
			border-radius: 6px;
			padding: 6px 0;
		}
		.search-suggestions .sugg-item {
			padding: 8px 12px;
			cursor: pointer;
			font-size: 14px;
			color: #222;
		}
		.search-suggestions .sugg-item:hover { background: #f3f9f4; }
	</style>

  <style>
	/* product featured slide */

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
		@media (max-width: 768px) {
			.event-card {
				flex-direction: column;
			}
			.event-card img {
				width: 100%;
				height: 200px;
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
			background: linear-gradient(to bottom, #f4fdf8, #e2f8e7);
			padding: 80px 0;
			font-family: "Poppins", sans-serif;
		}
		.export-box {
			background: #fff;
			border-radius: 12px;
			border: 1px solid #d0e8d5;
			box-shadow: 0 2px 8px rgba(0,0,0,0.05);
			max-width: 900px;
			margin: 0 auto;
			text-align: center;
			padding: 40px 30px;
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
		.flags {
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
		}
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
			width: 260px;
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
		.tj-product-item:hover .tj-product-thumb img {
			transform: scale(1.2);
		}
		/* product featured ends */
  </style>
	<style>
		/* Ensure sidebar recent-post header never overflows its container */
		.single-post { display:flex; gap:10px; align-items:center; }
		/* .single-post .post-image { flex: 0 0 60px; max-width: 60px; overflow: hidden; } */
		.single-post .post-image img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; display:block; }
		.post-header { flex: 1 1 auto; min-width: 0; overflow: hidden; }
		.post-header .tj-product-title a { display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
	</style>
</head>
<body>

  	<?php include("layouts/header.php"); ?>
	<?php include("Controllers/Product.php"); ?>
	<div id="smooth-wrapper">
		<div id="smooth-content">
			<main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
				<section id="featured-products" style="padding:60px 60px;">
					<div style=" margin:0 auto; text-align:center;">
						<!-- Product Slider Wrapper -->
						<div id="slider-container" style="width:100% !important">
							<div id="slider-track">
								<?php foreach ($featuredProducts as $featuredProduct) { ?>
									<div class="product">
										<span class="tag" style="background:#a5d6a7; color:#1b5e20;"><?php echo $featuredProduct['category']['name']; ?></span>
										<a href="./product-details?id=<?php echo $featuredProduct['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $featuredProduct['title']), '-')); ?>"><img src="<?php echo $IMAGE_URL.$featuredProduct['thumbnail']; ?>" alt="<?php echo $featuredProduct['title']; ?>"> </a>
										<a href="./product-details?id=<?php echo $featuredProduct['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $featuredProduct['title']), '-')); ?>"><h3><?php echo $featuredProduct['title']; ?></h3></a>
										<?php if ($featuredProduct['priceHide'] == 0) { ?>
											<p>৳ <?php echo $featuredProduct['price']; ?></p>
										<?php } ?>
										<?php
											$fp_rating = isset($featuredProduct['review']) ? (int)$featuredProduct['review'] : 0;
											$fp_fullStars = str_repeat('★', $fp_rating);
											$fp_emptyStars = str_repeat('☆', 5 - $fp_rating);
										?>
										<p class="rating"><?php echo $fp_fullStars . $fp_emptyStars; ?></p>
										<!-- <p class="rating">★★★★★</p> -->
									</div>
								<?php	} ?>
							</div>
						</div>
					</div>
				</section>

				<!-- start: Shop Section -->
				<div class="tj-product-area section-gap slidebar-stickiy-container" style="padding-top: 0px !important">
					<div class="container">
						<div class="row rg-50">
							<div class="col-xl-8 col-lg-8 col-md-12">
								<div class="tj-shop-item-wrapper">
									<?php 
										if (count($products) == 0) { ?>
										    <div class="text-center">
												<h3 class="mb-3">No products found</h3>
												<?php if ($search_text) { ?>
													<p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
													<a href="./product" class="btn btn-sm btn-success ms-2"><span class="btn-text"><span>Clear Filters</span></span></a>
												<?php } ?>
											</div>
										<?php } else { ?>
										<div class="row rg-30 row-cols-xl-4 row-cols-lg-4 row-cols-md-2 row-cols-1" >
											<?php foreach ($products as $product): ?>
												<div class="tj-product" style="padding-left: 0px !important">
													<div class="tj-product-item health-card">
														<div class="tj-product-thumb" style="margin-bottom: 10px">
															<a href="./product-details?id=<?= $product['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $product['title']), '-'));?>">
																<img src="<?= $IMAGE_URL.$product['thumbnail'] ?>" alt="Image" style="margin-top: 20px">
															</a>
															<div class="tj-product-badge product-on-sale">
																<span class="tag" style="background:#a5d6a7; color:#1b5e20;" ><?= $product['category']['name'] ?></span>
															</div>
														</div>
														<div class="health-card-footer">
															<h3 class="tj-product-title">
																<a href="./product-details?id=<?= $product['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $product['title']), '-'));?>" style="width: 100%;" title="<?= $product['title'] ?>"><?= $product['title'] ?></a>
															</h3>
															<p class="tj-product-generic"><?= $product['genericName'] ?></p>
															<div class="" style="display:flex!important; width:100%!important;">
																<div  style="flex:1!important; text-align:left!important; font-size:16px; margin-top:5px;">
																	<span style="color :#ffb400; ">★</span>&nbsp; <span>(&nbsp;<?=$product['review']?>&nbsp;)</span>
																	<!-- Example static rating -->
																	<!-- <span>★</span><span>★</span><span>★</span><span>★</span><span>☆</span> -->
																</div>
																<?php if ($product['priceHide'] == 0) { ?>	
																	<div style="flex:0!important; text-align:right!important; margin-top: 7px;">
																		<span class="price">৳<?= $product['price'] ?></span>
																	</div>
																<?php } ?>
															</div>
														</div>
													</div>
												</div>
									<?php endforeach; ?> 
										</div>
									<?php 
										}
									?>
									
									<div class="row">
										<div class="col-sm-12">
											<div class="basic-pagination text-start">
												<nav class=" tj-pagination shop">
													<ul class="page-numbers">
														<?php
															if ($total_pages > 1) {
																// Prev
																if ($page > 1) {
																	echo '<li><a class="prev page-numbers" href="?'.$cate_id.'page='.($page-1).'">&lt;</a></li>';
																}
																$max_visible = 7; // total link slots including first and last
																if ($total_pages <= $max_visible) {
																	// show all pages
																	for ($i = 1; $i <= $total_pages; $i++) {
																	$cls = ($i == $page) ? 'current' : '';
																	echo '<li><a class="page-numbers '.$cls.'" href="?'.$cate_id.'page='.$i.'">'.$i.'</a></li>';
																	}
																} else {
																	$middle = $max_visible - 2; // reserve slots for first and last
																	$start = max(2, $page - floor($middle / 2));
																	$end = min($total_pages - 1, $start + $middle - 1);
																	if (($end - $start + 1) < $middle) {
																	$start = max(2, $end - $middle + 1);
																	}
																	// first page
																	echo '<li><a class="page-numbers '.($page==1?'current':'').'" href="?'.$cate_id.'page=1">1</a></li>';
																	// left ellipsis
																	if ($start > 2) {
																	echo '<li><span class="dots text-primary">. &nbsp;.&nbsp; .</span></li>';
																	}
																	// middle range
																	for ($i = $start; $i <= $end; $i++) {
																	echo '<li><a class="page-numbers '.($i==$page?'current':'').'" href="?'.$cate_id.'page='.$i.'">'.$i.'</a></li>';
																	}
																	// right ellipsis
																	if ($end < $total_pages - 1) {
																	echo '<li><span class="dots text-primary">. &nbsp;.&nbsp; .</span></li>';
																	}
																	// last page
																	echo '<li><a class="page-numbers '.($page==$total_pages?'current':'').'" href="?'.$cate_id.'page='.$total_pages.'">'.$total_pages.'</a></li>';
																}
																// Next
																if ($page < $total_pages) {
																	echo '<li><a class="next page-numbers" href="?'.$cate_id.'page='.($page+1).'">&gt;</a></li>';
																}
															}
														?>
													</ul>
												</nav>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-4 col-lg-4 col-md-12">
								<div class="tj-shop-sidebar slidebar-stickiy">
									<div class="tj-sidebar-widget widget-search wow fadeInUp" data-wow-delay=".1s">
										<h4 class="widget-title">Search here</h4>
										<div class="search-box">
											<form action="./product" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
													<i class="tji-search"></i>
												</button>
											</form>
										</div>
										<div id="searchSuggestions" class="search-suggestions" style="display:none"></div>
									</div>
									<div class="product-widget  widget_product_categories" style="background-color: #D8E5E5">
										<h5 class="product-widget-title">Categories</h5>
										<ul class="product-categories" style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
											<?php foreach ($categoryCounts as $categoryCount) { ?>
												<li>
													<a href="./product?id=<?php echo $categoryCount['categoryId']; ?>">
														<?php echo $categoryCount['name']; ?>
													</a>
													<span class="count">(<?php echo $categoryCount['count']; ?>)</span>
												</li>
											<?php } ?>
										</ul>
									</div>
									<div class="product-widget  widget_products" style="background-color: #D8E5E5">
										<h5 class="product-widget-title">Latest products</h5>
										<ul class="product_list_widget">
											<?php foreach ($latestProducts as $latestProduct) { ?>
												<li class="tj-recent-product-list sidebar-recent-post">
													<div class="single-post d-flex align-items-center" style="max-width: stretch;">
														<div class="post-image">
															<a href="./product-details?id=<?php echo $latestProduct['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $latestProduct['title']), '-')); ?>" >
																<img width="300" height="300" src="<?php echo $IMAGE_URL.$latestProduct['thumbnail']; ?>"
																	class="attachment-_thumbnail size-_thumbnail"
																	alt="<?php echo $latestProduct['title']; ?>">
															</a>
														</div>
														<div class="post-header">
															<h5 class="tj-product-title">
																<a href="./product-details?id=<?php echo $latestProduct['_id'] . "&slug=" . strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $latestProduct['title']), '-')); ?>" title="<?=$latestProduct['title'];?>">
																	<?php echo $latestProduct['title']; ?></a>
															</h5>
															<div class="tj-product-sidebar-rating-price tj-product-price">
																<ins><span><span></span>Now Available in all sales Center</span></ins>
															</div>
														</div>
													</div>
												</li>
											<?php } ?>
										</ul>
									</div>
									<?php if (count($uniqueTags) > 0) { ?>
										<div class="product-widget  widget_product_tag_cloud" style="background-color: #D8E5E5">
											<h5 class="product-widget-title">Tags</h5>
											<div class="tagcloud">
												<?php foreach ($uniqueTags as $tag) { ?>
													<a href="./product?<?= $cate_id . 'tag='. urlencode($tag); ?>" class="tag-cloud-link"><?= htmlspecialchars($tag); ?></a>
												<?php } ?>
											</div>
										</div>
									<?php } ?>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- end: Shop Section -->

				<?php include("layouts/footer-top-banner.php"); ?>
			</main>
		<!-- start: Footer Section -->
		<?php include("layouts/footer.php"); ?>
		<!-- end: Footer Section -->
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
		</div>
	</div>

  <?php include("layouts/script.php"); ?>
	<script>
		(function(){
			// Use server-side `$searchProducts` as the authoritative list of product names.
			const serverTitles = <?php echo isset($searchProducts) ? json_encode($searchProducts) : '[]'; ?>;
			// Normalize entries to strings (handles cases where $searchProducts contains objects)
			function normalizeTitles(list){
				if(!Array.isArray(list)) return [];
				return list.map(function(item){
					if(!item && item !== 0) return '';
					if(typeof item === 'string') return item;
					if(typeof item === 'number') return String(item);
					if(typeof item === 'object'){
						return item.title || item.name || item.label || item.value || '';
					}
					return String(item);
				}).filter(Boolean);
			}
			$(function(){
				const $input = $('#searchTwo');
				const $suggest = $('#searchSuggestions');
				const $form = $input.closest('form');
				let debounceTimer = null;
				function showSuggestions(items){
					if(!items || items.length === 0){
						$suggest.hide().empty();
						return;
					}
					const html = items.slice(0,12).map(function(t){
						const safe = $('<div>').text(t).html();
						return '<div class="sugg-item" data-title="'+safe+'">'+safe+'</div>';
					}).join('');
					$suggest.html(html).show();
				}
				$suggest.on('click', '.sugg-item', function(){
					const v = $(this).data('title');
					$input.val(v);
					$form.submit();
				});
				$(document).on('click', function(e){
					if(!$(e.target).closest('#searchSuggestions,#searchTwo').length){
						$suggest.hide();
					}
				});
				$input.on('input', function(){
					clearTimeout(debounceTimer);
					const q = $(this).val().trim();
					if(!q){ $suggest.hide(); return; }
					debounceTimer = setTimeout(function(){
						const list = normalizeTitles(serverTitles);
						const filtered = list.filter(function(t){
							return t.toLowerCase().includes(q.toLowerCase());
						});
						showSuggestions(filtered);
					}, 250);
				});
				// show suggestions on focus if input has value
				$input.on('focus', function(){
					const q = $(this).val().trim();
					if(!q) return;
					const list = normalizeTitles(serverTitles);
					const filtered = list.filter(function(t){
						return t.toLowerCase().includes(q.toLowerCase());
					});
					showSuggestions(filtered);
				});
			});
		})();
	</script>
</body>
</html>