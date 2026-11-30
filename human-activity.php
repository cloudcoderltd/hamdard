<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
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
  <?php include("Controllers/HumanitarianByCategory.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
		<?php include("layouts/top-banner.php"); ?>

        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
          <div class="container">
            <div class="row row-gap-5">
              <div class="col-lg-8">
                <?php if (count($humanitarians) == 0) { ?>
					<div class="text-center">
						<h3 class="mb-3">No humanitarian activities found</h3>
						<?php if ($search_text) { ?>
							<p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
							<a href="./human-activity?id=<?php echo $id; ?>" class="btn btn-sm btn-success ms-2"><span class="btn-text"><span>Clear Filters</span></span></a>
						<?php } ?>
					</div>
				<?php } ?>
                <div class="blog-post-wrapper">
                  <?php
                    foreach ($humanitarians as $humanitarian) {?>
                      <article class="blog-item wow fadeInUp" data-wow-delay=".1s">
                        <div class="blog-thumb">
                          <a href="./human-activity-details?id=<?= $humanitarian['_id'] ?>"><img src="<?= $IMAGE_URL.$humanitarian['coverPhoto']; ?>" alt="Image"></a>
                        </div>
                        <div class="blog-content">
                          <div class="blog-meta">
                            <span class="categories"><a href="#"><?php echo $humanitarian['categoryId']['name']; ?></a></span>
                            <span>By <a href="#"><?php echo $humanitarian['publishedBy']; ?></a></span>
                          </div>
                          <h3 class="title"><a href="./human-activity-details?id=<?= $humanitarian['_id'] ?>"><?= $humanitarian['title']; ?></a></h3>
                          <p class="desc"><?= $humanitarian['description']; ?></p>
                          <a class="text-btn" href="./human-activity-details?id=<?= $humanitarian['_id'] ?>">
                            <span class="btn-text"><span>Read More</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                          </a>
                        </div>
                      </article>
                  <?php } ?>
                  <div class="tj-pagination d-flex">
                    <ul>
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
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="tj-main-sidebar slidebar-stickiy">
                  <div class="tj-sidebar-widget widget-search wow fadeInUp" data-wow-delay=".1s">
                    <h4 class="widget-title">Search here</h4>
                    <!-- <div class="search-box">
											<form action="./human-activity?id=<?php echo $hum_category['categoryId']; ?>" method="get">
												<input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
												<button type="submit" value="search">
													<i class="tji-search"></i>
												</button>
											</form>
										</div>
										<div id="searchSuggestions" class="search-suggestions" style="display:none"></div> -->
                    <div class="search-box">
						<form action="./human-activity" method="get">
							<!-- Hidden ID -->
							<input type="hidden" name="id" value="<?php echo $id ?>">

							<!-- Search Field -->
							<input type="search" 
								name="search" 
								id="searchTwo" 
								placeholder="Search here" 
								autocomplete="off" 
								value="<?php echo $search_text; ?>">

							<button type="submit">
								<i class="tji-search"></i>
							</button>
						</form>
					</div>
					<div id="searchSuggestions" class="search-suggestions" style="display:none"></div>
                </div>
                <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="widget-title">Human Activities</h4>
                    <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                      <?php foreach ($hum_categoryCounts as $hum_category) { ?>
                        <li><a href="./human-activity?id=<?php echo $hum_category['categoryId']; ?>"><?php echo $hum_category['name'] ?><span class="number">(<?php echo $hum_category['count'] ?>)</span></a></li>
                      <?php } ?>
                    </ul>
                  </div>
                  <div class="tj-sidebar-widget tj-recent-posts wow fadeInUp" data-wow-delay=".3s">
                    <h4 class="widget-title">Related Activity</h4>
                    <ul>
                      <?php $c=0; foreach ($latestHumanitarians as $latestHumanitarian) { $c++;?>
                      <li>
                        <div class="post-thumb">
                          <a href="./human-activity-details?id=<?php echo $latestHumanitarian['_id']; ?>"> <img src="<?php echo $IMAGE_URL . $latestHumanitarian['thumbnail']; ?>" alt="Human Activities"></a>
                        </div>
                        <div class="post-content">
                          <h6 class="post-title">
                            <a href="./human-activity-details?id=<?php echo $latestHumanitarian['_id']; ?>"><?php echo $latestHumanitarian['title']; ?></a>
                          </h6>
                          <div class="blog-meta">
                            <ul>
                              <li><?php echo date('d M Y', strtotime($latestHumanitarian['createdAt'])); ?></li>
                            </ul>
                          </div>
                        </div>
                      </li>
                      <?php if($c>=3) break; } ?>
                    </ul>
                  </div>
                   <?php if (count($hum_uniqueTags) > 0) { ?>
                    <div class="tj-sidebar-widget widget-tag-cloud wow fadeInUp" data-wow-delay=".7s">
                      <h4 class="widget-title">Tags</h4>
                      <nav>
                        <div class="tagcloud">
                          <?php foreach ($hum_uniqueTags as $tag) { ?>
                            <a href="./human-activity?<?= $cate_id . 'tag='. urlencode($tag); ?>"><?= htmlspecialchars($tag); ?></a>
                          <?php } ?>
                        </div>
                      </nav>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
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
			// Use server-side `$searchHumanitarians` as the authoritative list of humanitarian titles.
			const serverTitles = <?php echo isset($searchHumanitarians) ? json_encode($searchHumanitarians) : '[]'; ?>;
			// Normalize entries to strings (handles cases where $searchHumanitarians contains objects)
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
