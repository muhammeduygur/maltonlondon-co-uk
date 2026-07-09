<!DOCTYPE html>
<html>
	<head>

		<!-- Basic -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">	

		<title><?= $mainDatas['siteDatas']->company_name ?></title>	

		<meta name="keywords" content="HTML5 Template" />
		<meta name="description" content="Malton London Academy and Consultancy">
		<meta name="author" content="ripondone.net">

		<!-- Favicon -->
		<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon" />
		<link rel="apple-touch-icon" href="img/apple-touch-icon.png">

		<!-- Mobile Metas -->
		<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

		<!-- Web Fonts  -->
		<link id="googleFonts" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Lora:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" type="text/css">

		<!-- Vendor CSS -->
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/fontawesome-free/css/all.min.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/animate/animate.compat.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/simple-line-icons/css/simple-line-icons.min.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/owl.carousel/assets/owl.carousel.min.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/owl.carousel/assets/owl.theme.default.min.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/vendor/magnific-popup/magnific-popup.min.css">

		<!-- Theme CSS -->
		<link rel="stylesheet" href="<?=base_url('public');?>/css/theme.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/css/theme-elements.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/css/theme-blog.css">
		<link rel="stylesheet" href="<?=base_url('public');?>/css/theme-shop.css">

		<!-- Demo CSS -->
		<link rel="stylesheet" href="<?=base_url('public');?>/css/demos/demo-law-firm-2.css">

		<!-- Skin CSS -->
		<link id="skinCSS" rel="stylesheet" href="<?=base_url('public');?>/css/skins/skin-law-firm-2.css">

		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="<?=base_url('public');?>/css/custom.css">

        <!-- Theme Developer CSS -->
        <link rel="stylesheet" href="<?=base_url('public');?>/css/main.css">

		<!-- Head Libs -->
		<script src="<?=base_url('public');?>/vendor/modernizr/modernizr.min.js"></script>

	</head>
	<body>

		<div class="body">
			<header id="header" class="header-effect-shrink" data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'shrink', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false, 'stickyChangeLogo': true, 'stickyStartAt': 30, 'stickyHeaderContainerHeight': 70}">
				<div class="header-body header-body-bottom-border border-top-0">
					<div class="header-top">
						<div class="container">
							<div class="header-row">
								<div class="header-column justify-content-start">
									<div class="header-row">
										<ul class="list list-unstyled list-inline mb-0">
											<li class="list-inline-item text-color-dark me-md-4 mb-0">
												<i class="icons icon-phone text-color-primary text-4 position-relative top-2 me-1"></i>
												<a href="https://wa.me/905001234567" rel="nofollow" target="_blank"></a>
												<a href="https://wa.me/447927604130" class="text-color-dark text-color-hover-primary text-decoration-none" rel="nofollow" target="_blank"> <strong> Whatsapp : +44 7927 604130
													</strong>
												</a>
											</li>
											<li class="list-inline-item text-color-dark me-4 mb-0 d-none d-md-inline-block">
												<i class="icons icon-envelope text-color-primary text-4 position-relative top-4 me-1"></i>
												<a href="mailto:info@maltonlondon.co.uk" class="text-color-dark text-color-hover-primary text-decoration-none text-2">
                                                <strong>info@maltonlondon.co.uk</strong>
												</a>
											</li>
										</ul>
									</div>
								</div>
								<div class="header-column justify-content-end">
									<div class="header-row">
										<ul class="header-social-icons social-icons social-icons-clean d-none d-lg-block">
                                            <li class="social-icons-linkedin"><a href="<?= $mainDatas['siteDatas']->linkedin ?>" target="_blank" title="Linkedin"><i class="fab fa-linkedin"></i></a></li>
                                            <li class="social-icons-twitter"><a href="<?= $mainDatas['siteDatas']->twitter ?>" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                            <li class="social-icons-instagram"><a href="<?= $mainDatas['siteDatas']->instagram ?>" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                                            <li class="social-icons-facebook"><a href="<?= $mainDatas['siteDatas']->facebook ?>" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="header-container container">
						<div class="header-row">
							<div class="header-column">
								<div class="header-row">
									<div class="header-logo">
										<a href="<?= base_url('/home/'); ?>">
											<img src="<?= base_url('uploads/settings_v/maltonuk.svg') ?>" class="img-fluid" width="123" height="49" alt="" />
										</a>
									</div>
								</div>
							</div>
							<div class="header-column justify-content-end">
								<div class="header-row">
									<div class="header-nav header-nav-links">
										<div class="header-nav-main header-nav-main-text-capitalize header-nav-main-effect-2 header-nav-main-sub-effect-1">
											<nav class="collapse">
												<ul class="nav nav-pills" id="mainNav">
                                                    <?php foreach ($menuItems as $value): ?>
                                                    <li>
														<a href="<?= base_url('/home'.$value->menu_url); ?>" class="nav-link active"><?= $value->menu_name; ?></a>
													</li>
                                                    <?php endforeach ?>	
													<li>
														<a href="<?= base_url('/home/publishing'); ?>" class="nav-link active">Publishing</a>
													</li>
													<li>
														<a href="<?= base_url('/home/conference'); ?>" class="nav-link active">Conference</a>
													</li>
												</ul>		
											</nav>
										</div>
									</div>
									<div class="header-nav-features header-nav-features-no-border">
										<div class="header-nav-feature header-nav-features-search d-inline-flex">
                                            <select id="languageSelector" style="color:#ad9263">
                                                <?php foreach ($mainDatas['languages'] as $key => $language): ?>
                                                    <option  <?=($mainDatas['activeLanguage']['lan_id'] == $language->lan_id)?'selected':''?> value="<?= $language->lan_id; ?>"><?= strtoupper($language->lan_tag); ?></option>
                                                <?php endforeach ?>
                                            </select>
										</div>
									</div>
									<button class="btn header-btn-collapse-nav" data-bs-toggle="collapse" data-bs-target=".header-nav-main nav">
										<i class="fas fa-bars"></i>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</header>