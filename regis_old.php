<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
<style>
.form-error {
  color: #dc3545;
  font-size: 13px;
  margin-top: 4px;
}
.is-invalid {
  border-color: #dc3545 !important;
}
</style>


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
                        <h3>Registration</h3>
                        <form class="woocommerce-form woocommerce-form-login login" method="POST" novalidate="">
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="username">Full Name&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <input type="text" name="Full Name" id="username" autocomplete="username" value=""
                              required aria-required="true">
                          </p>
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="email_id">Email ID&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <input type="text" name="email_id" id="email_id" autocomplete="email_id" value=""
                              required aria-required="true">
                          </p>
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="mobile_number">Mobile Number&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <input type="text" name="mobile_number" id="mobile_number" autocomplete="mobile_number" value=""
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
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="confirm_password">Confirm Password&nbsp;<span class="required"
                                aria-hidden="true">*</span></label>
                            <span class="password-input"><input type="password" name="confirm_password" id="confirm_password"
                                autocomplete="current-password" required aria-required="true"><button type="button"
                                class="show-password-input" aria-label="Show password"
                                aria-describedby="confirm_password"></button></span>
                          </p>
                          <div class="row form-row algin-items-center rg-15">
                            <div class="col-12">
                              <label
                                class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                                <input class="woocommerce-form__input woocommerce-form__input-checkbox"
                                  name="rememberme" type="checkbox" id="rememberme" value="forever"> <span>By Creating an account, you are agree to our <a href="">Terms of Service</a> and <a href="">Privacy Policy</a>.</span>
                              </label>
                            </div>
                            <div class="col-sm-12">
                              <button type="submit" class="woocommerce-button button woocommerce-form-login__submit"
                                name="login" value="Log in">
                                <span class="btn-text"><span>Register</span></span>
                              </button>
                              <div class="social-login mt-4 text-center">
                                <p class="mt-3 text-muted">
                                  Already have an account? <a href="./login" class="text-success fw-bold">LOGIN</a>
                                </p>
                              </div>
                            </div>
                          </div>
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
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>
jQuery(document).ready(function ($) {

  const form = $('.woocommerce-form-login');

  /* =========================
     Helper functions
  ========================= */
  function showError($input, message) {
    $input.addClass('is-invalid');

    if (!$input.next('.form-error').length) {
      $('<div class="form-error"></div>').insertAfter($input);
    }
    $input.next('.form-error').text(message).show();
  }

  function clearError($input) {
    $input.removeClass('is-invalid');
    $input.next('.form-error').hide();
  }

  /* =========================
     Remove errors on typing
  ========================= */
  form.on('input change', 'input', function () {
    clearError($(this));
  });

  /* =========================
     FORCE STOP SUBMIT
  ========================= */
  form.on('submit', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation(); // 🔥 critical for WooCommerce
    e.stopPropagation();

    let hasError = false;

    const name     = $('#username');
    const email    = $('#email_id');
    const phone    = $('#mobile_number');
    const password = $('#password');
    const confirm  = $('#confirm_password');
    const terms    = $('#rememberme');

    /* ---------- Validation ---------- */
    if (!name.val().trim()) {
      showError(name, 'Full Name is required');
      hasError = true;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.val())) {
      showError(email, 'Enter a valid email address');
      hasError = true;
    }

    if (!/^[0-9]{10,15}$/.test(phone.val())) {
      showError(phone, 'Enter a valid mobile number');
      hasError = true;
    }

    if (password.val().length < 6) {
      showError(password, 'Password must be at least 6 characters');
      hasError = true;
    }

    if (password.val() !== confirm.val()) {
      showError(confirm, 'Passwords do not match');
      hasError = true;
    }

    if (!terms.is(':checked')) {
      if (!terms.closest('label').find('.form-error').length) {
        $('<div class="form-error"></div>').appendTo(terms.closest('label'));
      }
      terms.closest('label').find('.form-error')
        .text('You must agree to the terms')
        .show();
      hasError = true;
    }

    if (hasError) return false; // ⛔ STOP HERE

    /* =========================
       API PAYLOAD
    ========================= */
    const payload = {
      name: name.val().trim(),
      phone: phone.val().trim(),
      email: email.val().trim(),
      password: password.val()
    };

    const btn = form.find('.woocommerce-form-login__submit');
    btn.prop('disabled', true).text('Registering...');

    /* =========================
       AJAX
    ========================= */
    $.ajax({
      url: '<?=$API_URL;?>/api/platform/signup',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload),

      success: function () {
        // $('<div class="text-success mt-2">Registration successful!</div>')
        //   .insertAfter(btn);
            Swal.fire({
              icon: 'success',
              title: 'Registered!',
              text: 'Your account has been created.',
              confirmButtonText: 'Go to login'
            }).then(() => {
              window.location.href = 'login.php';
            });
        form[0].reset();
      },

      error: function (xhr) {
        $('<div class="form-error mt-2"></div>')
          .text(xhr.responseJSON?.message || 'Registration failed')
          .insertAfter(btn);
      },

      complete: function () {
        btn.prop('disabled', false).text('Register');
      }
    });

    return false; // 🔥 ABSOLUTE STOP
  });
});
</script>



  <?php include("layouts/script.php"); ?>
</body>
</html>
