<?php include('./config.php');?>
<?php include('./Controllers/Leaders.php');?>
<?php include('./Controllers/Categories.php');?>
<?php include('./Controllers/Layout.php');?>
<script>
  window.chatwootSettings = {"position":"left","type":"standard","launcherTitle":""};
  (function(d,t) {
    var BASE_URL="https://app.chatwoot.com";
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: '6LuDn6ibscuXoeL2PK6hH4Be',
        baseUrl: BASE_URL
      })
    }
  })(document,"script");
</script>

<style>
  /* Ensure header wrapper fits viewport width and cannot cause horizontal scroll */
  .header-wrapper-sticky {
    width: 100%;
    left: 0;
    right: 0;
    box-sizing: border-box;
    /* overflow-x: hidden; */
  }
  .header-wrapper-sticky .container-fluid,
  .header-wrapper-sticky .container {
    max-width: 100%;
    padding-left: 15px;
    padding-right: 15px;
    box-sizing: border-box;
  }
  .header-wrapper-sticky * { box-sizing: border-box; }
</style>
     <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WPVJF4XB"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
 <div class="body-overlay"></div>
  <!-- back to top start -->
  <div id="tj-back-to-top"><span id="tj-back-to-top-percentage"></span></div>
  <!-- back to top end -->

  <!-- start: Search Popup -->
  <div class="search-popup-overlay"></div>
  <!-- end: Search Popup -->

  <!-- start: Offcanvas Menu -->
  <div class="tj-offcanvas-area d-none d-lg-block">
    <div class="hamburger_bg" style="background-color: #006539"></div>
    <!-- <div class="hamburger_bg" ></div> -->
    <div class="hamburger_wrapper">
      <div class="hamburger_inner">
        <div class="hamburger_top d-flex align-items-center justify-content-between">
          <div class="hamburger_logo">
            <a href="./" class="mobile_logo">
              <img src="<?php echo $IMAGE_URL . $header_data[0]['values']['logo']; ?>" alt="Logo">
            </a>
          </div>
          <div class="hamburger_close">
            <button class="hamburger_close_btn"><i class="fa-thin fa-times"></i></button>
          </div>
        </div>
        <div class="offcanvas-text">
          <p>Hamdard - An Institution of Eastern System of Medicine Dedicated for Health Care, Education and A Movement for the Promotion of Morality, Science and Culture</p>
        </div>
        <div class="hamburger-search-area">
          <h5 class="hamburger-title">Type your Search</h5>
          <div class="hamburger_search">
            <!-- <form method="get" action="./"> -->
              <button type="submit"><i class="tji-search" id="searchButton"></i></button>
              <input type="search" autocomplete="off" id="searchInput"  name="s" value="" placeholder="Search here...">
            <!-- </form> -->
          </div>
        </div>
        <div class="hamburger-infos">
          <h5 class="hamburger-title">Head Office Information</h5>
          <div class="contact-info">
            <div class="contact-item">
              <span class="subtitle">Phone</span>
              <a class="contact-link" href="tel:<?=$header_data[0]['values']['mobile'];?>"><?=$header_data[0]['values']['mobile'];?></a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Email</span>
              <a class="contact-link" href="mailto:<?=$header_data[0]['values']['email'];?>"><?=$header_data[0]['values']['email'];?></a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Location</span>
              <span class="contact-link">Rupayan Trade Center, Level: 12-13 114 Kazi Nazrul Islam Avenue Banglamotor, Dhaka-1000</span>
            </div>
          </div>
        </div>
      </div>
      <div class="hamburger-socials">
        <h5 class="hamburger-title">Follow Us</h5>
        <div class="social-links style-3">
          <ul>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['fb'];?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
            </li>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['twitter'];?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
            </li>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['linkedin'];?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['youtube'];?>" target="_blank"><i class="fa-brands fa-youtube"></i></a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- end: Offcanvas Menu -->

  <!-- start: Hamburger Menu -->
  <div class="hamburger-area d-lg-none">
    <div class="hamburger_bg"></div>
    <div class="hamburger_wrapper">
      <div class="hamburger_inner">
        <div class="hamburger_top d-flex align-items-center justify-content-between">
          <div class="hamburger_logo">
            <a href="./" class="mobile_logo">
              <img src="<?php echo $IMAGE_URL . $header_data[0]['values']['logo']; ?>" alt="Logo">
            </a>
          </div>
          <div class="hamburger_close">
            <button class="hamburger_close_btn"><i class="fa-thin fa-times"></i></button>
          </div>
        </div>
        <div class="hamburger_menu">
          <div class="mobile_menu"></div>
        </div>
        <div class="hamburger-infos">
          <h5 class="hamburger-title">Head Office Information</h5>
          <div class="contact-info">
            <div class="contact-item">
              <span class="subtitle">Phone</span>
              <a class="contact-link" href="tel:<?=$header_data[0]['values']['mobile'];?>"><?=$header_data[0]['values']['mobile'];?></a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Email</span>
              <a class="contact-link" href="mailto:<?=$header_data[0]['values']['email'];?>"><?=$header_data[0]['values']['email'];?></a>
            </div>
            <div class="contact-item">
              <span class="subtitle">Location</span>
              <span class="contact-link">Rupayan Trade Center, Level: 12-13 114 Kazi Nazrul Islam Avenue Banglamotor, Dhaka-1000</span>
            </div>
          </div>
        </div>
      </div>
      <div class="hamburger-socials">
        <h5 class="hamburger-title">Follow Us</h5>
        <div class="social-links style-3">
          <ul>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['fb'];?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
            </li>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['twitter'];?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
            </li>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['linkedin'];?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
            <li><a href="<?=$header_data[0]['values']['socialUrl']['youtube'];?>" target="_blank"><i class="fa-brands fa-youtube"></i></a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- end: Hamburger Menu -->



  <div class="header-wrapper-sticky">
	<!-- ✅ Top Bar Row -->
	<div class="topbar">
		<div class="container-fluid">
			<div class="row align-items-center">
			<!-- Left side -->
			<div class="col-lg-6 col-md-6 col-12 d-flex align-items-center justify-content-center justify-content-md-start top-social-media">
				<span class="me-4">
				<i class="fa-regular fa-envelope"></i> <a href="mailto:<?=$header_data[0]['values']['email'];?>"><?=$header_data[0]['values']['email'];?></a>
				</span>
				<span>
				<i class="fa-regular fa-phone"></i><a href="tel:<?=$header_data[0]['values']['mobile'];?>"><?=$header_data[0]['values']['mobile'];?></a>
				</span>
			</div>

			<!-- Right side -->
			<div class="col-lg-6 col-md-6 col-12 d-flex justify-content-center justify-content-md-end align-items-center flex-wrap">
				<ul class="topbar-links mb-0">
				<li><i class="fa-regular fa-desktop"></i> <a href="<?php echo $header_data[0]['values']['tv']['url']; ?>"><?php echo $header_data[0]['values']['tv']['name']; ?></a></li>
				<li><a href="./blog">Blog</a></li>
        <li><a href="./gallery">Gallery</a></li>
        <li><a href="./faq">FAQ</a></li>
        <?php if (isset($_SESSION['user'])) { ?>
          <li><a href="#" id="logoutBtn">Logout</a></li>
        <?php } else { ?>
          <li><a href="./login">Login</a></li>
        <?php } ?>
				</ul>
				<div class="topbar-socials ms-4">
				<a href="<?=$header_data[0]['values']['socialUrl']['fb'];?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
				<a href="<?=$header_data[0]['values']['socialUrl']['twitter'];?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
				<a href="<?=$header_data[0]['values']['socialUrl']['youtube'];?>" target="_blank"><i class="fa-brands fa-youtube"></i></a>
				<a href="<?=$header_data[0]['values']['socialUrl']['linkedin'];?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
				</div>
			</div>
			</div>
		</div>
	</div>
	<!-- ✅ End Top Bar Row -->

    <!-- start: Header Area -->
    <header class="header-area header-1 section-gap-x">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="./"><img src="<?=$IMAGE_URL . $header_data[0]['values']['logo'];?>" alt=""></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav id="mobile-menu" class="mainmenu">
                <ul>
                  <li class="current-menu-ancestor current-menu-ancestor"><a href="./">Home</a>
                  </li>
                  <li class="has-dropdown"><a href="./about">About Us</a>
                  <ul class="sub-menu">
                      <li><a href="./history">History</a></li>
                      <li><a href="./department">Department</a></li>
                      <li><a href="./factory">Factory</a></li>
                      <li><a href="./foundation">Foundation</a></li>
                      <li><a href="./contact">Contact Us</a></li>
                    </ul>
                </li>
                  <li class="has-dropdown "><a href="./services">Services</a>
                  <ul class="sub-menu">
                      <li><a href="./product">Product</a></li>
                      <li><a href="./healthcare-center">Healthcare</a></li>
                      <li><a href="./physician">Physician</a></li>
                      <li><a href="./hospital">Hospital</a></li>
                    </ul>
                  </li>
                  <li class="has-dropdown"><a href="#">Our Leader</a>
                  <ul class="sub-menu">
                      <?php foreach ($leaders_list as $leader) { ?>
                        <li><a href="./leader-details?id=<?= $leader['_id']; ?>"><?= $leader['name']; ?></a></li> 
                      <?php } ?>
                      <!-- <li><a href="./mdsir">Dr. Hakim Md. Yousuf Harun Bhuiyan</a></li> -->
                      <li><a href="./bot?id=69441ba6cc54d288aaf93cb9">Board of Trustees</a></li>
                      <li><a href="./bod?id=69441ba6cc54d288aaf93cba">Board of Directors</a></li>
                      <!-- <li><a href="./Hakim-mohammed-said">Hakim Mohammad Saeed</a></li> -->
                    </ul>
                  </li>
                  <li class="has-dropdown"><a href="./product">Product</a>
                  <ul class="sub-menu">
                        <?php foreach ($product_category as $category) { ?>
                          <li><a href="./product?id=<?= $category['_id']; ?>"><?= $category['name']; ?></a></li>
                        <?php } ?>
                    </ul>
                  </li>
                  <li class="has-dropdown"><a href="./humanitarian">Humanitarian Activities</a>
                    <ul class="sub-menu">
                      <?php foreach ($humanitarian_category as $category) { ?>
                        <li><a href="./human-activity?id=<?= $category['_id']; ?>"><?= $category['name']; ?></a></li>
                      <?php } ?>
                    </ul>
                  </li>
                  <li class=""><a href="./publication">Publication</a>
                  </li>
                  <li class=""><a href="./career">Career</a>
                  </li>
                </ul>
              </nav>
            </div>

            <!-- header right info -->
            <div class="header-right-item d-none d-lg-inline-flex">
              <!-- <div class="header-search">
                <button class="search">
                  <i class="tji-search"></i>
                </button>
                <button type="button" class="search_close_btn">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round" />
                    <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round" />
                  </svg>
                </button>
              </div> -->
              <div class="header-button">
                <a class="tj-primary-btn" href="./consultation">
                  <span class="btn-text"><span>Free Consultation</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </a>
              </div>
              <div class="menu_bar menu_offcanvas d-none d-lg-inline-flex">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>

            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Search Popup -->
    <div class="search_popup">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-8">
            <div class="tj_search_wrapper">
              <div class="search_form">
                <form action="#">
                  <div class="search_input">
                    <div class="search-box">
                      <input class="search-form-input" type="text" placeholder="Type Words and Hit Enter" required>
                      <button type="submit">
                        <i class="tji-search"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </header>
    <!-- end: Header Area -->

    <!-- start: Header Area -->
    <header class="header-area header-1 header-duplicate section-gap-x">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="./"><img src="<?= $IMAGE_URL . $header_data[0]['values']['logo'];?>" alt=""></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav class="mainmenu">

              </nav>
            </div>

            <!-- header right info -->
            <div class="header-right-item d-none d-lg-inline-flex">
              <div class="header-search">
                <button class="search">
                  <i class="tji-search"></i>
                </button>
                <button type="button" class="search_close_btn">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round" />
                    <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round" />
                  </svg>
                </button>
              </div>

              <div class="menu_bar menu_offcanvas d-none d-lg-inline-flex">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>

            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Search Popup -->
    <div class="search_popup">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-8">
            <div class="tj_search_wrapper">
              <div class="search_form">
                <form action="#">
                  <div class="search_input">
                    <div class="search-box">
                      <input class="search-form-input" type="text" placeholder="Type Words and Hit Enter" required>
                      <button type="submit">
                        <i class="tji-search"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </header>
    <!-- end: Header Area -->

  </div>

  <script>
document.getElementById('logoutBtn').addEventListener('click', function() {
    if(confirm("Are you sure you want to logout?")) {
        // User confirmed, go to logout.php
        window.location.href = 'logout.php';
    }
});
</script>
