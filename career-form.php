
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
  <style>
.job-application {
  background: #f6faf7;
  font-family: "Inter", sans-serif;
}

.photo-upload {
  background: #e9f1ed;
  color: #333;
  border: 1px dashed #a9b8ac;
  font-size: 13px;
}

.table th {
  background: #e3f7e7 !important;
  color: #333;
  font-weight: 600;
}

.job-card {
  transition: 0.2s ease;
}

.job-card:hover {
  background: #bde3c2;
}


@media (max-width: 991px) {
  .photo-upload {
    width: 100%;
    text-align: center;
  }
}

/* ===== Work Experience Section ===== */
section h5 {
  color: #4b4b4b;
  font-weight: 600;
}

.table thead th {
  background: #d8e6e2 !important;
  color: #333;
  border: none !important;
  font-size: 14px;
  font-weight: 600;
  text-transform: capitalize;
}

.table tbody td {
  border: none !important;
}

.table input.form-control {
  border: 1px solid #cfd8d5;
  border-radius: 6px;
  font-size: 14px;
  height: 38px;
  color: #333;
}

.table {
  margin-bottom: 0;
}

.form-check {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  color: #333;
}

/* ===== Payment Gateway Section ===== */
section:last-child {
  border-top: 1px solid #e4e4e4;
  padding-top: 20px;
  margin-top: 25px;
}

section:last-child h5 {
  color: #4b4b4b;
  font-weight: 600;
  margin-bottom: 12px;
}

section:last-child p {
  font-size: 14px;
  color: #444;
  margin-bottom: 10px;
}

.form-check-inline .form-check-input {
  width: 18px;
  height: 18px;
  border: 1px solid #ccc;
  margin-right: 5px;
}

.form-check-inline label {
  color: #333;
  font-size: 14px;
}

.btn-success {
  background: #007f2e !important;
  border: none !important;
  padding: 10px 35px;
  font-weight: 600;
  font-size: 15px;
  border-radius: 6px;
}

.btn-success:hover {
  background: #006924 !important;
}

/* ===== General table responsiveness ===== */
.table-responsive {
  border: none;
  background: #fff;
  border-radius: 6px;
  padding: 5px;
}

@media (max-width: 768px) {
  .table thead {
    display: none;
  }
  .table tbody td {
    display: block;
    width: 100%;
    padding: 6px 0;
  }
  .form-check-inline {
    display: block;
    margin-bottom: 6px;
  }
}

/* ===== Work Experience Section ===== */
.work-experience {
  font-family: "Inter", sans-serif;
  color: #333;
}

/* Header and + button */
.work-experience .d-flex {
  border-bottom: 1px solid #e3e3e3;
  padding-bottom: 6px;
}

.work-experience h6 {
  font-size: 15px;
  font-weight: 600;
  color: #666;
}

.btn-add-row {
  background: #f0f2f1;
  border: 1px solid #d1d7d4;
  border-radius: 4px;
  width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #333;
  cursor: pointer;
  transition: 0.2s;
}
.btn-add-row:hover {
  background: #dce4e0;
}

.btn-remove-row {
  background: transparent;
  border: 1px solid #f1c0c0;
  color: #a90000;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  cursor: pointer;
}
.btn-remove-row:hover {
  background: #fbecec;
}

/* Header layout */
.table-wrapper {
  margin-top: 10px;
}

.table-header {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 10px;
  margin-bottom: 8px;
}
.table-header div {
  background: #dce6e5;
  padding: 8px 10px;
  border-radius: 4px;
  font-size: 14px;
  font-weight: 600;
  color: #333;
  text-align: left;
}

/* Input row layout — 5 columns now (with checkbox in middle) */
.table-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr) 1fr auto 1fr auto;
  gap: 10px;
  align-items: center;
}

.table-row .form-control {
  border: 1px solid #ccd4d1;
  border-radius: 4px;
  height: 38px;
  font-size: 14px;
  color: #333;
}

.table-row .form-control:focus {
  border-color: #9fb8af;
  box-shadow: none;
}

/* Continuing checkbox */
.continuing-check {
  display: flex;
  align-items: center;
  gap: 4px;
  justify-content: center;
  margin-top: 4px;
}
.continuing-check .form-check-input {
  width: 16px;
  height: 16px;
  border: 1px solid #a9b3ad;
}
.continuing-check .form-check-label {
  font-size: 13px;
  color: #444;
  margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
  .table-header {
    display: none;
  }
  .table-row {
    grid-template-columns: 1fr;
  }
  .continuing-check {
    justify-content: flex-start;
  }
}


.job-circular-box {
  background: #f0f4f3;
  border-radius: 10px;
  padding: 25px;
  font-family: "Poppins", sans-serif;
}

.job-circular-box h5 {
  font-weight: 700;
  margin-bottom: 20px;
  color: #000;
}

.job-item {
  background: #a8e5b1;
  border-radius: 8px;
  padding: 15px 20px;
  margin-bottom: 15px;
  color: #000;
}

.job-item h6 {
  font-weight: 700;
  margin-bottom: 10px;
  font-size: 15px;
}

.job-details {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
}

.job-details ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.job-details li {
  font-size: 13px;
  color: #333;
  margin-bottom: 4px;
  display: flex;
  align-items: center;
  gap: 6px;
}

.job-details input[type="checkbox"] {
  accent-color: #2e7d32;
  width: 14px;
  height: 14px;
}

.date-box {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 13px;
  color: #1b5e20;
  font-weight: 600;
  white-space: nowrap;
}

.date-box input[type="checkbox"] {
  accent-color: #2e7d32;
  width: 14px;
  height: 14px;
}

@media (max-width: 768px) {
  .job-details {
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }
  .date-box {
    align-self: flex-end;
  }
}

.upload-box {
  height: 42px;
  border: 1.5px dashed #9aa0a6;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  background-color: #f8f9fa;
}

.upload-box small {
  font-size: 13px;
  color: #555;
  pointer-events: none;
}

.upload-box input[type="file"] {
  display: none;
}

.upload-box img {
  display: none;
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 6px;
}

.upload-box.has-preview {
  padding: 0;
  height: auto !important;
  aspect-ratio: 1/1;
  display: flex;
  align-items: center;
  justify-content: center;
}
.upload-box.has-preview img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.upload-box.has-preview small {
  display: none;
}

/* .select2-container {
  width: 100% !important;
}
 
.select2-container--open {
  width: 100% !important;
} */
 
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

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/Jobs.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


		<section class="job-application py-4 mt-4">
			<div class="container">
				<div class="row g-4">

					<div class="col-12 col-lg-8">
						<div class="card border-0 shadow-sm p-4">
						  <h4 class="fw-semibold mb-3">Job Circular Application Apply Form</h4>
              <!-- Requirement Title + Photo Upload -->
              <form id="jobApplicationForm" enctype="multipart/form-data">
                <div class="d-flex mb-4 gap-3 align-items-center">
                  <!-- <input  type="text"  name="title"  class="form-control"  placeholder="Requirement Title Name"  required  style="flex: 0 0 75%; height: 42px;"> -->
                  <?php
                    // Default job id; use URL parameter `id` if provided and valid
                    $defaultJobId = '6a3147a23f8f30334ed9b2bc';
                    $selectedJobId = $defaultJobId;
                    if (isset($_GET['id']) && trim($_GET['id']) !== '') {
                      $paramId = trim($_GET['id']);
                      // Accept only 24-hex-character ids (Mongo ObjectId style)
                      if (preg_match('/^[a-f0-9]{24}$/i', $paramId)) {
                        $selectedJobId = $paramId;
                      }
                    }
                  ?>
                  <select name="title" id="title" class="form-control" style="flex: 0 0 75%; height: 42px;">
                    <option value="" disabled <?= empty($selectedJobId) ? 'selected' : '' ?>>Select Requirement Title</option>
                    <?php foreach($jobs as $job): ?>
                      <option value="<?= htmlspecialchars($job['_id']) ?>" <?= (string)$job['_id'] === $selectedJobId ? 'selected' : '' ?>><?= htmlspecialchars($job['title']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <label class="upload-box" style="flex: 0 0 25%;">
                    <small class="upload-label-text">Photo Upload (JPG)</small>
                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/jpg">
                    <img id="photoPreview" alt="Photo preview">
                  </label>
                </div>
                <!-- Personal Information -->
                <section class="mb-4">
                  <h5 class="fw-semibold mb-3">Personal Information</h5>
                  <div class="row g-3">
                  <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
                  <div class="col-md-6"><input type="text" name="dob" class="form-control" placeholder="Date of Birth" required onfocus="this.type='date'" onblur="if(!this.value) this.type='text'"></div>
                  <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Phone Number" required></div>
                  <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email Address" required></div>
                  <label for="">Present Address</label>
                  <div class="col-md-6"><input type="text" name="presentAddress" class="form-control" placeholder="Present Address" required></div>
                  <!-- <div class="col-md-6"><input type="text" name="presentUpazila" class="form-control" placeholder="Upazila" required></div>
                  <div class="col-md-6"><input type="text" name="presentThana" class="form-control" placeholder="Thana" required></div>
                  <div class="col-md-6"><input type="text" name="presentDistrict" class="form-control" placeholder="District" required></div> -->
                  <div class="col-md-6 select2-wrapper">
                    <select name="presentDivision" id="presentDivision" class="select2" required>
                      <!-- <option value="">Select Division</option> -->
                    </select>
                  </div>

                  <div class="col-md-6 select2-wrapper">
                    <select name="presentDistrict" id="presentDistrict" class="select2" required>
                      <option value="">Select District</option>
                    </select>
                  </div>

                  <div class="col-md-6 select2-wrapper">
                    <select name="presentThana" id="presentThana" class="select2" required>
                      <option value="">Select Thana</option>
                    </select>
                  </div>

                  <label for="">Permanent Address</label>
                  <div class="col-md-6"><input type="text" name="permanentAddress" class="form-control" placeholder="Permanent Address" required></div>
                  <!-- <div class="col-md-6"><input type="text" name="permanentUpazila" class="form-control" placeholder="Upazila" required></div>
                  <div class="col-md-6"><input type="text" name="permanentThana" class="form-control" placeholder="Thana" required></div>
                  <div class="col-md-6"><input type="text" name="permanentDistrict" class="form-control" placeholder="District" required></div> -->
                  <div class="col-md-6 select2-wrapper">
                    <select name="permanentDivision" id="permanentDivision" class="select2" required>
                      <!-- <option value="">Select Division</option> -->
                    </select>
                  </div>

                  <div class="col-md-6  select2-wrapper">
                    <select name="permanentDistrict" id="permanentDistrict" class="select2" required>
                      <option value="">Select District</option>
                    </select>
                  </div>

                  <div class="col-md-6  select2-wrapper">
                    <select name="permanentThana" id="permanentThana" class="select2" required>
                      <option value="">Select Thana</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <textarea name="personalSummary" class="form-control" rows="4" minlength="400" placeholder="Personal Summary" required></textarea>
                  </div>
                  </div>
                </section>
                <!-- Education -->
                <section class="mb-4">
                  <h5 class="fw-semibold mb-3">Education</h5>
                  <div class="table-responsive">
                  <table class="table table-bordered align-middle">
                    <thead class="table-success text-center">
                      <div class="table-header">
                        <div>Institute</div>
                        <div>Group/Subject</div>
                        <div>Passing Year</div>
                        <div>Board</div>
                      </div>
                    </thead>
                    <tbody>
                    <tr>
                      <td><input type="text" name="ssc_institute" class="form-control" placeholder="SSC/Equivalent" required></td>
                      <td><input type="text" name="ssc_subject" class="form-control" placeholder="Group" required></td>
                      <td><input type="text" name="ssc_passingYear" class="form-control" placeholder="Year" required></td>
                      <td><input type="text" name="ssc_board" class="form-control" placeholder="Board" required></td>
                    </tr>
                    <tr>
                      <td><input type="text" name="hsc_institute" class="form-control" placeholder="HSC/Equivalent"></td>
                      <td><input type="text" name="hsc_subject" class="form-control" placeholder="Group"></td>
                      <td><input type="text" name="hsc_passingYear" class="form-control" placeholder="Year"></td>
                      <td><input type="text" name="hsc_board" class="form-control" placeholder="Board"></td>
                    </tr>
                    <tr>
                      <td><input type="text" name="graduate_institute" class="form-control" placeholder="Degree/Honours/Post"></td>
                      <td><input type="text" name="graduate_subject" class="form-control" placeholder="Subject"></td>
                      <td><input type="text" name="graduate_passingYear" class="form-control" placeholder="Year"></td>
                      <td><input type="text" name="graduate_board" class="form-control" placeholder="University"></td>
                    </tr>
                    <tr>
                      <td><input type="text" name="postgraduate_institute" class="form-control" placeholder="Masters/Equivalent"></td>
                      <td><input type="text" name="postgraduate_subject" class="form-control" placeholder="Subject"></td>
                      <td><input type="text" name="postgraduate_passingYear" class="form-control" placeholder="Year"></td>
                      <td><input type="text" name="postgraduate_board" class="form-control" placeholder="University" ></td>
                    </tr>
                    </tbody>
                  </table>
                  </div>
                </section>
                <section class="work-experience mb-4">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-semibold text-secondary">Work Experience</h6>
                    <button type="button" class="btn btn-add-row">
                      <i class="fa-solid fa-plus"></i>
                    </button>
                  </div>

                  <div class="table-wrapper">
                    <!-- Header row -->
                    <div class="table-header">
                      <div>Title</div>
                      <div>Company/Organization</div>
                      <div>Start Month–Year</div>
                      <div>End Month–Year</div>
                      <div>Action</div>
                    </div>

                    <!-- Input row -->
                    <div class="table-row" style="margin-bottom: 15px;">
                      <input type="text" name="work_title[]" class="form-control" placeholder="">
                      <input type="text" name="work_organization[]" class="form-control" placeholder="">
                      <input type="month" name="work_startDate[]" class="form-control" placeholder="">
                      <div class="form-check align-self-center continuing-check">
                        <input class="form-check-input" type="checkbox" id="continuing" name="work_continue[]">
                        <label class="form-check-label small text-muted" for="continuing">
                        Continuing
                        </label>
                      </div>
                      <input type="month" name="work_endDate[]" class="form-control" placeholder="">
                      <button type="button" class="btn btn-sm btn-remove-row" title="Remove">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </div>
                  </div>
                </section>
                <!-- Payment -->
                <section>
                  <!-- <h5 class="fw-semibold mb-3">Payment Gateway</h5>
                  <p>An application fee of <b>৳100</b> is required to submit this job application.</p>
                  <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="paymentGateway" id="bkash" value="bkash" checked required>
                  <label class="form-check-label" for="bkash">Bkash</label>
                  </div>
                  <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="paymentGateway" id="rocket" value="rocket" required>
                  <label class="form-check-label" for="rocket">Rocket</label>
                  </div> -->
                  <button type="submit" class="btn btn-success mt-3 px-4">Submit</button>
                </section>
              </form>
						</div>
					</div>


          <div class="col-12 col-lg-4">
						<!-- <div class="search-box card border-0 shadow-sm p-3 mb-4" style="background-color: #f0f4f3">
							<h6 class="fw-semibold mb-2">Search here</h6>
							<input type="text" class="form-control" placeholder="Search here">
						</div> -->

						<div class="job-circular-box">
								<!-- <h5>Job Circular (4)</h5> -->
                <h5>Job Circular</h5>
                <div id="jobCircularContent"></div>
						</div>
            <div class="cv-box shadow-sm">
              <img src="<?php echo $rightBanner[0]['values']['banner'] ? $IMAGE_URL. $rightBanner[0]['values']['banner'] : './assets/images/product/pp5.png'; ?>" alt="Right Banner">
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

      <?php
        $jobsForJS = array_map(function($j){
          return [
            '_id' => (string)$j['_id'],
            'title' => isset($j['title']) ? $j['title'] : null,
            'location' => isset($j['location']) ? $j['location'] : null,
            'experience' => isset($j['experience']) ? $j['experience'] : null,
            'deadline' => isset($j['deadline']) ? $j['deadline'] : null,
          ];
        }, $jobs);
      ?>
      <?php include("layouts/script.php"); ?>
  <script>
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
      $('#presentDivision , #permanentDivision').append(`<option value="" selected disabled>Select Division</option>`);
      $.ajax({
        url: '<?=$API_URL;?>/api/locations/divisions',
        method: 'GET',
        success: function(res){

          res.data.divisions.forEach(function(division){            
            $('#presentDivision , #permanentDivision').append(
              `<option value="${division._id}">${division.name}</option>`
            );
          });
        }
      });
      // Prepare job data for client-side rendering
      var jobsData = <?php echo json_encode($jobsForJS, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
      var hiddenJobId = '<?php echo isset($defaultJobId) ? $defaultJobId : ''; ?>';

      function escapeHtml(str) {
        return String(str === null || str === undefined ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function formatDate(dateStr) {
        if (!dateStr) return '';
        var d = new Date(dateStr);
        if (isNaN(d.getTime())) return '';
        return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
      }

      function renderJobCircularBox(jobId) {
        var container = $('#jobCircularContent');
        container.empty();
        // Hide the entire box when the selected job matches hiddenJobId
        if (jobId && jobId === hiddenJobId) {
          $('.job-circular-box').hide();
          return;
        } else {
          $('.job-circular-box').show();
        }

        if (!jobId) {
          container.append('<div class="job-item"><p class="mb-0 text-muted">No job selected.</p></div>');
          return;
        }
        var job = jobsData.find(function(j){ return j._id === jobId; });
        if (!job) {
          container.append('<div class="job-item"><p class="mb-0 text-muted">Selected job not found.</p></div>');
          return;
        }
        var html = '<div class="job-item">'
          + '<h6>' + escapeHtml(job.title) + '</h6>'
          + '<div class="job-details">'
          + '<ul>'
          + '<li><i class="fa-solid fa-location-arrow"></i> ' + escapeHtml(job.location || '') + '</li>'
          + '<li><i class="fa-solid fa-briefcase"></i> ' + escapeHtml(job.experience || '') + '</li>'
          + '</ul>'
          + '<div class="date-box">'
          + '<i class="fa-solid fa-calendar-days"></i> <span>' + escapeHtml(formatDate(job.deadline)) + '</span>'
          + '</div>'
          + '</div>'
          + '</div>';
        container.append(html);
      }

      // Update when title changes
      $('#title').on('change', function() {
        renderJobCircularBox($(this).val());
      });

      // Render initial selection
      renderJobCircularBox($('#title').val());
    });
    $("#presentDivision").on("change", function() {
      var division = $(this).val();      
      $('#presentDistrict').html('<option value="" selected disabled>Select District</option>');
      if (division) {
        $.ajax({
          url: '<?=$API_URL;?>/api/locations/districts?divisionId=' + division,
          method: 'GET',
          success: function(res){
            res.data.districts.forEach(function(district){
              $('#presentDistrict').append(
                `<option value="${district._id}">${district.name}</option>`
              );
            });
          }
        });
      }
    });
    $("#presentDistrict").on("change", function() {
      var district = $(this).val();
      $('#presentThana').html('<option value="" selected disabled>Select Thana</option>');
      if (district) {
        $.ajax({
          url: '<?=$API_URL;?>/api/locations/thanas?districtId=' + district,
          method: 'GET',
          success: function(res){
            res.data.thanas.forEach(function(thana){
              $('#presentThana').append(
                `<option value="${thana._id}">${thana.name}</option>`
              );
            });
          }
        });
      }
    });

    $("#permanentDivision").on("change", function() {
      var division = $(this).val();
      $('#permanentDistrict').html('<option value="" selected disabled>Select District</option>');
      if (division) {
        $.ajax({
          url: '<?=$API_URL;?>/api/locations/districts?divisionId=' + division,
          method: 'GET',
          success: function(res){
            res.data.districts.forEach(function(district){
              $('#permanentDistrict').append(
                `<option value="${district._id}">${district.name}</option>`
              );
            });
          }
        });
      }
    });
    $("#permanentDistrict").on("change", function() {
      var district = $(this).val();
      $('#permanentThana').html('<option value="" selected disabled>Select Thana</option>');
      if (district) {
        $.ajax({
          url: '<?=$API_URL;?>/api/locations/thanas?districtId=' + district,
          method: 'GET',
          success: function(res){
            res.data.thanas.forEach(function(thana){
              $('#permanentThana').append(
                `<option value="${thana._id}">${thana.name}</option>`
              );
            });
          }
        });
      }
    });
    // Work experience: add new row when + button clicked
    (function () {
      let workRowCounter = 1;
      $('.btn-add-row').on('click', function () {
        const wrapper = $('.table-wrapper');
        const firstRow = wrapper.find('.table-row').first();
        const newRow = firstRow.clone();
        // Clear inputs in cloned row
        newRow.find('input').each(function () {
          const t = $(this).attr('type');
          if (t === 'checkbox') {
            $(this).prop('checked', false);
          } else {
            $(this).val('');
          }
        });
        // Ensure unique id/for for continuing checkbox
        const checkbox = newRow.find('input[name="work_continue[]"]').first();
        const label = newRow.find('label.form-check-label').first();
        if (checkbox.length && label.length) {
          const newId = 'continuing-' + Date.now() + '-' + (workRowCounter++);
          checkbox.attr('id', newId);
          label.attr('for', newId);
        }
        wrapper.append(newRow);
      });
    })();
    // Remove row when remove button clicked (delegated)
    $(document).on('click', '.btn-remove-row', function () {
      const row = $(this).closest('.table-row');
      if ($('.table-row').length > 1) {
        row.remove();
      } else {
        // If it's the last row, just clear its inputs instead of removing
        row.find('input').each(function () {
          const t = $(this).attr('type');
          if (t === 'checkbox') {
            $(this).prop('checked', false);
          } else {
            $(this).val('');
          }
        });
      }
    });

    // Photo preview: show selected image and hide label text
    $('#photo').on('change', function () {
      const file = this.files && this.files[0];
      const $box = $(this).closest('.upload-box');
      const $preview = $('#photoPreview');
      if (!file) {
        $preview.attr('src', '').hide();
        $box.removeClass('has-preview');
        return;
      }
      if (!file.type || !file.type.startsWith('image/')) {
        Swal.fire({ title: 'Invalid file', text: 'Please upload a JPG image.', icon: 'error', confirmButtonText: 'OK' });
        $(this).val('');
        $preview.attr('src', '').hide();
        $box.removeClass('has-preview');
        return;
      }
      const reader = new FileReader();
      reader.onload = function (e) {
        $preview.attr('src', e.target.result).show();
        $box.addClass('has-preview');
      };
      reader.readAsDataURL(file);
    });
    $('#jobApplicationForm').on('submit', function (e) {
      e.preventDefault();
      
      const form = this;
      const formData = new FormData(form);
      const titleValue = $('#title').val(); // value
      const titleText = $('#title option:selected').text(); // text
      if (!titleValue || !titleText) {
        Swal.fire({
          title: 'Error!',
          text: 'Please select a job title.',
          icon: 'error',
          confirmButtonText: 'Okay'
        });
        return;
      }
      formData.append('title', titleText);
      formData.append('jobId', titleValue);
      formData.append('paymentGateway', "bkash");
      /* ===============================
        Education (convert to JSON)
      =============================== */
      formData.append('sscEquivalent', JSON.stringify({
        institute: form.ssc_institute.value,
        subject: form.ssc_subject.value,
        passingYear: form.ssc_passingYear.value,
        board: form.ssc_board.value
      }));
      
      if (form.hsc_institute.value && form.hsc_subject.value && form.hsc_passingYear.value && form.hsc_board.value) {
        formData.append('hscEquivalent', JSON.stringify({
          institute: form.hsc_institute.value,
          subject: form.hsc_subject.value,
          passingYear: form.hsc_passingYear.value,
          board: form.hsc_board.value
        }));
      }

      if (form.graduate_institute.value && form.graduate_subject.value && form.graduate_passingYear.value && form.graduate_board.value) {
        formData.append('graduate', JSON.stringify({
          institute: form.graduate_institute.value,
          subject: form.graduate_subject.value,
          passingYear: form.graduate_passingYear.value,
          board: form.graduate_board.value
        }));
      }

      if (form.postgraduate_institute.value && form.postgraduate_subject.value && form.postgraduate_passingYear.value && form.postgraduate_board.value) {
        formData.append('postgraduate', JSON.stringify({
          institute: form.postgraduate_institute.value,
          subject: form.postgraduate_subject.value,
          passingYear: form.postgraduate_passingYear.value,
          board: form.postgraduate_board.value
        }));
      }

      /* ===============================
        Work Experience (array)
      =============================== */
      const workExperience = [];

      $('.table-row').each(function () {
        if ($(this).find('input[name="work_title[]"]').val() && $(this).find('input[name="work_organization[]"]').val()
          && $(this).find('input[name="work_startDate[]"]').val()) {
          workExperience.push({
            title: $(this).find('input[name="work_title[]"]').val(),
            organization: $(this).find('input[name="work_organization[]"]').val(),
            startDate: $(this).find('input[name="work_startDate[]"]').val(),
            continue: $(this).find('input[name="work_continue[]"]').is(':checked'),
            endDate: $(this).find('input[name="work_endDate[]"]').val() || null
          });
        }
      });

      formData.append('workExperience', JSON.stringify(workExperience));
      for (let pair of formData.entries()) {
        console.log(pair[0], pair[1]);
      }
      /* ===============================
        AJAX REQUEST
      =============================== */      
            
      $.ajax({
        url: '<?=$API_URL;?>/api/job-applications',
        method: 'POST',
        data: formData,
        processData: false,   // REQUIRED
        contentType: false,   // REQUIRED
        success: function (res) {
          Swal.fire({
            title: 'Success!',
            text: 'Your application has been submitted successfully.',
            icon: 'success',
            confirmButtonText: 'Great'
          }).then(() => {
            form.reset();
            // clear photo preview
            $('#photoPreview').attr('src', '').hide();
            $('.upload-box').removeClass('has-preview');
             location.reload();
          });
          // alert('Application submitted successfully!');
          // console.log(res);
        },
        error: function (xhr) {
          // alert('Submission failed');
          Swal.fire({
            title: 'Error!',
            text: 'There was an error submitting your application. Please try again.',
            icon: 'error',
            confirmButtonText: 'Okay'
          });
          console.error(xhr.responseText);
        }
      });
    });
  </script>

</body>
</html>
