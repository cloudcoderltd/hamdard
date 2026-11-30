
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

  <?php include("layouts/header.php"); ?>
  <?php include("Controllers/Organograms.php"); ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>

      <!-- ===== Board of Directors Section ===== -->
        <section class="board-section">
          <div class="container-fluid">

            <div class="row">
              <div class="col-12 text-center">
                <h3 class="board-title"><?php echo $bod_data['title']; ?></h3>
              </div>
            </div>

            <!-- Managing Director -->
            <!-- <div class="row board-group" data-label="Managing Director">
              <div class="col-12 text-center">
                <div class="board-card">
                  <div class="board-photo-inner large">
                    <img src="<?php echo $IMAGE_URL . $bod_data['levelOne']['rank1']['photo']; ?>" alt="">
                  </div>
                  <div class="board-info">
                    <h5 class="board-name"><?php echo $bod_data['levelOne']['rank1']['name']; ?></h5>
                    <span class="board-role"><?php echo $bod_data['levelOne']['rank1']['designation']; ?></span>
                  </div>
                </div>
              </div>
            </div> -->
            <?php if ($bod_data['levelOne']['rank1']['name']) { ?>
              <div class="row board-group" data-label="Managing Director">
                <div class="col-12 text-center">
                  <div class="board-card">
                    <div class="board-photo-inner large">
                      <a href="<?php echo $bod_data['levelOne']['rank1']['urlId'] ? './leader-details?id='.$bod_data['levelOne']['rank1']['urlId'] : '#';?>">
                        <img src="<?= $IMAGE_URL . $bod_data['levelOne']['rank1']['photo']; ?>" alt="<?=$bod_data['levelOne']['rank1']['name'];?>">
                      </a>
                    </div>
                    <!-- Info row -->
                    <div class="row justify-content-center mt-3">
                      <div class="col-md-3 col-sm-6 text-center">  
                        <a href="<?php echo $bod_data['levelOne']['rank1']['urlId'] ? './leader-details?id='.$bod_data['levelOne']['rank1']['urlId'] : '#';?>">
                          <h5 class="board-name">
                            <?= htmlspecialchars($bod_data['levelOne']['rank1']['name']); ?>
                          </h5>
                        </a>
                        <span class="board-role d-block">
                          <?= htmlspecialchars($bod_data['levelOne']['rank1']['designation']); ?>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php  } ?>
            <!-- Deputy Managing Director -->
            <?php if ($bod_data['levelTwo']['rank1']['name']) { ?>
              <div class="row board-group" data-label="Deputy Managing Director">
                <div class="col-12 text-center">
                  <div class="board-card">
                    <div class="board-photo-inner medium">
                      <a href="<?php echo $bod_data['levelTwo']['rank1']['urlId'] ? './leader-details?id='.$bod_data['levelTwo']['rank1']['urlId'] : '#';?>">
                        <img src="<?php echo $IMAGE_URL . $bod_data['levelTwo']['rank1']['photo']; ?>" alt="<?=$bod_data['levelTwo']['rank1']['name'];?>">
                      </a>
                    </div>
                    <div class="row justify-content-center mt-3">
                      <div class="col-md-3 col-sm-6 text-center">
                        <a href="<?php echo $bod_data['levelTwo']['rank1']['urlId'] ? './leader-details?id='.$bod_data['levelTwo']['rank1']['urlId'] : '#';?>">
                          <h5 class="board-name">
                            <?= htmlspecialchars($bod_data['levelTwo']['rank1']['name']); ?>
                          </h5>
                        </a>
                        <span class="board-role d-block">
                          <?= htmlspecialchars($bod_data['levelTwo']['rank1']['designation']); ?>
                        </span>
                      </div>
                    </div>
                    <!-- <div class="board-info">
                      <h5 class="board-name"><?php echo $bod_data['levelTwo']['rank1']['name']; ?></h5>
                      <span class="board-role"><?php echo $bod_data['levelTwo']['rank1']['designation']; ?></span>
                    </div> -->
                  </div>
                </div>
              </div>
            <?php } ?>
            <!-- Senior Directors -->
            <?php if ($bod_data['levelThree']['rank1']['name']) { ?>
              <div class="row board-group" data-label="Senior Directors">
                <div class="col-12 text-center">
                  <div class="board-card">
                    <div class="board-photo-inner medium-small">
                        <a href="<?php echo $bod_data['levelThree']['rank1']['urlId'] ? './leader-details?id='.$bod_data['levelThree']['rank1']['urlId'] : '#';?>">
                          <img src="<?php echo $IMAGE_URL . $bod_data['levelThree']['rank1']['photo']; ?>" alt="<?=$bod_data['levelThree']['rank1']['name'];?>">
                        </a>
                    </div>
                    <div class="row justify-content-center mt-3">
                      <div class="col-md-3 col-sm-6 text-center">
                      <a href="<?php echo $bod_data['levelThree']['rank1']['urlId'] ? './leader-details?id='.$bod_data['levelThree']['rank1']['urlId'] : '#';?>">  
                        <h5 class="board-name">
                          <?= htmlspecialchars($bod_data['levelThree']['rank1']['name']); ?>
                        </h5>
                      </a>
                        <span class="board-role d-block">
                          <?= htmlspecialchars($bod_data['levelThree']['rank1']['designation']); ?>
                        </span>
                      </div>
                    </div>
                    <!-- <div class="board-info">
                      <h5 class="board-name"><?php echo $bod_data['levelThree']['rank1']['name']; ?></h5>
                      <span class="board-role"><?php echo $bod_data['levelThree']['rank1']['designation']; ?></span>
                    </div> -->
                  </div>
                </div>
              </div>
            <?php } ?>
            <!-- Directors -->
            <div class="row board-group directors" data-label="Directors">
              <!-- Top row -->
              <?php foreach ($bod_data['levelFour'] as $levelFour) { 
                if (!$levelFour['name']) {
                  continue;
                }?>
                <div class="col-md-2 col-sm-6 text-center">
                  <div class="board-card">
                    <div class="board-photo-inner small">
                      <a href="<?php echo $levelFour['urlId'] ? './leader-details?id='.$levelFour['urlId'] : '#';?>">
                        <img src="<?php echo $IMAGE_URL . $levelFour['photo']; ?>" alt="">
                      </a>
                    </div>
                    <div class="board-info">
                      <a href="<?php echo $levelFour['urlId'] ? './leader-details?id='.$levelFour['urlId'] : '#';?>">  
                        <h6 class="board-name"><?php echo $levelFour['name']; ?></h6>
                      </a>
                      <span class="board-role"><?php echo $levelFour['designation']; ?></span>
                    </div>
                  </div>
                </div>
              <?php } ?>

              <!-- Second row -->
              <?php foreach ($bod_data['levelFive'] as $levelFive) { 
                  if (!$levelFive['name']) {
                    continue;
                  }
              ?>
                <div class="col-md-2 col-sm-6 text-center">
                  <div class="board-card">
                    <div class="board-photo-inner small">
                      <a href="<?php echo $levelFive['urlId'] ? './leader-details?id='.$levelFive['urlId'] : '#';?>">
                        <img src="<?php echo $IMAGE_URL . $levelFive['photo']; ?>" alt="<?php echo $levelFive['name']; ?>">
                      </a>
                    </div>
                    <div class="board-info">
                      <a href="<?php echo $levelFive['urlId'] ? './leader-details?id='.$levelFive['urlId'] : '#';?>">
                        <h6 class="board-name"><?php echo $levelFive['name']; ?></h6>
                      </a>
                      <span class="board-role"><?php echo $levelFive['designation']; ?></span>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
        </section>

<style>
/* ===== Board of Directors Layout ===== */
.board-section {
  /* background-color: #f8fcf9; */
  padding: 50px 0;
}

.board-title {
  font-weight: 700;
  margin-bottom: 40px;
}

/* Each section row */
.board-group {
  /* background: #e5f3e7; */
  padding: 40px 0;
  margin-bottom: 20px;
  position: relative;
  justify-content: center;
  text-align: center;
  border-radius: 6px;
}

/* Vertical right label */
.board-group::after {
  /* content: attr(data-label); */
  position: absolute;
  right: -55px;
  top: 50%;
  transform: rotate(90deg) translateY(-50%);
  transform-origin: right center;
  font-weight: 600;
  font-size: 14px;
  color: #5f8366;
  letter-spacing: 1px;
}

/* Card structure */
.board-card {
  text-align: center;
}

/* Different image sizes */
.board-photo-inner.large {
  width: 300px;
  height: 300px;
  border-radius: 8px;
  margin: 0 auto;
  overflow: hidden;
  border: 2px solid #c6e0c9;
}

.board-photo-inner.medium {
  width: 250px;
  height: 250px;
  border-radius: 8px;
  margin: 0 auto;
  overflow: hidden;
  border: 2px solid #c6e0c9;
}

.board-photo-inner.medium-small {
  width: 225px;
  height: 225px;
  border-radius: 8px;
  margin: 0 auto;
  overflow: hidden;
  border: 2px solid #c6e0c9;
}

.board-photo-inner.small {
  width: 200px;
  height: 200px;
  border-radius: 8px;
  margin: 0 auto;
  overflow: hidden;
  border: 2px solid #c6e0c9;
}

/* Image */
.board-photo-inner img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Hover effects for leader links */
.board-photo-inner a {
  display: block;
  overflow: hidden;
  border-radius: inherit;
}
.board-photo-inner img {
  transition: transform 0.35s ease, filter 0.25s ease;
}
.board-photo-inner a:hover img {
  transform: scale(1.06);
  filter: brightness(1.03);
}
.board-card a:hover .board-name {
  color: #0b9a3e;
  transform: translateY(-2px);
  transition: color 0.18s ease, transform 0.18s ease;
}

/* Info text */
.board-info {
  margin-top: 10px;
}

.board-name {
  font-weight: 600;
  font-size: 15px;
  margin-bottom: 2px;
}

.board-role {
  font-size: 13px;
  color: #666;
}

/* Directors grid */
.directors {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
}

/* Responsive fix */
@media (max-width: 768px) {
  .board-group::after {
    position: static;
    display: block;
    transform: rotate(0);
    margin-top: 10px;
    color: #5f8366;
  }
}
</style>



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
