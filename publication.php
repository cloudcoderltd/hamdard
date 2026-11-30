
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
    <style>
	 .tj-product-star{
        color: #ffb400;
	 }

	.tj-product-title a {
		color: #000;
		font-size: 14px;
		font-weight: 600;
		text-decoration: none;
	    padding-top: 1rem;
	}

	.tj-product-generic {
		font-size: 13px;
		color: #888;
		margin: 6px 0 0px;
	}

	.product-on-sale{
		margin-top: 0.5rem;
	}

	.product-on-sale span{
		font-weight: 400;
		font-size: 14px;
		line-height: 1;
		color: var(--tj-color-common-white);
		background-color: var(--tj-color-theme-primary);
		border-radius: 40px;
		display: inline-block;
		padding: 6px 10px;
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
	<?php include("Controllers/Publications.php");?>
	<div id="smooth-wrapper">
		<div id="smooth-content">
			<main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


				<!-- start: Shop Section -->
				<div class="tj-product-area section-gap slidebar-stickiy-container">
					<div class="container">
						<div class="row rg-50">
							<div class="col-xl-8 col-lg-8 col-md-12">
								<?php if (count($publications) == 0) { ?>
									<div class="text-center">
									<h3 class="mb-3">No publications found</h3>
									<?php if ($search_text) { ?>
										<p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
										<a href="./publication" class="btn btn-sm btn-success ms-2"><span class="btn-text"><span>Clear Filters</span></span></a>
									<?php } ?>
									</div>
								<?php } ?>
								<div class="tj-shop-item-wrapper">
									<div class="row rg-30 row-cols-xl-3 row-cols-lg-3 row-cols-md-2 row-cols-1">
										<?php foreach ($publications as $publication) { ?>
											<div class="tj-product" style="padding-left: 0px !important">
												<div class="tj-product-item health-card" style="background-color: #D8E5E5;">
													<div class="tj-product-thumb" style="margin-bottom: 10px">
														<h3 class="tj-product-title text-center" >
															<a style="font-size: 18px !important" href="./publication-details?id=<?php echo $publication['_id']; ?>"><?php echo $publication['title']; ?></a>
														</h3>
														<a href="./publication-details?id=<?php echo $publication['_id']; ?>">
															<img src="<?php echo $IMAGE_URL. $publication['thumbnail']; ?>" alt="<?php echo $publication['title']; ?>" style="margin-top: 20px">
														</a>

													</div>
													<div class="health-card-footer text-center">
														<p class="tj-product-title">
															<a href="./publication-details?id=<?php echo $publication['_id']; ?>">Writer : <?php echo htmlspecialchars($publication['writer']); ?></a>
														</p>
														<p class="tj-product-generic">Publisher : <?php echo htmlspecialchars($publication['publisher']); ?></p>
														<!-- <div class="tj-product-star">
															<span>★</span><span>★</span><span>★</span><span>★</span><span>☆</span>
														</div> -->
														<div class="product-on-sale">
															<span class="onsale"><?php echo $publication['category']['name']; ?></span>
														</div>
													</div>
												</div>
											</div>
										<?php } ?>
									</div>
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
											<form action="./publication" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
													<i class="tji-search"></i>
												</button>
											</form>
										</div>
										<div id="searchSuggestions" class="search-suggestions" style="display:none"></div>
									</div>
								<div class="product-widget  widget_product_categories" style="background-color: #D8E5E5">
									<h5 class="product-widget-title">Book Category</h5>
									<ul class="product-categories" style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
										<?php foreach ($pub_categoryCounts as $pub_category) { ?>
											<li><a href="./publication?id=<?php echo $pub_category['categoryId']; ?>"><?php echo htmlspecialchars($pub_category['name']); ?></a>
												<span class="count">(<?php echo $pub_category['count']; ?>)</span>
											</li>
										<?php } ?>
									</ul>
								</div>
								<?php if (count($pub_latestPublications) > 0) { ?>
									<div class="product-widget  widget_products" style="background-color: #D8E5E5">
										<h5 class="product-widget-title">Newly Published</h5>
										<ul class="product_list_widget">
											<?php $c=0; foreach ($pub_latestPublications as $pub_latest) { $c++;?>
												<li class="tj-recent-product-list sidebar-recent-post">
													<div class="single-post d-flex align-items-center ">
														<div class="post-image">
															<a href="shop-details.html">
																<img width="300" height="300" src="<?php echo $IMAGE_URL. $pub_latest['thumbnail']; ?>"
																	class="attachment-_thumbnail size-_thumbnail"
																	alt="<?php echo $pub_latest['title']; ?>">
															</a>
														</div>
														<div class="post-header">
															<h5 class="tj-product-title">
																<a href="./publication-details?id=<?php echo $pub_latest['_id']; ?>">
																	<?php echo $pub_latest['title']; ?></a>
															</h5>
															<div class="tj-product-sidebar-rating-price tj-product-price">
																<ins><span><span></span><?= Date("d M Y", strtotime($pub_latest['releasedDate'])) ?></span></ins>
															</div>
														</div>
													</div>
												</li>
											<?php if ($c>=3) break; } ?>
										</ul>
									</div>
								<?php } ?>
								<?php if (count($pub_uniqueTags) > 0) { ?>
									<div class="product-widget  widget_product_tag_cloud" style="background-color: #D8E5E5">
										<h5 class="product-widget-title">Tags</h5>
										<div class="tagcloud">
											<?php foreach ($pub_uniqueTags as $tag) { ?>
											<a href="./publication?<?= $cate_id . 'tag='. urlencode($tag); ?>"><?= htmlspecialchars($tag); ?></a>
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

		</div>
	</div>

  <?php include("layouts/script.php"); ?>
    <script>
		(function(){
			// Use server-side `$searchPublications` as the authoritative list of publication titles.
			const serverTitles = <?php echo isset($searchPublications) ? json_encode($searchPublications) : '[]'; ?>;
			// Normalize entries to strings (handles cases where $searchPublications contains objects)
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