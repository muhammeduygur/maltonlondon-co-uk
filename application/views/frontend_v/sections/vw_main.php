<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>

<div role="main" class="main">

    <div class="owl-carousel-wrapper" style="height: 845px;">
        <div class="owl-carousel dots-inside dots-horizontal-center show-dots-hover show-dots-xs show-dots-sm show-dots-md nav-style-1 nav-inside nav-inside-plus nav-light nav-lg nav-font-size-lg show-nav-hover mb-0"
             data-plugin-options="{'responsive': {'0': {'items': 1, 'dots': true, 'nav': false}, '479': {'items': 1, 'dots': true}, '768': {'items': 1, 'dots': true}, '979': {'items': 1}, '1199': {'items': 1}}, 'loop': false, 'autoHeight': false, 'margin': 0, 'dots': false, 'dotsVerticalOffset': '-235px', 'nav': true, 'navVerticalOffset': '70px', 'animateIn': 'fadeIn', 'animateOut': 'fadeOut', 'mouseDrag': false, 'touchDrag': false, 'pullDrag': false, 'autoplay': true, 'autoplayTimeout': 7000, 'autoplayHoverPause': true, 'rewind': true}">

            <!-- Carousel Slide 1 -->
            <?php foreach ($slides as $key => $slide): ?>
                <div class="position-relative overlay overlay-show overlay-op-9 overflow-hidden pt-4"
                     data-dynamic-height="['845px','845px','845px','750px','750px']" style="height: 845px;">
                    <div class="background-image-wrapper position-absolute top-0 left-0 right-0 bottom-0"
                         data-appear-animation="kenBurnsToLeft" data-appear-animation-duration="30s"
                         data-plugin-options="{'minWindowWidth': 0}" data-carousel-onchange-show
                         style="background-image: url('<?= base_url('uploads/slider_v/' . $slide->img_url); ?>'); background-size: cover; background-position: center;"></div>
                    <?= $slide->title; ?>
                </div>
            <?php endforeach ?>

        </div>
    </div>

    <div class="owl-carousel-wrapper position-relative z-index-1 appear-animation"
         data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="2000"
         style="margin-top: -222px; height: 470px;">
        <div class="owl-carousel owl-theme dots-horizontal-center custom-dots-style-1 dots-dark mb-0"
             data-plugin-options="{'responsive': {'576': {'items': 1}, '768': {'items': 2}, '992': {'items': 3}, '1200': {'items': 4}, '1440': {'items': 5}}, 'margin': 20, 'stagePadding': 20, 'loop': true, 'nav': false, 'dots': true, 'autoplay': true, 'autoplayTimeout': 7000}">
            <?php foreach ($practiceAreas as $key => $area): ?>
                <div class="py-5">
                    <div class="card custom-card-style-1 border-0 border-radius-0 custom-box-shadow-1">
                        <div class="card-body text-center px-4 py-5">
                            <i class="icon-<?= $area->approvals_icon; ?> icons" style="font-size: 5em;"
                               data-plugin-options="{'onlySVG': false, 'extraClass': 'svg-fill-color-primary mt-2 mb-4 pb-3'}"></i>

                            <h2 class="card-title alternative-font-4 text-color-dark font-weight-semibold line-height-1 text-5 mb-3" style="min-height: 42px;">
                                <?= $area->approvals_name ?></h2>
                            <p class="font-weight-light text-color-dark line-height-7 mb-2" style="min-height: 118px;" ><?= $area->approvals_url ?></h2>...</p>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <div class="container py-5 mt-3">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="text-color-dark font-weight-extra-bold text-10 mb-4 appear-animation"
                    data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                    <em><?= $lan_words[7]; ?></em></h2>
                <p class="positive-ls-3 text-color-grey mb-3 appear-animation" data-appear-animation="fadeInUpShorter"
                   data-appear-animation-delay="600"><?= $lan_words[8]; ?></p>
            </div>
            <div class="col-md-9 col-lg-6 ps-lg-5">
                <div class="position-relative">
                    <div class="custom-shape-1 appear-animation" data-appear-animation="fadeInUpShorterPlus"
                         data-appear-animation-delay="1100">
                        <div class="position-absolute top-0 left-0 right-0 bottom-0 bg-primary"
                             data-plugin-float-element
                             data-plugin-options="{'startPos': 'top', 'speed': 0.1, 'transition': true, 'transitionDuration': 1000, 'isInsideSVG': true}"></div>
                    </div>
                    <div data-plugin-float-element
                         data-plugin-options="{'startPos': 'top', 'speed': 0.3, 'transition': true, 'transitionDuration': 1000, 'isInsideSVG': true}">
                        <img src="<?= base_url('public'); ?>/img/demos/law-firm-2/generic/resim.jpg"
                             class="img-fluid position-relative z-index-1 appear-animation"
                             data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="900" alt=""/>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="section overlay overlay-show overlay-op-9 border-0 m-0"
             style="background-image: url(img/demos/law-firm-2/backgrounds/background-2.jpg); background-size: cover; background-position: center;">
        <div class="container py-5 mb-5">
            <div class="row pb-5 mb-4">
                <div class="col text-center">
                    <h3 class="alternative-font-4 text-color-primary font-weight-semibold text-4 mb-2 appear-animation"
                        data-appear-animation="fadeInUpShorterPlus"
                        data-appear-animation-delay="200"><?= $lan_words[9]; ?></h3>
                    <h2 class="text-transform-none text-color-light font-weight-bold text-10 negative-ls-1 mb-0 appear-animation"
                        data-appear-animation="fadeInUpShorterPlus"
                        data-appear-animation-delay="400"><?= $lan_words[10]; ?></h2>
                </div>
            </div>
        </div>
    </section>

    <div class="owl-carousel-wrapper position-relative z-index-3 pb-4 mb-5 appear-animation"
         data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="600"
         style="height: 373px; margin-top: -225px;">
        <div class="owl-carousel owl-theme dots-horizontal-center custom-dots-style-1 dots-dark mb-0"
             data-plugin-options="{'responsive': {'576': {'items': 2}, '768': {'items': 2}, '992': {'items': 3}, '1200': {'items': 4}, '1440': {'items': 5}}, 'margin': 20, 'stagePadding': 20, 'loop': true, 'nav': false, 'dots': true, 'autoplay': true, 'autoplayTimeout': 7000}">
            <?php foreach ($teams as $key => $people): ?>
                <div class="py-5">
                    <a class="text-decoration-none">
                        <div class="card custom-card-style-1 border-0 border-radius-0 custom-box-shadow-1">
                            <img src="<?= base_url('uploads/people_v/' . $people->img_url); ?>"
                                 class="card-img-top border-radius-0" style="object-fit: cover;height: 220px;"
                                 alt="John Doe Image"/>
                            <div class="card-body text-center px-4 py-5">
                                <h2 class="card-title alternative-font-4 text-color-dark font-weight-semibold line-height-1 text-5 mb-1" style="min-height: 50px">
                                    <a href="<?= $people->linkedin_url; ?>"><?= $people->title; ?><?= $people->name; ?></a>
                                </h2>
                                <p class="text-color-grey positive-ls-3 mb-3"><?= strtoupper($people->role); ?></p>
                                <p class="font-weight-light text-color-dark line-height-7 mb-2 team-paragraph"><?= trim(substr($people->description, 0, 200)); ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <hr class="my-0">

    <section class="section parallax bg-transparent border-0 py-0 m-0" data-plugin-parallax
             data-image-src="<?= base_url('public'); ?>/img/demos/law-firm-2/backgrounds/slidebot.png"
             data-plugin-options="{'speed': 1.5, 'scrollableParallax': true, 'scrollableParallaxMinWidth': 991, 'startOffset': 8, 'cssProperty': 'width', 'cssValueStart': 40, 'cssValueEnd': 100, 'cssValueUnit': 'vw'}">
        <div class="d-flex justify-content-center">
            <div class="scrollable-parallax-wrapper overflow-hidden">
                <div class="container custom-container-style-1 custom-container-position-1 py-5 my-5 mx-0">
                    <div class="row justify-content-center py-4">
                        <div class="col-lg-9 text-center">
                            <p class="custom-font-secondary text-9 text-color-light line-height-3 opacity-9 mb-0">
                                <?= $lan_words[11]; ?></p>
                            <div class="d-inline-block divider divider-primary divider-small my-4">
                                <hr class="my-0">
                            </div>
                            <strong class="d-block text-color-light line-height-1 text-4"><?= $lan_words[12]; ?></strong>
                            <p class="text-color-light opacity-3 text-2 mb-0"><?= $lan_words[13]; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5 my-5">
        <div class="row mb-5">
            <div class="col text-center">
                <h3 class="alternative-font-4 text-color-primary font-weight-semibold text-4 mb-1 appear-animation"
                    data-appear-animation="fadeInUpShorterPlus"
                    data-appear-animation-delay="200"><?= $lan_words[14]; ?></h3>
                <h2 class="text-transform-none text-color-dark font-weight-bold text-10 negative-ls-1 mb-2 appear-animation"
                    data-appear-animation="fadeInUpShorterPlus"
                    data-appear-animation-delay="400"><?= $lan_words[15]; ?></h2>
            </div>
        </div>
        <div class="row row-gutter-sm mb-5 appear-animation owl-carousel owl-theme dots-morphing owl-loaded owl-drag owl-carousel-init pb-4 "
             data-appear-animation="fadeInUpShorterPlus"
             data-appear-animation-delay="600"
             data-plugin-options="{'responsive': {'0': {'items': 1}, '479': {'items': 1}, '768': {'items': 1}, '990': {'items': 2}, '1199': {'items': 2}}, 'loop': false, 'autoHeight': true, 'margin': 10,'stagePadding': 20}">
            <?php foreach ($articles as $key => $article): ?>
                <div class="col-lg-12 mb-4 mb-lg-0 item ">
                    <article>
                        <div class="card border-0 border-radius-0 custom-box-shadow-1 ">
                            <div class="card-img-top">
                                <a href="<?= base_url('home/news/' . $article->id); ?>">
                                    <img class="card-img-top border-radius-0 hover-effect-2"
                                         src="<?= base_url('uploads/news_v/' . $article->img_url); ?>"
                                         alt="Card Image" style="object-fit: cover;height: 220px;">
                                </a>
                            </div>
                            <div class="card-body bg-light p-4 z-index-1">
                                <p class="text-uppercase text-color-default text-1 mb-1 pt-1">
                                    <time pubdate
                                          datetime="<?= $article->news_date; ?>"><?= date('d M Y', strtotime($article->news_date)); ?></time>
                                    <span class="opacity-3 d-inline-block px-2">|</span>
                                    <?= substr_count($article->description, ' ') + 1; ?> WORDS
                                    <span class="opacity-3 d-inline-block px-2">|</span>
                                    <?= $article->author; ?>
                                </p>
                                <div class="card-body p-0 ">
                                    <h4 class="card-title alternative-font-4 font-weight-semibold text-5 mb-3 "><a
                                                class="text-color-dark text-color-hover-primary text-decoration-none font-weight-bold text-3 "
                                                href="<?= base_url('home/news/' . $article->id); ?>"><?= $article->title; ?></a></h4>
                                    <div class="card-text mb-2 overflow-hidden"
                                         style="height: 80px "><?= $article->description; ?></div>
                                    <a href="<?= base_url('home/news/' . $article->id); ?>"
                                       class="custom-read-more-link d-inline-flex align-items-center font-weight-semibold text-3 text-decoration-none svg-fill-color-primary svg-stroke-color-primary ps-0">
                                        READ MORE
                                        <svg class="ms-2" version="1.1" viewBox="0 0 15.698 8.706" width="17"
                                             xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <polygon stroke="#777" stroke-width="0.1" fill="#777"
                                             points="11.354,0 10.646,0.706 13.786,3.853 0,3.853 0,4.853 13.786,4.853 10.646,8 11.354,8.706 15.698,4.353 "/>
                                </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach ?>
        </div>
        <div class="row">
            <div class="col text-center appear-animation" data-appear-animation="fadeInUpShorterPlus"
                 data-appear-animation-delay="800" data-plugin-options="{'accY': -250}">
                <a href="<?= base_url('/home/allnews'); ?>" class="btn btn-primary font-weight-bold px-5 btn-py-3">VIEW
                    BLOG</a>
            </div>
        </div>
    </div>

</div>


<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>
