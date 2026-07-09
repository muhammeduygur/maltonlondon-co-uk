<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>

    <div role="main" class="main">

        <section class="page-header page-header-modern bg-color-light-scale-1 page-header-md">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 align-self-center p-static order-2 text-center">
                        <h1 class="text-dark font-weight-bold text-8">Article Detail</h1>
                        <span class="sub-title text-dark">Check out our Latest News!</span>
                    </div>
                    <div class="col-md-12 align-self-center order-1">
                        <ul class="breadcrumb d-block text-center">
                            <li><a href="<?= base_url('home/'); ?>">Home</a></li>
                            <li class="active">Blog</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <div class="container py-4">

            <div class="row">
                <div class="col">
                    <div class="blog-posts single-post">

                        <article class="post post-large blog-single-post border-0 m-0 p-0">
                            <div class="post-image ms-0">  
                                    <img src="<?= base_url('uploads/news_v/'.$article->img_url); ?>"
                                         class="img-fluid img-thumbnail img-thumbnail-no-borders rounded-0" alt=""
                                         style="object-fit: cover;max-height: 500px;border: none;padding: 0;width: 100%;">
                            </div>

                            <div class="post-date ms-0">
                                <span class="day"><?= date('d', strtotime($article->news_date)); ?></span>
                                <span class="month"><?= date('M', strtotime($article->news_date)); ?></span>
                            </div>

                            <div class="post-content ms-0">

                                <h2 class="font-weight-semi-bold"><?= $article->title; ?></h2>

                                <div class="post-meta">
                                    <span><i class="far fa-user"></i> By <?= $article->author; ?> </span>
                                    <span><i class="far fa-comments"></i> <?=substr_count($article->description, ' ')+1; ?> WORDS</span>
                                </div>

                                <div>
                                    <?= $article->description; ?>
                                </div>

                                <div class="post-block mt-5 post-share">


                                    <!-- Go to www.addthis.com/dashboard to customize your tools -->
                                    <div class="addthis_inline_share_toolbox"></div>
                                    <script type="text/javascript"
                                            src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-60ba220dbab331b0"></script>

                                </div>

                                <div class="post-block mt-4 pt-2 post-author">
                                    <h4 class="mb-3">Author</h4>
                                    <div class="img-thumbnail img-thumbnail-no-borders d-block pb-3 svg-stroke-color-primary">
                                        
                                            <i class="icon-user icons" style="font-size: 3em;"></i>
                                       
                                    </div>
                                    <p><strong class="name text-6 pb-2 pt-2 d-block text-color-primary"><?= $article->author; ?></strong></p>
                                    <!--<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam viverra euismod
                                        odio, gravida pellentesque urna varius vitae. Sed dui lorem, adipiscing in
                                        adipiscing et, interdum nec metus. Mauris ultricies, justo eu convallis
                                        placerat, felis enim ornare nisi, vitae mattis nulla ante id dui. </p>-->
                                </div>

                            </div>
                        </article>

                    </div>
                </div>
            </div>

        </div>

    </div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>