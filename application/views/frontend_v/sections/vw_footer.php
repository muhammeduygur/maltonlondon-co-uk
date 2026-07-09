</div>
</div>
<footer id="footer" class="border-0 pt-4 mt-0">
    <div class="container py-5">
        <div class="row py-4">
            <div class="col-lg-3 mb-5 mb-lg-0">
                <h5 class="text-transform-none font-weight-bold text-color-light text-5-5 mb-4"><?= ucwords(strtolower($lan_words[19])); ?></h5>
                <p class="text-3-5" style="text-align:left">
                    <?php print_r(explode(".", $lan_words[21])[0]) ?>.
                </p>
                <a href="demo-law-firm-2.html" class="text-decoration-none">
                    <img src="img/demos/law-firm-2/maltonlogolightsvg.svg" class="img-fluid" alt=""/>
                </a>
            </div>
            <div class="col-lg-3 mb-5 mb-lg-0">
                <h5 class="text-transform-none font-weight-bold text-color-light text-5-5 mb-4"><?= $lan_words[40]; ?></h5>
                <ul class="list list-unstyled text-3-5 mb-0">
                        <?php foreach ($menuItems

                        as $value): ?>
                    <li style="mb-2">
                        <a href="<?= base_url('/home' . $value->menu_url); ?>"
                           class="nav-link active"><?= $value->menu_name; ?></a>
                           
                    </li>
                    <?php endforeach ?> </a></li>
                    <li style="mb-2"><a href="https://maltonlondon.co.uk/home/publishing" class="nav-link active" style="mb-2">Publishing</a></li>
                    <li style="mb-2"><a href="https://maltonlondon.co.uk/home/conference" class="nav-link active" style="mb-2">Conference</a></li>

                </ul>
            </div>
            <div class="col-lg-3 mb-5 mb-lg-0">
                <h5 class="text-transform-none font-weight-bold text-color-light text-5-5 mb-4">Practice Areas</h5>
                <ul class="list list-unstyled text-3-5 mb-0">
                    <?php $i = 0; ?>
                    <?php foreach ($mainDatas["practiceAreas"] as $value): ?>
                        <?php if ($i++ > 4) break; ?>
                        <li class="mb-2"><a
                                    href="https://maltonlondon.com/home/consultancy"><?= $value->approvals_name; ?></a>
                        </li>
                    <?php endforeach ?>
                    </a></li>
                </ul>
                <a href="<?= base_url('home/consultancy'); ?>"
                   class="d-inline-flex custom-read-more-link justify-content-center align-items-center font-weight-medium text-color-primary svg-fill-color-primary svg-stroke-color-primary">
                    VIEW ALL
                    <svg class="ms-2" version="1.1" viewBox="0 0 15.698 8.706" width="17" xml:space="preserve"
                         xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
									<polygon stroke="#777" stroke-width="0.1" fill="#777"
                                             points="11.354,0 10.646,0.706 13.786,3.853 0,3.853 0,4.853 13.786,4.853 10.646,8 11.354,8.706 15.698,4.353 "/>
								</svg>
                </a>
            </div>
            <div class="col-lg-3">
                <h5 class="text-transform-none font-weight-bold text-color-light text-5-5 mb-4">Contact Us</h5>
                <ul class="list list-unstyled mb-4">
                    <li>
                        <i class="icons icon-phone text-color-primary text-5-5 position-relative top-2 me-2"></i>
                        <a href="https://wa.me/447927604130"
                           class="text-color-light text-decoration-none text-4"> Whatsapp : +44 7927 604130</a>
                    </li>
                    <li class="mb-3">
                        <i class="icons icon-envelope text-color-primary text-6 position-relative top-6 me-2"></i>
                        <a href="mailto:info@maltonlondon.co.uk"
                           class="text-color-light text-decoration-none text-4">info@maltonlondon.co.uk</a>
                    </li>
                    <li class="mb-3">
                        <i class="fa fa-location-dot text-color-primary text-6 position-relative top-6 me-2"></i>
                        <span class="text-color-light text-decoration-none text-4">167-169 Great Portland Street , 5th Floor, London, W1W 5PF</span>
                    </li>
                </ul>
                <ul class="custom-social-icons-style-1 social-icons social-icons-clean"
                    style="display: flex;justify-content: space-between;">
                    <li class="social-icons-linkedin">
                        <a href="<?= $mainDatas['siteDatas']->linkedin ?>" class="no-footer-css" target="_blank"
                           title="Linkedin"><i class="fab fa-linkedin"></i></a>
                    </li>
                    <li class="social-icons-twitter">
                        <a href="<?= $mainDatas['siteDatas']->twitter ?>" class="no-footer-css" target="_blank"
                           title="Twitter"><i class="fab fa-twitter"></i></a>
                    </li>
                    <li class="social-icons-instagram">
                        <a href="<?= $mainDatas['siteDatas']->instagram ?>" class="no-footer-css" target="_blank"
                           title="Instagram"><i class="fab fa-instagram"></i></a>
                    </li>
                    <li class="social-icons-facebook">
                        <a href="<?= $mainDatas['siteDatas']->facebook ?>" class="no-footer-css" target="_blank"
                           title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    </li>
                  

                </ul>

            </div>
        </div>
    </div>
    <div class="footer-copyright py-4">
        <div class="container py-2">
            <div class="row">
                <div class="col">
                    <p class="text-center text-3 mb-0">Malton London Academy © 2021. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

</div>
<? $this->load->view('frontend_v/sections/vw_scripts.php'); ?>
</body>
</html>
