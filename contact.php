<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/Contact.php"); ?>
  <!-- end: Header Area -->
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

        <!-- start: Contact Top Section -->
        <div class="tj-contact-area section-gap">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="sec-heading text-center">
                  <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-box"></i>Contact info</span>
                  <h2 class="sec-title title-anim"><span>Reach</span> Out to Us</h2>
                </div>
              </div>
            </div>
            <div class="row row-gap-4">
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".3s">
                  <div class="contact-icon">
                    <i class="tji-location-3"></i>
                  </div>
                  <h3 class="contact-title">Head Office Address</h3>
                  <p><?php echo $contact_page_data['address']; ?></p>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".5s">
                  <div class="contact-icon">
                    <i class="tji-envelop"></i>
                  </div>
                  <h3 class="contact-title">Email us</h3>
                  <ul class="contact-list">
                    <li><a href="mailto:<?php echo $contact_page_data['email1']; ?>"><?php echo $contact_page_data['email1']; ?></a></li>
                    <li><a href="mailto:<?php echo $contact_page_data['email2']; ?>"><?php echo $contact_page_data['email2']; ?></a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".7s">
                  <div class="contact-icon">
                    <i class="tji-phone"></i>
                  </div>
                  <h3 class="contact-title">Call us</h3>
                  <ul class="contact-list">
                    <li><a href="tel:<?php echo $contact_page_data['phone1']; ?>"><?php echo $contact_page_data['phone1']; ?></a></li>
                    <li><a href="tel:<?php echo $contact_page_data['phone2']; ?>"><?php echo $contact_page_data['phone2']; ?></a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".9s">
                  <div class="contact-icon">
                    <i class="tji-chat"></i>
                  </div>
                  <h3 class="contact-title">Live Chat</h3>
                  <ul class="contact-list">
                    <li><a href="tel:+8801725311663"></a></li>
                    <li class="inactive">Let's Chat for any Emergency</a></li>
                    <li class="inactive">We are Always Active to Chat.</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- end: Contact Top Section -->

        <!-- start: Contact Section -->
        <section class="tj-contact-section-2 section-bottom-gap">
          <div class="container">
            <div class="row">
              <div class="col-lg-6">
                <div class="contact-form wow fadeInUp" data-wow-delay=".1s">
                  <h3 class="title">Feel Free to Get in Touch or Visit our Location.</h3>
                  <form id="contact-form">
                    <div class="row">
                      <div class="col-sm-6">
                        <label class="cf-label">Full Name <span class="text-danger">*</span></label>
                        <div class="form-input">
                          <input type="text" name="name" id="name" required pattern="[A-Za-z\s]+" title="Name can contain only letters and spaces">
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <label class="cf-label">Email Address <span class="text-danger">*</span></label>
                        <div class="form-input">
                          <input type="email" name="email" id="email" required title="Enter a valid email address">
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <label class="cf-label">Phone number <span class="text-danger">*</span></label>
                        <div class="form-input">
                          <input type="tel" name="phone" id="phone" required pattern="(\+8801|01)[3-9][0-9]{8}" title="Enter a valid Bangladeshi phone number (01XXXXXXXXX or +8801XXXXXXXXX)">
                        </div>
                      </div>
                      
                      <div class="col-sm-6">
                        <label class="cf-label">Select Type<span class="text-danger">*</span></label>
                        <div class="form-input">
                          <div class="tj-nice-select-box">
                            <div class="tj-select">
                              <select name="type" id="type" required>
                                <option value="">Chose a option</option>
                                <option value="Business Meeting">Business Meeting</option>
                                <option value="Medicine Issue">Medicine Issue</option>
                                <option value="Medical Support">Medical Support</option>
                                <option value="Corporate Agreement">Corporate Agreement</option>
                                <option value="International Partner">International Partner</option>
                                <option value="CSR Support">CSR Support</option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-12">
                        <label class="cf-label">Type message <span class="text-danger">*</span></label>
                        <div class="form-input message-input">
                          <textarea name="message" id="message" required minlength="10" title="Message must be at least 10 characters long"></textarea>
                        </div>
                      </div>
                      <div class="submit-btn">
                        <button class="tj-primary-btn" type="submit">
                          <span class="btn-text"><span>Submit Now</span></span>
                          <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="map-area wow fadeInUp" data-wow-delay=".3s">
                  <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d913.0114781696044!2d90.39412043988703!3d23.745742106600787!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b95f5b9ed065%3A0xeec048d7fb8ca3f1!2z4Kaw4KeC4Kaq4Ka-4Kav4Ka84KaoIOCmn-CnjeCmsOCnh-CmoSDgprjgp4fgpqjgp43gpp_gpr7gprAg4Kau4Ka44KeN4KaVICjgprDgp4Hgpqsg4Kaf4KaqKQ!5e0!3m2!1sbn!2sbd!4v1758535104954!5m2!1sbn!2sbd"></iframe>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Contact Section -->

		<!-- start: Blog Section -->
        <section class="tj-blog-section h6-blog section-gap-3">
          <div class="container">
            <div class="row row-gap-4 h6-blog-wrapper">
              <?php foreach ($contact_page_data['gallery'] as $gallery) { ?>
                <div class="col-xl-3 col-md-6">
                  <div class="blog-item wow fadeInUp" data-wow-delay=".4s">
                    <div class="blog-thumb">
                      <a href="<?=$IMAGE_URL . $gallery['image'];?>"><img src="<?=$IMAGE_URL . $gallery['image'];?>" alt=""></a>
                    </div>
                  </div>
                </div>
              <?php } ?>

              <!-- <div class="col-xl-3 col-md-6">
                <div class="blog-item wow fadeInUp" data-wow-delay=".4s">
                  <div class="blog-thumb">
                    <a href="#"><img src="assets/images/office/2.jpg" alt=""></a>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-md-6">
                <div class="blog-item wow fadeInUp" data-wow-delay=".4s">
                  <div class="blog-thumb">
                    <a href="#"><img src="assets/images/office/3.jpg" alt=""></a>
                  </div>
                </div>
              </div>
			        <div class="col-xl-3 col-md-6">
                <div class="blog-item wow fadeInUp" data-wow-delay=".4s">
                  <div class="blog-thumb">
                    <a href="#"><img src="assets/images/office/4.jpg" alt=""></a>
                  </div>
                </div>
              </div> -->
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
    /*-------------------------------------
      Contact Form
    -------------------------------------*/
    $('#contact-form').submit(function(e) {
      e.preventDefault();
      const name = $('#name');
      const email = $('#email');
      const phone = $('#phone');
      const type = $('#type');
      const message = $('#message');
      var body = {
          name: name.val().trim(),
          email: email.val().trim(),
          phone: phone.val().trim(),
          type: type.val().trim(),
          message: message.val().trim()
      };         
      $.ajax({
        type: "POST",
        url: "<?=$API_URL;?>/api/contact-inquiries",
        data: JSON.stringify(body),
        contentType: "application/json",
        success: function(response) {
          alert('Message sent successfully!');
          $('#contact-form')[0].reset();
        },
        error: function(dt) {
          console.log(dt);
          
          alert('Could not connect to the server. Please try again later.');
        }
      });
    });
  </script>
</body>

</html>