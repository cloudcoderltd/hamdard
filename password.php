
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



        <!-- start: Password Section -->
        <section class="full-width tj-page__area section-gap">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="tj-page__container">
                  <div class="tj-entry__content">
                    <div class="woocommerce">
                      <div class="woo-lost-password">
                        <h3>Forgot password?</h3>
                        <p>Please enter your email address carefully.</p>

                        <form method="post" class="woocommerce-ResetPassword lost_reset_password">
                          <p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
                            <label for="user_login">Email address&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <input class="woocommerce-Input woocommerce-Input--text input-text" type="email"
                              name="user_login" id="user_login" autocomplete="username" required=""
                              aria-required="true">
                          </p>

                          <div class="clear"></div>


                          <p class="woocommerce-form-row form-row">
                            <input type="hidden" name="wc_reset_password" value="true">
                            <button type="submit" class="woocommerce-Button button" value="Reset password">
                              <span class="btn-text"><span>Reset password</span></span>
                            </button>
                          </p>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Password Section -->
    <?php include("layouts/footer-top-banner.php"); ?>

      </main>

      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->

    </div>
  </div>

  <?php include("layouts/script.php"); ?>
  <style>
    /* Ensure SweetAlert buttons match the page reset button (include border) */
    .swal2-popup .submit-btn {
      height: 40px;
      padding: 0 20px;
      margin-top: 20px;
      margin-left: 30px;
      font-weight: 600;
      font-size: 18px;
      line-height: 24px;
      text-transform: capitalize;
      color: var(--tj-color-common-white);
      display: -webkit-inline-box;
      display: -ms-inline-flexbox;
      display: inline-flex;
      gap: 6px;
      background: var(--tj-color-theme-primary);
      -webkit-box-pack: center;
      -ms-flex-pack: center;
      justify-content: center;
      -webkit-box-align: center;
      -ms-flex-align: center;
      align-items: center;
      -webkit-transition: all 0.4s ease-out 0s;
      transition: all 0.4s ease-out 0s;
      border-radius: 50px;
    }
    .swal2-popup .submit-btn:hover {
      background: #000000e1;
      border-color: #007a33;
    }
    .swal2-popup .submit-btn[disabled] {
      opacity: 0.6;
      cursor: not-allowed;
    }
    /* Cancel button: white background, green border and text */
    .swal2-popup .cancel-btn {
      /* background: #fa0d0d;
      color: #ffffff;
      border: 1px solid #fa0d0d; */
      height: 40px;
      padding: 0 20px;
      margin-top: 20px;
      margin-left: 30px;
      font-weight: 600;
      font-size: 18px;
      line-height: 24px;
      text-transform: capitalize;
      color: var(--tj-color-common-white);
      display: -webkit-inline-box;
      display: -ms-inline-flexbox;
      display: inline-flex;
      gap: 6px;
      background: var(--tj-color-theme-primary);
      -webkit-box-pack: center;
      -ms-flex-pack: center;
      justify-content: center;
      -webkit-box-align: center;
      -ms-flex-align: center;
      align-items: center;
      -webkit-transition: all 0.4s ease-out 0s;
      transition: all 0.4s ease-out 0s;
      border-radius: 50px;
    }
    .swal2-popup .cancel-btn:hover {
      background: #fa0d0d;
      color: #ffffff;
    }
  </style>
  <script>
    $(function () {
      $('.lost_reset_password').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        var email = $form.find('input[name="user_login"]').val().trim();
        if (!email) {
          if (window.Swal) Swal.fire({ title: 'Please enter your email address.', icon: 'error' });
          else alert('Please enter your email address.');
          return;
        }
        var $btn = $form.find('button[type="submit"]');
        $btn.prop('disabled', true);

        $.ajax({
          url: '<?=$API_URL;?>/api/platform/forget-password',
          method: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({ email: email }),
          success: function (res) {
            console.log(res);
            // If API returned resetToken, prompt for new password
            if (res && res.status === 'success' && res.resetToken) {
              var emailVal = email;
              Swal.fire({
                title: 'Set New Password',
                html:
                  '<input type="password" id="swal-pass" class="swal2-input" placeholder="New password">' +
                  '<input type="password" id="swal-pass-confirm" class="swal2-input" placeholder="Confirm password">',
                focusConfirm: false,
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Submit',
                buttonsStyling: false,
                customClass: { confirmButton: 'woocommerce-Button button submit-btn', cancelButton: 'woocommerce-Button button cancel-btn' },
                preConfirm: function () {
                  var pass = document.getElementById('swal-pass').value;
                  var confirm = document.getElementById('swal-pass-confirm').value;
                  if (!pass) {
                    Swal.showValidationMessage('Enter a password');
                    return false;
                  }
                  if (pass.length < 6) {
                    Swal.showValidationMessage('Password must be at least 6 characters');
                    return false;
                  }
                  if (pass !== confirm) {
                    Swal.showValidationMessage('Passwords do not match');
                    return false;
                  }
                  return { password: pass };
                }
              }).then(function (result) {
                if (result.isConfirmed && result.value && result.value.password) {
                  Swal.fire({ title: 'Updating...', didOpen: function () { Swal.showLoading(); }, allowOutsideClick: false });
                  $.ajax({
                    url: '<?=$API_URL;?>/api/platform/reset-password',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ token: res.resetToken, newPassword: result.value.password }),
                    success: function (r2) {
                      Swal.fire({ title: 'Success', text: (r2 && r2.message) ? r2.message : 'Password has been reset.', icon: 'success' });
                      $form[0].reset();
                      window.location.href = 'login.php';
                    },
                    error: function (xhr2) {
                      var err2 = (xhr2 && xhr2.responseJSON && xhr2.responseJSON.message) ? xhr2.responseJSON.message : 'Failed to reset password.';
                      Swal.fire({ title: 'Error', text: err2, icon: 'error' });
                    }
                  });
                }
              });
            } else {
              var msg = (res && res.message) ? res.message : 'If the email is registered, a reset link has been sent.';
              if (window.Swal) Swal.fire({ title: 'Success', text: msg, icon: 'success' });
              else alert(msg);
              $form[0].reset();
            }
          },
          error: function (xhr) {
            var err = (xhr && xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send reset request.';
            if (window.Swal) Swal.fire({ title: 'Error', text: err, icon: 'error' });
            else alert(err);
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });
    });
  </script>
</body>
</html>
