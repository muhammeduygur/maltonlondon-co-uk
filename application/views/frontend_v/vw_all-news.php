<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>

<div role="main" class="main">
				<section class="page-header section section-height-3 bg-color-grey-scale-1 border-0 m-0">
					<div class="container container-xl-custom">
						<div class="row align-items-center">
							<div class="col text-center">
								<div class="overflow-hidden">
									<ul class="breadcrumb d-block text-center">
										<li><a href="demo-architecture-interior.html">Home</a></li>
										<li class="active">Blog</li>
									</ul>
								</div>
								<div class="overflow-hidden">
									<h2 class="text-color-dark font-weight-extra-bold text-11 negative-ls-1 line-height-3 mb-0 appear-animation animated maskUp appear-animation-visible" data-appear-animation="maskUp" data-appear-animation-delay="250" style="animation-delay: 250ms;">Our Blog</h2>
								</div>
							</div>
						</div>
					</div>
				</section>

				<section class="section section-height-3 bg-light border-0 m-0">
					<div class="container container-xl-custom">
						<div class="row portfolio-list sort-destination pb-2">
                        <?php foreach ($articles as $key => $article): ?>
                            <div class="col-lg-4 isotope-item text-start">
								<div class="portfolio-item">
									<div class="card">
										<div class="card-body p-5 mt-2 ">
											<h3 class="font-weight-bold text-transform-none line-height-4 text-5 pe-xl-5 me-xl-5" style="height:60px;overflow:hidden;">
												<a href="<?= base_url('home/news/'.$article->id); ?>" class="text-color-dark text-decoration-none"><?=$article->title;?></a>
											</h3>
											<div class="mb-4" style="height: 80px;px;overflow:hidden;"><?=$article->description;?></div>
											<div class="d-flex align-items-center mb-4">
												
												<i class="icon-user icons img-fluid rounded-circle me-2"></i><span class="font-weight-bold text-color-dark text-4"><?= $article->author; ?></span>
											</div>
										</div>
									</div>
								</div>
							</div>
                            <?php endforeach ?>

							
						</div>
					</div>
				</section>

			</div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>