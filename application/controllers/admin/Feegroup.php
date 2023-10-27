<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class FeeGroup extends Admin_Controller {

    function __construct() {
        parent::__construct();
    }

    function index() {
        if (!$this->rbac->hasPrivilege('fees_group', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feegroup');
        $data['title'] = 'Add FeeGroup';
        $data['title_list'] = 'Recent FeeGroups';

        $this->form_validation->set_rules(
                'name', $this->lang->line('name'), array(
            'required',
            array('check_exists', array($this->feegroup_model, 'check_exists'))
                )
        );
        if ($this->form_validation->run() == FALSE) {
            
        } else {
            $fee_group_name=ucfirst($this->input->post('name'));
            if (preg_match('/\b(\w+)\b/', $fee_group_name, $matches)) {
                $mon_Name = $matches[0];
               
            }
            else{
                $mon_Name = null; 
            }
            if($mon_Name == "January" || $mon_Name == "February" || $mon_Name == "March" || $mon_Name == "April" || $mon_Name == "May" ||
            $mon_Name == "June" || $mon_Name == "July" || $mon_Name == "August" || $mon_Name == "September" || $mon_Name == "October" ||
            $mon_Name == "November" || $mon_Name == "December" ||  $mon_Name == "Jan" ||  $mon_Name == "Feb" ||  $mon_Name == "Mar" ||
            $mon_Name == "Apr" ||  $mon_Name == "Aug" ||  $mon_Name == "Sep" ||  $mon_Name == "Oct" ||  $mon_Name == "Nov" ||
            $mon_Name == "Dec"){
                $monthNumberWithLeadingZeros = date("m",strtotime($mon_Name)); 
            }
            else{
                $monthNumberWithLeadingZeros = null;
            }

            // print_r( $monthNumberWithLeadingZeros);
            // exit;
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'month_number' => $monthNumberWithLeadingZeros,
            );
            $this->feegroup_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('success_message').'</div>');
            redirect('admin/feegroup/index');
        }
        $feegroup_result = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup_result;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feegroup/feegroupList', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        if (!$this->rbac->hasPrivilege('fees_group', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->feegroup_model->remove($id);
        redirect('admin/feegroup/index');
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('fees_group', 'can_edit')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feegroup');
        $data['id'] = $id;
        $feegroup = $this->feegroup_model->get($id);
        $data['feegroup'] = $feegroup;
        $feegroup_result = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup_result;
        $this->form_validation->set_rules(
                'name', $this->lang->line('name'), array(
            'required',
            array('check_exists', array($this->feegroup_model, 'check_exists'))
                )
        );

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feegroup/feegroupEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
            );
            $this->feegroup_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$this->lang->line('success_message').'</div>');
            redirect('admin/feegroup/index');
        }
    }

}

?>