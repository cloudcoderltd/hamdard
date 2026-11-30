
<!-- start: Footer Section -->
<footer class="tj-footer-section footer-1 section-gap-x">

  <!-- ✅ Footer Area -->
  <div class="footer-main-area">
	<div class="container">
		<div class="row justify-content-between">

		<!-- About -->
		<div class="col-xl-3 col-lg-4 col-md-6 mb-4">
			<div class="footer-widget">
			<div class="footer-logo mb-3">
				<a href="./">
				<img src="<?= $IMAGE_URL . $footer_data[0]['values']['logoImage']; ?>" alt="Logo">
				</a>
			</div>
			<div class="footer-text">
				<p>
				The word “Hamdard” belongs to the Persian language which is a combination of “Ham” and “Dard”.
				Ham means a companion and Dard means pain. Hamdard thus means a companion in pain.
				</p>
			</div>

			<!-- Export Area -->
			<h6 class="footer-subtitle mt-3">Our Global Presence</h6>
			<div class="export-flags d-flex flex-wrap">
				<?php foreach ($footer_flags[0]['values']['images'] as $flag):?>
					<img src="<?= $IMAGE_URL . $flag['image']; ?>" alt="">
				<?php endforeach; ?>
			</div>

			<!-- Social Links -->
			<h6 class="footer-subtitle mt-3">Follow Us</h6>
			<div class="footer-socials">
				<a href="<?=$header_data[0]['values']['socialUrl']['fb'];?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
				<a href="<?=$header_data[0]['values']['socialUrl']['youtube'];?>" target="_blank"><i class="fa-brands fa-youtube"></i></a>
				<a href="<?=$header_data[0]['values']['socialUrl']['twitter'];?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
				<a href="<?=$header_data[0]['values']['socialUrl']['linkedin'];?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
			</div>
			</div>
		</div>

		<!-- Quick Links -->
		<div class="col-xl-2 col-lg-2 col-md-6 mb-4">
			<div class="footer-widget">
			<h5 class="title">Quick Links</h5>
			<ul class="footer-links">
				<li><a href="./healthcare-center" style="text-decoration:none;">Healthcare</a></li>
				<li><a href="./Physician" style="text-decoration:none;">Physicians</a></li>
				<li><a href="./hospital" style="text-decoration:none;">Hospital</a></li>
				<li><a href="./factory" style="text-decoration:none;">Factory</a></li>
				<li><a href="./foundation" style="text-decoration:none;">Foundation</a></li>
				<li><a href="./contact" style="text-decoration:none;">Contact Us</a></li>
			</ul>
			</div>
		</div>

		<!-- Our Products -->
		<div class="col-xl-2 col-lg-2 col-md-6 mb-4">
			<div class="footer-widget">
			<h5 class="title">Products</h5>
			<ul class="footer-links">
				<?php $c=0;foreach ($product_category as $category) { if ($c>=10) {
					break;
				}?>
                  <li><a href="./product?id=<?= $category['_id']; ?>"><?= $category['name']; ?></a></li>
                <?php $c++;} ?>
			</ul>
			</div>
		</div>

		<!-- Foundation -->
		<div class="col-xl-2 col-lg-2 col-md-6 mb-4">
			<div class="footer-widget">
			<h5 class="title">Foundation</h5>
			<ul class="footer-links">
				<li><a href="<?php echo $header_data[0]['values']['tv']['url']; ?>" target="_blank"><?php echo $header_data[0]['values']['tv']['name']; ?></a></li>
				<li><a href="./foundation">College</a></li>
				<li><a href="./foundation">University</a></li>
				<li><a href="./foundation">Medical College</a></li>
				<li><a href="./foundation">Masjid</a></li>
				<li><a href="./foundation">Madrasa</a></li>
			</ul>
			</div>
		</div>

		<!-- Head Office -->
		<div class="col-xl-3 col-lg-4 col-md-6 mb-4">
			<div class="footer-widget">
				<h5 class="title">Head Office</h5>
				<p><strong><?php echo $footer_data[0]['values']['headOffice']['title']; ?></strong></p>
				<p><a href="https://maps.app.goo.gl/9JXCrJLXuDmHjwWw6" target="_blank" rel="noopener noreferrer"><span  style="color: #fff;"><i class="fa-solid fa-location-dot"></i> <?php echo $footer_data[0]['values']['headOffice']['address']; ?></span></a></p>
				<p ><i class="fa-solid fa-phone"></i> &nbsp;
					<a href="tel:<?php echo $footer_data[0]['values']['headOffice']['phone1']; ?>"> <span style="color: #fff;"><?php echo $footer_data[0]['values']['headOffice']['phone1']; ?> </span></a>, 
					<a href="tel:<?php echo $footer_data[0]['values']['headOffice']['phone2']; ?>">
						<span style="color: #fff;"><?php echo $footer_data[0]['values']['headOffice']['phone2']; ?></span>
					</a>
				</p>
				<a href="mailto:<?php echo $footer_data[0]['values']['headOffice']['email']; ?>"><span style="color: #fff;"><i class="fa-solid fa-envelope"> </i> &nbsp; <?php echo $footer_data[0]['values']['headOffice']['email']; ?></span></a>

				<!-- Subscribe -->

				<h6 class="footer-subtitle mt-3">Subscribe</h6>
				<p>Get the latest news and health tips from us.</p>
				<div class="subscribe-form">
					<form action="#">
						<input type="email" name="email" placeholder="Enter email">
						<!-- <button class="tj-primary-btn d-none d-sm-flex" type="submit"> -->
						<button class="tj-primary-btn" type="submit">
						  <span class="btn-text"><span>Subscribe</span></span>
						</button>
					</form>
				</div>



				<div class="footer-cta mt-4">
                  <a class="cta-btn wow fadeInUp" data-wow-delay=".3s" href="./consultation">
                    <div class="customers">
                      <ul>
                        <li><img src="./assets/images/doctors/do08.png" alt=""></li>
                        <li><img src="./assets/images/doctors/do04.png" alt=""></li>
                        <li><img src="./assets/images/doctors/do05.png" alt=""></li>
                      </ul>
                    </div>
                    <span class="btn-text"><span>FREE CONSULTATION</span> </span>
                  </a>
                </div>
								<!-- Language Toggle (English / Bangla) -->
								<?php $site_lang = isset($_COOKIE['site_lang']) ? $_COOKIE['site_lang'] : 'en'; ?>
								<style>
								/* Language toggle styles */
								.language-toggle .lang-btn{
									background: transparent;
									color: #111;
									border: 1px solid rgba(255,255,255,0.12);
									padding: 6px 12px;
									margin-right: 4px;
									border-radius: 4px;
									cursor: pointer;
								}
								/* .language-toggle .lang-btn.active{
									background: #006439;
									color: #fff;
									border-color: #006439;
									box-shadow: 0 4px 10px rgba(7, 255, 90, 0.22);
								} */
								.language-toggle .lang-btn:hover,
								.language-toggle .lang-btn:active,
								.language-toggle .lang-btn:focus{
									color: #fff;
									background: rgba(0,0,0,0.22);
									border-color: rgba(255,255,255,0.18);
								}
								.language-toggle .lang-btn.active{
									background: #006439;
									color: #fff;
									border-color: #006439;
									box-shadow: 0 4px 10px rgba(7, 255, 90, 0.22);
								}
								.language-toggle .lang-btn:focus,
								.language-toggle .lang-btn:focus-visible{
									outline: 3px solid rgba(255,193,7,0.35);
									outline-offset: 2px;
								}
								.language-toggle .lang-btn:focus,
								.language-toggle .lang-btn:focus-visible{
									outline: 3px solid rgba(7, 255, 90, 0.35);
									outline-offset: 2px;
									color: #fff;
									border-color: #006439;	
								}
								</style>
								<div class="language-toggle mt-2">
									<div class="btn-group" role="group" aria-label="Language switch">
										<button type="button" class="lang-btn btn <?= $site_lang === 'en' ? 'active' : '' ?>" data-lang="en" aria-pressed="<?= $site_lang === 'en' ? 'true' : 'false' ?>">English</button>
										<button type="button" class="lang-btn btn <?= $site_lang === 'bn' ? 'active' : '' ?>" data-lang="bn" aria-pressed="<?= $site_lang === 'bn' ? 'true' : 'false' ?>">বাংলা</button>
									</div>
								</div>
								<script>
								(function(){
									var buttons = document.querySelectorAll('.lang-btn');
									if(!buttons) return;
									buttons.forEach(function(btn){
										btn.addEventListener('click', function(){
											var lang = this.getAttribute('data-lang');
											document.cookie = 'site_lang=' + lang + ';path=/;max-age=' + (60*60*24*365);
											// update UI for immediate feedback then reload
											buttons.forEach(function(b){ b.classList.remove('active'); b.setAttribute('aria-pressed','false'); });
											this.classList.add('active');
											this.setAttribute('aria-pressed','true');
											setTimeout(function(){ location.reload(); }, 150);
										});
										btn.addEventListener('keydown', function(e){
											if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); this.click(); }
										});
									});
								})();
								</script>
			</div>
		</div>

		</div>
	</div>
  </div>

  <div class="tj-copyright-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="copyright-content-area">
            <p>
              &copy; 2025 &amp; 2026
              <a href="https://hamdard.com.bd/"  class="footer-white" target="_blank">
                Hamdard Laboratories (Waqf) Bangladesh
              </a>
              All rights reserved
              &nbsp;  &nbsp;
              <a href="./privacy-policy" class="footer-yellow">Privacy Policy</a> |
			  <a href="./quality-policy" class="footer-yellow">Quality Policy</a> |
              <a href="./terms-conditions" class="footer-yellow">Terms &amp; Conditions</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- background shapes -->
  <div class="bg-shape-1">
    <img src="assets/images/shape/pattern-2.svg" alt="">
  </div>
  <div class="bg-shape-2">
    <img src="assets/images/shape/pattern-3.svg" alt="">
  </div>
</footer>
<!-- end: Footer Section -->

