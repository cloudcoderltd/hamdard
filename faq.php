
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


        <!-- start: Faq Section -->
        <section class="tj-faq-section section-gap">
          <div class="container">
            <div class="row justify-content-between">
              <div class="col-lg-6">
                <div class="faq-img-area wow fadeInLeft" data-wow-delay=".1s">
                  <div class="faq-img">
                    <img src="assets/images/blog/g01.png" alt="">
                    <h2 class="title title-anim">Need Help? Let's Start...</h2>
                  </div>
                  <div class="box-area">
                    <div class="call-box wow fadeInUp" data-wow-delay=".3s">
                      <h4 class="title">Get Started Free Call? </h4>
                      <span class="call-icon"><i class="tji-phone"></i></span>
                      <a class="number" href="tel:+8801725311663"><span>+8801725311663</span></a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="accordion tj-faq style-2" id="faqTwo">
                 	<?php foreach ($questionAnswers[0]['values']['items'] as $index => $faq): if (!$faq['question'] || !$faq['answer']) continue; if ($index>=5)break;?>
                    <div class="accordion-item wow fadeInUp <?php if ($index==0) : echo "active"; endif; ?>" data-wow-delay=".3s">
                      <button class=" faq-title collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqTwo-<?= $index ?>" aria-expanded="false"><?= htmlspecialchars($faq['question']) ?></button>
                      <div id="faqTwo-<?= $index ?>" class="collapse <?php if ($index==0) : echo "show"; endif; ?>" data-bs-parent="#faqTwo">
                        <div class="accordion-body faq-text">
                          <p><?= nl2br(htmlspecialchars($faq['answer'])) ?></p>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                  <!-- <div class="accordion-item active wow fadeInUp" data-wow-delay=".3s">
                    <button class=" faq-title" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo-1"
                      aria-expanded="true">What is Hamdard and what does it stand for?</button>
                    <div id="faqTwo-1" class="collapse show" data-bs-parent="#faqTwo">
                      <div class="accordion-body faq-text">
                        <p>Hamdard is a trusted Unani and herbal healthcare company dedicated to providing natural, safe, and effective remedies for overall health and wellness.</p>
                      </div>
                    </div>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Faq Section -->

        <?php if (count($questionAnswers[0]['values']['items']) > 5): ?>
          <!-- start: Faq Section -->
          <section class="tj-faq-section section-gap section-separator">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <div class="sec-heading text-center">
                    <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-box"></i>Common
                      Questions</span>
                    <h2 class="sec-title title-anim">Need <span>Help?</span> Start Here...</h2>
                  </div>
                </div>
                <div class="row justify-content-center">
                  <div class="col-lg-8">
                    <div class="accordion tj-faq" id="faqOne">
                        <?php foreach ($questionAnswers[0]['values']['items'] as $index => $faq): if (!$faq['question'] || !$faq['answer']) continue; if ($index<5)continue;?>
                          <div class="accordion-item wow fadeInUp <?php if ($index==6) : echo "active"; endif; ?>" data-wow-delay=".3s">
                            <button class=" faq-title" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?= $index ?>"
                              aria-expanded="true"><?= htmlspecialchars($faq['question']) ?></button>
                            <div id="faq-<?= $index ?>" class="collapse <?php if ($index==6) : echo "show"; endif; ?>" data-bs-parent="#faqOne">
                              <div class="accordion-body faq-text">
                                <p><?= nl2br(htmlspecialchars($faq['answer'])) ?></p>
                              </div>
                            </div>
                          </div>
                        <?php endforeach; ?>
                      <!-- <div class="accordion-item wow fadeInUp" data-wow-delay=".3s">
                        <button class="faq-title collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq-2" aria-expanded="false">How do I know which product is right for me?</button>
                        <div id="faq-2" class="collapse" data-bs-parent="#faqOne">
                          <div class="accordion-body faq-text">
                            <p>You can explore our product categories on the website, or consult a Hamdard physician who will recommend the most suitable product for your health needs.</p>
                          </div>
                        </div>
                      </div> -->

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- end: Faq Section -->
        <?php endif; ?>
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
