
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  	<style>
		.tj-product-star{
			position: absolute;
			top: 15px;
			z-index: 1;
			right: 10px;
			color: #ffb400;
		}
		.tj-product-title a {
			color: #000;
			font-size: 14px;
			font-weight: 600;
			text-decoration: none;
			width: 100%;
			display: block;
			overflow: hidden;
			white-space: nowrap;
			text-overflow: ellipsis;
		}

		.tj-product-title a:hover {
			color: #000;
			font-size: 14px;
			font-weight: 600;
			text-decoration: none;
			width: 100%;
		}
		.tj-product-generic {
			font-size: 13px;
			color: #888;
			margin: 6px 0 0px;
		}
		.tj-product-item:hover .tj-product-thumb img {
			transform: scale(1.2);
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
	<?php include("Controllers/Physician.php"); ?>
	<div id="smooth-wrapper">
		<div id="smooth-content">
			<main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
				<!-- start: Shop Section -->
				<div class="tj-product-area section-gap slidebar-stickiy-container">
				<div class="container">
					<div class="row rg-50">
						<div class="col-xl-8 col-lg-8 col-md-12">
							<div class="tj-shop-item-wrapper">
								<?php 
									if (count($doctors) == 0) {
										echo '<div class="col-12"><p class="text-center" style="font-size:26px; font-weight:700;">No doctors available.</p></div>';
									}else { ?>
									<div class="row rg-30 row-cols-xl-4 row-cols-lg-4 row-cols-md-2 row-cols-1">
									<?php
									foreach ($doctors as $doctor) { ?>
										<div class="tj-product" style="padding-left: 0px !important">
											<div class="tj-product-item health-card" style="background-color: #D8E5E5;">
												<div class="tj-product-thumb" style="margin-bottom: 10px">
													<a href="./doctor-details?id=<?= $doctor['_id']; ?>">
														<img src="<?= $IMAGE_URL . $doctor['thumbnail']; ?>" alt="<?= $doctor['name']; ?>" style="margin-top: 0px">
													</a>
													<div class="tj-product-badge product-on-sale">
														<span class="onsale"><?= $doctor['zone']; ?></span>
													</div>
													<div class="tj-product-star">
														<span>★</span><span>★</span><span>★</span><span>★</span><span>☆</span>
													</div>
												</div>
												<div class="health-card-footer">
													<h3 class="tj-product-title">
														<a href="./doctor-details?id=<?= $doctor['_id']; ?>" title="<?= $doctor['name']; ?>"><?= $doctor['name']; ?></a>
													</h3>
													<?php if (!empty($doctor['healthcare']['area'])) { ?>
														<p class="tj-product-generic">Location : <?= $doctor['healthcare']['area']; ?></p>
													<?php } ?>
													<p class="tj-product-generic">Degree : <?= $doctor['degree']; ?></p>
												</div>
											</div>
										</div>
								<?php 	} ?>
									</div>
								<?php	} 	?>
							
							<div class="row">
								<div class="col-sm-12">
									<div class="basic-pagination text-start">
										<nav class=" tj-pagination shop">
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
									<div class="search-box">
										<form action="./physician" method="get">
											<input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
											<button type="submit" value="search">
												<i class="tji-search"></i>
											</button>
										</form>
									</div>
									<div id="searchSuggestions" class="search-suggestions" style="display:none"></div>
								</div>
							<div class="product-widget  widget_product_categories" style="background-color: #D8E5E5">
								<h5 class="product-widget-title">Zone</h5>
								<ul class="product-categories" style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
									<?php foreach ($zone_summary as $zone) { ?>
										<li><a href="./physician?zone=<?= $zone['zone']; ?>"><?= $zone['zone']; ?></a>
											<span class="count">(<?= $zone['count']; ?>)</span>
										</li>
									<?php } ?>
								</ul>
							</div>
							<div class="product-widget  widget_products" style="background-color: #D8E5E5">
								<h5 class="product-widget-title">Our Newly Join</h5>
								<ul class="product_list_widget">
									<?php foreach ($latest_doctors as $doctor) { ?>
										<li class="tj-recent-product-list sidebar-recent-post">
											<div class="single-post d-flex align-items-center ">
											<div class="post-image">
												<a href="./doctor-details?id=<?= $doctor['_id']; ?>">
													<img width="300" height="300" src="<?= $IMAGE_URL . $doctor['thumbnail']; ?>"
														class="attachment-_thumbnail size-_thumbnail" alt="<?= $doctor['name']; ?>">
												</a>
											</div>
											<div class="post-header">
												<h5 class="tj-product-title">
													<a href="./doctor-details?id=<?= $doctor['_id']; ?>">
														<?= $doctor['name']; ?></a>
												</h5>
												<div class="tj-product-sidebar-rating-price tj-product-price">
													<ins><span><?= $doctor['expertise']; ?></span></ins>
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
											<a href="./physician?<?= 'tag='. urlencode($tag); ?>"><?= $tag; ?></a>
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
			const serverTitles = <?php echo isset($searchDoctors) ? json_encode($searchDoctors) : '[]'; ?>;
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