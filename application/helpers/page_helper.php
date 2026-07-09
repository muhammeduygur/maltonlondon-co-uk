<?php
function getMenuItems()
{

    $mt = &get_instance();
    $mt->load->model("PagePreparer_model", "PP");
    $mt->load->model('QueryRunner');

    $lanId =$mt->session->userdata('language')['lan_id'];
    $menuitems = $mt->QueryRunner->qBObj("SELECT * FROM `menu_item`
                                            WHERE `isActive`=1 AND 
                                                    `menu_parent_id`=0 AND 
                                                  `menu_language`=$lanId ORDER BY menu_priority");

    foreach ($menuitems as $key => $menu) {
        $sub = $mt->PP->get_all("menu_item", [], ["isActive" => 1, "menu_parent_id" => $menu->menu_id, "menu_language" => $mt->session->userdata("language")["lan_id"]]);
        $menuitems[$key]->subItems = $sub;
    }

    return $menuitems;
}

function getSiteDatas()
{

    $mt = &get_instance();
    $mt->load->model('QueryRunner');
    $mt->load->model("PagePreparer_model", "PP");
    $siteDatas = $mt->PP->get_all("settings", []);

    $languages = $mt->QueryRunner->qBObj('SELECT * FROM `languages` WHERE `isActive`=1');

    $pa = $mt->MyModel->get_all("approvals_item",[],["isActive" => 1,"approvals_language" => $mt->session->userdata("language")["lan_id"]]);

    return ['siteDatas' => $siteDatas[0], 'languages' => $languages, 'activeLanguage' => $mt->session->userdata('language'),"practiceAreas" => $pa];
}

function send_contact($toEmail = "", $subject = "", $message = "", $phone = "", $name_surname=""){

    $t = &get_instance();

    $t->load->model("emailsettings_model");

    $email_settings = $t->emailsettings_model->get(
        array(
            "isActive"  => 1
        )
    );

    if(empty($toEmail))
        $toEmail = $email_settings->to;

    $config = array(

        "protocol"   => $email_settings->protocol,
        "smtp_host"  => $email_settings->host,
        "smtp_port"  => $email_settings->port,
        "smtp_user"  => $email_settings->user,
        "smtp_pass"  => $email_settings->password,
        "starttls"   => true,
        "charset"    => "utf-8",
        "mailtype"   => "html",
        "wordwrap"   => true,
        "newline"    => "\r\n"
    );

    $t->load->library("email", $config);

    $t->email->from($email_settings->from, $email_settings->user_name);
    $t->email->to($toEmail);
    $t->email->subject($subject);
    $t->email->message($message);

     return $t->email->send();
  
}


?>