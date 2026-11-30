<?php
session_start();
// $redirect_to=basename($_SERVER['REQUEST_URI']) ? './' .basename($_SERVER['REQUEST_URI']) : './';
// If user is already logged in, redirect them before sending any output
if (isset($_SESSION['user'])) {
  // $redirect_to = basename($_SERVER['REQUEST_URI']) ? './' .basename($_SERVER['REQUEST_URI']) : './';
  // echo $redirect_to;
  header("Location: ./");
  exit;
}

?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

        <!-- start: Login Section -->
        <section class="full-width tj-page__area section-gap">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="tj-page__container">
                  <div class="tj-entry__content">
                    <div class="woocommerce">
                      <div class="woo-login-form">
                        <h3>Login</h3>
                        <form class="woocommerce-form woocommerce-form-login login" id="loginForm">
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="username">Email address&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <input type="email" name="username" id="username" autocomplete="username" value=""
                              required aria-required="true">
                          </p>
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="password">Password&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <span class="password-input"><input type="password" name="password" id="password"
                                autocomplete="current-password" required aria-required="true"><button type="button"
                                class="show-password-input" aria-label="Show password"
                                aria-describedby="password"></button></span>
                          </p>
                          <div class="row form-row algin-items-center rg-15">
                            <div class="col-6">
                              <label
                                class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                                <input class="woocommerce-form__input woocommerce-form__input-checkbox"
                                  name="rememberme" type="checkbox" id="rememberme" value="forever"> <span>Remember
                                  me</span>
                              </label>
                            </div>
                            <div class="col-6 text-end">
                              <p class="woocommerce-LostPassword lost_password">
                                <a href="./password">Lost your
                                  password?</a>
                              </p> 
                            </div>
                            <div class="col-sm-12">
                              <button type="submit" class="woocommerce-button button woocommerce-form-login__submit"
                                name="login">
                                <span class="btn-text"><span>Login</span></span>
                              </button>
                            </div>
                          </div>
                          <!-- Social Sign-In Section -->
                          <div class="social-login mt-4 text-center">
                            <h6 class="text-muted mb-2">or sign in with</h6>
                            <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-light border p-2">
                              <i class="fab fa-apple fa-lg"></i>
                            </a>
                            <a href="#" class="btn btn-light border p-2" style="color:#DB4437;">
                              <i class="fab fa-google fa-lg"></i>
                            </a>
                            <a href="#" class="btn btn-light border p-2" style="color:#1877F2;">
                              <i class="fab fa-facebook-f fa-lg"></i>
                            </a>
                            </div>
                            <p class="mt-3 text-muted">
                              Don’t have an account? <a href="./register" class="text-success fw-bold">SIGN UP</a>
                            </p>
                          </div>
                          <!-- End Social Sign-In -->
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Login Section -->

		<?php include("layouts/footer-top-banner.php"); ?>
      </main>

      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>;

<script>
$(document).ready(function(){
    function showSuccess() {
      Swal.fire({
        icon: 'success',
        title: 'Login Successful',
        text: 'You have been logged in successfully.',
        confirmButtonText: 'Continue'
      }).then(() => {
        var redirectUrl = <?php echo json_encode($redirect_to ?? './'); ?>;
        window.location.href = redirectUrl;
      });
    }
    $('#loginForm').on('submit', function(e){
        e.preventDefault(); // prevent normal form submit

        var formData = {
            email: $('#username').val(),
            password: $('#password').val(),
        };
        console.log(formData);
        
        $.ajax({
          url: '<?=$API_URL;?>/api/platform/login',
          type: 'POST',
          contentType: 'application/json',
          data: JSON.stringify(formData),
          success: function(response){   
            response = response.data || {};           
            if (response && response.token) {
              console.log(response.token);

              $.ajax({
                  url: 'store_session.php',
                  type: 'GET',
                  data: {
                      token: response.token,
                      email: formData.email,
                      userData: JSON.stringify(response.user || {})
                  },
                  success: function(sessionResp) {                    
                      var sessionData = sessionResp;
                      if (sessionData && sessionData.success) {
                          // Show success and redirect
                          showSuccess();
                      } else {
                        Swal.fire({ icon: 'error', title: 'Login error', text: "Something Went wrong, Please try again. 111111111" });
                      }
                  },
                  error: function(status, error) {
                    console.log(error);
                    
                      Swal.fire({ icon: 'error', title: 'Login error', text: "Something Went wrong, Please try again. 2222222222222" });
                  }
              });
            } else {
              var msg = response.message || 'Login failed';
              Swal.fire({ icon: 'error', title: 'Login error', text: msg });
            }
          },
          error: function(status, error){
            // console.log(status);
            // console.log(error);
            
            if (status) {
              var msg = (status.responseJSON && status.responseJSON.message) || 'Login failed';
              if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Login error', text: msg });
              } else {
                Swal.fire({ icon: 'error', title: 'Login error', text: "Something Went wrong, Please try again." });
              }
            } else {
              Swal.fire({ icon: 'error', title: 'Login error', text: "Something Went wrong, Please try again." });
            }
              console.error('Login error:', error);
          }
        });
    });

});
</script>
  <?php include("layouts/script.php"); ?>
</body>
</html>
