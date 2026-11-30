
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <style>
    .project-item .project-text {
      margin-top: 0px !important;
    }
    .project-item .title {
        width: 80% !important;
        max-width: 80%;
    }
  </style>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/Department.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

        <!-- start: Project Section -->
        <section class="tj-project-section section-gap">
          <div class="container">
              <div class="row row-gap-4">
                <?php foreach ($departments as $department) { ?>
                  <div class="col-xl-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay=".1s">
                      <div class="project-img">
                        <img src="<?php echo $IMAGE_URL.$department['thumbnail']; ?>" alt="">
                      </div>
                      <div class="project-content">
                          <span class="categories"><a href="./department-mid?id=<?= $department['category']['_id']; ?>"><?= $department['category']['name']; ?></a></span>
                        <div class="project-text">
                          <h3 class="title" ><a href="./department-details?id=<?php echo $department['_id']; ?>" ><?php echo $department['title']; ?></a></h3>
                          <a class="project-btn" href="./department-details?id=<?php echo $department['_id']; ?>">
                            <i class="tji-arrow-right-big"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php }  ?>
              </div>
            <div class="tj-pagination d-flex justify-content-center">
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
        </section>
        <!-- end: Project Section -->
     <?php include("layouts/footer-top-banner.php"); ?>
      </main>

      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->
    </div>
  </div>
  <?php include("layouts/script.php"); ?>
</body>
</html>
