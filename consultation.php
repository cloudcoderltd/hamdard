
<!doctype html>
<html class="no-js" lang="en">
<head>
  	<?php include("layouts/head.php"); ?>
	<?php include("config.php"); ?>
	<!-- <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script> -->

	<style>
				/* === General Layout === */
			.sickness-form-section {
				background: #fff;
				padding: 60px 0;
			}

			.form-title {
				text-align: center;
				font-size: 20px;
				font-weight: 700;
				margin-bottom: 25px;
			}

			/* === Form Box === */
			.sickness-form .form-group {
				border: 2px dashed #18b11f;
				border-radius: 10px;
				padding: 15px;
				margin-bottom: 18px;
				background: #f9fff9;
			}

			.sickness-form label {
				display: block;
				font-weight: 600;
				color: #000;
				font-size: 14px;
				margin-bottom: 6px;
			}

			/* === Inputs === */
			.sickness-form input[type="text"],
			.sickness-form input[type="email"],
			.sickness-form input[type="number"] {
				width: 100%;
				border: none;
				border-bottom: 1px solid #ccc;
				background: transparent;
				outline: none;
				font-size: 14px;
				padding: 5px 0;
				color: #000;
			}

			/* === Checkbox Group === */
			.checkbox-group {
				display: flex;
				flex-direction: column;
				gap: 5px;
				margin-top: 5px;
			}

			.checkbox-group label {
				font-weight: 500;
				color: #333;
				font-size: 14px;
			}

			.checkbox-group input[type="checkbox"] {
				margin-right: 6px;
				accent-color: #18b11f;
			}

			/* === Terms Link === */
			.terms-link {
				color: #18b11f;
				font-weight: 600;
				text-decoration: none;
			}

			.terms-link:hover {
				text-decoration: underline;
			}

			/* === Submit Button === */
			.form-submit button {
				background: #18b11f;
				color: #fff;
				border: none;
				border-radius: 8px;
				width: 100%;
				padding: 12px;
				font-size: 16px;
				font-weight: 600;
				cursor: pointer;
				transition: 0.3s ease;
			}

			.form-submit button:hover {
				background: #0d8f12;
			}

			/* === Responsive === */
			@media (max-width: 768px) {
				.sickness-form-section {
					padding: 40px 10px;
				}
			}

			/* Make select and textarea look like text inputs */
			.sickness-form textarea {
				width: 100%;
				display: block;
				box-sizing: border-box;
				border: none;
				border-bottom: 1px solid #ccc;
				background: transparent;
				outline: none;
				font-size: 14px;
				padding: 6px 0 8px 0;
				color: #000;
				line-height: 1.4;
				resize: vertical;
			}
.sickness-form select {
    width: 100%;
    display: block;
    box-sizing: border-box;

    border: none;
    border-bottom: 1px solid #ccc;
    background: transparent;

    outline: none;
    font-size: 14px;
    padding: 6px 0 8px 0;
    color: #000;
    line-height: 1.4;

    /* Remove default select styles */
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
}
/* Specific lightweight style for this country select to match inputs exactly */
.country_select {
	width: 100%;
	box-sizing: border-box;
	border: none;
	border-bottom: 1px solid #ccc;
	background: transparent !important;
	outline: none;
	font-size: 16px;
	padding: 6px 28px 6px 0;
	color: #000;
	line-height: 25px;
	appearance: none;
	-webkit-appearance: none;
	-moz-appearance: none;
	background-repeat: no-repeat;
	background-position: right 8px center;
	background-size: 12px 12px; */
	/* subtle inline SVG arrow matching input height */
	background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
	height: 28px;
}
.country_select .list {
	max-height: 250px;
	overflow-y: auto;
}
/* small fix for iOS/Android native arrow overlap */
.country_select::-ms-expand { display: none; }
			/* subtle focus color to match other inputs */
			.sickness-form textarea:focus,
			.sickness-form input:focus {
				border-bottom-color: #18b11f;
			}
#country {
    appearance: none;       /* removes default arrow */
    -webkit-appearance: none;
    -moz-appearance: none;
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    background: url('dropdown-arrow.svg') no-repeat right center;
    background-size: 20px;
}
.select2-container .select2-selection--single {
  height: 42px;
  border: 1px solid #ced4da;
  border-radius: .375rem;
  padding: 0 12px;
  display: flex;
  align-items: center;
  box-sizing: border-box;
}
 
.select2-container--default .select2-selection--single .select2-selection__rendered {
  line-height: normal;
  color: #495057;
  font-size: 1rem;
  padding-left: 0;
}
 
.select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 100%;
  right: 10px;
}
 
.select2-dropdown {
  border-radius: .375rem;
  border: 1px solid #ced4da;
}
.select2-container--open .select2-dropdown {
  z-index: 1050; /* higher than Bootstrap modal or navbar */
}
	</style>
</head>
<body>
<?php


$filePath = __DIR__ . "/assets/json/countries.json";

if (file_exists($filePath)) {
    $response = file_get_contents($filePath);
    $countries = json_decode($response, true);
} else {
    $countries = [];
}

?>
  <?php include("layouts/header.php"); ?>
	<?php include("Controllers/Physician.php"); ?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
			<?php include("layouts/top-banner.php"); ?>

		<!-- start: Team Details Section -->
        <section class="team-details slidebar-stickiy-container">
          <div class="container">
            <div class="row justify-content-center">
			   <div class="col-12 col-lg-6">
					<h3 class="form-title">Give information about your Sickness</h3>
					<form class="sickness-form" id="consultation-form" onsubmit="return validateForm()">
						<div class="form-group">
							<label>Name - নাম <span class="text-danger" style="font-size: 24px;">*</span></label>
							<input type="text" name="name" placeholder="Your Answer" required>
						</div>
						<div class="form-group">
							<label>Email - ইমেইল <span class="text-danger" style="font-size: 24px;">*</span></label>
							<input type="email" name="email" placeholder="Your Answer" required>
						</div>
						<div class="form-group">
							<label>Phone - ফোন <span class="text-danger" style="font-size: 24px;">*</span></label>
							<input type="text" name="phone" placeholder="Your Answer" required pattern="[0-9]{10,15}">
						</div>
						<div class="form-group">
							<label>Age - বয়স <span class="text-danger" style="font-size: 24px;">*</span></label>
							<input type="number" name="age" placeholder="Your Answer" required min="1" max="120">
						</div>
						<div class="form-group">
							<label>Gender - লিঙ্গ <span class="text-danger" style="font-size: 24px;">*</span></label>
							<div class="checkbox-group">
								<label><input type="radio" name="gender" value="Male" required> পুরুষ (Male)</label>
								<label><input type="radio" name="gender" value="Female"> মহিলা (Female)</label>
								<label><input type="radio" name="gender" value="Others"> অন্যান্য (Others)</label>
							</div>
						</div>
						<div class="form-group" style="padding:15px 15px 50px 15px;">
							<label>Country - দেশ <span class="text-danger" style="font-size: 24px;">*</span></label>

							<select name="country" id="country" class="select2" required size="5">
								<option value="" disabled selected>Your Answer</option>
								<?php if (!empty($countries)): ?>
									<?php foreach ($countries as $code => $country): ?>
										<option value="<?= htmlspecialchars($country['name']['en']); ?>">
											<?= htmlspecialchars($country['name']['en']); ?>
										</option>
									<?php endforeach; ?>
								<?php else: ?>
									<option disabled>Reload the page to load countries</option>
								<?php endif; ?>
							</select>
							<!-- <input type="text" name="country" placeholder="Your Answer" required> -->
						</div>
						<div class="form-group">
							<label>Sickness Description - রোগের বর্ণনা <span class="text-danger" style="font-size: 24px;">*</span></label>
							<!-- <input type="text" name="sicknessDescription" placeholder="Your Answer" required> -->
							<textarea name="sicknessDescription" id="" placeholder="Your Answer" required></textarea>
						</div>
						<div class="form-group">
							<label>Terms Of Use: <a href="#" class="terms-link">Please Click here to read.</a></label>
							<div class="checkbox-group">
							<label><input type="checkbox" name="terms" required> I accept & agree to the Terms Of Use</label>
							</div>
						</div>
						<!-- <div class="form-group">
							<label>Verify you are human <span class="text-danger" style="font-size: 24px;">*</span></label>
							<div class="cf-turnstile" data-sitekey="1x00000000000000000000AA"></div>
						</div> -->
						<div class="form-submit">
							<button type="submit">Submit</button>
						</div>
					</form>

               </div>

               <!-- right -->
               <div class="col-12 col-lg-6">
                <div class="team-details__content">
                  <h2 class="team-details__name title-anim">Rich or Poor Get your Medical Treatment for Free </h2>
                  <span class="team-details__desig wow fadeInUp" data-wow-delay=".1s"></span>
                  <p class="wow fadeInUp" data-wow-delay=".3s">No matter how your financial situation is, we treat you for free. 
					Receive free treatment from renowned doctors anytime, anywhere from any device. No gimmick, no hidden costs, 
					your treatment is fully free.
				   </p>
                  <div class="team-details__experience">
                    <h4 class="team-details__subtitle wow fadeInUp" data-wow-delay=".3s">Our Doctors </h4>
                    <p class="wow fadeInUp" data-wow-delay=".3s">At Our Free Doctor foundation, we understand that not everyone has the time or inclination to visit a doctor to discuss their healthcare needs-especially when it comes to potentially embarrassing problems. 
						We have developed a convenient doctor/patient interface to bring you a service that allows you to have a medical consultation and order any medication that our doctors prescribe, all from the comfort of your own home.
						Our website is secure, confidential, and user friendly, Once You have come, you are totally free to discuss your condition with our doctors online, while we are primarily an online clinic, we can arrange a face to face consultation with a doctor should you prefer to have a physical examination. The Face to face consultation will take through video call service if necessary for the conditions of patients.</p>

                  </div>
				  <div class="row g-4">
					<!-- Blog Card 2 -->
					<?php foreach ($doctors as $index => $doctor): if ($index==2) {
						break;
					}?>
						<div class="col-lg-6 col-md-6">
							<div class="blog-card">
								<div class="blog-thumb">
									<a href="./doctor-details?id=<?= $doctor['_id']; ?>">
										<img style="height: 220px;" src="<?= $IMAGE_URL . $doctor['thumbnail'] ?? 'assets/images/doctors/do08.png'; ?>" alt="<?= $doctor['name']; ?>">
									</a>
								</div>
								<div class="blog-content">
									<div class="blog-meta">
									<span class="badge"><?= $doctor['expertise']; ?></span>
									<span class="author"></span>
									</div>
									<p class="blog-desc">
										<?= $doctor['name']; ?> - (<?= $doctor['experience']; ?> experienced) 
									</p>
									<a href="./doctor-details?id=<?= $doctor['_id']; ?>" class="read-more">Read More</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>

					<!-- Blog Card 3 -->
					<!-- <div class="col-lg-6 col-md-6">
						<div class="blog-card">
							<div class="blog-thumb">
								<a href="./doctor-details">
								<img style="height: 220px;" src="assets/images/doctors/do04.png" alt="Blog Image">
								</a>
							</div>
							<div class="blog-content">
								<div class="blog-meta">
								<span class="badge">Genaral Physician - Female</span>
								<span class="author"></span>
								</div>
								<p class="blog-desc">
								Dr. Nasrin khanom (18 Years experienced)
								</p>
								<a href="./doctor-details" class="read-more">Read More</a>
							</div>
						</div>
					</div> -->
				  </div>
                </div>
               </div>
            </div>
          </div>
        </section>
        <!-- end: Team Details Section -->

       <?php include("layouts/footer-top-banner.php"); ?>

      </main>

      <!-- start: Footer Section -->
	  <?php include("layouts/footer.php"); ?>
      <!-- end: Footer Section -->

    </div>
  </div>

  <?php include("layouts/script.php"); ?>

  <script>
    // $(document).ready(function() {
    //   // Fetch the JSON list of countries
	//    //$('#country_select').empty(); // Clear existing options
    //   $.getJSON("https://cdn.jsdelivr.net/npm/country-names-list@1.0.0/countries.json", function(countries) {
    //     $.each(countries, function(index, country) {
	// 		// console.log(country.name.en);
	// 		// $('.country_select .list').append($('<li data-value="" class="option selected disabled focus">Your Answer</li>'));
	// 	  $('.country_select .list').append($('<li data-value="'+country.name.en+'" class="option">'+country.name.en+'</li>'));
    //     });
    //   }).fail(function() {
    //     console.error("Failed to load country list.");
    //   });
    // });
	$(document).ready(function() {

		// Init Select2 and attach dropdown to the nearest scrolling/transformed container
		var selectDropdownParent = ($('#smooth-content').length) ? $('#smooth-content') : $('body');
			// Init Select2 and attach dropdown to body to avoid transform/scroll container issues
			$('.select2').select2({
			width: '100%',
			placeholder: "Select option",
			dropdownParent: $('body'),
			dropdownAutoWidth: true
			});

			// Close any open Select2 dropdown when the page is scrolled or resized to avoid misplacement
			$(window).on('scroll resize', function() {
			$('.select2').each(function() {
				var $s = $(this);
				if ($s.data('select2')) {
				$s.select2('close');
				}
			});
			});
						// Workaround: prevent page jumping to top when Select2 opens
		(function() {
			var saved = { winX: 0, winY: 0, smoothScrollTop: 0 };
			$('.select2').on('select2:opening', function() {
			saved.winX = window.pageXOffset || document.documentElement.scrollLeft || 0;
			saved.winY = window.pageYOffset || document.documentElement.scrollTop || 0;
			if ($('#smooth-content').length) {
				saved.smoothScrollTop = $('#smooth-content').scrollTop();
			}
			});
			$('.select2').on('select2:open', function() {
			// restore after any browser-induced jump
			setTimeout(function() {
				window.scrollTo(saved.winX, saved.winY);
				if ($('#smooth-content').length) {
				$('#smooth-content').scrollTop(saved.smoothScrollTop);
				}
			}, 0);
			});
		})();
	});
  </script>
	<script>
		function validateForm() {
			const form = document.getElementById('consultation-form');
			const requiredFields = form.querySelectorAll('[required]');
			const $select = $('#country');
			    if (!$select.val()) {
					alert('Please select a country');
					return false;
				}
			for (let field of requiredFields) {
				if (field.type === 'checkbox' && !field.checked) {
					alert('Please accept the Terms Of Use');
				return false;
				}
				if (field.type !== 'checkbox' && !field.value.trim()) {
					alert('Please fill in all required fields');
				return false;
				}
			}
			const email = form.querySelector('input[name="email"]');
			if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
				alert('Please enter a valid email');
				return false;
			}
			const phone = form.querySelector('input[name="phone"]');
			if (!/^\d{10,15}$/.test(phone.value)) {
				alert('Please enter a valid phone number (10-15 digits)');
				return false;
			}
			const age = form.querySelector('input[name="age"]');
			if (age.value < 1 || age.value > 120) {
				alert('Please enter a valid age between 1 and 120');
				return false;
			}
			const genderRadios = form.querySelectorAll('input[name="gender"]');
			let genderSelected = false;
			for (let radio of genderRadios) {
				if (radio.checked) {
				genderSelected = true;
				break;
				}
			}
			if (!genderSelected) {
				alert('Please select your gender');
				return false;
			}

			// Check CAPTCHA
// 			const token = form.querySelector('input[name="cf-turnstile-response"]');
// 			if (!token || !token.value) {
// 				alert('Please complete the CAPTCHA');
// 				return false;
// 			}

			// Send AJAX request
			const data = {
				name: form.querySelector('input[name="name"]').value,
				email: form.querySelector('input[name="email"]').value,
				phone: form.querySelector('input[name="phone"]').value,
				age: parseInt(form.querySelector('input[name="age"]').value),
				gender: form.querySelector('input[name="gender"]:checked').value,
				country: form.querySelector('[name="country"]').value,
				sicknessDescription: form.querySelector('[name="sicknessDescription"]').value
			};

			fetch('<?=$API_URL;?>/api/consultations', {
				method: 'POST',
				headers: {
				'Content-Type': 'application/json'
				},
				body: JSON.stringify(data)
			})
			.then(response => {
				if (response.ok) {
					// alert('Consultation submitted successfully!');
					swal.fire({
						title: 'Success!',
						text: 'Your consultation has been submitted successfully.',
						icon: 'success',
						confirmButtonText: 'Great'
					}).then(() => {
						// Reset the form and reload the page without query parameters
						form.reset();
						const cleanUrl = window.location.origin + window.location.pathname + (window.location.hash || '');
						window.location.replace(cleanUrl);
					});
					// form.reset();
					// // reload the page without any query parameters
					// const cleanUrl = window.location.origin + window.location.pathname + (window.location.hash || '');
					// window.location.replace(cleanUrl);
				} else {
					// alert('Error submitting Consultation.');
					swal.fire({
						title: 'Error!',
						text: 'There was an error submitting your consultation. Please try again.',
						icon: 'error',
						confirmButtonText: 'Okay'
					});
				}
			})
			.catch(error => {
				// alert('Network error.');
				swal.fire({
						title: 'Error!',
						text: 'There was an error submitting your consultation. Please try again.',
						icon: 'error',
						confirmButtonText: 'Okay'
					});
			});

			return false;
		}
	</script>
</body>
</html>
