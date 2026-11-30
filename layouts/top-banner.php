<div class="space-for-header"></div>
<!-- start: Breadcrumb Section -->
<section class="tj-page-header section-gap-x" data-bg-image="<?php echo $pageBranding[0]['values']['headerBanner'] ? $IMAGE_URL . $pageBranding[0]['values']['headerBanner'] : 'assets/images/photos/b1.png'; ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="tj-page-header-content text-center">
					<?php 
						$p_title=$pageBranding[0]['values']['title'] ?? ucwords(str_replace('-', ' ', $page_name));
						$t="";
						if ($p_title=="Bod") {
							$p_title="Board of Directors";
							$t="Bod";
						}
						if($p_title=="Bot"){
							$p_title="Board of Trustees";
							$t="Bot";
						}
					?>
					<h1 class="tj-page-title"><?php echo $p_title; ?></h1>
					<div class="tj-page-link">
						<span><i class="tji-home"></i></span>
						<span>
						<a href="./">Home</a>
						</span>
						<span><i class="tji-arrow-right"></i></span>
						<span>
						<span><?php echo $t=="" ? $p_title :  strtoupper($t) ; ?></span>
						</span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
</section>
<!-- end: Breadcrumb Section -->