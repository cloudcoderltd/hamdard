
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

    /* ===== CV BOX ===== */
    .cv-box {
      background-color: #9ed5c7;
      border-radius: 12px;
      overflow: hidden;
      padding: 0;
      text-align: center;
    }

    .cv-box img {
      width: 100%;
      border-radius: 12px;
    }

    /* ===== IMAGE GRID ===== */
    .career-images img {
      border-radius: 10px;
      width: 100%;
      height: 180px;
      object-fit: cover;
      transition: 0.3s ease;
    }

    .career-images img:hover {
      transform: scale(1.03);
    }

    /* ===== ICON FEATURES ===== */
    .feature-icon {
      font-size: 42px;
      background: #f3f7f4;
      padding: 16px;
      border-radius: 50%;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      margin-bottom: 8px;
      transition: 0.3s ease;
    }

    .feature-icon:hover {
      transform: scale(1.1);
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

    .feature-text {
      font-size: 15px;
      color: #333;
      font-weight: 600;
    }

    /* ===== JOIN OUR TEAM BUTTON ===== */
    .btn-join {
      background-color: #00a84f;
      color: #fff;
      border: none;
      font-weight: 600;
      font-size: 16px;
      padding: 10px 0;
      border-radius: 6px;
      width: 100%;
    }

    .btn-join:hover {
      background-color: #009243;
    }

    /* ===== JOB TABLE ===== */
    .career-table {
      background: #f8fdf8;
      border-radius: 8px;
      overflow: hidden;
    }

    .career-table thead {
      background: #00a84f;
      color: #fff;
      font-weight: 600;
      text-align: center;
    }

    .career-table thead th {
      padding: 12px;
      border: none;
    }
.career-table tbody tr:nth-child(odd) td {
  background: #f4fdf8; /* light greenish */
}

.career-table tbody tr:nth-child(even) td {
  background: #e8f7ee; /* slightly darker green */
}

.career-table tbody td {
  text-align: center;
  padding: 10px;
  color: #333;
  font-size: 15px;
  border-bottom: 1px solid #e4f0e5;
}
    /* .career-table tbody tr:hover {
      background: #e7f8ec;
    } */

    @media (max-width: 991px) {
      .cv-box {
        margin-top: 20px;
      }
    }

	@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

#benefits {
  background: #fff;
  font-family: "Poppins", sans-serif;
  padding: 60px 0;
}

#benefits .container {
  max-width: 900px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 30px;
  text-align: left;
}

.benefit-item {
  display: flex;
  align-items: center;
  gap: 15px;
}

.icon {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 20px;
}

.icon.purple {
  background: rgba(155, 89, 182, 0.15);
  color: #9b59b6;
}

.icon.yellow {
  background: rgba(241, 196, 15, 0.15);
  color: #f1c40f;
}

.icon.orange {
  background: rgba(230, 126, 34, 0.15);
  color: #e67e22;
}

.icon.red {
  background: rgba(231, 76, 60, 0.15);
  color: #e74c3c;
}

.icon.blue {
  background: rgba(52, 152, 219, 0.15);
  color: #3498db;
}

.icon.cyan {
  background: rgba(26, 188, 156, 0.15);
  color: #16a085;
}

.benefit-item p {
  font-size: 15px;
  color: #000;
  font-weight: 500;
}

@media (max-width: 768px) {
  #benefits .container {
    grid-template-columns: 1fr 1fr;
    text-align: center;
  }

  .benefit-item {
    flex-direction: column;
    gap: 10px;
  }

  .benefit-item p {
    font-size: 14px;
  }
}

/* Header color */
.table.career-table thead tr {
  background-color: #2e7d32 !important;
  color: #fff !important;
}

/* Alternate row colors */
.table.career-table tbody tr:nth-child(odd) {
  background-color: #f4fdf8 !important;
}

.table.career-table tbody tr:nth-child(even) {
  background-color: #e8f7ee !important;
}

/* Hover effect (optional) */
.table.career-table tbody tr:hover {
  background-color: #d4f3dc !important;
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


		<section class="career-page py-5">
			<div class="container">
				<div class="row g-4">

					<!-- LEFT CONTENT -->
					<div class="col-lg-8">

						<!-- 1️⃣ Title -->
						<div class="text-center mb-4">
							<h2>Let’s Fulfill Dreams Together</h2>
						</div>

						<!-- 2️⃣ Image Grid -->
						<div class="row g-3 career-images mb-5">
            <?php foreach ($career_gallery as $image): ?>
              <div class="col-6 col-md-4">
                <a href="./gallery-details?id=<?= $image['_id']; ?>">
                    <img src="<?php echo $IMAGE_URL . $image['thumbnail']; ?>" alt="<?=$image['title']?>">
                </a>
              </div>
						<?php endforeach; ?>
							<!-- <div class="col-6 col-md-4"><img src="./assets/images/career/hp01.png" alt=""></div>
							<div class="col-6 col-md-4"><img src="./assets/images/career/hp02.png" alt=""></div>
							<div class="col-6 col-md-4"><img src="./assets/images/career/hp03.png" alt=""></div>
							<div class="col-6 col-md-4"><img src="./assets/images/career/hp04.png" alt=""></div>
							<div class="col-6 col-md-4"><img src="./assets/images/career/hp05.png" alt=""></div>
							<div class="col-6 col-md-4"><img src="./assets/images/career/hp06.png" alt=""></div> -->
						</div>

						<!-- 3️⃣ Why Join Section -->
						<div class="text-center mb-4">
							<h3>Why You Should Join Our Awesome Team ?</h3>
						</div>

						<section id="benefits">
							<div class="container">
								<div class="benefit-item">
								<div class="icon purple"><i class="fas fa-key"></i></div>
								<p>Competitive Salary</p>
								</div>

								<div class="benefit-item">
								<div class="icon yellow"><i class="fas fa-dollar-sign"></i></div>
								<p>Sales Incentive</p>
								</div>

								<div class="benefit-item">
								<div class="icon orange"><i class="fas fa-gift"></i></div>
								<p>Festival Bonus</p>
								</div>

								<div class="benefit-item">
								<div class="icon red"><i class="fas fa-piggy-bank"></i></div>
								<p>Provident Fund & Gratuity</p>
								</div>

								<div class="benefit-item">
								<div class="icon blue"><i class="fas fa-users"></i></div>
								<p>Annual Retreat & Family Tour</p>
								</div>

								<div class="benefit-item">
								<div class="icon cyan"><i class="fas fa-utensils"></i></div>
								<p>Lunch Facilities</p>
								</div>
							</div>
						</section>

						<!-- 4️⃣ Career Table -->
						<div class="text-center mb-3 mt-4">
							<h3>Build your career with Hamdard..?</h3>
						</div>

						<div class="text-center mb-4">
							<button class="btn btn-join">Join Our Team</button>
						</div>

						<div class="table-responsive">
              <table class="table career-table align-middle" style="width:100%; border-collapse:collapse; font-family:Poppins, sans-serif;">
                <thead>
                  <tr class="table-header">
                    <th style="padding:12px;">Position</th>
                    <th style="padding:12px;">Experience</th>
                    <th style="padding:12px;">Location</th>
                    <th style="padding:12px;">Deadline</th>
                    <th style="padding:12px;"></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($jobs as $job) {  if ($job['_id']==='6a3147a23f8f30334ed9b2bc'){continue;}?>
                    <tr>  
                      <td style="padding:12px;"><?= $job['title'] . ' ('.$job['position'] .')' ?></td>
                      <td style="padding:12px;"><?= $job['experience'] ?></td>
                      <td style="padding:12px;"><?= $job['location'] ?></td>
                      <td style="padding:12px;"><?= date('j F, Y', strtotime($job['deadline'])) ?></td>
                      <td style="padding:12px;">
                        <a href="./careers-details?id=<?= $job['_id'] ?>" class="tj-primary-btn" style="padding: 7px 7px 7px 7px; border-radius: 10px">
                              <span class="btn-text">Details</span>
                            </a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
						</div>
					</div>

					<!-- RIGHT SIDEBAR -->
					<div class="col-lg-4">
						<div class="cv-box shadow-sm">
							<a href="./career-form"><img src="<?php echo $rightBanner[0]['values']['banner1'] ? $IMAGE_URL. $rightBanner[0]['values']['banner1'] : './assets/images/career/sb01.png'; ?>" alt="Drop your CV"></a>
						</div>
						<div class="cv-box shadow-sm mt-4">
							<img src="<?php echo $rightBanner[0]['values']['banner2'] ? $IMAGE_URL. $rightBanner[0]['values']['banner2'] : './assets/images/product/pp5.png'; ?>" alt="Drop your CV">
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
</body>
</html>
