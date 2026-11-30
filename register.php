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

/* Custom registration form styles (replaces Bootstrap form classes) */
.cust-card {
  background: transparent; /* use page background color */
  border-radius: 8px;
  padding: 26px;
  box-shadow: none; /* remove shadow so it blends with page */
}
.registration-form-wrapper {
  display: block;
  width: 100%;
  box-sizing: border-box;
  padding-left: 12px;
  padding-right: 12px;
}
.registration-form {
  width: 100%;
}
.cust-label {
  display: block;
  margin-bottom: 6px;
  color: #2b2b2b;
  font-weight: 500;
}
.cust-input {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #222;
  border-radius: 8px;
  /* background: #f3f6f5; */
  box-sizing: border-box;
  font-size: 15px;
  min-height: 46px; /* uniform control height */
  height: 46px; /* enforce identical rendered height across controls */
  line-height: 20px;
}
.cust-input:focus {
  outline: none;
  border-color: #0b9a3e;
  box-shadow: 0 0 0 4px rgba(11,154,62,0.06);
}
.cust-input-wrap { display:flex; align-items:center; gap:8px; }
.cust-input-wrap .cust-input { flex:1; margin:0; }
.cust-toggle { display:none; }
.cust-checkbox { display:flex; align-items:flex-start; gap:10px; }
.cust-checkbox-input { width:16px; height:16px; margin-top:4px; }
.cust-checkbox-label { color:#444; }
.cust-submit {
  background: #0b9a3e;
  color: #fff;
  border: none;
  padding: 12px 16px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  width: 100%; /* match field width */
  min-height: 46px; /* match field height */
  display: inline-block;
}
.cust-submit:disabled { opacity: .6; cursor: not-allowed; }
.text-muted { color: #6c757d; }

/* Ensure consistent vertical gap between form rows (fixes margin issues) */
.registration-form > div { margin-bottom: 14px !important; }

/* Responsive widths and spacing */
@media (min-width: 1200px) {
  .registration-form-wrapper { max-width: 680px; margin: 0 auto; padding-left:0; padding-right:0; }
}
@media (min-width: 768px) and (max-width:1199px) {
  .registration-form-wrapper { max-width: 560px; margin: 0 auto; padding-left:0; padding-right:0; }
}
@media (max-width: 767px) {
  .cust-card { padding: 16px; border-radius: 6px; }
  .cust-input { padding: 10px 12px; }
  .registration-form-wrapper { padding-left: 12px; padding-right: 12px; }
}
@media (max-width: 420px) {
  .cust-card { padding: 12px; border-radius: 0; }
  .cust-label { font-size: 14px; }
  .cust-input { font-size: 14px; padding: 10px; }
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
            <div class="row justify-content-center">
              <div class="col-12 col-md-8 col-lg-6">
                <div class="tj-page__container">
                  <div class="tj-entry__content">
                    <div class="cust-card registration-form-wrapper">
                      <h3 style="margin-bottom:18px;">Registration</h3>

                      <form class="registration-form" method="POST" novalidate="">
                        <div style="margin-bottom:14px;">
                          <label for="username" class="cust-label">Full Name <span style="color:#dc3545">*</span></label>
                          <input type="text" name="Full Name" id="username" class="cust-input" autocomplete="username" value="" required aria-required="true">
                        </div>

                        <div style="margin-bottom:14px;">
                          <label for="email_id" class="cust-label">Email ID <span style="color:#dc3545">*</span></label>
                          <input type="email" name="email_id" id="email_id" class="cust-input" autocomplete="email" value="" required aria-required="true">
                        </div>

                        <div style="margin-bottom:14px;">
                          <label for="mobile_number" class="cust-label">Mobile Number <span style="color:#dc3545">*</span></label>
                          <input type="text" name="mobile_number" id="mobile_number" class="cust-input" autocomplete="tel" value="" required aria-required="true">
                        </div>

                        <div style="margin-bottom:14px;">
                          <label for="gender" class="cust-label">Gender <span style="color:#dc3545">*</span></label>
                          <select id="gender" name="gender" class="cust-input" aria-label="Gender" required aria-required="true">
                            <option value="">Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                          </select>
                        </div>

                        <div style="margin-bottom:14px;">
                          <label for="dob" class="cust-label">Date of Birth <span style="color:#dc3545">*</span></label>
                          <input type="date" id="dob" name="dob" class="cust-input" aria-label="Date of Birth"  required aria-required="true">
                        </div>

                        <div style="margin-bottom:14px;">
                          <label for="password" class="cust-label">Password <span style="color:#dc3545">*</span></label>
                          <div class="cust-input-wrap">
                            <input type="password" name="password" id="password" class="cust-input" autocomplete="new-password" required aria-required="true">
                          </div>
                        </div>

                        <div style="margin-bottom:14px;">
                          <label for="confirm_password" class="cust-label">Confirm Password <span style="color:#dc3545">*</span></label>
                          <div class="cust-input-wrap">
                            <input type="password" name="confirm_password" id="confirm_password" class="cust-input" autocomplete="new-password" required aria-required="true">
                          </div>
                        </div>

                        <div style="margin-bottom:14px;" class="cust-checkbox">
                          <input type="checkbox" class="cust-checkbox-input" id="rememberme" name="rememberme" value="forever" required aria-required="true">
                          <label class="cust-checkbox-label" for="rememberme">By Creating an account, you are agree to our <a href="">Terms of Service</a> and <a href="">Privacy Policy</a>.<span style="color:#dc3545"> *</span></label>
                        </div>

                        <div style="margin-top:6px;">
                          <button type="submit" class="submit-btn cust-submit" name="register">Register</button>
                        </div>

                        <div style="text-align:center; margin-top:16px;">
                          <p class="text-muted" style="margin:0;">Already have an account? <a href="./login" class="text-success fw-bold">LOGIN</a></p>
                        </div>
                      </form>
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

  const form = $('.registration-form');

  /* =========================
     Helper functions
  ========================= */
  function showError($input, message) {
    $input.addClass('is-invalid');

    // Find the proper container to display the error below the whole field
    var $container = $input.closest('.cust-input-wrap');
    if ($container.length) {
      $container = $container.parent();
    } else {
      $container = $input.parent();
    }

    if (!$container.find('.form-error').length) {
      $('<div class="form-error"></div>').appendTo($container);
    }
    $container.find('.form-error').first().text(message).show();
  }

  function clearError($input) {
    $input.removeClass('is-invalid');
    var $container = $input.closest('.cust-input-wrap');
    if ($container.length) {
      $container = $container.parent();
    } else {
      $container = $input.parent();
    }
    $container.find('.form-error').hide();
  }

  /* =========================
     Remove errors on typing (inputs and selects)
  ========================= */
  form.on('input change', 'input, select', function () {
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
    const gender   = $('#gender');
    const dob      = $('#dob');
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

    // allow formatted numbers: strip non-digits and validate length
    const phoneDigits = phone.val().replace(/\D/g, '');
    if (phoneDigits.length < 10 || phoneDigits.length > 15) {
      showError(phone, 'Enter a valid mobile number');
      hasError = true;
    }


    if (!gender.val().trim()) {
      showError(gender, 'Please select your gender');
      hasError = true;
    }

    if (!dob.val().trim()) {
      showError(dob, 'Date of birth is required');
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
      var $termsContainer = terms.closest('.cust-checkbox');
      if (!$termsContainer.length) $termsContainer = terms.closest('label');
      if (!$termsContainer.find('.form-error').length) {
        $('<div class="form-error"></div>').appendTo($termsContainer);
      }
      $termsContainer.find('.form-error').first()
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
      gender: gender.val().trim(),
      dob: dob.val().trim(),
      email: email.val().trim(),
      password: password.val()
    };

    const btn = form.find('.submit-btn');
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
