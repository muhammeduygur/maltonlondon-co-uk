<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>
    <div role="main" class="main">

        <section class="page-header page-header-modern bg-color-primary page-header-md">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 order-2 order-md-1 align-self-center p-static">
                        <h1><?= $lan_words[17]; ?></h1>
                        <span class="sub-title"><?= $lan_words[16]; ?></span>
                    </div>
                    <div class="col-md-4 order-1 order-md-2 align-self-center">
                        <ul class="breadcrumb d-block text-md-end breadcrumb-light">
                            <li><a href="<?= base_url('/home/'); ?>"><?= $lan_words[18]; ?></a></li>
                            <li class="active"><?= $lan_words[19]; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">

            <div class="row mt-5">
                <div class="col-lg-8">
                    <h2 class="font-weight-semibold mb-3"><?= $lan_words[20]; ?></h2>

                    <p class="lead font-weight-normal" style="text-align:justify"><?= $lan_words[21]; ?></p>

                    <p style="text-align:justify"><?= $lan_words[28]; ?></p>

                    <p style="text-align:justify">  <?= $lan_words[33]; ?></p>
                </div>
                <div class="col-lg-4">

                    <div class="owl-carousel owl-theme dots-inside mt-2 owl-loaded owl-drag owl-carousel-init" data-plugin-options="{'items': 1, 'margin': 10, 'animateOut': 'fadeOut', 'autoplay': true, 'autoplayTimeout': 3000}" style="height: auto;">
                    <div class="row mt-5 mt-lg-4 mb-4 counters">
                        <div class="col-lg-12 mb-4">
                            <div class="counter counter-primary">
                                <strong data-to="<?= $lan_words[22]; ?>">0</strong>
                                <label><?= $lan_words[23]; ?></label>
                            </div>
                        </div>
                        <div class="col-lg-12 mb-4">
                            <div class="counter counter-primary">
                                <strong data-to="<?= $lan_words[24]; ?>">0</strong>
                                <label><?= $lan_words[25]; ?></label>
                            </div>
                        </div>
                        <div class="col-lg-12 mb-4">
                            <div class="counter counter-primary">
                                <strong data-to="<?= $lan_words[26]; ?>">0</strong>
                                <label><?= $lan_words[27]; ?></label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="row mb-5">
                <div class="col">
                    <div class="toggle toggle-primary toggle-simple" data-plugin-toggle="">
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[29]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[31]; ?> </p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[30]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[32]; ?></p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[36]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[37]; ?></p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[34]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[35]; ?></p>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

        </div>

        <section class="call-to-action call-to-action-default call-to-action-big content-align-center mb-0 mt-3">
            <div class="container">
                <div class="row">
                    <div class="col-sm-9 col-lg-9">
                        <div class="call-to-action-content">
                            <h3>"<?= $lan_words[38]; ?>"</h3>
                            <p class="mb-0"><?= $lan_words[45]; ?></p>
                        </div>
                    </div>
                    <div class="col-sm-3 col-lg-3">
                        <div class="call-to-action-btn">
                            <a href="mailto:<?= $mainDatas['siteDatas']->email ?>" target="_blank" class="btn btn-lg btn-primary"><?= $lan_words[46]; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>