<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <style>
		.branch-name a {
			display: block;
			width: 100%;
			overflow: hidden;
			white-space: nowrap;
			text-overflow: ellipsis;
			line-height : initial;
		}
		.tj-product-item:hover .tj-product-thumb img {
			transform: scale(1.2);
		}
		.health-card-thumb img {
			transition: transform 1400ms cubic-bezier(.22,.9,.32,1);
			transition-delay: 300ms;
			transform-origin: center center;
		}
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
</head>
<body>
	
	<?php include("layouts/header.php"); ?>
	<?php include("Controllers/HealthCare.php"); ?>
	<div id="smooth-wrapper">
		<div id="smooth-content">
			<main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
				<!-- start: Shop Section -->
				<div class="tj-product-area section-gap slidebar-stickiy-container">
					<div class="container">
						<div class="row rg-50">
							<div class="col-xl-8 col-lg-8 col-md-12">
								<?php if (count($centers_to_show) == 0) { ?>
									<div class="text-center">
									<h3 class="mb-3">No healthcare centers found</h3>
									<?php if ($search_text) { ?>
										<p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
										<a href="./healthcare-center" class="btn btn-sm btn-success ms-2"><span class="btn-text"><span>Clear Filters</span></span></a>
									<?php } ?>
									</div>
								<?php } ?>
								<div class="tj-shop-item-wrapper">
									<div class="row rg-30 row-cols-xl-3 row-cols-lg-3 row-cols-md-2 row-cols-1">
									<?php	
										foreach ($centers_to_show as $center) { ?>
												<div class="tj-product">
													<div class="tj-product-item health-card">
														<div class="health-card-header d-flex flex-column align-items-start">
															<?php if($center['district']['name']) { ?>
																<span class="upazila mb-1"><?php echo $center['district']['name']; ?></span>
															<?php } ?>
															<?php if($center['thana']['name']) { ?>
																<span class="thana"><?php echo htmlspecialchars($center['thana']['name']); ?></span>
															<?php } ?>
														</div>
														<!-- Image -->
														<div class="tj-product-thumb">
															<a href="./health-center-details?id=<?php echo htmlspecialchars($center['_id']); ?>">
																<img src="<?php echo $imageUrl . htmlspecialchars($center['thumbnail']); ?>" alt="<?php echo htmlspecialchars($center['address']); ?>" />
															</a>
														</div>
														<div class="health-card-footer">
															<!-- 🔗 Branch Name (clickable link) -->
															<h3 class="branch-name" style="width: 100%;">
																<a href="./health-center-details?id=<?php echo htmlspecialchars($center['_id']); ?>" title="<?php echo $center['centerName']; ?>">
																	<?php echo htmlspecialchars($center['centerName']); ?>
																</a>
															</h3>
															<!-- ☎️ Clickable phone numbers -->
															<div style="position:relative; width:100%;">
																<p class="branch-phone" style="margin:0;">
																	<a style="color:#555;" href="tel:<?php echo htmlspecialchars($center['mobileNumber1']); ?>">
																	<?php echo $center['mobileNumber1']; ?>
																	</a>,<br>
																	<a style="color:#555;" href="tel:<?php echo htmlspecialchars($center['mobileNumber2']); ?>">
																	<?php echo $center['mobileNumber2']; ?>
																	</a>
																</p>
																<!-- 📍 Map Icon (Bottom Right) -->
																<div style="position:absolute; right:0; bottom:0;">
																	<a href="<?php echo htmlspecialchars($center['mapUrl']); ?>" target="_blank">
																	<img src="./assets/images/location.jpeg" alt="location" style="width:28px; height:28px;">
																	</a>
																</div>
															</div>
														</div>
													</div>
												</div>
									<?php
										} ?>
									</div>
									<div class="row">
										<div class="col-sm-12">
											<div class="basic-pagination text-start">
												<nav class="tj-pagination shop">
													<ul class="page-numbers">
														<?php
														if ($total_pages > 1) {
															// Prev
															if ($page > 1) {
																echo '<li><a class="prev page-numbers" href="?page='.($page-1).'">&lt;</a></li>';
															}
															$max_visible = 7; // total link slots including first and last
															if ($total_pages <= $max_visible) {
																// show all pages
																for ($i = 1; $i <= $total_pages; $i++) {
																$cls = ($i == $page) ? 'current' : '';
																echo '<li><a class="page-numbers '.$cls.'" href="?page='.$i.'">'.$i.'</a></li>';
																}
															} else {
																$middle = $max_visible - 2; // reserve slots for first and last
																$start = max(2, $page - floor($middle / 2));
																$end = min($total_pages - 1, $start + $middle - 1);
																if (($end - $start + 1) < $middle) {
																$start = max(2, $end - $middle + 1);
																}
																// first page
																echo '<li><a class="page-numbers '.($page==1?'current':'').'" href="?page=1">1</a></li>';
																// left ellipsis
																if ($start > 2) {
																echo '<li><span class="dots text-primary">. &nbsp;.&nbsp; .</span></li>';
																}
																// middle range
																for ($i = $start; $i <= $end; $i++) {
																echo '<li><a class="page-numbers '.($i==$page?'current':'').'" href="?page='.$i.'">'.$i.'</a></li>';
																}
																// right ellipsis
																if ($end < $total_pages - 1) {
																echo '<li><span class="dots text-primary">. &nbsp;.&nbsp; .</span></li>';
																}
																// last page
																echo '<li><a class="page-numbers '.($page==$total_pages?'current':'').'" href="?page='.$total_pages.'">'.$total_pages.'</a></li>';
															}
															// Next
															if ($page < $total_pages) {
																echo '<li><a class="next page-numbers" href="?page='.($page+1).'">&gt;</a></li>';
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
										<!-- <div class="search-box">
											<form action="./healthcare-center" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
												<i class="tji-search"></i>
												</button>
											</form>
										</div> -->
										<div class="search-box">
											<form action="./healthcare-center" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
													<i class="tji-search"></i>
												</button>
											</form>
										</div>
										<div id="searchSuggestions" class="search-suggestions" style="display:none"></div>
									</div>
								<div class="product-widget  widget_product_categories" style="background-color: #D8E5E5">
									<h5 class="product-widget-title">Thana</h5>
									<ul class="product-categories" style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
										<?php $i=0; foreach ($thanaCounts as $thanaCount) { ?>
											<li>
												<a href="./healthcare-center?id=<?php echo $thanaCount['thanaId']; ?>"><?php echo htmlspecialchars($thanaCount['thana']); ?></a>
												<span class="count">(<?php echo htmlspecialchars($thanaCount['count']); ?>)</span>
											</li>
										<?php $i++;
											} ?>
									</ul>
								</div>
								<div class="product-widget  widget_products" style="background-color: #D8E5E5">
									<h5 class="product-widget-title">New Sales Center</h5>
									<ul class="product_list_widget"> 
										<?php $i=0;foreach ($latestHealthcares as $latestHealthcare) { ?>
											<li class="tj-recent-product-list sidebar-recent-post">
												<div class="single-post d-flex align-items-center ">
													<div class="post-image">
														<a href="./health-center-details?id=<?php echo $latestHealthcare['_id']; ?>">
															<img width="300" height="300" src="<?php echo $IMAGE_URL . htmlspecialchars($latestHealthcare['thumbnail']); ?>"
																class="attachment-_thumbnail size-_thumbnail"
																alt="IMAGE">
														</a>
													</div>
													<div class="post-header">
														<h5 class="tj-product-title">
															<a href="./health-center-details?id=<?php echo $latestHealthcare['_id']; ?>">
															<?php echo $latestHealthcare['centerName']; ?></a>
														</h5>
														<div class="tj-product-sidebar-rating-price tj-product-price">
															<ins><span><span></span><?php echo $latestHealthcare['address']; ?></a></span></ins>
														</div>
													</div>
												</div>
											</li>
										<?php 
											$i++;
											if ($i >= 3) break;
											} ?>

									</ul>
								</div>
								<?php if (count($uniqueTags) > 0) { ?>
									<div class="product-widget  widget_product_tag_cloud" style="background-color: #D8E5E5">
										<h5 class="product-widget-title">Tags</h5>
										<div class="tagcloud">
											<?php foreach ($uniqueTags as $tag) { ?>
												<a href="./healthcare-center?<?= $thana_id . 'tag=' . urlencode($tag); ?>" class="tag-cloud-link"><?= htmlspecialchars($tag); ?></a>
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

				<!-- start: Product details modal Area -->
				<!-- <div id="tj-product-modal-1" style="display: none;">
					<div class="single-product woosq-product container">
					<div class="product row ">
						<div class="col-12 col-md-6 thumbnails">
							<div class="images tj-quick-details-slider swiper">
								<div class="swiper-wrapper">
								<div class="swiper-slide">
									<div class="thumbnail"><img src="./assets/images/product/product-1.webp"
											class="attachment-woosq size-woosq" alt=""></div>
								</div>
								<div class="swiper-slide">
									<div class="thumbnail"><img src="./assets/images/product/product-2.webp"
											class="attachment-woosq size-woosq" alt=""></div>
								</div>
								<div class="swiper-slide">
									<div class="thumbnail"><img src="./assets/images/product/product-3.webp"
											class="attachment-woosq size-woosq" alt=""></div>
								</div>
								</div>
								<div class="swiper-button-next"></div>
								<div class="swiper-button-prev"></div>
								<div class="swiper-pagination"></div>
							</div>
						</div>
						<div class="col-12 col-md-6 summary entry-summary">

							<div class="summary-content ps-container ps-theme-wpc">
								<div class="product-stock">
								<span class="stock in-stock">10 in stock</span>
								</div>
								<h3 class="tj-product-details-title">Personal holding earbud</h3>
								<p class="price">
								<del><span class="price-amount amount"><span>$</span>240.00</span></del>
								<span class="price-amount amount"><span>$</span>200.00</span>
								</p>
								<div class="product-details__short-description">
								<p>Experience true wireless freedom with our latest earbuds, designed to deliver
									crystal-clear
									sound and deep bass in compact, lightweight package. Perfectly crafted for everyday use,
									these
									earbuds feature.</p>
								</div>
								<div class="tj-product-details-action-wrapper">
								<form class="cart">
									<div class="tj-product-details-action-item-wrapper d-flex align-items-center">
										<div class="tj-product-details-quantity">
											<div class="tj-product-quantity">
											<div class="quantity">

												<span class="qty_button minus tj-cart-minus">
													<i class="far fa-minus"></i>
												</span>
												<input type="text" id="quantity_6862037ea99bb"
													class="input-text tj-cart-input qty tj-cart-input text" name="quantity"
													value="1">
												<span class="qty_button plus tj-cart-plus ">
													<i class="far fa-plus"></i>
												</span>
											</div>
											</div>
										</div>
										<div class="tj-product-details-add-to-cart">
											<button type="submit" name="add-to-cart" value="5403"
											class="single_add_to_cart_button tj-cart-btn ">
											<span class="btn-icon"><i class="fal fa-shopping-cart"></i><i
													class="fal fa-shopping-cart"></i></span>
											<span class="btn-text"><span>Add to cart</span></span>
											</button>
										</div>
										<div class="tj-product-details-wishlist">
											<button class="woosw-btn ">Add to wishlist</button>
										</div>
									</div>

								</form>
								</div>
								<div class="tj-product-details-query-item d-flex align-items-center">
								<span>SKU:</span>
								<p>SV-18</p>
								</div>
								<div class="tj-product-details-query-item d-flex align-items-center">
								<span>Category: </span> <a href="https://solvior.themejunction.net/product-category/power/"
									rel="tag">Power</a>
								</div>
								<div class="tj-product-details-query-item d-flex align-items-center">
								<span>Tag:</span> <a href="https://solvior.themejunction.net/product-tag/portable/"
									rel="tag">Portable</a>
								</div>
								<div class="ps-scrollbar-x-rail" style="left: 0px; bottom: 0px;">
								<div class="ps-scrollbar-x" tabindex="0" style="left: 0px; width: 0px;"></div>
								</div>
								<div class="ps-scrollbar-y-rail" style="top: 0px; right: 0px;">
								<div class="ps-scrollbar-y" tabindex="0" style="top: 0px; height: 0px;"></div>
								</div>
							</div>

						</div>
					</div>
					</div>
				</div> -->
				<!-- end: Product details modal Area -->

				<?php include("layouts/footer-top-banner.php"); ?>
			</main>
		<!-- start: Footer Section -->
		<?php include("layouts/footer.php"); ?>
		<!-- end: Footer Section -->

		</div>
	</div>

	<?php include("layouts/script.php"); ?>
	<script>
		(function(){
			// Use server-side `$searchProducts` as the authoritative list of product names.
			const serverTitles = <?php echo isset($searchHealthcare) ? json_encode($searchHealthcare) : '[]'; ?>;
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