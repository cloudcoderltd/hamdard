<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <style>
	    .cv-box {
			background-color: #9ed5c7;
			border-radius: 12px;
			overflow: hidden;
			padding: 0;
			text-align: center;
		}

		.cv-box img {
			width: 100%;
			border-radius: 12px;
		}
	    @media (max-width: 991px) {
			.cv-box {
				margin-top: 20px;
			}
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

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>
        <?php include("Controllers/DepartmentByCategory.php"); ?>
        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
          <div class="container">
            <div class="row row-gap-5">
              <div class="col-lg-8">
                <?php if (count($departments) == 0) { ?>
                  <div class="text-center">
                    <h3 class="mb-3">No departments found</h3>
                    <?php if ($search_text) { ?>
                      <p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
                      <a href="./department-mid?id=<?= $id ?>" class="btn btn-sm btn-success ms-2"><span class="btn-text"><span>Clear Filters</span></span></a>
                    <?php } ?>
                  </div>
                <?php } ?>
                <div class="blog-post-wrapper">
                  <?php
                    foreach ($departments as $department) {?>
                      <article class="blog-item wow fadeInUp" data-wow-delay=".1s">
                        <div class="blog-thumb">
                          <a href="./department-details?id=<?= $department['_id'] ?>"><img src="<?= $IMAGE_URL.$department['coverImage']; ?>" alt="<?= $department['title']; ?>"></a>
                        </div>
                        <div class="blog-content">
                          <div class="blog-meta">
                            <span class="categories"><a href="#"><?php echo $department['category']['name']; ?></a></span>
                            <span>By <a href="#"><?php echo $department['publishedBy']; ?></a></span>
                          </div>
                          <h3 class="title"><a href="./department-details?id=<?= $department['_id'] ?>"><?= $department['title']; ?></a></h3>
                          <!-- <p class="desc"><?= $department['description']; ?></p> -->
                          <a class="text-btn" href="./department-details?id=<?= $department['_id'] ?>">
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

              <!-- RIGHT SIDEBAR -->
             <div class="col-lg-4">
                <div class="tj-main-sidebar slidebar-stickiy">
                  <div class="tj-sidebar-widget widget-search wow fadeInUp" data-wow-delay=".1s">
                    <h4 class="widget-title">Search here</h4>
                    <div class="search-box">
                      <form action="./department-mid" method="get">
                        <!-- Hidden ID -->
                        <input type="hidden" name="id" value="<?php echo $id ?>">
                        <!-- Search Field -->
                        <input type="search" name="search" id="searchTwo" placeholder="Search here" autocomplete="off" value="<?php echo $search_text; ?>">
                        <button type="submit">
                          <i class="tji-search"></i>
                        </button>
                      </form>
                    </div>
                    <div id="searchSuggestions" class="search-suggestions" style="display:none"></div>
                  </div>
                  <div class="tj-sidebar-widget widget-categories wow fadeInUp" data-wow-delay=".5s">
                    <h4 class="widget-title">Departments</h4>
                    <ul style="--thana-item-height:68px; max-height:calc(var(--thana-item-height) * 5); overflow-y: auto;">
                      <?php foreach ($detpt_categoryCounts as $category) { ?>
                        <li><a href="./department-mid?id=<?php echo $category['_id']; ?>"><?php echo $category['name'] ?><span class="number">(<?php echo $category['count'] ?>)</span></a></li>
                      <?php } ?>
                    </ul>
                  </div>
                  <div class="tj-sidebar-widget tj-recent-posts wow fadeInUp" data-wow-delay=".3s">
                    <h4 class="widget-title">Related Activity</h4>
                    <ul>
                      <?php $c=0; foreach ($latestDepartments as $latestDepartment) { $c++;?>
                      <li>
                        <div class="post-thumb">
                          <a href="./department-details?id=<?php echo $latestDepartment['_id']; ?>"> <img src="<?php echo $IMAGE_URL . $latestDepartment['thumbnail']; ?>" alt="<?php echo $latestDepartment['title']; ?>"></a>
                        </div>
                        <div class="post-content">
                          <h6 class="post-title">
                            <a href="./department-details?id=<?php echo $latestDepartment['_id']; ?>"><?php echo $latestDepartment['title']; ?></a>
                          </h6>
                          <div class="blog-meta">
                            <ul>
                              <li><?php echo date('d M Y', strtotime($latestDepartment['createdAt'])); ?></li>
                            </ul>
                          </div>
                        </div>
                      </li>
                      <?php if($c>=3) break; } ?>
                    </ul>
                  </div>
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
			const serverTitles = <?php echo isset($searchDepartments) ? json_encode($searchDepartments) : '[]'; ?>;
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
