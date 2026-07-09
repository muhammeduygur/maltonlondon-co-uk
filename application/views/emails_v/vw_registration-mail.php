<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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
    <style type="text/css">
        body{
            font-family: 'Malgun Gothic', Arial, sans-serif; margin: 0; padding: 0; width: 100%; -webkit-text-size-adjust: none; -webkit-font-smoothing: antialiased;
        }
        @media only screen and (max-width: 480px) {
            table {
                display: block !important;
                width: 100% !important;
            }

            td {
                width: 480px !important;
            }
        }
    </style>
</head>
<body style="font-family: 'Malgun Gothic', Arial, sans-serif; margin: 0; padding: 0; width: 100%; -webkit-text-size-adjust: none; -webkit-font-smoothing: antialiased;">
<table width="100%" bgcolor="#FFFFFF" border="0" cellspacing="0" cellpadding="0" id="background"
       style="height: 100% !important; margin: 0; padding: 0; width: 100% !important;">
    <tr>
        <td align="center" valign="top">
            <table width="600" border="0" bgcolor="#F6F6F6" cellspacing="0" cellpadding="20" id="preheader">
                <tr>
                    <td valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                                <td valign="top" width="600">
                                    <div class="logo" >
                                        <a href="javascript:void(0)" onclick="myEvent();"
                                           onmouseover="this.style.color='#666666'"
                                           onmouseout="this.style.color='#514F4E'"
                                           style="color: #514F4E; font-size: 18px; font-weight: bold; text-align: left; text-decoration: none;"><img src="<?= base_url('uploads/settings_v/'.$mainDatas['siteDatas']->logo) ?>" class="img-fluid" width="123" height="49" alt="" /></a>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <!-- // END #preheader -->

            <table width="600" border="0" bgcolor="#FFFFFF" cellspacing="0" cellpadding="0" id="header_container" style="background-color: #ad9263;">
                <tr>
                    <td align="center" valign="top">
                        <table width="100%" border="0" bgcolor="#474544" id="header">
                            <tr>
                                <td valign="top" class="header_content">
                                    <h1 style="color: #000000; font-size: 24px; text-align: center;margin-bottom: 0px;">Malton London
                                        Academy and Consultancy</h1>
                                </td>
                            </tr>
                        </table>
                        <!-- // END #header -->
                    </td>
                </tr>
            </table>
            <!-- // END #header_container -->

            <table width="600" border="0" bgcolor="#C7B39A" cellspacing="0" cellpadding="20" id="body_container">
                <tr>
                    <td align="center" valign="top" class="body_content">
                        <table width="100%" border="0" cellspacing="0" cellpadding="20">
                            <tr>
                                <td valign="top">
                                    <h2 style="color: #FFFFFF; font-size: 22px; text-align: center;">Registration
                                        Confirmation</h2>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <!-- // END #body_container -->

            <table width="600" border="0" cellspacing="0" cellpadding="20" id="body_info_container">
                <tr>
                    <td align="center" valign="top" class="body_info_content">
                        <table width="100%" border="0" cellspacing="0" cellpadding="20">
                            <tr>
                                <td valign="top">
                                    <h2 style="color: #474544; font-size: 20px; text-align: center;">Dear <?= $user_title->title; ?> <?= $registration['name']; ?></h2>
                                    <p style="color: #666666; font-size: 14px; line-height: 22px; text-align: center;">
                                        We successfully received your application to <?= $education->title; ?>. In order to finalize
                                        the registration, please complete the payment of <?= $education->price; ?> Euro to the following
                                        account: <br><br>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table width="600" border="0" bgcolor="#F2F2F2" cellspacing="0" cellpadding="20" id="body_item_container">
                <tr>
                    <td align="center" valign="top" class="body_item_content">
                        <table width="100%" border="0" cellspacing="0" cellpadding="20">
                            <tr>
                                <td align="center" valign="top">
                                    <h2 style="color: #474544; font-size: 20px; text-align: center;">Account
                                        Details</h2>
                                    <p style="color: #666666; font-size: 14px; line-height: 22px; text-align: center;">
                                        {Account Details...} <br><br></p>
                                </td>
                            </tr>
                            <tr>
                                <td align="center" valign="top">
                                    <h2 style="color: #474544; font-size: 20px; text-align: center;"><a
                                                href="javascript:void(0)" onclick="myEvent();"
                                                onmouseover="this.style.borderBottom='solid 2px #474544'"
                                                onmouseout="this.style.borderBottom='none'"
                                                style="color: #474544; text-decoration: none;">Contact information</a>
                                    </h2>
                                    <p style="color: #666666; font-size: 14px; line-height: 22px; text-align: center;">The
                                        seminar schedule and the ZOOM link will be announced 2 days before the
                                        conference and only registered e-mails can join the seminar sessions. <br><br>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <hr style="background-color: #D0D0D0; border: none; color: #D0D0D0; height: 2px; margin-top: -10px;"/>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table width="600" border="0" bgcolor="#2B5C6B" cellspacing="0" cellpadding="20" id="contact_container">
                <tr>
                    <td align="center" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="20" id="contact">
                            <tr>
                                <td>
                                    <h2 style="color: #F4F4F4; font-size: 20px; text-align: center;">Address</h2>
                                    <p style="color: #F4F4F4; font-size: 14px; line-height: 22px; text-align: center;">
                                        123 Fake Terrace</p>
                                </td>
                                <td>
                                    <h2 style="color: #F4F4F4; font-size: 20px; text-align: center;">Contact</h2>
                                    <p style="color: #F4F4F4; font-size: 14px; line-height: 22px; text-align: center;">
                                        <strong>Tel:</strong> 555-234-712</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h2 style="color: #F4F4F4; font-size: 20px; text-align: center;">Address</h2>
                                    <p style="color: #F4F4F4; font-size: 14px; line-height: 22px; text-align: center;">
                                        123 Fake Terrace</p>
                                </td>
                                <td>
                                    <h2 style="color: #F4F4F4; font-size: 20px; text-align: center;">Contact</h2>
                                    <p style="color: #F4F4F4; font-size: 14px; line-height: 22px; text-align: center;">
                                        <strong>Tel:</strong> 555-959-618</p>
                                </td>
                            </tr>
                        </table>
                        <!-- // END #contact -->
                    </td>
                </tr>
            </table>
            <!-- // END #contact_container -->

            <table width="600" border="0" cellspacing="0" cellpadding="20" id="footer_container">
                <tr>
                    <td align="center" style="padding:0px;">
                        <table width="100%" border="0" cellspacing="0" cellpadding="20" id="footer" style="margin-top: 0px;">
                            <tr>
                                <td align="center" valign="top" class="social_container">
                                    <ul class="custom-social-icons-style-1 social-icons social-icons-clean" style="display: flex;justify-content: space-between;">
                                        <li class="social-icons-linkedin">
                                            <a href="<?= $mainDatas['siteDatas']->linkedin ?>" class="no-footer-css" target="_blank" title="Linkedin"><i class="fab fa-linkedin"></i></a>
                                        </li>
                                        <li class="social-icons-twitter">
                                            <a href="<?= $mainDatas['siteDatas']->twitter ?>" class="no-footer-css" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
                                        </li>
                                        <li class="social-icons-instagram">
                                            <a href="<?= $mainDatas['siteDatas']->instagram ?>" class="no-footer-css" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                                        </li>
                                        <li class="social-icons-facebook">
                                            <a href="<?= $mainDatas['siteDatas']->facebook ?>" class="no-footer-css" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="unsubscribe">
                                        <p style="color: #666666; font-size: 10px; line-height: 22px; text-align: left;">
                                            <sup style="font-size: 8px;">1</sup> Lorem ipsum dolor sit amet, consectetur
                                            adipiscing elit. Mauris consequat blandit finibus. Sed quis facilisis nibh,
                                            ut condimentum urna. Cras eget diam tellus. Cras enim magna, imperdiet sed
                                            eleifend eu, dapibus in turpis. Pellentesque habitant morbi tristique
                                            senectus et netus et malesuada fames ac turpis egestas.
                                        <p style="color: #666666; font-size: 10px; line-height: 22px; text-align: left;">
                                            <a href="javascript:void(0)" onclick="myEvent();"
                                               onmouseover="this.style.textDecoration='underline'"
                                               onmouseout="this.style.textDecoration='none'"
                                               style="color: #666666; font-weight: bold; text-decoration: none;">Unsubscribe</a>
                                            if you no longer wish to recieve future newsletters.</p>
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <!-- // END #footer -->
                    </td>
                </tr>
            </table>
            <!-- // END #footer_container -->
        </td>
    </tr>
</table>
<!-- // END #background -->
</body>
</html>