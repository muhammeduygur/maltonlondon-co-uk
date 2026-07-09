<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>
<div role="main" class="main">

<section class="page-header page-header-modern bg-color-primary page-header-md">
    <div class="container">
        <div class="row">
            <div class="col-md-8 order-2 order-md-1 align-self-center p-static">
                <h1><?= $lan_words[41]; ?></h1>
                <span class="sub-title"><?= $lan_words[42]; ?></span>
            </div>
            <div class="col-md-4 order-1 order-md-2 align-self-center">
                <ul class="breadcrumb d-block text-md-end breadcrumb-light">
                    <li><a href="<?= base_url('/home/'); ?>"><?= $lan_words[18]; ?></a></li>
                    <li class="active"><?= $lan_words[43]; ?></li>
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
    <?php foreach ($consultancyCategories as $key => $category): ?>
    <?php if ($category['consultancies'] != null): ?>
        
        <div class="row mb-3">
    
    <div class="col">
    <p style="text-align: justify; letter-spacing: 3px;font-weight: bold;"><span class="bg-primary text-color-white"style="padding:0px 4px"><?=$category['title']?></span></p>
        <div class="toggle toggle-primary toggle-simple"  data-plugin-toggle="">
<?php foreach ($category['consultancies'] as $key => $catConsuntancy): ?>


                <section class="toggle" style="margin-top:0px">
                
                    <a class="toggle-title"><?=$catConsuntancy->title?> </a>
                    <div class="toggle-content">
                        <?=$catConsuntancy->description?> 
                    </div>
                </section>


<?php endforeach ?>
</div>
        </div>
    </div>
    <?php endif ?>
<?php endforeach ?>
    

</div>
<div class="row mb-5">
<section class="call-to-action call-to-action-default call-to-action-big content-align-center mb-0 mt-3">
    <div class="container">
        <div class="row">
            <div class="col-sm-9 col-lg-9">
                <div class="call-to-action-content">
                    <h3>"<?= $lan_words[38]; ?>"</h3>
                    <p class="mb-0"><?= $lan_words[44]; ?></p>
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