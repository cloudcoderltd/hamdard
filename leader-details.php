
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php include("layouts/head.php"); ?>
</head>
<body>

    <?php include("layouts/header.php"); ?>
    <?php include("Controllers/LeaderDetails.php"); ?>

    <div id="smooth-wrapper">
        <div id="smooth-content">
        <main id="primary" class="site-main">
				<?php include("layouts/top-banner.php"); ?>


            <!-- start: Team Details Section -->
            <section class="team-details slidebar-stickiy-container">

            <div class="container">
                <div class="row justify-content-center">

                    <div class="col-12 col-md-8 col-lg-5">
                        <div class="team-details__img slidebar-stickiy wow fadeInUp" data-wow-delay=".1s">
                            <img id="mainImage" src="<?= $IMAGE_URL.$leader['profilePhoto'] ?>" alt="Main Image" class="img-fluid">
                            <!-- Thumbnails -->
                            <div class="team-thumbnails d-flex justify-content-between gap-2 mt-4">
                                <?php for ($i=0; $i < count($leader['gallery']); $i++) { ?>
                                    <div class="thumb-item">
                                        <img src="<?= $IMAGE_URL.$leader['gallery'][$i] ?>" alt="Thumbnail <?= $i+1 ?>" data-large="<?= $IMAGE_URL.$leader['gallery'][$i] ?>">
                                    </div>
                                <?php } ?>
                            </div>
                            <blockquote class="wow fadeInUp mt-4" data-wow-delay=".3s" style="background: #d8e5e5">
                            <p style="font-size: 26px;"><?=$leader['quote'];?></p>
                            <cite><?=$leader['name'];?></cite>
                            </blockquote>
                        </div>
                    </div>
                    <!-- right -->
                    <div class="col-12 col-lg-7 ">
                        <div class="team-details__content">
                            <h2 class="team-details__name title-anim"><?=$leader['name'];?></h2>
                            <span class="team-details__desig wow fadeInUp" data-wow-delay=".1s"><?=$leader['designationDetails'];?></span>
                            <p class="wow fadeInUp" data-wow-delay=".3s"><?=$leader['bio'];?></p>
                            <div class="team-details__contact-info wow fadeInUp" data-wow-delay=".5s">
                                <ul>
                                    <li>
                                        <span>Email address</span>
                                        <a href="mailto:<?=$leader['email'];?>"><?=$leader['email'];?></a>
                                    </li>
                                    <li style="padding:0px;">
                                        <ul style="border:none; margin:20px 0px 0px 0px; padding:0px; display:flex; gap:10px;">
                                             <li style="border:none;"><a href="<?=$leader['fbUrl']?? $header_data[0]['values']['socialUrl']['fb'];?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li style="border:none;"><a href="<?=$leader['xUrl']?? $header_data[0]['values']['socialUrl']['twitter'];?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
                                            <li style="border:none;"><a href="<?=$leader['linkedinUrl']?? $header_data[0]['values']['socialUrl']['linkedin'];?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                            <li style="border:none;"><a href="<?=$leader['youtubeUrl']?? $header_data[0]['values']['socialUrl']['youtube'];?>" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                                        </ul>
                                        <!-- <span>Phone number</span> -->
                                        <!-- <a href="<?=$leader['phone'];?>"><?=$leader['phone'];?></a> -->
                                    </li>
                                </ul>
                            </div>
                            <div class="social-links wow fadeInUp" data-wow-delay=".5s">
                            </div>
                            <div class="team-details__experience">
                                <h4 class="team-details__subtitle wow fadeInUp" data-wow-delay=".3s">Work experience</h4>
                                <p class="wow fadeInUp" data-wow-delay=".3s"><?= $leader['workExperience']['paragraph1'];?></p>
                                <p class="wow fadeInUp" data-wow-delay=".3s"><?= $leader['workExperience']['paragraph2'];?></p>
                            </div>
                            <div class="team-details__experience">
                                <h4 class="team-details__subtitle wow fadeInUp" data-wow-delay=".3s">Professional skills</h4>
                                <p class="wow fadeInUp" data-wow-delay=".3s"><?= $leader['professionalParagraph'];?></p>
                                
                                <div class="team-details__experience__list wow fadeInUp" data-wow-delay=".3s">
                                    <ul>
                                        <?php for ($i=0; $i < count($leader['professionalSkills']); $i++) { ?>
                                            <li><i class="tji-check"></i>
                                                <p><?= $leader['professionalSkills'][$i]; ?></p>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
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
</body>
</html>
