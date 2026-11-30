
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <style>
	.img-popup {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.4); /* light dim */
  display: flex;
  justify-content: center;
  align-items: center;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.25s ease;
  z-index: 9999;
}

.img-popup img {
  max-width: 100%;
  max-height: 100%;
  border-radius: 12px;
  transform: scale(0.8);
  opacity: 0;
  transition: transform 0.25s ease, opacity 0.25s ease;
}

.img-popup.active {
  opacity: 1;
  pointer-events: auto;
}

.img-popup.active img {
  transform: scale(1);
  opacity: 1;
}

.img-popup:hover {
  cursor: pointer; /* click to close */
}

  </style>
</head>

<body>

  <?php include("layouts/header.php"); ?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


		<!-- start: Project Section -->
        <section class="h7-project section-gap tj-sticky-panel-container">
          <div class="container">
            <div class="row">
              <div class="col-12 col-lg-4 ">
                <div class="sec-heading style-2 style-7 tj-sticky-panel">
                  <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> Event & News</span>
                  <h2 class="sec-title text-anim">Explore our events updates </h2>
                  <div class=" wow fadeInUp" data-wow-delay=".3s">

                    </a>
                  </div>
                </div>
              </div>

              <div class="col-12 col-lg-8 ">
                <div class="project-wrapper h7-project-wrapper">

                  <div class="project-item h4-project-item tj-sticky-panel">

                    <div class="project-img">
                      <img src="assets/images/gallery/1.jpg" alt="Image">
                    </div>
                    <div class="project-content">
                      <div class="project-text">
                        <div>
                          <h3 class="title"><a href="#">Event Title Name</a></h3>

                        </div>
                        <a class="tji-icon-btn" href="#">
                          <i class="tji-arrow-right-long"></i>
                        </a>
                      </div>
                    </div>
                  </div>

                  <div class="project-item h4-project-item tj-sticky-panel">
                    <div class="project-img">
                      <img src="assets/images/gallery/2.jpg" alt="Image">
                    </div>
                    <div class="project-content">
                      <div class="project-text">
                        <div>

                          <h3 class="title"><a href="#">Event Title Name</a></h3>

                        </div>
                        <a class="tji-icon-btn" href="#">
                          <i class="tji-arrow-right-long"></i>
                        </a>
                      </div>
                    </div>
                  </div>

                  <div class="project-item h4-project-item tj-sticky-panel">
                    <div class="project-img">
                      <img src="assets/images/gallery/3.jpg" alt="Image">
                    </div>
                    <div class="project-content">
                      <div class="project-text">
                        <div>
                          <h3 class="title"><a href="#">Event Title Name</a></h3>

                        </div>
                        <a class="tji-icon-btn" href="#">
                          <i class="tji-arrow-right-long"></i>
                        </a>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Project Section -->

		<!-- start: Team Section -->
        <section class="h7-team section-gap section-gap-x" style="margin-bottom: 80px;">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="sec-heading style-2 style-7 sec-heading-centered">
                  <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> Event & News</span>
                  <h2 class="sec-title text-anim">Explore our events updates</h2>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="h7-team-wrapper">
                  <div class="h7-team-marquee swiper">
                    <div class="swiper-wrapper">
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/4.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/5.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/6.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/7.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/8.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/9.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/10.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/11.jpg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div dir="rtl" class="h7-team-marquee swiper">
                    <div class="swiper-wrapper">
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/12.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/13.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/10.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/11.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/6.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/7.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Title of the event</a></h5>
                            <span class="designation">Event Name</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/8.jpg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="team-item">
                          <div class="team-content">
                            <h5 class="title"><a href="#">Caleb Turner</a></h5>
                            <span class="designation">Chief Executive</span>
                          </div>
                          <div class="team-img">
                            <img src="assets/images/gallery/9.jpg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>

              </div>

            </div>
          </div>
          <div class="bg-shape-3">
            <img src="./assets/images/shape/h7-testimonial-shape-blur.svg" alt="">
          </div>
        </section>
        <!-- end: Team Section -->

		<!-- Image Popup -->




     <?php include("layouts/footer-top-banner.php"); ?>
      </main>

      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->

    </div>
  </div>

  		<div id="imgPopup" class="img-popup">
		<img id="popupImg" src="" alt="">
		</div>
  <script>
// 	const popup = document.getElementById("imgPopup");
// const popupImg = document.getElementById("popupImg");

// document.querySelectorAll(".project-item img, .project-item a").forEach(el => {
//   el.addEventListener("click", (e) => {
//     e.preventDefault();
//     const img = el.closest(".project-item").querySelector("img");
//     popupImg.src = img.src;
//     popup.classList.add("active");
//   });
// });

// popup.addEventListener("click", () => {
//   popup.classList.remove("active");
// });


const popup = document.getElementById("imgPopup");
const popupImg = document.getElementById("popupImg");

// Select clickable elements from BOTH sections
const clickTargets = document.querySelectorAll(
  ".project-item img, .project-item a, .team-item img, .team-item .title a"
);

// Add click listener
clickTargets.forEach(el => {
  el.addEventListener("click", (e) => {
    e.preventDefault();

    // find the closest container (project-item or team-item)
    const parent = el.closest(".project-item, .team-item");

    // get image inside that block
    const img = parent.querySelector("img");

    popupImg.src = img.src;
    popup.classList.add("active");
  });
});

// Close popup on click
popup.addEventListener("click", () => {
  popup.classList.remove("active");
});


  </script>
  <?php include("layouts/script.php"); ?>
</body>
</html>
