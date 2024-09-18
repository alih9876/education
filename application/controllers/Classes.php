<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Classes extends Admin_Controller {

    function __construct() {
        parent::__construct();
    }

    function index() {
        if (!$this->rbac->hasPrivilege('class', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'classes/index');
        $data['title'] = 'Add Class';
        $data['title_list'] = 'Class List';

        $this->form_validation->set_rules(
                'class', $this->lang->line('class'), array(
            'required',
            array('class_exists', array($this->class_model, 'class_exists'))
                )
        );
        // $this->form_validation->set_rules('sections[]', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            
        } else {
         
            $class = $this->input->post('class');
         
            $send_sms = $this->input->post('send_sms');
            $class_array = array(
                'class' => $this->input->post('class'),
                'send_sms' => $this->input->post('send_sms')
            );
          
            $sections = array();
            // $sections = $this->input->post('sections');
            $getSections =   $this->classsection_model->getDefaultSection();
            if(!empty($getSections)){
                foreach ($getSections as $key => $get_section) {
                    $sections[] = $get_section['id'];
                }
                $sections = array_unique($sections);
            }
            else{
                $getSectionsID = $this->classsection_model->addDefaultSection(['section'=>'A','is_active'=>'no']);
                $sections[] = $getSectionsID;
                $sections = array_unique($sections);
            }
            // print_r($sections);
            // exit;
            $this->classsection_model->add($class_array, $sections);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('success_message').'</div>');
            redirect('classes');
        }
        $vehicle_result = $this->section_model->get();
        $data['vehiclelist'] = $vehicle_result;

        $vehroute_result = $this->classsection_model->getByID();

        $data['vehroutelist'] = $vehroute_result;

        $this->load->view('layout/header', $data);
        $this->load->view('class/classList', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('class', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->class_model->remove($id);
        redirect('classes');
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('class', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'classes/index');
        $data['title'] = 'Edit Class';
        $data['id'] = $id;
        $vehroute = $this->classsection_model->getByID($id);
        // var_dump($vehroute);exit;
        $data['vehroute'] = $vehroute;
        $data['title_list'] = 'Fees Master List';

        $this->form_validation->set_rules(
                'class', $this->lang->line('class'), array(
            'required',
            array('class_exists', array($this->class_model, 'class_exists'))
                )
        );
        // $this->form_validation->set_rules('sections[]', $this->lang->line('sections'), 'trim|required|xss_clean');


        if ($this->form_validation->run() == FALSE) {
            $vehicle_result = $this->section_model->get();
            $data['vehiclelist'] = $vehicle_result;
            $routeList = $this->route_model->get();
            $data['routelist'] = $routeList;
            $vehroute_result = $this->classsection_model->getByID();

            $data['vehroutelist'] = $vehroute_result;
            $this->load->view('layout/header', $data);
            $this->load->view('class/classEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
    $class_id = $this->input->post('pre_class_id');
            // $sections = $this->input->post('sections');
            $sections = array();
            // $sections = $this->input->post('sections');
            $getSections =   $this->classsection_model->getDefaultSection();
            if(!empty($getSections)){
                foreach ($getSections as $key => $get_section) {
                    $sections[] = $get_section['id'];
                    $section_id = $get_section['id'];
                }
                $sections = array_unique($sections);
            }
            else{
                $getSectionsID = $this->classsection_model->addDefaultSection(['section'=>'A','is_active'=>'no']);
                $sections[] = $getSectionsID;
                $section_id = $getSectionsID;
                $sections = array_unique($sections);
            }
       
            $class_array = array(
                'id' => $class_id,
                'class' => $this->input->post('class'),
                'send_sms' => $this->input->post('send_sms')
            );
            $this->classsection_model->updateWithClassSection($class_array,$sections);
          
            $getClassSection =   $this->classsection_model->getClassSection($class_id);
            if(!empty($getClassSection)){
                foreach ($getClassSection as $key => $value) {
                    $getClassSectionsID = $this->classsection_model->updateClassSection(['id'=>$value['id'],'class_id'=>$class_id,'section_id'=>$section_id ,'is_active'=>'no']);    
                }
            }
            else{
                if(!empty($getSections)){
                    foreach ($getSections as $key => $get_section) {
                        $getClassSectionsID = $this->classsection_model->addClassSection(['class_id'=>$class_id,'section_id'=>$get_section ,'is_active'=>'no']);    
                    }
                }
               
             
            }

            // print_r($getClassSection);
            // exit;
            // $prev_sections = $this->input->post('prev_sections');
            // $route_id = $this->input->post('route_id');
        
            // if (!isset($prev_sections)) {
            //     $prev_sections = array();
            // }
            // $add_result = array_diff($sections, $prev_sections);
            // $delete_result = array_diff($prev_sections, $sections);

            // if (!empty($delete_result)) {
            //     $classsection_delete_array = array();
            //     foreach ($delete_result as $vec_delete_key => $vec_delete_value) {

            //         $classsection_delete_array[] = $vec_delete_value;
            //     }

            //     $this->classsection_model->remove($class_id, $classsection_delete_array);
            // }

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('update_message').'</div>');
            redirect('classes/index');
        }
    }

    public function get_section($id){
        $data['sections']=$this->class_model->get_section($id);
        $this->load->view('class/_section_list',$data);


    }

}

?>