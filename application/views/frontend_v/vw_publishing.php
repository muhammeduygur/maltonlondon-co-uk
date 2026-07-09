<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>
    <div role="main" class="main">

        <section class="page-header page-header-modern bg-color-primary page-header-md">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 order-2 order-md-1 align-self-center p-static">
                        <h1><?= $lan_words[65]; ?></h1>
                    </div>
                    <div class="col-md-4 order-1 order-md-2 align-self-center">
                        <ul class="breadcrumb d-block text-md-end breadcrumb-light">
                            <li><a href="<?= base_url('/home/'); ?>"><?= $lan_words[18]; ?></a></li>
                            <li class="active"><?= $lan_words[66]; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">

            <div class="row mt-5">
                <div class="col-lg-8">
                    <h2 class="font-weight-semibold mb-3"><?= $lan_words[66]; ?></h2>


                    <p style="text-align:justify"><?= $lan_words[67]; ?></p>

                </div>
              
            </div>

            <div class="row mb-5">
                <div class="col">
                    <div class="toggle toggle-primary toggle-simple" data-plugin-toggle="">
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[68]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[69]; ?> </p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[70]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[71]; ?></p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[72]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[73]; ?></p>
                            </div>
                        </section>
                        <section class="toggle">
                            <a class="toggle-title"><?= $lan_words[74]; ?></a>
                            <div class="toggle-content">
                                <p style="text-align:justify"><?= $lan_words[75]; ?></p>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

        </div>

    

    </div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>