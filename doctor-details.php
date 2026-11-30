
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>

  	<style>
		/* 🌿 HEALTH TAB STYLING */
		.health-section {
			margin: 40px auto;
		}

		.health-section .nav-tabs.tab-wrapper {
			display: flex;
			justify-content: center;
			align-items: stretch;
			/* background: linear-gradient(180deg, #b9e7c9 0%, #d8f3dc 100%); */
			border-radius: 12px;
			padding: 6px;
			border: none;
			gap: 10px;
		}

		.health-section .nav-tabs.tab-wrapper .nav-item {
			flex: 1;
		}

		.health-section .nav-tabs.tab-wrapper .nav-link.tab-btn {
			width: 100%;
			background: #028624;
			color: #fff;
			font-weight: 600;
			border-radius: 10px;
			border: none;
			padding: 10px 0;
			font-size: 14px;
			letter-spacing: 0.3px;
			text-align: center;
			transition: all 0.3s ease;
		}

		.health-section .nav-tabs.tab-wrapper .nav-link.tab-btn.active {
			background: #03C033;
			color: #fff;
			box-shadow: inset 0 0 4px rgba(255, 255, 255, 0.3);
		}

		.health-section .nav-tabs.tab-wrapper .nav-link.tab-btn:hover {
			background: #388e3c;
			color: #fff;
			transform: translateY(-1px);
		}

		.health-section .nav-tabs {
			border: none !important;
		}
		.health-section .nav-tabs .nav-link {
			border: none !important;
		}

		/* Fade animation for content */
		.health-section .tab-content > .tab-pane {
			animation: fadeIn 0.4s ease-in-out;
		}
		@keyframes fadeIn {
			from {opacity: 0; transform: translateY(5px);}
			to {opacity: 1; transform: translateY(0);}
		}

		/* 🩺 Tab content box */
		.health-section .tab-content {
			background: #e8f5e9;
			padding: 30px;
			border-radius: 12px;
			border: 1px solid #c8e6c9;
			margin-top: 15px;
		}

		/* 🧑‍⚕️ Review card */
		.review-box {
			background: #f7fff8;
			border: 1px solid #c8e6c9;
			border-radius: 12px;
			padding: 18px;
			display: flex;
			align-items: flex-start;
			gap: 15px;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
		}
		.review-box img {
			width: 55px;
			height: 55px;
			border-radius: 50%;
		}
		.review-content {
			flex: 1;
		}
		.review-stars {
			color: #2e7d32;
			font-size: 14px;
			margin-bottom: 5px;
		}
		.review-meta {
			font-weight: 600;
			color: #2e7d32;
		}
		.review-date {
			color: #6b6b6b;
			font-size: 14px;
			margin-left: 4px;
		}
		.review-text {
			font-size: 15px;
			color: #333;
		}

		/* ✍️ Comment form */
		.comment-wrapper {
			background: #e8f5e9;
			padding: 30px;
			border-radius: 12px;
			margin-top: 25px;
		}
		.comment-wrapper h3 {
			font-weight: 700;
			color: #1b5e20;
			margin-bottom: 20px;
		}
		.comment-wrapper label {
			font-weight: 500;
			margin-bottom: 5px;
			display: block;
			color: #1b5e20;
		}
		.comment-wrapper input,
		.comment-wrapper textarea {
			width: 100%;
			background: #f1faf3;
			border: 1px solid #c8e6c9;
			border-radius: 8px;
			padding: 10px;
			font-size: 14px;
			color: #333;
			transition: 0.3s;
		}
		.comment-wrapper input:focus,
		.comment-wrapper textarea:focus {
			border-color: #43a047;
			background: #ffffff;
			outline: none;
		}

		.comment-rating {
			display: flex;
			align-items: center;
			gap: 10px;
			margin-bottom: 20px;
		}
		.rating-stars {
			position: relative;
			display: inline-block;
			font-size: 22px;
			color: #c8e6c9;
		}
		.rating-stars .fill {
			color: #4caf50;
			position: absolute;
			top: 0;
			left: 0;
			overflow: hidden;
		}
		textarea {
			resize: vertical;
			min-height: 120px;
		}

		.submit-btn {
			background: #43a047;
			border: none;
			color: #fff;
			border-radius: 30px;
			padding: 10px 30px;
			font-weight: 600;
			transition: 0.3s ease;
		}
		.submit-btn:hover {
			background: #2e7d32;
		}
		.form-submit {
			text-align: right;
		}

		@media (max-width: 768px) {
			.review-box {flex-direction: column;}
		}

		.map-icon{
			bottom: 3.5rem !important;
		}
	</style>
    <style>
		/* ===== Doctor Card ===== */
		.doctor-card {
		background: #fff;
		border-radius: 12px;
		box-shadow: 0 3px 8px rgba(0,0,0,0.05);
		overflow: hidden;
		margin-bottom: 30px;
		}

		.doctor-photo {
		/* background: #fdebd3; */
		display: flex;
		justify-content: center;
		align-items: center;
		padding: 30px;
		}

		.doctor-photo img {
		width: 100%;
		/* max-width: 350px; */
		border-radius: 10px;
		}

		.doctor-info {
		padding: 25px;
		background: #f9fef9;
		}

		.doctor-info h4 {
		font-weight: 700;
		color: #111;
		}

		.doctor-info p {
		font-size: 14px;
		color: #555;
		}

		.info-table {
		margin-top: 15px;
		}

		.info-table th {
		width: 180px;
		font-weight: 600;
		text-align: left;
		color: #333;
		font-size: 14px;
		}

		.info-table td {
		font-size: 14px;
		color: #444;
		}

		.degree-table {
		margin-top: 15px;
		}

		.degree-table th {
		background: #d8f1d8;
		color: #333;
		font-weight: 500;
		width: 150px;
		padding: 10px;
		}

		.degree-table td {
		background: #ecf8ec;
		padding: 10px;
		font-size: 14px;
		color: #333;
		}

		/* ===== Tabs ===== */
		.doctor-tabs {
		margin-top: 15px;
		}

		.doctor-tabs .btn {
		width: 33.33%;
		border-radius: 4px 4px 0 0;
		font-weight: 600;
		color: #fff;
		background: #00a84f;
		border: none;
		}

		.doctor-tabs .btn:hover {
		background: #009243;
		}

		/* ===== Review Section ===== */
		.review-box {
		background: #fff;
		border-radius: 8px;
		box-shadow: 0 2px 5px rgba(0,0,0,0.08);
		padding: 18px;
		margin: 20px 0;
		}

		.review-box img {
		width: 50px;
		height: 50px;
		border-radius: 50%;
		margin-right: 10px;
		}

		.review-header {
		display: flex;
		align-items: center;
		margin-bottom: 8px;
		}

		.review-header h6 {
		margin: 0;
		font-weight: 600;
		}

		.review-header small {
		color: #888;
		margin-left: 6px;
		}

		.review-stars {
		color: #00a84f;
		margin-bottom: 5px;
		}

		/* ===== Comment Form ===== */
		.comment-form {
		background: #fff;
		border-radius: 10px;
		padding: 20px;
		box-shadow: 0 3px 6px rgba(0,0,0,0.05);
		}

		.comment-form h5 {
		font-weight: 600;
		margin-bottom: 15px;
		}

		.comment-form label {
		font-weight: 500;
		font-size: 14px;
		}

		.comment-form .form-control {
		border-radius: 6px;
		background: #f4faf6;
		}

		.rating i {
		color: #ccc;
		font-size: 22px;
		cursor: pointer;
		transition: color 0.2s;
		}

		.rating i.active {
		color: #00a84f;
		}

		.btn-submit {
		background: #00a84f;
		color: #fff;
		border: none;
		border-radius: 6px;
		padding: 8px 25px;
		font-weight: 600;
		transition: 0.3s;
		}

		.btn-submit:hover {
		background: #009243;
		}
		.rating-stars span {
			font-size: 24px;
			cursor: pointer;
			color: #ccc;
		}
		.rating-stars span.active {
			color: gold;
		}
  </style>
</head>
<body>
	<?php 
		$isLoggedIn = isset($_SESSION['user']);
		$token = $isLoggedIn ? $_SESSION['user']['token'] : ''; 
	?>
  	<?php include("layouts/header.php"); ?>
	<?php include("Controllers/PhysicianDetails.php"); ?>
	<div id="smooth-wrapper">
		<div id="smooth-content">
		<main id="primary" class="site-main">
			<?php include("layouts/top-banner.php"); ?>
			<section class="tj-careers-details section-gap">
				<div class="container py-5">
					<!-- Doctor Profile -->
					<div class="doctor-card row g-0 align-items-center">
						<div class="col-md-4 doctor-photo text-center">
							<img src="<?= $IMAGE_URL . $physician_details['thumbnail']; ?>" alt="Doctor">
						</div>
						<div class="col-md-8 doctor-info">
							<h4><?= $physician_details['name']; ?></h4>
							<p>
								<?= $physician_details['experience']; ?>
							</p>
							<table class="table info-table">
								<tbody>
									<tr><th>Gender:</th><td><?= $physician_details['gender']; ?></td></tr>
									<tr><th>Experience:</th><td><?= $physician_details['experience']; ?></td></tr>
									<tr><th>Expertise In:</th><td><?= $physician_details['expertise']; ?></td></tr>
									<tr>
										<th>Chamber Location:</th>
										<td><?= $physician_details['healthcareId']['address']; ?> <a href="<?= $physician_details['healthcareId']['mapUrl']; ?>" class="btn btn-sm btn-success ms-2" target="_blank">MAP</a></td>
									</tr>
									<tr>
										<th>Degree: </th>
										<td>
											<?php 
												echo $physician_details['degree'] ? $physician_details['degree'] : "";
												echo $physician_details['degree1'] ? ', '.$physician_details['degree1'] : '';
												echo $physician_details['degree2'] ? ', '.$physician_details['degree2'] : '';
												echo $physician_details['degree3'] ? ', '.$physician_details['degree3'] : ''; 
												echo $physician_details['degree4'] ? ', '.$physician_details['degree4'] : '';
												echo $physician_details['degree5'] ? ', '.$physician_details['degree5'] : '';
											?>
										</td>
									</tr>
								</tbody>
							</table>
							<!-- <table class="table degree-table">
								<tbody>
									<tr><th>Degree-1</th><td><?= $physician_details['degree1']; ?></td></tr>
									<tr><th>Degree-2</th><td><?= $physician_details['degree2']; ?></td></tr>
									<tr><th>Degree-3</th><td><?= $physician_details['degree3']; ?></td></tr>
									<tr><th>Degree-4</th><td><?= $physician_details['degree4']; ?></td></tr>
									<tr><th>Degree-5</th><td><?= $physician_details['degree5']; ?></td></tr>
								</tbody>
							</table> -->
						</div>
					</div>
					<div class="tj-product-details-bottom">
						<div class="row">
							<div class="col-xl-12">
								<div class="health-section">
									<!-- 🌿 TAB BUTTONS -->
									<ul class="nav nav-tabs tab-wrapper" id="healthTab" role="tablist">
										<li class="nav-item" role="presentation">
										<button class="nav-link tab-btn active" id="avail-tab"
											data-bs-toggle="tab" data-bs-target="#avail" type="button" role="tab">
											Availability
										</button>
										</li>
										<li class="nav-item" role="presentation">
										<button class="nav-link tab-btn" id="appoint-tab"
											data-bs-toggle="tab" data-bs-target="#appoint" type="button" role="tab">
											Make Appointment
										</button>
										</li>
										<li class="nav-item" role="presentation">
										<button class="nav-link tab-btn" id="reviews-tab"
											data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
											Reviews
										</button>
										</li>
									</ul>

									<!-- 🌿 TAB CONTENT -->
									<div class="tab-content" id="healthTabContent">
										<!-- Availability --> 
										<div class="tab-pane fade show active" id="avail" role="tabpanel">
											<?php
												$availability = $physician_details['availability'] ?? [];
												$startTime = $physician_details['startTime'] ?? ($physician_details['start_time'] ?? 'N/A');
												$endTime = $physician_details['endTime'] ?? ($physician_details['end_time'] ?? 'N/A');
											?>
											<?php if (!empty($availability) && is_array($availability)): ?>
												<style>
												/* Availability header background and center alignment */
												.availability-table thead th {
													background: linear-gradient(180deg,#0b7a3a,#018142) !important;
													color: #fff !important;
													text-align: center !important;
													padding: 12px 18px !important;
												}
												.availability-table td { text-align: center !important; padding: 14px 18px !important; }
												.availability-table .day-col { font-weight: 600; }
												.availability-table .time-col { color: #666; }
												@media (max-width: 576px) {
													.availability-table thead { display: none; }
													.availability-table tbody td { display: block; text-align: left; }
												}
												</style>
												<div class="schedule-wrap">
													<div class="table-responsive">
														<table class="table availability-table">
															<thead>
																<tr>
																	<th>Day</th>
																	<th>Time</th>
																</tr>
															</thead>
															<tbody>
																<?php foreach ($availability as $day): ?>
																	<tr>
																		<td class="day-col"><?= htmlspecialchars($day) ?></td>
																		<td class="time-col"><?= htmlspecialchars($startTime) ?> - <?= htmlspecialchars($endTime) ?></td>
																	</tr>
																<?php endforeach; ?>
															</tbody>
														</table>
													</div>
												</div>
											<?php else: ?>
												<p>No availability information provided.</p>
											<?php endif; ?>
										</div>
										<!-- Appointment -->
										<div class="tab-pane fade" id="appoint" role="tabpanel">
											<div class="appointment-panel">
												<label for="appointmentDate" style="font-weight:600;">Select date</label>
												<input type="date" id="appointmentDate" class="form-control" style="max-width:220px;" />
												<div id="slots_message" class="mt-2" style="color:#666;"></div>
												<div id="slots_container" class="mt-3 slots-grid"></div>
												<!-- Booking form will be injected here after selecting an available slot -->
												<div id="booking_form" class="col-md-8 mt-3"></div>
											</div>
										</div>
										<!-- Reviews -->
										<div class="tab-pane fade" id="reviews" role="tabpanel">
											<div id="review_list" style="max-height: 400px; overflow-y: auto;">
											</div>
											<!-- <div class="review-box">
												<img src="https://i.ibb.co/bRzsq0N/doc1.jpg" alt="avatar">
												<div class="review-content">
												<div class="review-stars">★★★★★</div>
												<div class="review-meta">Berlee Hopper – <span class="review-date">June 30, 2025</span></div>
												<p class="review-text">
													“I’ve been using these earbuds daily for a few weeks, and they’ve truly exceeded my expectations.
													The sound quality is crisp, with deep bass and clear highs – perfect for music, calls, or podcasts.
													The Bluetooth connection is stable, and pairing was super easy.”
												</p>
												</div>
											</div> -->
											<div class="comment-wrapper mt-4">
												<h3>Leave a Comment</h3>
												<div class="comment-rating mt-3">
													<label>Rating *</label>
													<div class="rating-stars" id="ratingStars" data-rating="0">
														<span data-value="1">★</span>
														<span data-value="2">★</span>
														<span data-value="3">★</span>
														<span data-value="4">★</span>
														<span data-value="5">★</span>
													</div>
												</div>
												<label>Type your Review *</label>
												<textarea id="reviewComment" required></textarea>
												<div class="form-submit mt-3">
													<button class="submit-btn" id="submitReview">Submit</button>
												</div>
												<div id="reviewMessage" style="margin-top:10px;"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>


		<?php include("layouts/footer-top-banner.php"); ?>
		</main>

		<!-- start: Footer Section -->
		<?php include("layouts/footer.php"); ?>
		<!-- end: Footer Section -->

		</div>
	</div>
	<?php include("layouts/script.php"); ?>

<script>
	const IS_LOGGED_IN = <?= $isLoggedIn ? 'true' : 'false' ?>;
    const USER_TOKEN = <?= $isLoggedIn ? json_encode($token) : 'null' ?>;

	function formatReviewDate(dateStr) {
		const d = new Date(dateStr);
		const month = d.toLocaleString('default', { month: 'long' });
		const day = String(d.getDate()).padStart(2, '0');
		const year = d.getFullYear();
		return `${month} ${day}, ${year}`;
	}

	$(function () {
		$.ajax({
			url: '<?=$API_URL;?>/api/reviews?limit=100&referenceId=<?php echo $physician_details['_id']; ?>&referenceType=physician',
			type: 'GET',
			success: function (res) {				
				var reviews = res.data.items; // Assuming the API response has a 'data' property containing the reviews array
				if (reviews.length === 0) {
					$('#review_list').append('<p>No reviews yet. Be the first to review!</p>');
					return;
				}
				reviews.forEach(function (review) {					
					const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
													// <img src="${review.user?.avatar ? '<?=$IMAGE_URL;?>' + review.user.avatar : 'https://i.ibb.co/bRzsq0N/doc1.jpg'}" alt="avatar">
                    const reviewHtml = `
                    	<div class="review-box" style="margin-bottom: 15px;">
                    		<div class="review-content">
                    			<div class="review-stars">${stars}</div>
                    			<div class="review-meta">${review.platformUser?.name || 'Anonymous'} – <span class="review-date">${formatReviewDate(review.createdAt)}</span></div>
                    			<p class="review-text">${review.comments}</p>
                    		</div>
                    	</div>
                    `;
					$('#review_list').append(reviewHtml);
				});
			}
		});
		let selectedRating = 0;
		// ⭐ Rating click
		$('#ratingStars span').on('click', function () {
			selectedRating = $(this).data('value');
			$('#ratingStars span').removeClass('active');
			$(this).prevAll().addBack().addClass('active');
		});

		// 📨 Submit review
		$('#submitReview').on('click', function (e) {
			e.preventDefault();

			// ❌ Not logged in
			if (!IS_LOGGED_IN) {
				Swal.fire({
					title: "Please login to submit a review.",
					icon: "info",
				});
				return;
			}
			const comment = $('#reviewComment').val().trim();
			if (!selectedRating || !comment) {
				Swal.fire({
					title: "Rating and comment are required.",
					icon: "error",
				});
				return;
			}
			$.ajax({
				url: '<?=$API_URL;?>/api/reviews',
				type: 'POST',
				contentType: 'application/json',
				headers: {
					'Authorization': 'Bearer ' + USER_TOKEN
				},
				data: JSON.stringify({
					comments: comment,
					rating: selectedRating,
					referenceId: '<?php echo $physician_details['_id']; ?>',
					referenceType: 'physician'
				}),
				success: function () {
					Swal.fire({
						title: "Review submitted successfully!",
						icon: "success",
					});
					$('#reviewComment').val('');
					selectedRating = 0;
					$('#ratingStars span').removeClass('active');
				},
				error: function (xhr) {
					swal.fire('Error', 'Failed to submit review: ' + (xhr.responseJSON?.message || 'Unknown error'), 'error');
					// alert(xhr.responseJSON?.message || 'Failed to submit review');
				}
			});
		});
	});
</script>
<style>
/* Slots grid styling */
.slots-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-top: 8px; }
.slot-btn { padding: 10px 12px; border-radius: 8px; border: 1px solid #e6e6e6; background: #ffffff; cursor: pointer; }
.slot-available { background: #eaf7ee; color: #0b7a3a; border-color: #c7edd0; }
.slot-available:hover { background: #d7f1d9; }
.slot-unavailable { background: #f5f5f6; color: #9a9a9a; cursor: not-allowed; }
.slot-selected { box-shadow: 0 6px 18px rgba(3, 192, 87, 0.18); border: 2px solid #03c057; outline: none; }
.slot-btn:focus { outline: 3px solid rgba(3,192,87,0.12); outline-offset: 3px; }
.appointment-panel label { display:block; margin-bottom:8px; }
.booking-form { background:#fff; border:1px solid #e6e6e6; padding:16px; border-radius:8px; max-width:100%; }
.booking-form .form-row { margin-bottom:10px; }
.booking-form .btn { padding:8px 18px; }
</style>

<script>
$(function(){
	// initialize date input
	const $date = $('#appointmentDate');
	const today = new Date();
	const yyyy = today.getFullYear();
	const mm = String(today.getMonth()+1).padStart(2,'0');
	const dd = String(today.getDate()).padStart(2,'0');
	const iso = `${yyyy}-${mm}-${dd}`;
	$date.attr('min', iso).val(iso);

	// parse time like "09:20 AM" into a Date object for the given dateStr (YYYY-MM-DD)
	function parseTimeToDate(dateStr, timeStr) {
		var m = timeStr.match(/(\d{1,2}):(\d{2})\s*(AM|PM)/i);
		if (!m) return null;
		var hh = parseInt(m[1], 10);
		var min = parseInt(m[2], 10);
		var ampm = m[3].toUpperCase();
		if (ampm === 'PM' && hh !== 12) hh += 12;
		if (ampm === 'AM' && hh === 12) hh = 0;
		var parts = dateStr.split('-');
		var year = parseInt(parts[0],10);
		var month = parseInt(parts[1],10) - 1;
		var day = parseInt(parts[2],10);
		return new Date(year, month, day, hh, min, 0, 0);
	}

	function isPastSlot(dateStr, timeStr) {
		var slotDate = parseTimeToDate(dateStr, timeStr);
		if (!slotDate) return false;
		var now = new Date();
		// if slot date is today, compare times
		var todayStr = iso;
		if (dateStr === todayStr && slotDate.getTime() <= now.getTime()) return true;
		return false;
	}

	function fetchSlots(dateStr){
		$('#slots_container').html('');
		$('#slots_message').text('Loading available slots...');
		const doctorId = '<?php echo $physician_details["_id"]; ?>';
		const url = '<?=$API_URL;?>/api/appointments/slots/' + encodeURIComponent(doctorId) + '?date=' + encodeURIComponent(dateStr);
		$.ajax({ url: url, method: 'GET', success: function(res){
			$('#slots_message').text('');
			const slots = res?.data?.slots || [];
			if (!slots.length) { $('#slots_message').text('No slots available for this date.'); return; }
			slots.forEach(function(s){
				const time = s.time;
				const isAvailable = !!s.isAvailable;
				const isPast = isPastSlot(dateStr, time);
				const disabled = !isAvailable || isPast;
				const $b = $('<button/>')
					.addClass('slot-btn')
					.addClass(disabled ? 'slot-unavailable' : 'slot-available')
					.attr('type','button')
					.attr('data-time', time)
					.attr('role','button')
					.attr('aria-pressed','false')
					.text(time)
					.prop('disabled', !!disabled)
					.attr('tabindex', disabled ? -1 : 0);

				if (isPast && isAvailable) {
					$b.attr('title','This slot is earlier than current time');
				}

				$('#slots_container').append($b);
			});
		}, error: function(xhr){
			$('#slots_container').html('');
			$('#slots_message').text('Failed to load slots.');
		}});
	}

	// initial load
	fetchSlots(iso);

	$date.on('change', function(){ fetchSlots($(this).val()); });

	// click handler (delegated) - show booking form for selected available slot
	$('#slots_container').on('click', '.slot-available', function(){
		const time = $(this).data('time');
		if (!<?= $isLoggedIn ? 'true' : 'false' ?>){
			Swal.fire({ title: 'Please login to book an appointment.', icon: 'info' });
			return;
		}

		// highlight selected slot
		$('#slots_container .slot-btn').removeClass('slot-selected');
		$(this).addClass('slot-selected');

		// render booking form
		const bookingHtml = `
			<form id="bookingForm" class="booking-form">
				<div class="form-row">
					<label style="font-weight:600;">Selected:</label>
					<div>${$date.val()} &nbsp; <strong>${time}</strong></div>
				</div>
				<div class="form-row">
					<label for="booking_description">Description</label>
					<textarea id="booking_description" class="form-control" rows="3" placeholder="Reason for appointment (optional)"></textarea>
				</div>
				<div class="form-row">
					<label><input type="checkbox" id="anotherPerson" /> Book for another person</label>
				</div>
				<div id="other_person_fields" style="display:none;">
					<div class="form-row">
						<input type="text" id="patientName" class="form-control" placeholder="Patient name" />
					</div>
					<div class="form-row">
						<input type="number" id="patientAge" class="form-control" placeholder="Age" />
					</div>
					<div class="form-row">
						<select id="patientGender" class="form-control">
							<option value="male">Male</option>
							<option value="female">Female</option>
							<option value="other">Other</option>
						</select>
					</div>
				</div>
				<div class="form-row text-end">
					<button type="button" id="cancelBooking" class="btn btn-secondary">Cancel</button>
					<button type="submit" class="btn btn-success ms-2">Submit</button>
				</div>
			</form>
		`;
		$('#booking_form').html(bookingHtml);
	});

	// keyboard accessibility: Enter/Space activates an available slot
	$('#slots_container').on('keydown', '.slot-available', function(e){
		if (e.key === 'Enter' || e.key === ' ') {
			e.preventDefault();
			$(this).trigger('click');
		}
	});

	// toggle other person fields
	$('#booking_form').on('change', '#anotherPerson', function(){
		const shown = $(this).is(':checked');
		$('#other_person_fields').toggle(shown);
	});

	// cancel booking form
	$('#booking_form').on('click', '#cancelBooking', function(){
		$('#booking_form').html('');
		$('#slots_container .slot-btn').removeClass('slot-selected');
	});

	// handle booking submit
	$('#booking_form').on('submit', '#bookingForm', function(e){
		e.preventDefault();
		const appointmentDate = $date.val();
		const appointmentTime = $('#slots_container .slot-selected').data('time');
		if (!appointmentTime) { Swal.fire('Error','Please select a slot','error'); return; }
		const description = $('#booking_description').val().trim();
		const another = $('#anotherPerson').is(':checked');
		const doctorId = '<?php echo $physician_details["_id"]; ?>';

		let payload = {
			doctor: doctorId,
			appointmentDate: appointmentDate,
			appointmentTime: appointmentTime,
			description: description
		};
		if (another) {
			const patientName = $('#patientName').val().trim();
			const age = parseInt($('#patientAge').val(), 10) || null;
			const gender = $('#patientGender').val();
			if (!patientName) { Swal.fire('Error','Please enter patient name','error'); return; }
			payload = Object.assign(payload, { anotherPerson: true, patientName: patientName, age: age, gender: gender });
		}

		Swal.fire({ title: 'Booking...', didOpen: () => Swal.showLoading(), allowOutsideClick: false });
		$.ajax({
			url: '<?= $API_URL; ?>/api/appointments/platform',
			method: 'POST',
			contentType: 'application/json',
			headers: USER_TOKEN ? { 'Authorization': 'Bearer ' + USER_TOKEN } : {},
			data: JSON.stringify(payload),
			success: function(resp){
				Swal.fire({ 
					title: 'Appointment booked', 
					text: "Please visit our mobile application to view and manage your appointments.", 
					icon: 'success' 
				});
				// mark slot unavailable
				const $sel = $('#slots_container .slot-selected');
				$sel.removeClass('slot-available').addClass('slot-unavailable').prop('disabled', true).removeClass('slot-selected');
				$('#booking_form').html('');
			},
			error: function(xhr){
				const err = xhr?.responseJSON?.message || 'Failed to book appointment';
				Swal.fire({ title: 'Error', text: err, icon: 'error' });
			}
		});
	});
});
</script>
</body>
</html>
