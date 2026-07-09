<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>

    <div role="main" class="main">
        <section class="page-header page-header-modern page-header-lg overlay overlay-show overlay-op-9 m-0"
                 style="background-image: url(<?= base_url('public/img/demos/law-firm-2/backgrounds/background-4.jpg'); ?>); background-size: cover; background-position: center;">
            <div class="container py-4">
                <div class="row">
                    <div class="col text-center">
					<span class="breadcrumb d-flex justify-content-center text-4-5 font-weight-medium mb-2">
						<li><a href="<?= base_url('/home/'); ?>"
                               class="text-color-primary text-decoration-none"><?= $lan_words[2]; ?></a></li>
						<li class="text-color-primary active"><?= $lan_words[3]; ?></li>
					</span>
                        <h1 class="text-color-light font-weight-bold text-10"><?= $lan_words[1]; ?></h1>
                    </div>
                </div>
            </div>
        </section>

        <div class="container py-5" >
            <?php foreach ($educations as $index => $education): ?>
                <div class="row" style="">
                    <?php if ($index % 2 == 0): ?>
                        <div class="col-md-5 order-md-2 mb-4 mb-lg-0 appear-animation animated fadeInRightShorter appear-animation-visible"
                             data-appear-animation="fadeInRightShorter" style="animation-delay: 100ms;background-size: cover;min-height: 300px; background-image: url(<?= base_url('uploads/services_v') . '/' . $education->img_url; ?>)">
                        </div>
                    <?php endif ?>

                    <div class="col-md-7 order-2">
                        <div class="overflow-hidden">
                            <h2 class="text-color-dark font-weight-bold text-8 mb-0 pt-0 mt-0 appear-animation animated maskUp appear-animation-visible"
                                data-appear-animation="maskUp" data-appear-animation-delay="300"
                                style="animation-delay: 300ms;"><?= $education->title; ?></h2>
                        </div>
                        <div class="overflow-hidden mb-3">
                            <p class="font-weight-bold text-primary text-uppercase mb-0 appear-animation animated maskUp appear-animation-visible"
                               data-appear-animation="maskUp" data-appear-animation-delay="500"
                               style="animation-delay: 500ms;"><?= $education->services_type; ?></p>
                        </div>
                        <p class="lead appear-animation animated fadeInUpShorter appear-animation-visible"
                           data-appear-animation="fadeInUpShorter" data-appear-animation-delay="700"
                           style="animation-delay: 700ms;"><?= $education->description->description; ?></p>
                        <p class="pb-3 appear-animation animated fadeInUpShorter appear-animation-visible"
                           data-appear-animation="fadeInUpShorter" data-appear-animation-delay="800"
                           style="animation-delay: 800ms;"><?= $education->description->sub_desription; ?></p>
                        <hr class="solid my-4 appear-animation animated fadeInUpShorter appear-animation-visible"
                            data-appear-animation="fadeInUpShorter" data-appear-animation-delay="900"
                            style="animation-delay: 900ms;">
                        <div class="row align-items-center appear-animation animated fadeInUpShorter appear-animation-visible"
                             data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1000"
                             style="animation-delay: 1000ms;">
                            <div class="col-lg-6">
                                <a href="<?= base_url('/home/registration/'.$education->id); ?>"
                                   class="btn btn-modern btn-dark mt-3"><?= $lan_words[4]; ?> </a>
                                <a href="<?= base_url('home/deducation/'.$education->id); ?>"
                                   class="btn btn-modern btn-primary mt-3"><?= $lan_words[5]; ?></a>
                            </div>
                            <div class="col-sm-6 text-lg-end my-4 my-lg-0">
                                <strong class="text-uppercase text-1 me-3 text-dark"><?= $lan_words[6]; ?></strong>
                                <ul class="social-icons float-lg-end">
                                    <li class="social-icons-facebook">
                                        <a href="<?= $education->description->social_medias->facebook; ?>"
                                           target="_blank" title="Facebook">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="social-icons-twitter">
                                        <a href="<?= $education->description->social_medias->twitter; ?>"
                                           target="_blank" title="Twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="social-icons-linkedin">
                                        <a href="<?= $education->description->social_medias->linkedin; ?>"
                                           target="_blank" title="Linkedin">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                    <li class="social-icons-instagram">
                                        <a href="<?= $education->description->social_medias->instagram; ?>"
                                           target="_blank" title="instagram">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <?php if ($index % 2 == 1): ?>
                        <div class="col-md-5 order-md-2 mb-4 mb-lg-0 appear-animation animated fadeInRightShorter appear-animation-visible"
                             data-appear-animation="fadeInRightShorter" style="animation-delay: 100ms;background-size: cover;min-height: 300px; background-image: url(<?= base_url('uploads/services_v') . '/' . $education->img_url; ?>)">
                        </div>
                    <?php endif ?>
                </div>
                <?php if ($index+1 != count($educations)): ?>
                    <div class="row">
                        <div class="col">
                            <hr class="solid my-5">
                        </div>
                    </div>
                <?php endif ?>
            <?php endforeach ?>
        </div>
    </div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>