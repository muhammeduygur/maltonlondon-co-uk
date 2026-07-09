<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>



<div role="main" class="main">

				<section class="section section-with-shape-divider page-header page-header-modern page-header-lg border-0 my-0 lazyloaded" data-bg-src="img/demos/business-consulting-3/backgrounds/background-5.jpg" style="background-size: cover; background-position: center;">
					<div class="container pb-5 my-3">
						<div class="row mb-4">
							<div class="col-md-12 align-self-center p-static order-2 text-center">
								<h1 class="font-weight-bold text-color-dark text-10"><?= $education->title; ?></h1>
							</div>
							<div class="col-md-12 align-self-center order-1">
								<ul class="breadcrumb d-block text-center">
									<li><a href="<?= base_url('/home/'); ?>">Home</a></li>
									<li><a href="<?= base_url('/home/education'); ?>">Education</a></li>
									<li class="active"><?= $education->title; ?></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="shape-divider shape-divider-bottom shape-divider-reverse-x" style="height: 123px;">
						<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 1920 123" preserveAspectRatio="xMinYMin">
							<polygon fill="#F3F3F3" points="0,90 221,60 563,88 931,35 1408,93 1920,41 1920,-1 0,-1 "></polygon>
							<polygon fill="#FFFFFF" points="0,75 219,44 563,72 930,19 1408,77 1920,25 1920,-1 0,-1 "></polygon>
						</svg>
					</div>
				</section>

				<div class="container pt-4 pb-5 my-5">
					<div class="row">
						
						<div class="col-lg-8 mb-5 mb-lg-0 appear-animation animated fadeInUpShorter appear-animation-visible" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1600" style="animation-delay: 1600ms;">

							<article>
								<div class="card border-0">
									<div class="card-body z-index-1 p-0">
						
										<div class="post-image pb-4">
											<img class="card-img-top custom-border-radius-1" src="<?= base_url('uploads/services_v') . '/' . $education->img_url; ?>" alt="Card Image">
										</div>
										<div class="card-body p-0">
											<p><?= $education->detail_of_descripton ?></p>
											<!-- Go to www.addthis.com/dashboard to customize your tools -->
											<div class="addthis_inline_share_toolbox"></div>
											<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-60ba220dbab331b0"></script>

										</div>
									</div>
								</div>
							</article>

						</div>
						<div class="blog-sidebar col-lg-4 pt-4 pt-lg-0 appear-animation animated fadeInUpShorter appear-animation-visible" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1800" style="animation-delay: 1800ms;">
							<aside class="sidebar">
								<div class="px-3 mb-4">
									<h3 class="text-color-quaternary text-capitalize font-weight-bold text-5 m-0 mb-3 "style="text-align: justify">Short Information</h3>
									<p class="m-0" style="text-align: justify"><span style="text-align: justify"><?= $education->description->description ?></span></p>
								</div>
								<div class="py-1 clearfix">
									<hr class="my-2">
								</div>
								<div class="px-3 mt-4">
									<h3 class="text-color-quaternary text-capitalize font-weight-bold text-5 m-0 mb-3 text-align: center" style="text-align: justify">General Information About The Education</h3>
									<div class="pb-2 mb-1">
										<a class="text-color-default text-4 mb-0 d-block text-decoration-none line-height-4"><br><br> Education Price :  <strong class="text-color-dark text-hover-primary text-2"><?= $education->price ?>  (EURO) <br><br></strong> </a>
										<div class="py-1 clearfix">
									<hr class="my-2">
								</div>
								<?php
								$today = date("Y-m-d");
								$expire = $education->date;
								$today_time = strtotime($today);
								$expire_time = strtotime($expire);
								?>
								<?php if ($expire_time >$today_time): ?>
									<a class="text-color-default text-4 mb-0 d-block text-decoration-none line-height-4"><br><br> Education Date :  <strong class="text-color-dark text-hover-primary text-2"><?= date('d M Y' ,strtotime($education->date)); ?> <br><br></strong> </a>
								<?php else: ?>
								<a class="text-color-default text-4 mb-0 d-block text-decoration-none line-height-4"><br><br> Education Date :  <strong class="text-color-dark text-hover-primary text-2">Will be announced later <br><br></strong> </a>
								<?php endif ?>	
									</div>
								</div>
							
							</aside>
						</div>
					</div>
				</div>

				<div class="position-relative pb-5 d-none d-xl-block">
					<div class="position-absolute transform3dy-n50 left-0">
						<div class="appear-animation" data-appear-animation="fadeInRightShorterPlus" data-appear-animation-delay="1500" data-appear-animation-duration="1500ms">
							<div class="custom-square-1 bg-primary mt-0 mb-5"></div>
						</div>
					</div>
				</div>

			</div>
<?php $this->load->view("frontend_v/sections/vw_footer.php"); ?>