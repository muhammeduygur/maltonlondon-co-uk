<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("MyModel");
        $this->load->model('QueryRunner');
    }

    public function index()
    {
        $this->page();
    }

    public function page()
    {

        $lanId = $this->session->userdata('language')['lan_id'];


        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $viewBag["about_us"] = $this->MyModel->get("company", ["company_type" => "About Us", "language" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `slider`.* FROM `slider` WHERE language=$lanId AND isActive=1 ORDER BY rank");
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag['teams'] = $this->QueryRunner->qBObj("SELECT `p`.*,`pc`.`title` AS `role` FROM `people` AS `p` 
                        INNER JOIN `people_category` AS `pc` ON `pc`.`id`=`p`.`category_id` 
                        WHERE `p`.`isActive`=1 AND `p`.`language`=$lanId ORDER BY `p`.`rank`");
        $viewBag["practiceAreas"] = $this->MyModel->get_all("approvals_item",[],["isActive" => 1,"approvals_language" => $this->session->userdata("language")["lan_id"]]);
        $viewBag["articles"] = $this->MyModel->get_all("news",[],["isActive"=>1,"language" => $this->session->userdata("language")["lan_id"]],[],"`rank`");

        
        $viewBag["lan_words"] = json_decode($language->lan_words, true);

        $this->load->view('frontend_v/sections/vw_main.php', $viewBag);
    }

    public function education()
    {
        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag["lan_words"] = json_decode($language->lan_words, true);
        $viewBag["educations"] = $this->MyModel->get_all("services", ["language" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        foreach ($viewBag["educations"] as $index => $education) {
            $viewBag["educations"][$index]->description = json_decode($education->description);
        }

        $this->load->view('frontend_v/vw_education.php', $viewBag);

    }
    
    public function deducation($id)
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $lanId = $this->session->userdata('language')['lan_id'];

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $viewBag['services'] = $this->QueryRunner->qBObj("SELECT * FROM `services` WHERE `isActive`=1 AND `language`=$lanId ORDER BY `rank`");
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag["education"] = $this->MyModel->get("services",["id"=>$id,"isActive" => "1","language" => $this->session->userdata("language")["lan_id"]]);
        $viewBag["education"]->description = json_decode($viewBag["education"]->description);
        $viewBag["lan_words"] = json_decode($language->lan_words, true);
        
        $this->load->view('frontend_v/vw_d-education.php', $viewBag);
    }
    public function registration($id=null)
    {
        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $lan_id = $this->session->userdata("language")["lan_id"];
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag["education_levels"] = $this->MyModel->get_all("education_level", [],["language" => $lan_id, "isActive" => "1"]);
        $viewBag["hearings"] = $this->MyModel->get_all("education_hearing",[] ,["language" => $lan_id, "isActive" => "1"]);
        $viewBag["register_titles"] = $this->MyModel->get_all("user_tier_title", [],["language" => $lan_id, "isActive" => "1"]);
        $viewBag["educations"] = $this->MyModel->get_all("services", [],["language" => $lan_id, "isActive" => "1"]);
        $viewBag["lan_words"] = json_decode($language->lan_words, true);
        $viewBag["selected_course"] = $id;
        $viewBag['result'] = null;
        $this->load->library("form_validation");
        if ($this->input->post()) {
            $this->form_validation->set_rules("education", "Education", 'required|trim');
            $this->form_validation->set_rules('title', 'Title', 'required|trim');
            $this->form_validation->set_rules('institution', 'Institution', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
            $this->form_validation->set_rules('education_level', 'Education Level', 'required|trim');
            $this->form_validation->set_rules('hearing', 'How Did You Hearing', 'required|trim');
            $this->form_validation->set_rules('accepting', 'Accepting', 'required|trim');
            $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
            $this->form_validation->set_rules('name', 'Name', 'required|trim');
            $form_state = $this->form_validation->run($this->input->post());
            if ($form_state) {
                $education_level_control = $this->MyModel->get("education_level", ["id" => $this->input->post('education_level'), "isActive" => 1]);
                $user_hearing_control = $this->MyModel->get("education_hearing", ["id" => $this->input->post('hearing'), "isActive" => 1]);
                $user_tier_title_control = $this->MyModel->get("user_tier_title", ["id" => $this->input->post('title'), "isActive" => 1]);
                $education = $this->MyModel->get("services", ["id" => $this->input->post('education'), "isActive" => 1, "date >=" => date("Y-m-d H:i:s")]);
                $after_registered = $this->MyModel->get("registration", ["education_id" => $this->input->post('education'), "email" => $this->input->post('email')]);
                if (!$education_level_control || !$user_hearing_control || !$user_tier_title_control || !$education) {
                    $errors = [];
                    if (!$education_level_control) $errors[] = 'Unexpected education level';
                    if (!$user_hearing_control) $errors[] = 'Unexpected hearing level';
                    if (!$user_tier_title_control) $errors[] = 'Unexpected user tier title level';
                    if (!$education) $errors[] = 'Unexpected education';

                    $viewBag['result'] = [
                        'state' => false,
                        'message' => 'Unexcepted form input.',
                        'specialErrors' => $errors
                    ];
                    $this->load->view('frontend_v/vw_registration.php', $viewBag);
                    return;
                }
                if ($after_registered) {
                    $viewBag['result'] = [
                        'state' => false,
                        'message' => 'You are already registered this education.'
                    ];
                    $this->load->view('frontend_v/vw_registration.php', $viewBag);
                    return;
                }
                $registration = [
                    'name' => $this->input->post('name'),
                    'education_id' => $this->input->post('education'),
                    'title_id' => $this->input->post('title'),
                    'institution' => $this->input->post('institution'),
                    'email' => $this->input->post('email'),
                    'education_level_id' => $this->input->post('education_level'),
                    'hearing_id' => $this->input->post('hearing'),
                    'phone' => $this->input->post('phone'),
                ];
                $insert_id = $this->MyModel->add('registration', $registration);
                if ($insert_id) {
                    $viewBag['result'] = [
                        'state' => true,
                        'message' => 'Your registration was successfully received.'
                    ];
                    $template = $this->load->view('emails_v/vw_registration-mail.php', [
                        'registration' => $registration,
                        'education' => $education,
                        'user_title' => $user_tier_title_control,
                        "mainDatas" => getSiteDatas()
                    ],true);
                    send_email($this->input->post('email'),'Registration', $template);
                    send_email('maltonlondon@gmail.com','Registration', $template);
                } else {
                    $viewBag['result'] = [
                        'state' => false,
                        'message' => 'Plaase contact your administration.'
                    ];
                }
            } else {
                $viewBag['result'] = [
                    'state' => false,
                    'message' => 'Unexpected filled form. Please check your inputs',
                    'errors' => validation_errors()
                ];
            }
        }

        $this->load->view('frontend_v/vw_registration.php', $viewBag);
    }

    public function team()
    {
        $this->load->model("MyModel");
        $this->load->model('QueryRunner');
        $lanId = $this->session->userdata('language')['lan_id'];

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $viewBag["about_us"] = $this->MyModel->get("company", ["company_type" => "About Us", "language" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag['teams'] = $this->QueryRunner->qBObj("SELECT `p`.*,`pc`.`title` AS `role` FROM `people` AS `p` 
    INNER JOIN `people_categories` AS `pc` ON `pc`.`id`=`p`.`category_id` 
WHERE `p`.`isActive`=1 AND `p`.`language`=$lanId ORDER BY `p`.`rank`");
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        $viewBag["lan_words"] = json_decode($language->lan_words, true);

        $this->load->view('frontend_v/vw_team.php', $viewBag);
    }

    public function about()
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $lanId = $this->session->userdata('language')['lan_id'];

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $viewBag['services'] = $this->QueryRunner->qBObj("SELECT * FROM `services` WHERE `isActive`=1 AND `language`=$lanId ORDER BY `rank`");
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        $viewBag["lan_words"] = json_decode($language->lan_words, true);

        $this->load->view('frontend_v/vw_about-us.php', $viewBag);
    }
    public function allnews()
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $lanId = $this->session->userdata('language')['lan_id'];

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $viewBag['services'] = $this->QueryRunner->qBObj("SELECT * FROM `services` WHERE `isActive`=1 AND `language`=$lanId ORDER BY `rank`");
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag["articles"] = $this->MyModel->get_all("news",[],["isActive" => "1","language" => $this->session->userdata("language")["lan_id"]]);
        $viewBag["lan_words"] = json_decode($language->lan_words, true);
        
        $this->load->view('frontend_v/vw_all-news.php', $viewBag);
    }
    public function consultancy()
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $lanId = $this->session->userdata('language')['lan_id'];

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $viewBag['services'] = $this->QueryRunner->qBObj("SELECT * FROM `services` WHERE `isActive`=1 AND `language`=$lanId ORDER BY `rank`");
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag['consultancyCategories'] = $this->MyModel->get_all_array("product_categories",[],['isActive' => 1,"language" => $this->session->userdata("language")["lan_id"]]);
        $viewBag["lan_words"] = json_decode($language->lan_words, true);
        
        foreach($viewBag['consultancyCategories'] as $key => $category){
            $viewBag['consultancyCategories'][$key]['consultancies'] = $this->MyModel->get_all("products",[],['category_id'=> $category['id'],'isActive' => 1,"language" => $this->session->userdata("language")["lan_id"]]);
        }
        $this->load->view('frontend_v/vw_consultancy.php', $viewBag);
    }

    public function contact()
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();

        $viewBag["about_us"] = $this->MyModel->get("company", ["company_type" => "About Us", "language" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $viewBag["addres"] = $this->MyModel->get("address", ["language" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        $viewBag["lan_words"] = json_decode($language->lan_words, true);

        $this->load->view('frontend_v/vw_contact.php', $viewBag);
    }

    public function news($id)
    {
        if ($id == null) show_404();
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");
        $viewBag["slides"] = $this->QueryRunner->qBObj("SELECT `images`.* FROM `images` INNER JOIN galleries ON galleries.id=images.gallery_id WHERE galleries.title='slide' ORDER BY images.rank");
        $lanId = $this->session->userdata('language')['lan_id'];

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();
        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        $viewBag["lan_words"] = json_decode($language->lan_words, true);
        $viewBag["article"] = $this->MyModel->get("news",["id"=>$id,"isActive" => "1","language" => $this->session->userdata("language")["lan_id"]]);
        if ($viewBag["article"] == null) show_404();
        $this->load->view('frontend_v/vw_new-detail.php', $viewBag);
    }


    public function publishing()
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();

        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        $viewBag["lan_words"] = json_decode($language->lan_words, true);

        $this->load->view('frontend_v/vw_publishing.php', $viewBag);
    }
    public function conference()
    {
        $this->load->model('QueryRunner');
        $this->load->model("MyModel");

        $viewBag["mainDatas"] = getSiteDatas();
        $viewBag["menuItems"] = getMenuItems();

        $language = $this->MyModel->get("languages", ["lan_id" => $this->session->userdata("language")["lan_id"], "isActive" => "1"]);

        $viewBag["lan_words"] = json_decode($language->lan_words, true);

        $this->load->view('frontend_v/vw_conference.php', $viewBag);
    }
}