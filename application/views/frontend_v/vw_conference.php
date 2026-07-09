<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>
    <div role="main" class="main">

        <section class="page-header page-header-modern bg-color-primary page-header-md">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 order-2 order-md-1 align-self-center p-static">
                        <h1><?= $lan_words[76]; ?></h1>
                    </div>
                    <div class="col-md-4 order-1 order-md-2 align-self-center">
                        <ul class="breadcrumb d-block text-md-end breadcrumb-light">
                            <li><a href="<?= base_url('/home/'); ?>"><?= $lan_words[18]; ?></a></li>
                            <li class="active"><?= $lan_words[77]; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">

            <div class="row mt-5">
                <div class="col-lg-8">
                    <h2 class="font-weight-semibold mb-3"><?= $lan_words[78]; ?></h2>


                    <p style="text-align:justify"><?= $lan_words[79]; ?></p>

                </div>
              
            </div>

            <div class="row mb-5">
                <div class="col">
                    <div class="toggle toggle-primary toggle-simple" data-plugin-toggle="">
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[80]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[81]; ?> </p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[82]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[83]; ?></p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[84]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[85]; ?></p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[86]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[87]; ?></p>
                            </div>
                        </section>
                        <p style="text-align:justify"><b><?= $lan_words[89]; ?></b></p>

                        <p style="text-align:justify"><?= $lan_words[88]; ?></p>

                    </div>
                </div>
            </div>

        </div>

    

    </div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>