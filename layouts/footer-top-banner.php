        <!-- start: Cta Section -->
        <section class="tj-cta-section">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="cta-area">
                  <div class="cta-img">
                    <?php
                      if ($page_fi=="home") { ?>
                      <img src="<?php echo $footer_data[0]['values']['banner'] ? $IMAGE_URL . $footer_data[0]['values']['banner'] : 'assets/images/cta/cta-bg.png'; ?>" alt="">

                    <?php  }else { ?>
                      <img src="<?php echo $pageBranding[0]['values']['footerBanner'] ? $IMAGE_URL . $pageBranding[0]['values']['footerBanner'] : 'assets/images/cta/cta-bg.png'; ?>" alt="">
                    <?php
                      }
                    ?>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Cta Section -->
         <!-- $footer_data[0]['values']['logoImage'] -->