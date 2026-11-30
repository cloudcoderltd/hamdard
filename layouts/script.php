<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/gsap.min.js"></script>
<script src="assets/js/ScrollSmoother.js"></script>
<script src="assets/js/gsap-scroll-to-plugin.min.js"></script>
<script src="assets/js/gsap-scroll-trigger.min.js"></script>
<script src="assets/js/gsap-split-text.min.js"></script>
<!-- <script src="assets/js/jquery.nice-select.min.js"></script> -->
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/venobox.min.js"></script>
<script src="assets/js/appear.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script src="assets/js/meanmenu.js"></script>
<script src="assets/js/range-slider.js"></script>
<script src="assets/js/main.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  const mainImage = document.getElementById("mainImage");
  const thumbnails = document.querySelectorAll(".team-thumbnails img");

  thumbnails.forEach(thumb => {
    thumb.addEventListener("click", () => {
      // Change main image
      const newSrc = thumb.getAttribute("data-large");
      mainImage.src = newSrc;

      // Remove active class from all thumbnails
      thumbnails.forEach(t => t.classList.remove("active"));
      // Add active class to clicked one
      thumb.classList.add("active");
    });
  });
</script>
<script>
  // (function(d,t) {
  //   var BASE_URL="https://app.chatwoot.com";
  //   var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
  //   g.src=BASE_URL+"/packs/js/sdk.js";
  //   g.async = true;
  //   s.parentNode.insertBefore(g,s);
  //   g.onload=function(){
  //     window.chatwootSDK.run({
  //       websiteToken: '6LuDn6ibscuXoeL2PK6hH4Be',
  //       baseUrl: BASE_URL
  //     })
  //   }
  // })(document,"script");
</script>
  <?php include 'search.php'; ?>
