<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Localization extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        show_404();
    }

    public function languageChanger()
    {

        if ($this->input->get("lan_id")){
            $lanId=$this->input->get("lan_id");
            languageChanger($lanId);
            header('Content-Type: application/json');
            echo json_encode( ["status"=>true] );
        }else{
            show_404();
        }

    }
}