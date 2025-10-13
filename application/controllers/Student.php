<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
} 

class Student extends Admin_Controller
{

    public $sch_setting_detail = array();
    public $_CI;

    public function __construct()
    {
        parent::__construct();
        $this->CI = &get_instance();
        // $this->_CI->load->library('mailer');
        // $this->_CI->mailer;
        // $this->config_mailsms = $this->CI->config->item('mailsms');
      
        $this->config->load('app-config');
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
        $this->load->library('encoding_lib');
        $this->load->library('mailer');
        $this->load->model("classteacher_model");
        $this->load->model("timeline_model");
        $this->load->model("staff_model");
        $this->blood_group        = $this->config->item('bloodgroup');
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->role;
    }

    public function index()
    {

        $data['title']       = 'Student List';
        $student_result      = $this->student_model->get();
        $data['studentlist'] = $student_result;
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function multiclass()
    {
        if (!$this->rbac->hasPrivilege('multi_class_student', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/multiclass');
        $data['title']     = 'student fees';
        $data['title']     = 'student fees';
        $class             = $this->class_model->get();
        $data['classlist'] = $class;

        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $class                   = $this->class_model->get();
            $data['classlist']       = $class;
            $data['student_due_fee'] = array();
            $class_id                = $this->input->post('class_id');
            $section_id              = $this->input->post('section_id');
            $classes                 = $this->classsection_model->allClassSections();

            $data['classes'] = $classes;

            $students         = $this->studentsession_model->searchMultiStudentByClassSection($class_id, $section_id);
            $data['students'] = $students;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/multiclass', $data);
        $this->load->view('layout/footer', $data);
    }

    public function studentreport()
    { 
        if (!$this->rbac->hasPrivilege('student_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_report');

        $data['title']           = 'student fee';
        $data['title']           = 'student fee';
        $genderList              = $this->customlib->getGender();
        $data['genderList']      = $genderList;
        $RTEstatusList           = $this->customlib->getRteStatus();
        $data['RTEstatusList']   = $RTEstatusList;
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata                = $this->customlib->getUserData();
        $carray                  = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $category             = $this->category_model->get();
        $data['categorylist'] = $category;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentReport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            if ($this->form_validation->run() == false) {
                $this->load->view('layout/header', $data);
                $this->load->view('student/studentReport', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $class       = $this->input->post('class_id');
                $section     = $this->input->post('section_id');
                $category_id = $this->input->post('category_id');
                $gender      = $this->input->post('gender');
                $rte         = $this->input->post('rte');
                $search      = $this->input->post('search');
                if (isset($search)) {
                    if ($search == 'search_filter') {
                        $resultlist         = $this->student_model->searchByClassSectionCategoryGenderRte($class, $section, $category_id, $gender, $rte);
                        $data['resultlist'] = $resultlist;
                    }
                    $data['class_id']    = $class;
                    $data['section_id']  = $section;
                    $data['category_id'] = $category_id;
                    $data['gender']      = $gender;
                    $data['rte_status']  = $rte;
                    $this->load->view('layout/header', $data);
                    $this->load->view('student/studentReport', $data);
                    $this->load->view('layout/footer', $data);
                }
            }
        }
    }

    public function download($student_id, $doc)
    {
        $this->load->helper('download');
        $filepath = "./uploads/student_documents/$student_id/" . $this->uri->segment(4);
        $data     = file_get_contents($filepath);
        $name     = $this->uri->segment(6);
        force_download($name, $data);
    }








































    public function view($id)
    {
        //  redirect('student/search');

        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'Student Details';
        $student               = $this->student_model->get($id);
        //  var_dump($student);
        $gradeList             = $this->grade_model->get();
        $studentSession        = $this->student_model->getStudentSession($id);
        $timeline              = $this->timeline_model->getStudentTimeline($id, $status = '');
        $data["timeline_list"] = $timeline;

        $student_session_id = $studentSession["student_session_id"];

        $student_session         = $studentSession["session"];
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $current_student_session = $this->student_model->get_studentsession(isset($student['student_session_id']));

        $data["session"]              = isset($current_student_session["session"]);
        $student_due_fee              = $this->studentfeemaster_model->getStudentFees(isset($student['student_session_id']));
        $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee']      = $student_due_fee;
        $siblings                     = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        $student_doc            = $this->student_model->getstudentdoc($id);

        $data['student_doc']    = $student_doc;
        $data['student_doc_id'] = $id;
        $category_list          = $this->category_model->get();
        $data['category_list']  = $category_list;
        $data['gradeList']      = $gradeList;
        $data['student']        = $student;
        $data['siblings']       = $siblings;
        $class_section          = $this->student_model->getClassSection($student["class_id"]);
        $data["class_section"]  = $class_section;
        $session                = $this->setting_model->getCurrentSession();

        $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        $data["studentlistbysection"] = $studentlistbysection;

        $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        $data['reason'] = $this->disable_reason_model->get();
        if ($student['is_active'] = 'no') {
            $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        }

        

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentShow', $data);
        $this->load->view('layout/footer', $data);
    }

































































    public function view1($id)
    {

        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'Standing Order Form Details';
        $form               = $this->student_model->get1($id);
        //  var_dump($student);
        // $gradeList             = $this->grade_model->get();
        // $studentSession        = $this->student_model->getStudentSession($id);
        // $timeline              = $this->timeline_model->getStudentTimeline($id, $status = '');
        // $data["timeline_list"] = $timeline;

        // $student_session_id = $studentSession["student_session_id"];

        // $student_session         = $studentSession["session"];
        // $data['sch_setting']     = $this->sch_setting_detail;
        // $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        // $current_student_session = $this->student_model->get_studentsession(isset($student['student_session_id']));

        // $data["session"]              = isset($current_student_session["session"]);
        // $student_due_fee              = $this->studentfeemaster_model->getStudentFees(isset($student['student_session_id']));
        // $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        // $data['student_discount_fee'] = $student_discount_fee;
        // $data['student_due_fee']      = $student_due_fee;
        // $siblings                     = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        // $student_doc            = $this->student_model->getstudentdoc($id);

        // $data['student_doc']    = $student_doc;
        // $data['student_doc_id'] = $id;
        // $category_list          = $this->category_model->get();
        // $data['category_list']  = $category_list;
        // $data['gradeList']      = $gradeList;
        $data['form']        = $form;
        // $data['siblings']       = $siblings;
        // $class_section          = $this->student_model->getClassSection($student["class_id"]);
        // $data["class_section"]  = $class_section;
        // $session                = $this->setting_model->getCurrentSession();

        // $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        // $data["studentlistbysection"] = $studentlistbysection;

        // $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        // $data['reason'] = $this->disable_reason_model->get();
        // if ($student['is_active'] = 'no') {
        //     $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        // }

        

        $this->load->view('layout/header', $data);
        $this->load->view('student/standingorderform', $data);
        $this->load->view('layout/footer', $data);
    }




























































    public function view2($id)
    {

        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'Student Concern Form Details';
        $form               = $this->student_model->get2($id);
        //  var_dump($student);
        // $gradeList             = $this->grade_model->get();
        // $studentSession        = $this->student_model->getStudentSession($id);
        // $timeline              = $this->timeline_model->getStudentTimeline($id, $status = '');
        // $data["timeline_list"] = $timeline;

        // $student_session_id = $studentSession["student_session_id"];

        // $student_session         = $studentSession["session"];
        // $data['sch_setting']     = $this->sch_setting_detail;
        // $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        // $current_student_session = $this->student_model->get_studentsession(isset($student['student_session_id']));

        // $data["session"]              = isset($current_student_session["session"]);
        // $student_due_fee              = $this->studentfeemaster_model->getStudentFees(isset($student['student_session_id']));
        // $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        // $data['student_discount_fee'] = $student_discount_fee;
        // $data['student_due_fee']      = $student_due_fee;
        // $siblings                     = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        // $student_doc            = $this->student_model->getstudentdoc($id);

        // $data['student_doc']    = $student_doc;
        // $data['student_doc_id'] = $id;
        // $category_list          = $this->category_model->get();
        // $data['category_list']  = $category_list;
        // $data['gradeList']      = $gradeList;
        $data['form']        = $form;
        // $data['siblings']       = $siblings;
        // $class_section          = $this->student_model->getClassSection($student["class_id"]);
        // $data["class_section"]  = $class_section;
        // $session                = $this->setting_model->getCurrentSession();

        // $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        // $data["studentlistbysection"] = $studentlistbysection;

        // $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        // $data['reason'] = $this->disable_reason_model->get();
        // if ($student['is_active'] = 'no') {
        //     $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        // }

        

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentconcernform', $data);
        $this->load->view('layout/footer', $data);
    }


    public function progress_report($student_id,$student_session_id){
        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'Student Progress Report';
        $progress_reports               = $this->student_model->getStudentProgressReports($student_id);
        $data['progress_reports']         =  $progress_reports;
        $data['student_id']         =  $student_id;
        $data['student_session_id']         =  $student_session_id;
        
        // Get student information including class and section
        $student_info = $this->student_model->get($student_id);
        $data['student_info'] = $student_info;
        
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentProgressReportList', $data);
        $this->load->view('layout/footer', $data);
        // print_r($data['progress_reports']);
        // exit;
    }


    public function progress_create($student_id,$student_session_id){
        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_add')) {
            access_denied();
        }
        $parent_email = null;
        $student_info               = $this->student_model->getStudentParentInfo($student_id);
        $parent_email = $student_info['user_email'];
        $teacher_name = $student_info['teacher_name'];
        $student_name = $student_info['firstname'].' '.$student_info['lastname'];
        $staffid       = $this->customlib->getStaffID();
        $teacher               = $this->staff_model->get();
        $data['teachers']      = $teacher;
        $data['teacher_id']      = $staffid;
        $teacher_info               = $this->staff_model->get($staffid);
        $teacher_name = $teacher_info['name'];
        $data['teacher_name']      = $teacher_name;
        // print_r($staffid);
        // exit;
        $data['title']         = 'Add Student Progress';
        $progress_reports               = $this->student_model->getStudentProgressReports($student_id);
      
       
    
      
        $data['progress_reports']         =  $progress_reports;
        $data['student_id']         =  $student_id;
        $data['student_session_id']         =  $student_session_id;
        $student_info=$this->student_model->get($student_id);
        $student_name = $student_info['firstname'].' '.$student_info['lastname'];
        $data['student_name']         =  $student_name;

        $session                    = $this->setting_model->getCurrentSession();
        $session_detail                   = $this->session_model->get($session);
        $session_from = $session_detail['from'];
        $session_to = $session_detail['to'];
        $monthsAndYears = array();
        if($session_from && $session_to){
            $startDate = new DateTime($session_from);
            $endDate = new DateTime($session_to);
            while ($startDate <=  $endDate) {
            $monthsAndYears[] =  $startDate->format('m-Y');
            $startDate->add(new DateInterval('P1M'));
            }
            // print_r( $monthsAndYears);
            // exit;
        }
        $data['month_years']         =  $monthsAndYears;
        $this->form_validation->set_rules('teacher_id', "Teacher", 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_id', "Student", 'trim|required|xss_clean');
        // $this->form_validation->set_rules('month_year', "Month/Year", 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_session_id', "Student Session ID", 'trim|required|xss_clean');
        $this->form_validation->set_rules('progress', "Progress", 'trim|required|xss_clean');
      
        if ($this->form_validation->run() == false) {
    
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentProgressCreate', $data);
            $this->load->view('layout/footer', $data);
        }
        else{
            $student_id = $this->input->post('student_id');
            $student_session_id = $this->input->post('student_session_id');
            $teacher_id = $this->input->post('teacher_id');
            // $month_year = $this->input->post('month_year');
            $month_year = date('m-Y');
            // print_r($month_year);
            // exit;
            // $check_entry = $this->student_model->checkAlreadyProgressExists($student_id,$teacher_id,$month_year);
            // if(!empty($check_entry) && $check_entry){
            //     $given_id = $check_entry['id'];
            //     $given_student_id = $check_entry['student_id'];
            //     $given_student_session_id = $check_entry['student_session_id'];
            //     $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('Progress Report Already Added For Given Month! ') . '</div>');
            //     redirect('student/progress_edit/'.$given_id.'/'.$given_student_id.'/'.$given_student_session_id);
            // }
            // print_r( $check_entry);
            // exit;
            $formDate = $this->input->post('date');
            $formattedDate = date('Y-m-d',strtotime($formDate));
            $formattedMonthYear = date('m-Y',strtotime($formDate));
       
            $progress_in = $this->input->post('progress_in');
            $quran_memorization = $this->input->post('quran_memorization');
            $surat_name = $this->input->post('surat_name');
            $ayat_number = $this->input->post('ayat_number');
            $names_of_Allah = $this->input->post('names_of_Allah');
            $hadith = $this->input->post('hadith');
            $islamic_studies = $this->input->post('islamic_studies');
            $lesson_number = $this->input->post('lesson_number');
            $hadith_2 = $this->input->post('hadith_2');
            $month_year = $formattedMonthYear;
                if($month_year){
                    $temp = explode('-',$month_year);
                    $month_number = $temp[0];
                    $year_number = $temp[1];
                    $fullMonthName = date('F', mktime(0, 0, 0, $month_number, 1));
                }

            if($progress_in == 1){
                $progressIn = 'Quran Memorization';
                         $msg = '
                <!DOCTYPE html>
<html>
<head>
    <title>Student Progress Report</title>
</head>
<body>
    <h4>Teacher Name: '.$teacher_name.'</h4>
    <h4>Student Name: '.$student_name.'</h4>
    <h4>Progress: '.$this->input->post('progress').'</h4>
    <h4>Progress In: '.$progressIn.'</h4>
    <h4>Nazra: '.$surat_name.'</h4>
    <h4>Hadith: '.$ayat_number.'</h4>
    <h4>Quran Memorization: '.$quran_memorization.'</h4>
    <h4>Hadith: '.$hadith.'</h4>
    <h4>Islamic Studies: '.$islamic_studies.'</h4>
    <h4>Islamic Studies: '.$names_of_Allah.'</h4>
    <h4>For Month: '.$fullMonthName.'</h4>
    <h4>For year: '.$year_number.'</h4>
    <p>Thank you</p>
</body>
</html>
';


            }
            else{
                $progressIn = 'Qaida';
                  $msg = '
                <!DOCTYPE html>
<html>
<head>
    <title>Student Progress Report</title>
</head>
<body>
    <h4>Teacher Name: '.$teacher_name.'</h4>
    <h4>Student Name: '.$student_name.'</h4>
    <h4>Progress: '.$this->input->post('progress').'</h4>
    <h4>Progress In: '.$progressIn.'</h4>
    <h4>Lesson Number: '.$lesson_number.'</h4>
    <h4>Hadith: '.$hadith_2.'</h4>
    <h4>For Month: '.$fullMonthName.'</h4>
    <h4>For year: '.$year_number.'</h4>
    <p>Thank you</p>
</body>
</html>
';
            }
        
            if($progress_in == 1){
                $Finalhadith = $hadith;
            }   
            else{
                $Finalhadith = $hadith_2; 
            }
            $data_insert = array(
                'student_id'           => $this->input->post('student_id'),
                'student_session_id'           => $this->input->post('student_session_id'),
                'teacher_id'           => $this->input->post('teacher_id'),
                'month_year'           => $month_year,
                'progress'           => $this->input->post('progress'),
                'progress_in'           => $progress_in,
                'quran_memorization'           => $quran_memorization,
                'surat_name'           => $surat_name,
                'ayat_number'           => $ayat_number,
                'hadith'           => $Finalhadith,
                'islamic_studies'           => $islamic_studies,
                'names_of_Allah'           => $names_of_Allah,
                'lesson_number'           => $lesson_number,
                'date'           => $formattedDate,
            );

      
      
   
            if ($parent_email != null) {
                // $this->_CI->mailer->send_mail($send_to, $subject, $msg);
                // $month_year = $this->input->post('month_year');
              
                $subject = "Student Progress Report(".$fullMonthName.' '.$year_number.')';
            
                        //                 $msg = '
                        //                 <!DOCTYPE html>
                        // <html>
                        // <head>
                        //     <title>Student Progress Report</title>
                        // </head>
                        // <body>
                        //     <h4>Teacher Name: '.$teacher_name.'</h4>
                        //     <h4>Student Name: '.$student_name.'</h4>
                        //     <h4>Progress: '.$this->input->post('progress').'</h4>
                        //     <h4>For Month: '.$fullMonthName.'</h4>
                        //     <h4>For year: '.$year_number.'</h4>
                        //     <p>Thank you</p>
                        // </body>
                        // </html>
                        // ';



    

                $response=$this->mailer->send_mail($parent_email, $subject, $msg);
           
            }
                $insert_id = $this->student_model->addStudentProgress($data_insert);
  
                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                redirect('student/progress_report/'.$student_id.'/'.$student_session_id);

        }
    }



    public function progress_view($id){
        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'View Student Progress Report';
        $progress_report               = $this->student_model->getStudentProgressReportInfo($id);
        $data['progress_report']         =  $progress_report;
    
        $student_info = $this->student_model->get($progress_report['student_id']);
        $data['student_info'] = $student_info;

   
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentProgressReportView', $data);
        $this->load->view('layout/footer', $data);
        // print_r($data['progress_reports']);
        // exit;
    }




    public function progress_delete($id,$student_id,$student_session_id){
        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_delete')) {
            access_denied();
        }

        $this->student_model->deleteStudentProgress($id);
        redirect('student/progress_report/'.$student_id.'/'.$student_session_id);


      
    
        // $this->load->view('layout/header', $data);
        // $this->load->view('student/studentProgressReportView', $data);
        // $this->load->view('layout/footer', $data);
        // print_r($data['progress_reports']);
        // exit;
    }





    public function progress_edit($id,$student_id,$student_session_id){
        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_edit')) {
            access_denied();
        }

        $staffid       = $this->customlib->getStaffID();
        $teacher               = $this->staff_model->get();
        $data['teachers']      = $teacher;
        $data['id']      = $id;
        $data['teacher_id']      = $staffid;
        $teacher_info               = $this->staff_model->get($staffid);
        $teacher_name = $teacher_info['name'];
        $data['teacher_name']      = $teacher_name;
        // print_r($staffid);
        // exit;
        $data['title']         = 'Edit Student Progress';
        $progress_report               = $this->student_model->getStudentProgressReportInfo($id);
        $data['progress_report']         =  $progress_report;
        $data['student_id']         =  $student_id;
        $data['student_session_id']         =  $student_session_id;
        $student_info=$this->student_model->get($student_id);
        $student_name = $student_info['firstname'].' '.$student_info['lastname'];
        $data['student_name']         =  $student_name;

        $session                    = $this->setting_model->getCurrentSession();
        $session_detail                   = $this->session_model->get($session);
        $session_from = $session_detail['from'];
        $session_to = $session_detail['to'];
        $monthsAndYears = array();
        if($session_from && $session_to){
            $startDate = new DateTime($session_from);
            $endDate = new DateTime($session_to);
            while ($startDate <=  $endDate) {
            $monthsAndYears[] =  $startDate->format('m-Y');
            $startDate->add(new DateInterval('P1M'));
            }
            // print_r( $monthsAndYears);
            // exit;
        }
        $data['month_years']         =  $monthsAndYears;

        $this->form_validation->set_rules('teacher_id', "Teacher", 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_id', "Student", 'trim|required|xss_clean');
        // $this->form_validation->set_rules('month_year', "Month/Year", 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_session_id', "Student Session ID", 'trim|required|xss_clean');
        $this->form_validation->set_rules('progress', "Progress", 'trim|required|xss_clean');
      
        if ($this->form_validation->run() == false) {
    
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentProgressEdit', $data);
            $this->load->view('layout/footer', $data);
        }
        else{
            $student_id = $this->input->post('student_id');
            $student_session_id = $this->input->post('student_session_id');
            $teacher_id = $this->input->post('teacher_id');
            // $month_year = $this->input->post('month_year');
            $progress_in = $this->input->post('progress_in');
            $quran_memorization = $this->input->post('quran_memorization');
            $surat_name = $this->input->post('surat_name');
            $ayat_number = $this->input->post('ayat_number');
            $hadith = $this->input->post('hadith');
            $islamic_studies = $this->input->post('islamic_studies');
            $names_of_Allah = $this->input->post('names_of_Allah');
            $lesson_number = $this->input->post('lesson_number');
            $hadith_2 = $this->input->post('hadith_2');
            $formDate = $this->input->post('date');
            $formattedDate = date('Y-m-d',strtotime($formDate));
            $formattedMonthYear = date('m-Y',strtotime($formDate));
            $month_year = $formattedMonthYear;
          
            // $month_year = date('m-Y');
            $old_month_year = $progress_report['month_year'];
            // if($month_year != $old_month_year){
            // $check_entry = $this->student_model->checkAlreadyProgressExists($student_id,$teacher_id,$month_year);
            //     if(!empty($check_entry) && $check_entry){
            //         $given_id = $check_entry['id'];
            //         $given_student_id = $check_entry['student_id'];
            //         $given_student_session_id = $check_entry['student_session_id'];
            //         $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('Progress Report Already Added For Given Month! ') . '</div>');
            //         redirect('student/progress_edit/'.$given_id.'/'.$given_student_id.'/'.$given_student_session_id);
            //     }
            // }

      

         
            if($progress_in == 1){
                $Finalhadith = $hadith;
            }   
            else{
                $Finalhadith = $hadith_2; 
            }
        
            $data_insert = array(
                'id'=>$id,
                'student_id'           => $this->input->post('student_id'),
                'student_session_id'           => $this->input->post('student_session_id'),
                'teacher_id'           => $this->input->post('teacher_id'),
                'month_year'           => $month_year,
                'progress'           => $this->input->post('progress'),
                    'progress_in'           => $progress_in,
                'quran_memorization'           => $quran_memorization,
                'surat_name'           => $surat_name,
                'ayat_number'           => $ayat_number,
                'hadith'           => $Finalhadith,
                'islamic_studies'           => $islamic_studies,
                'names_of_Allah'           => $names_of_Allah,
                'lesson_number'           => $lesson_number,
                'date'           => $formattedDate,
            );


    
                $insert_id = $this->student_model->addStudentProgress($data_insert);
                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('Record Updated Successfully') . '</div>');
                redirect('student/progress_report/'.$student_id.'/'.$student_session_id);

        }
    }




    



































    public function student_incident_view1($id){
        if (!$this->rbac->hasPrivilege('student_incident', 'can_view')) {
            access_denied();
        }

        $data['title']         = 'Student Incident Report Details';
        $form               = $this->student_model->get3($id);
      
        //  var_dump($student);
        // $gradeList             = $this->grade_model->get();
        // $studentSession        = $this->student_model->getStudentSession($id);
        // $timeline              = $this->timeline_model->getStudentTimeline($id, $status = '');
        // $data["timeline_list"] = $timeline;

        // $student_session_id = $studentSession["student_session_id"];

        // $student_session         = $studentSession["session"];
        // $data['sch_setting']     = $this->sch_setting_detail;
        // $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        // $current_student_session = $this->student_model->get_studentsession(isset($student['student_session_id']));

        // $data["session"]              = isset($current_student_session["session"]);
        // $student_due_fee              = $this->studentfeemaster_model->getStudentFees(isset($student['student_session_id']));
        // $student_discount_fee         = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
        // $data['student_discount_fee'] = $student_discount_fee;
        // $data['student_due_fee']      = $student_due_fee;
        // $siblings                     = $this->student_model->getMySiblings($student['parent_id'], $student['id']);

        // $student_doc            = $this->student_model->getstudentdoc($id);

        // $data['student_doc']    = $student_doc;
        // $data['student_doc_id'] = $id;
        // $category_list          = $this->category_model->get();
        // $data['category_list']  = $category_list;
        // $data['gradeList']      = $gradeList;
        $data['form']        = $form;
        // $data['siblings']       = $siblings;
        // $class_section          = $this->student_model->getClassSection($student["class_id"]);
        // $data["class_section"]  = $class_section;
        // $session                = $this->setting_model->getCurrentSession();

        // $studentlistbysection         = $this->student_model->getStudentClassSection($student["class_id"], $session);
        // $data["studentlistbysection"] = $studentlistbysection;

        // $data['guardian_credential'] = $this->student_model->guardian_credential($student['parent_id']);

        // $data['reason'] = $this->disable_reason_model->get();
        // if ($student['is_active'] = 'no') {
        //     $data['reason_data'] = $this->disable_reason_model->get($student['dis_reason']);
        // }

        // print_r($data);
        // exit;

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentincidentform', $data);
        $this->load->view('layout/footer', $data);

    }






















































    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_student_sample_file.csv";
        $data     = file_get_contents($filepath);
        $name     = 'import_student_sample_file.csv';

        force_download($name, $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('student', 'can_delete')) {
            access_denied();
        }
        $this->student_model->remove($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/search');
    }

    public function doc_delete($id, $student_id)
    {
        $this->student_model->doc_delete($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/view/' . $student_id);
    }












































































public function create1($id){
    if (!$this->rbac->hasPrivilege('student', 'can_add')) {
        access_denied();
    }

   

    $this->session->set_userdata('top_menu', 'Student Information');
    $this->session->set_userdata('sub_menu', 'student/create');
    // $genderList                 = $this->customlib->getGender();
    $data['id']      = $id;
    // $data['genderList']         = $genderList;
    $data['sch_setting']        = $this->sch_setting_detail;
    $data['title']              = 'Add Standing Order Form';
    $data['title_list']         = 'Recently Added Standing Order Form';
    $data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
    $data["student_categorize"] = 'class';
    $session                    = $this->setting_model->getCurrentSession();
    $student_result             = $this->student_model->getRecentRecord();
    $data['studentlist']        = $student_result;
    // $class                      = $this->class_model->get('', $classteacher = 'yes');
    // $data['classlist']          = $class;
    $userdata                   = $this->customlib->getUserData();
    // $category                   = $this->category_model->get();
    // $data['categorylist']       = $category;
    // $houses                     = $this->student_model->gethouselist();
    // $data['houses']             = $houses;
    // $data["bloodgroup"]         = $this->blood_group;
    // $hostelList                 = $this->hostel_model->get();
    // $data['hostelList']         = $hostelList;
    // $vehroute_result            = $this->vehroute_model->get();
    // $data['vehroutelist']       = $vehroute_result;
    // $custom_fields              = $this->customfield_model->getByBelong('students');

    // foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //     if ($custom_fields_value['validation']) {
    //         $custom_fields_id   = $custom_fields_value['id'];
    //         $custom_fields_name = $custom_fields_value['name'];
    //         $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
    //     }
    // }

    $this->form_validation->set_rules('ref_no', "Reference No", 'trim|required|xss_clean');
    $this->form_validation->set_rules('bank_name', "Bank Name", 'trim|required|xss_clean');
    $this->form_validation->set_rules('account_no', "Account No", 'trim|required|xss_clean');
   
    $this->form_validation->set_rules('sort_code', "Sort Code", 'trim|required|xss_clean');
    //$this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
    //$this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('deducted_amount', "Deducted Amount", 'trim|required|xss_clean');
    $this->form_validation->set_rules('name', "Name", 'trim|required|xss_clean');
    //$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

    // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
    $this->form_validation->set_rules('address', "Address", 'trim|required|xss_clean');
    $this->form_validation->set_rules('date', "Date", 'trim|required|xss_clean');

    if ($this->form_validation->run() == false) {

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentCreate1', $data);
        $this->load->view('layout/footer', $data);
    } else {

        // $custom_field_post  = $this->input->post("custom_fields[students]");
        $custom_value_array = array();
        // if (!empty($custom_field_post)) {

        //     foreach ($custom_field_post as $key => $value) {
        //         $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
        //         $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
        //         $array_custom     = array(
        //             'belong_table_id' => 0,
        //             'custom_field_id' => $key,
        //             'field_value'     => $field_value,
        //         );
        //         $custom_value_array[] = $array_custom;
        //     }
        // }

        // $class_id   = $this->input->post('class_id');
        // $section_id = $this->input->post('section_id');

        //$fees_discount = $this->input->post('fees_discount');

        //$vehroute_id    = $this->input->post('vehroute_id');
        //$hostel_room_id = $this->input->post('hostel_room_id');
        // if (empty($vehroute_id)) {
        //     $vehroute_id = 0;
        // }
        // if (empty($hostel_room_id)) {
        //     $hostel_room_id = 0;
        // }

        // $date=date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date')));
        // print_r($date);
        // exit($date);

        $data_insert = array(
            'student_id'           => $id,
            'ref_no'           => $this->input->post('ref_no'),
            'bank_name'           => $this->input->post('bank_name'),
            'account_no'           => $this->input->post('account_no'),
            'sort_code'           => $this->input->post('sort_code'),
            'deducted_amount'           => $this->input->post('deducted_amount'),
            'name'           => $this->input->post('name'),
            'address'           => $this->input->post('address'),
            'date'           => date('Y-m-d', strtotime($this->input->post('date'))),
        );
        /////

    
        // print_r($this->input->post('gp'));

        $insert                            = true;
        $data_setting                      = array();
        $data_setting['id']                = $this->sch_setting_detail->id;
        $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
        $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
        $admission_no                      = 0;

        // if ($this->sch_setting_detail->adm_auto_insert) {
        //     if ($this->sch_setting_detail->adm_update_status) {

        //         $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;

        //         $last_student         = $this->student_model->lastRecord();
        //         $last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);

        //         $admission_no         = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);
        //         $data_insert['admission_no'] = $admission_no;
        //     } else {
        //         $admission_no         = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
        //         $data_insert['admission_no'] = $admission_no;
        //     }

            $student_id = $this->student_model->check_form_exists($id);
            if ($student_id) {
               $insert = false;
            }
        // } else {
        //     $data_insert['admission_no'] = $this->input->post('admission_no');
        // }
        // var_dump("Ali");
        if ($insert) {
            $insert_id = $this->student_model->add1($data_insert, $data_setting);
            // if (!empty($custom_value_array)) {
            //     $this->customfield_model->insertRecord($custom_value_array, $insert_id);
            // }
            // $data_new = array(
            //     'student_id'    => $insert_id,
            //     'class_id'      => $class_id,
            //     'section_id'    => $section_id,
            //     'session_id'    => $session,
            //     //'fees_discount' => $fees_discount,
            // );
            // $generate_biometric = $this->input->post('generate_biometric');
            // if(!empty( $generate_biometric ) ) {
            //     $biometric_insert = array(
            //         'utype' => 1,
            //         'user_id' => $insert_id
            //     );
            //     $this->db->insert('biometric_master', $biometric_insert);
            //     $bi = $this->db->insert_id();
            //     $this->db->where('id',$insert_id);
            //     $this->db->update('students',['biometric_id'=>$bi]);
            // }
            // $this->student_model->add_student_session($data_new);
            // $user_password      = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

            // $sibling_id         = $this->input->post('sibling_id');
            // $data_student_login = array(
            //     'username' => $this->student_login_prefix . $insert_id,
            //     'password' => $user_password,
            //     'user_id'  => $insert_id,
            //     'role'     => 'student',
            // );

            // $this->user_model->add($data_student_login);

            // if ($sibling_id > 0) {
            //     $student_sibling = $this->student_model->get($sibling_id);
            //     $update_student  = array(
            //         'id'        => $insert_id,
            //         'parent_id' => $student_sibling['parent_id'],
            //     );
            //     $student_sibling = $this->student_model->add($update_student);
            // } else {
            //     $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
            //     $temp              = $insert_id;
            //     $data_parent_login = array(
            //         'username' => $this->parent_login_prefix . $insert_id,
            //         'password' => $parent_password,
            //         'user_id'  => 0,
            //         'role'     => 'parent',
            //         'childs'   => $temp,
            //     );
            //     $ins_parent_id  = $this->user_model->add($data_parent_login);
            //     $update_student = array(
            //         'id'        => $insert_id,
            //         'parent_id' => $ins_parent_id,
            //     );
            //     $this->student_model->add($update_student);
            // }

            // if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            //     $fileInfo = pathinfo($_FILES["file"]["name"]);
            //     $img_name = $insert_id . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'image' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }

            // if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
            //     $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
            //     $img_name = $insert_id . "father" . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'father_pic' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }
            // if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
            //     $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
            //     $img_name = $insert_id . "mother" . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'mother_pic' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }

            // if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
            //     $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
            //     $img_name = $insert_id . "guardian" . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }

            // if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo    = pathinfo($_FILES["first_doc"]["name"]);
            //     $first_title = $this->input->post('first_title');
            //     $file_name   = $_FILES['first_doc']['name'];
            //     $exp         = explode(' ', $file_name);
            //     $imp         = implode('_', $exp);
            //     $img_name    = $uploaddir . $imp;
            //     move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }
            // if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo     = pathinfo($_FILES["second_doc"]["name"]);
            //     $second_title = $this->input->post('second_title');
            //     $file_name    = $_FILES['second_doc']['name'];
            //     $exp          = explode(' ', $file_name);
            //     $imp          = implode('_', $exp);
            //     $img_name     = $uploaddir . $imp;
            //     move_uploaded_file($_FILES["second_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }

            // if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo     = pathinfo($_FILES["fourth_doc"]["name"]);
            //     $fourth_title = $this->input->post('fourth_title');
            //     $file_name    = $_FILES['fourth_doc']['name'];
            //     $exp          = explode(' ', $file_name);
            //     $imp          = implode('_', $exp);
            //     $img_name     = $uploaddir . $imp;
            //     move_uploaded_file($_FILES["fourth_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }
            // if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo    = pathinfo($_FILES["fifth_doc"]["name"]);
            //     $fifth_title = $this->input->post('fifth_title');
            //     $file_name   = $_FILES['fifth_doc']['name'];
            //     $exp         = explode(' ', $file_name);
            //     $imp         = implode('_', $exp);
            //     $img_name    = $uploaddir . $imp;

            //     move_uploaded_file($_FILES["fifth_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }
            // $sender_details = array('student_id' => $insert_id, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
            // $this->mailsmsconf->mailsms('student_admission', $sender_details);

            // $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'));
            // $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

            // if ($sibling_id > 0) {

            // } else {
            //     $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
            //     $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
            // }

            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
            redirect('student/search');
        } else {

            $data['error_message'] = "Standing-Order-Form of this students already exists!!!";
            // $this->session->set_flashdata('msg', '<div class="alert alert-success">' . "Standing-Order-Form of this students already exists!!!" . '</div>');
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentCreate1', $data);
            $this->load->view('layout/footer', $data);
        }
    }
}



























































public function create2($id){
    if (!$this->rbac->hasPrivilege('student', 'can_add')) {
        access_denied();
    }

   

    $this->session->set_userdata('top_menu', 'Student Information');
    $this->session->set_userdata('sub_menu', 'student/create');
    // $genderList                 = $this->customlib->getGender();
    $data['id']      = $id;
    $student               = $this->student_model->get($id);
    $data['student']      = $student;

    $teacher               = $this->staff_model->get();
    $data['teachers']      = $teacher;
    // $data['genderList']         = $genderList;
    $data['sch_setting']        = $this->sch_setting_detail;
    $data['title']              = 'Add Student Concern Form';
    $data['title_list']         = 'Recently Added Student Concern Form';
    $data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
    $data["student_categorize"] = 'class';
    $session                    = $this->setting_model->getCurrentSession();
    $student_result             = $this->student_model->getRecentRecord();
    $data['studentlist']        = $student_result;
    // $class                      = $this->class_model->get('', $classteacher = 'yes');
    // $data['classlist']          = $class;
    $userdata                   = $this->customlib->getUserData();
    // $category                   = $this->category_model->get();
    // $data['categorylist']       = $category;
    // $houses                     = $this->student_model->gethouselist();
    // $data['houses']             = $houses;
    // $data["bloodgroup"]         = $this->blood_group;
    // $hostelList                 = $this->hostel_model->get();
    // $data['hostelList']         = $hostelList;
    // $vehroute_result            = $this->vehroute_model->get();
    // $data['vehroutelist']       = $vehroute_result;
    // $custom_fields              = $this->customfield_model->getByBelong('students');

    // foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
    //     if ($custom_fields_value['validation']) {
    //         $custom_fields_id   = $custom_fields_value['id'];
    //         $custom_fields_name = $custom_fields_value['name'];
    //         $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
    //     }
    // }

    $this->form_validation->set_rules('teacher_id', "Teacher", 'trim|required|xss_clean');
    $this->form_validation->set_rules('concern_info', "Concern", 'trim|required|xss_clean');
    $this->form_validation->set_rules('date', "Date", 'trim|required|xss_clean');
   
    $this->form_validation->set_rules('agreed_action', "Agreed Action", 'trim|required|xss_clean');
    //$this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
    //$this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');

    if ($this->form_validation->run() == false) {

        $this->load->view('layout/header', $data);
        $this->load->view('student/studentCreate2', $data);
        $this->load->view('layout/footer', $data);
    } else {

        // $custom_field_post  = $this->input->post("custom_fields[students]");
        $custom_value_array = array();
        // if (!empty($custom_field_post)) {

        //     foreach ($custom_field_post as $key => $value) {
        //         $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
        //         $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
        //         $array_custom     = array(
        //             'belong_table_id' => 0,
        //             'custom_field_id' => $key,
        //             'field_value'     => $field_value,
        //         );
        //         $custom_value_array[] = $array_custom;
        //     }
        // }

        // $class_id   = $this->input->post('class_id');
        // $section_id = $this->input->post('section_id');

        //$fees_discount = $this->input->post('fees_discount');

        //$vehroute_id    = $this->input->post('vehroute_id');
        //$hostel_room_id = $this->input->post('hostel_room_id');
        // if (empty($vehroute_id)) {
        //     $vehroute_id = 0;
        // }
        // if (empty($hostel_room_id)) {
        //     $hostel_room_id = 0;
        // }

        // $date=date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date')));
        // print_r($date);
        // exit($date);

        $data_insert = array(
            'student_id'           => $id,
            'student_name'           => $this->input->post('student_name'),
            'guardian_name'           => $this->input->post('guardian_name'),
            'teacher_id'           => $this->input->post('teacher_id'),
            'concern_info'           => $this->input->post('concern_info'),
            'agreed_action'           => $this->input->post('agreed_action'),
            'date'           => date('Y-m-d', strtotime($this->input->post('date'))),
        );
        /////

      

        $teacher_id=$this->input->post('teacher_id');
        if(isset($teacher_id)){

          

            $teacher = $this->staff_model->get($teacher_id);
          
            $teacher_name=$teacher['name'];
            $data_insert['teacher_name']=$teacher_name;
            // var_dump($teacher_name);
            // exit($teacher_name);
        }

        // print_r($this->input->post('gp'));

        $insert                            = true;
        $data_setting                      = array();
        $data_setting['id']                = $this->sch_setting_detail->id;
        $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
        $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
        $admission_no                      = 0;

        // if ($this->sch_setting_detail->adm_auto_insert) {
        //     if ($this->sch_setting_detail->adm_update_status) {

        //         $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;

        //         $last_student         = $this->student_model->lastRecord();
        //         $last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);

        //         $admission_no         = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);
        //         $data_insert['admission_no'] = $admission_no;
        //     } else {
        //         $admission_no         = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
        //         $data_insert['admission_no'] = $admission_no;
        //     }

            $student_id = $this->student_model->check_form1_exists($id);
            if ($student_id) {
               $insert = false;
            }
        // } else {
        //     $data_insert['admission_no'] = $this->input->post('admission_no');
        // }
        // var_dump("Ali");
        if ($insert) {
            $insert_id = $this->student_model->add2($data_insert, $data_setting);
            // if (!empty($custom_value_array)) {
            //     $this->customfield_model->insertRecord($custom_value_array, $insert_id);
            // }
            // $data_new = array(
            //     'student_id'    => $insert_id,
            //     'class_id'      => $class_id,
            //     'section_id'    => $section_id,
            //     'session_id'    => $session,
            //     //'fees_discount' => $fees_discount,
            // );
            // $generate_biometric = $this->input->post('generate_biometric');
            // if(!empty( $generate_biometric ) ) {
            //     $biometric_insert = array(
            //         'utype' => 1,
            //         'user_id' => $insert_id
            //     );
            //     $this->db->insert('biometric_master', $biometric_insert);
            //     $bi = $this->db->insert_id();
            //     $this->db->where('id',$insert_id);
            //     $this->db->update('students',['biometric_id'=>$bi]);
            // }
            // $this->student_model->add_student_session($data_new);
            // $user_password      = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

            // $sibling_id         = $this->input->post('sibling_id');
            // $data_student_login = array(
            //     'username' => $this->student_login_prefix . $insert_id,
            //     'password' => $user_password,
            //     'user_id'  => $insert_id,
            //     'role'     => 'student',
            // );

            // $this->user_model->add($data_student_login);

            // if ($sibling_id > 0) {
            //     $student_sibling = $this->student_model->get($sibling_id);
            //     $update_student  = array(
            //         'id'        => $insert_id,
            //         'parent_id' => $student_sibling['parent_id'],
            //     );
            //     $student_sibling = $this->student_model->add($update_student);
            // } else {
            //     $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
            //     $temp              = $insert_id;
            //     $data_parent_login = array(
            //         'username' => $this->parent_login_prefix . $insert_id,
            //         'password' => $parent_password,
            //         'user_id'  => 0,
            //         'role'     => 'parent',
            //         'childs'   => $temp,
            //     );
            //     $ins_parent_id  = $this->user_model->add($data_parent_login);
            //     $update_student = array(
            //         'id'        => $insert_id,
            //         'parent_id' => $ins_parent_id,
            //     );
            //     $this->student_model->add($update_student);
            // }

            // if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            //     $fileInfo = pathinfo($_FILES["file"]["name"]);
            //     $img_name = $insert_id . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'image' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }

            // if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
            //     $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
            //     $img_name = $insert_id . "father" . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'father_pic' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }
            // if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
            //     $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
            //     $img_name = $insert_id . "mother" . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'mother_pic' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }

            // if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
            //     $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
            //     $img_name = $insert_id . "guardian" . '.' . $fileInfo['extension'];
            //     move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
            //     $data_img = array('id' => $insert_id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
            //     $this->student_model->add($data_img);
            // }

            // if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo    = pathinfo($_FILES["first_doc"]["name"]);
            //     $first_title = $this->input->post('first_title');
            //     $file_name   = $_FILES['first_doc']['name'];
            //     $exp         = explode(' ', $file_name);
            //     $imp         = implode('_', $exp);
            //     $img_name    = $uploaddir . $imp;
            //     move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }
            // if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo     = pathinfo($_FILES["second_doc"]["name"]);
            //     $second_title = $this->input->post('second_title');
            //     $file_name    = $_FILES['second_doc']['name'];
            //     $exp          = explode(' ', $file_name);
            //     $imp          = implode('_', $exp);
            //     $img_name     = $uploaddir . $imp;
            //     move_uploaded_file($_FILES["second_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }

            // if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo     = pathinfo($_FILES["fourth_doc"]["name"]);
            //     $fourth_title = $this->input->post('fourth_title');
            //     $file_name    = $_FILES['fourth_doc']['name'];
            //     $exp          = explode(' ', $file_name);
            //     $imp          = implode('_', $exp);
            //     $img_name     = $uploaddir . $imp;
            //     move_uploaded_file($_FILES["fourth_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }
            // if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
            //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
            //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
            //         die("Error creating folder $uploaddir");
            //     }
            //     $fileInfo    = pathinfo($_FILES["fifth_doc"]["name"]);
            //     $fifth_title = $this->input->post('fifth_title');
            //     $file_name   = $_FILES['fifth_doc']['name'];
            //     $exp         = explode(' ', $file_name);
            //     $imp         = implode('_', $exp);
            //     $img_name    = $uploaddir . $imp;

            //     move_uploaded_file($_FILES["fifth_doc"]["tmp_name"], $img_name);
            //     $data_img = array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $imp);
            //     $this->student_model->adddoc($data_img);
            // }
            // $sender_details = array('student_id' => $insert_id, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
            // $this->mailsmsconf->mailsms('student_admission', $sender_details);

            // $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'));
            // $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

            // if ($sibling_id > 0) {

            // } else {
            //     $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
            //     $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
            // }

            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
            redirect('student/search');
        } else {

            $data['error_message'] = "Student-Concern-Form of this student already exists!!!";
            // $this->session->set_flashdata('msg', '<div class="alert alert-success">' . "Standing-Order-Form of this students already exists!!!" . '</div>');
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentCreate2', $data);
            $this->load->view('layout/footer', $data);
        }
    }
}
























































   



























































    public function create_doc()
    {

        $this->form_validation->set_rules('first_title', $this->lang->line('title'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('first_doc', $this->lang->line('document'), 'callback_handle_uploadcreate_doc');

        if ($this->form_validation->run() == false) {
            $msg = array(
                'first_title'              => form_error('first_title'),
                'first_doc'              => form_error('first_doc')              
            );
            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $student_id = $this->input->post('student_id');
            if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
                $uploaddir = './uploads/student_documents/' . $student_id . '/';
                if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                    die("Error creating folder $uploaddir");
                }

                $fileInfo    = pathinfo($_FILES["first_doc"]["name"]);
                $first_title = $this->input->post('first_title');
                $file_name   = $_FILES['first_doc']['name'];
                $exp         = explode(' ', $file_name);
                $imp         = implode('_', $exp);
                $img_name    = $uploaddir . basename($imp);
                move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
                $data_img = array('student_id' => $student_id, 'title' => $first_title, 'doc' => $imp);
                $this->student_model->adddoc($data_img);

            }

            $msg   = $this->lang->line('success_message');
            $array = array('status' => 'success', 'error' => '', 'message' => $msg);

        }
        echo json_encode($array);



    }

    public function handle_uploadcreate_doc()
    {

        $image_validate = $this->config->item('file_validate');

        if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {

            $file_type         = $_FILES["first_doc"]['type'];
            $file_size         = $_FILES["first_doc"]["size"];
            $file_name         = $_FILES["first_doc"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES['first_doc']['tmp_name']);
            finfo_close($finfo);


            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_type_not_allowed'));
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($file_size > $image_validate['upload_size']) {
                $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                return false;
            }


            return true;
        }else{
            $this->form_validation->set_message('handle_uploadcreate_doc', $this->lang->line('the_file_field_is_required'));
            return false;
        }
        return true;
    }

    public function handle_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {

            $file_type         = $_FILES["file"]['type'];
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['file']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_father_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {

            $file_type         = $_FILES["father_pic"]['type'];
            $file_size         = $_FILES["father_pic"]["size"];
            $file_name         = $_FILES["father_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['father_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_father_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_father_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_father_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function generate_bids(){
    $student = $this->db->get('students');
    $students = $student->result();
    foreach ($students as $student) {
        if(empty($student->biometric_id)){
            $biometric_insert = array(
                'utype' => 1,
                'user_id' => $student->id
            );
            $bi = $this->db->insert('biometric_master', $biometric_insert);
            $bi = $this->db->insert_id();
            $this->db->where('id',$student->id);
            $this->db->update('students',['biometric_id'=>$bi]);
        }
    }

}

    public function handle_mother_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {

            $file_type         = $_FILES["mother_pic"]['type'];
            $file_size         = $_FILES["mother_pic"]["size"];
            $file_name         = $_FILES["mother_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['mother_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_mother_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_mother_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_mother_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function handle_guardian_upload()
    {

        $image_validate = $this->config->item('image_validate');

        if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

            $file_type         = $_FILES["guardian_pic"]['type'];
            $file_size         = $_FILES["guardian_pic"]["size"];
            $file_name         = $_FILES["guardian_pic"]["name"];
            $allowed_extension = $image_validate['allowed_extension'];
            $ext               = pathinfo($file_name, PATHINFO_EXTENSION);
            $allowed_mime_type = $image_validate['allowed_mime_type'];
            if ($files = @getimagesize($_FILES['guardian_pic']['tmp_name'])) {

                if (!in_array($files['mime'], $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', 'File Type Not Allowed');
                    return false;
                }

                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_guardian_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $image_validate['upload_size']) {
                    $this->form_validation->set_message('handle_guardian_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($image_validate['upload_size'] / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_guardian_upload', "File Type / Extension Error Uploading  Image");
                return false;
            }

            return true;
        }
        return true;
    }

    public function sendpassword()
    {

        $student_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'student', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'));

        $msg = $this->mailsmsconf->mailsms('login_credential', $student_login_detail);
    }

    public function send_parent_password()
    {
        $parent_login_detail = array('id' => $this->input->post('student_id'), 'credential_for' => 'parent', 'username' => $this->input->post('username'), 'password' => $this->input->post('password'), 'contact_no' => $this->input->post('contact_no'), 'email' => $this->input->post('email'));

        $msg = $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
    }

    public function import()
    {
        if (!$this->rbac->hasPrivilege('import_student', 'can_view')) {
            access_denied();
        }
        $data['title']      = 'Import Student';
        $data['title_list'] = 'Recently Added Student';
        $session            = $this->setting_model->getCurrentSession();
        $class              = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist']  = $class;
        $userdata           = $this->customlib->getUserData();

        $category = $this->category_model->get();

        $fields = array('admission_no', 'roll_no', 'firstname', 'lastname', 'gender', 'dob', 'category_id', 'religion', 'cast', 'mobileno', 'email', 'admission_date', 'blood_group', 'school_house_id', 'height', 'weight', 'measurement_date', 'father_name', 'father_phone', 'father_occupation', 'mother_name', 'mother_phone', 'mother_occupation', 'guardian_is', 'guardian_name', 'guardian_relation', 'guardian_email', 'guardian_phone', 'guardian_occupation', 'guardian_address', 'current_address', 'permanent_address', 'bank_account_no', 'bank_name', 'ifsc_code', 'adhar_no', 'samagra_id', 'rte', 'previous_school', 'note');

        $data["fields"]       = $fields;
        $data['categorylist'] = $category;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_csv_upload');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/import', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $student_categorize = 'class';
            if ($student_categorize == 'class') {
                $section = 0;
            } else if ($student_categorize == 'section') {

                $section = $this->input->post('section_id');
            }
            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $session = $this->setting_model->getCurrentSession();
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                if ($ext == 'csv') {
                    $file = $_FILES['file']['tmp_name'];
                    $this->load->library('CSVReader');
                    $result = $this->csvreader->parse_file($file);

                    //echo "<pre>";print_r($result);echo "<pre>";die;
                    if (!empty($result)) {
                        $rowcount = 0;
                        for ($i = 1; $i <= count($result); $i++) {

                            $student_data[$i] = array();
                            $n                = 0;
                            foreach ($result[$i] as $key => $value) {

                                $student_data[$i][$fields[$n]] = $this->encoding_lib->toUTF8($result[$i][$key]);

                                $student_data[$i]['is_active'] = 'yes';
                                $n++;
                            }

                            $roll_no                           = $student_data[$i]["roll_no"];
                            $adm_no                            = $student_data[$i]["admission_no"];
                            $mobile_no                         = $student_data[$i]["mobileno"];
                            $email                             = $student_data[$i]["email"];
                            $guardian_phone                    = $student_data[$i]["guardian_phone"];
                            $guardian_email                    = $student_data[$i]["guardian_email"];
                            $data_setting                      = array();
                            $data_setting['id']                = $this->sch_setting_detail->id;
                            $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
                            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
                            if ($this->form_validation->is_unique($adm_no, 'students.admission_no')) {

                                if (!empty($roll_no)) {

                                    if ($this->student_model->check_rollno_exists($roll_no, 0, $class_id, $section)) {

                                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exists') . '</div>');

                                        $insert_id = "";
                                    } else {

                                        $insert_id = $this->student_model->add($student_data[$i], $data_setting);

                                    }
                                } else {

                                    $insert_id = $this->student_model->add($student_data[$i], $data_setting);
                                }

                            } else {

                                $insert_id = "";
                            }

                            if (!empty($insert_id)) {
                                $data_new = array(
                                    'student_id' => $insert_id,
                                    'class_id'   => $class_id,
                                    'section_id' => $section_id,
                                    'session_id' => $session,
                                );

                                $this->student_model->add_student_session($data_new);
                                $user_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                                $sibling_id    = $this->input->post('sibling_id');

                                $data_student_login = array(
                                    'username' => $this->student_login_prefix . $insert_id,
                                    'password' => $user_password,
                                    'user_id'  => $insert_id,
                                    'role'     => 'student',
                                );

                                $this->user_model->add($data_student_login);
                                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                                $temp              = $insert_id;
                                $data_parent_login = array(
                                    'username' => $this->parent_login_prefix . $insert_id,
                                    'password' => $parent_password,
                                    'user_id'  => $insert_id,
                                    'role'     => 'parent',
                                    'childs'   => $temp,
                                );

                                $ins_id         = $this->user_model->add($data_parent_login);
                                $update_student = array(
                                    'id'        => $insert_id,
                                    'parent_id' => $ins_id,
                                );

                                $this->student_model->add($update_student);
                                $sender_details = array('student_id' => $insert_id, 'contact_no' => $guardian_phone, 'email' => $guardian_email);
                                $this->mailsmsconf->mailsms('student_admission', $sender_details);

                                $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $mobile_no, 'email' => $email);
                                $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

                                $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $guardian_phone, 'email' => $guardian_email);

                                $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);

                                $data['csvData'] = $result;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('students_imported_successfully') . '</div>');

                                $rowcount++;
                                $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">Total ' . count($result) . " records found in CSV file. Total " . $rowcount . ' records imported successfully.</div>');

                            } else {

                                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('record_already_exists') . '</div>');
                            }
                        }
                    } else {

                        $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('no_record_found') . '</div>');
                    }
                } else {

                    $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">' . $this->lang->line('please_upload_CSV_file_only') . '</div>');
                }
            }

            redirect('student/import');
        }
    }

    public function handle_csv_upload()
    {
        $error = "";
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            $allowedExts = array('csv');
            $mimes       = array('text/csv',
                'text/plain',
                'application/csv',
                'text/comma-separated-values',
                'application/excel',
                'application/vnd.ms-excel',
                'application/vnd.msexcel',
                'text/anytext',
                'application/octet-stream',
                'application/txt');
            $temp      = explode(".", $_FILES["file"]["name"]);
            $extension = end($temp);
            if ($_FILES["file"]["error"] > 0) {
                $error .= "Error opening the file<br />";
            }
            if (!in_array($_FILES['file']['type'], $mimes)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }
            if (!in_array($extension, $allowedExts)) {
                $error .= "Error opening the file<br />";
                $this->form_validation->set_message('handle_csv_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($error == "") {
                return true;
            }
        } else {
            $this->form_validation->set_message('handle_csv_upload', $this->lang->line('please_select_file'));
            return false;
        }
    }





































































public function add_months($months, DateTime $dateObject) 
    {
        $next = new DateTime($dateObject->format('Y-m-d'));
        $next->modify('last day of +'.$months.' month');

        if($dateObject->format('d') > $next->format('d')) {
            return $dateObject->diff($next);
        } else {
            return new DateInterval('P'.$months.'M');
        }
    }


public function endCycle($d1, $months)
    {
        $date = new DateTime($d1);

        // call second function to add the months
        $newDate = $date->add($this->add_months($months, $date));

        // // goes back 1 day from date, remove if you want same day of month
        // $newDate->sub(new DateInterval('P1D')); 

        //formats final date to Y-m-d form
        $dateReturned = $newDate->format('Y-m-d'); 

        return $dateReturned;
    }


    public function create()
    {
      
        if (!$this->rbac->hasPrivilege('student', 'can_add')) {
            access_denied();
        }

       

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/create');
        $genderList                 = $this->customlib->getGender();
        $data['genderList']         = $genderList;
        $data['sch_setting']        = $this->sch_setting_detail;
        $data['title']              = 'Add Student';
        $data['title_list']         = 'Recently Added Student';
        $data['adm_auto_insert']    = $this->sch_setting_detail->adm_auto_insert;
        $data["student_categorize"] = 'class';
        $session                    = $this->setting_model->getCurrentSession();
        $student_result             = $this->student_model->getRecentRecord();
        $data['studentlist']        = $student_result;
        $class                      = $this->class_model->get('', $classteacher = 'yes');
        $data['classlist']          = $class;
        $userdata                   = $this->customlib->getUserData();
        $category                   = $this->category_model->get();
        $data['categorylist']       = $category;
        

        $houses                     = $this->student_model->gethouselist();
        $data['houses']             = $houses;
        $data["bloodgroup"]         = $this->blood_group;
        $hostelList                 = $this->hostel_model->get();
        $data['hostelList']         = $hostelList;
        $vehroute_result            = $this->vehroute_model->get();
        $data['vehroutelist']       = $vehroute_result;
        $custom_fields              = $this->customfield_model->getByBelong('students');

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id   = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }

        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', $this->lang->line('last_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('mobileno', $this->lang->line('mobile_no'), 'trim|required|xss_clean');
       
        // $this->form_validation->set_rules('time_fees_plan','Time & Fees Plans', 'trim|required|xss_clean');
        //$this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('fee_group_id', $this->lang->line('Fee Group'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_relation', $this->lang->line('guardian_relation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_email', $this->lang->line('guardian_email'), 'trim|required|xss_clean');
        /////2nd
        $this->form_validation->set_rules('guardian_name_2', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_relation_2', $this->lang->line('guardian_relation'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone_2', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_email_2', $this->lang->line('guardian_email'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('current_address', $this->lang->line('current_address'), 'trim|required|xss_clean');


     


        if (!$this->sch_setting_detail->adm_auto_insert) {

            //$this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean|is_unique[students.admission_no]');
        }
        //$this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        //$this->form_validation->set_rules(
          //  'roll_no', $this->lang->line('roll_no'), array('trim',
            //    array('check_exists', array($this->student_model, 'valid_student_roll')),
           // )
        //);

        if ($this->form_validation->run() == false) {

          
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentCreate', $data);
            $this->load->view('layout/footer', $data);
        
        }
         else {

            $custom_field_post  = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            if (!empty($custom_field_post)) {

                foreach ($custom_field_post as $key => $value) {
                    $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                    $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                    $array_custom     = array(
                        'belong_table_id' => 0,
                        'custom_field_id' => $key,
                        'field_value'     => $field_value,
                    );
                    $custom_value_array[] = $array_custom;
                }
            }
            $class_id   = $this->input->post('class_id');
            
            $section_id = null;
            $getSections =   $this->classsection_model->getDefaultSection();
            if(!empty($getSections)){
                foreach ($getSections as $key => $get_section) {
                    $section_id = $get_section['id'];
                }
            }
            else{
                $getSectionsID = $this->classsection_model->addDefaultSection(['section'=>'A','is_active'=>'no']);
                $section_id = $getSectionsID;
            }

            // $section_id = $this->input->post('section_id');
          

         
            //$fees_discount = $this->input->post('fees_discount');

            //$vehroute_id    = $this->input->post('vehroute_id');
            //$hostel_room_id = $this->input->post('hostel_room_id');
            if (empty($vehroute_id)) {
                $vehroute_id = 0;
            }
            if (empty($hostel_room_id)) {
                $hostel_room_id = 0;
            }

                  $special_need = $this->input->post('special_need');


            $data_insert = array(
                'firstname'           => $this->input->post('firstname'),
                'rte'                 => $this->input->post('rte'),
                'state'               => $this->input->post('state'),
                'reading_ability'             => $this->input->post('reading'),
                'quran_memorized'              => $this->input->post('memory'),
                'special_need' => $special_need,
                'other_notes'              => $this->input->post('notess'),
                'issue'              => $this->input->post('issue'),
                'gp'              => $this->input->post('gp'),
                'city'                => $this->input->post('city'),
                'guardian_is'         => $this->input->post('guardian_is'),
                'pincode'             => $this->input->post('pincode'),
                'cast'                => $this->input->post('cast'),
                'previous_school'     => $this->input->post('previous_school'),
                'dob'                 => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'current_address'     => $this->input->post('current_address'),
                'permanent_address'   => $this->input->post('permanent_address'),
                'image'               => 'uploads/student_images/no_image.png',
                'adhar_no'            => $this->input->post('adhar_no'),
                'samagra_id'          => $this->input->post('samagra_id'),
                'bank_account_no'     => $this->input->post('bank_account_no'),
                'bank_name'           => $this->input->post('bank_name'),
                'ifsc_code'           => $this->input->post('ifsc_code'),
                'guardian_occupation' => $this->input->post('guardian_occupation'),
                'guardian_email'      => $this->input->post('guardian_email'),
                'gender'              => $this->input->post('gender'),
                'family_number'       => $this->input->post('family_number'),
                'guardian_name'       => $this->input->post('guardian_name'),
                'guardian_relation'   => $this->input->post('guardian_relation'),
                'guardian_phone'      => $this->input->post('guardian_phone'),
                'guardian_address'    => $this->input->post('guardian_address'),
                'waiting_status'      => $this->input->post('waiting_status'),
                // 'time_fees_plan'      => $this->input->post('time_fees_plan'),
                'time_fees_plan'      => 25,
                'guardian_name_2'    => $this->input->post('guardian_name_2'),
                'guardian_relation_2'    => $this->input->post('guardian_relation_2'),
                'guardian_phone_2'    => $this->input->post('guardian_phone_2'),
                'guardian_email_2'    => $this->input->post('guardian_email_2'),
                'sort_code'    => '',
                'prev_amount_of_time'    => $this->input->post('prev_amount_of_time'),
                'reason_left'    => $this->input->post('reason_left'),
                'vehroute_id'         => $vehroute_id,
                'hostel_room_id'      => $hostel_room_id,
                'note'                => $this->input->post('note'),
                'is_active'           => 'yes',
            );
         
            $house            = $this->input->post('house');
            $family_number            = $this->input->post('family_number');
            $blood_group      = $this->input->post('blood_group');
            $measurement_date = $this->input->post('measure_date');
            $roll_no           = $this->input->post('roll_no');
            $collects          = $this->input->post('collect');
            $lastname          = $this->input->post('lastname');
            $category_id       = $this->input->post('category_id');
            $religion          = $this->input->post('religion');
            $mobileno          = $this->input->post('mobileno');
            $email             = $this->input->post('email');
            $admission_date    = $this->input->post('admission_date');
            $height            = $this->input->post('height');
            $weight            = $this->input->post('weight');
            $father_name       = $this->input->post('father_name');
            $father_phone      = $this->input->post('father_phone');
            $father_occupation = $this->input->post('father_occupation');
            $mother_name       = $this->input->post('mother_name');
            $mother_phone      = $this->input->post('mother_phone');
            $mother_occupation = $this->input->post('mother_occupation');
            /////

        
            // print_r($this->input->post('gp'));
         
            
            if (isset($measurement_date)) {
                $data_insert['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
            }

            if(isset($collects)){
           $aa=implode(",",$collects);
            }
            else{
                $aa = null;
            }
        
       
            if ((isset($aa))) {

                $data_insert['documents'] = $aa;
                // var_dump($data_insert['documents']);
               
            }

            if (isset($house)) {
                $data_insert['school_house_id'] = $this->input->post('house');
            }
            if (isset($blood_group)) {

                $data_insert['blood_group'] = $this->input->post('blood_group');
            }

            if (isset($roll_no)) {

                $data_insert['roll_no'] = $this->input->post('roll_no');
            }

            if (isset($lastname)) {

                $data_insert['lastname'] = $this->input->post('lastname');
            }

            if (isset($category_id)) {

                $data_insert['category_id'] = $this->input->post('category_id');
            }

            if (isset($religion)) {

                $data_insert['religion'] = $this->input->post('religion');
            }

            if (isset($mobileno)) {

                $data_insert['mobileno'] = $this->input->post('mobileno');
            }

            if (isset($email)) {

                $data_insert['email'] = $this->input->post('email');
            }
            $data_insert['admission_date'] = date('Y-m-d');
       

            // if (isset($admission_date)) {

            //     $data_insert['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
            // }

            if (isset($height)) {

                $data_insert['height'] = $this->input->post('height');
            }

            if (isset($weight)) {

                $data_insert['weight'] = $this->input->post('weight');
            }

            if (isset($father_name)) {

                $data_insert['father_name'] = $this->input->post('father_name');
            }

            if (isset($father_phone)) {

                $data_insert['father_phone'] = $this->input->post('father_phone');
            }

            if (isset($father_occupation)) {

                $data_insert['father_occupation'] = $this->input->post('father_occupation');
            }

            if (isset($mother_name)) {

                $data_insert['mother_name'] = $this->input->post('mother_name');
            }

            if (isset($mother_phone)) {

                $data_insert['mother_phone'] = $this->input->post('mother_phone');
            }

            if (isset($mother_occupation)) {

                $data_insert['mother_occupation'] = $this->input->post('mother_occupation');
            }


            $discount_value = $this->input->post('discount_value');
            if(isset($discount_value) && $discount_value){
                $data_insert['discount_per'] = $discount_value;
            }
          
     
            // print_r($monthsArray);
            // exit;
          
    
         
            // $fee_group_id = $this->input->post('fee_group_id');
         
          
            $insert                            = true;
            $data_setting                      = array();
            $data_setting['id']                = $this->sch_setting_detail->id;
            $data_setting['adm_auto_insert']   = $this->sch_setting_detail->adm_auto_insert;
            $data_setting['adm_update_status'] = $this->sch_setting_detail->adm_update_status;
            $admission_no                      = 0;

            // print_r($section_id);
            // exit;

            if ($this->sch_setting_detail->adm_auto_insert) {
                if ($this->sch_setting_detail->adm_update_status) {

                    $admission_no = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;

                    $last_student         = $this->student_model->lastRecord();
                    if($last_student){
                        $last_admission_digit = str_replace($this->sch_setting_detail->adm_prefix, "", $last_student->admission_no);
                    }
                    else{
                        $last_admission_digit = 1;
                    }

                    $admission_no         = $this->sch_setting_detail->adm_prefix . sprintf("%0" . $this->sch_setting_detail->adm_no_digit . "d", $last_admission_digit + 1);
                    $data_insert['admission_no'] = $admission_no;
                } else {
                    $admission_no         = $this->sch_setting_detail->adm_prefix . $this->sch_setting_detail->adm_start_from;
                    $data_insert['admission_no'] = $admission_no;
                }

                $admission_no_exists = $this->student_model->check_adm_exists($admission_no);
                if ($admission_no_exists) {
                    $insert = false;
                }
            } else {
                $data_insert['admission_no'] = $this->input->post('admission_no');
            }
         
            if ($insert) {
                $insert_id = $this->student_model->add($data_insert, $data_setting);
                // if (!empty($custom_value_array)) {
                //     $this->customfield_model->insertRecord($custom_value_array, $insert_id);
                // }
            
                $check_parent_exists = $this->user_model->getParentWithFamilyNumber($family_number);
                if($check_parent_exists == null){
                 
                    $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                    $check_child_count=$this->student_model->getChildCountOfParent($family_number);
                    $temp              = $insert_id;
                    $data_parent_login = array(
                        'username' => $this->parent_login_prefix . $insert_id,
                        'name' => $this->input->post('guardian_name'),
                        'phone_number' => $this->input->post('guardian_phone'),
                        'email' => $this->input->post('guardian_email'),
                        'password' => $parent_password,
                        'user_id'  => $insert_id,
                        'family_number'  => $family_number,
                        'role'     => 'parent',
                        'is_active'     => 'yes',
                        'childs'   => $check_child_count,
                    );
                    // print_r($data_parent_login);
                    // exit;
                    $ins_id         = $this->user_model->add($data_parent_login);
                   
                }
                else{
                   
                    $parent_id = $check_parent_exists['id'];
                    $check_child_count=$this->student_model->getChildCountOfParent($family_number);
                    $data_parent_login = array(
                        'id' => $parent_id,
                        'name' => $this->input->post('guardian_name'),
                        'childs'   => $check_child_count,
                    );
                    $ins_id         = $this->user_model->add($data_parent_login);
                }
          
                $update_student = array(
                    'id'        => $insert_id,
                    'parent_id' => $ins_id,
                );

                // print_r($update_student);
                // exit;

                $this->student_model->add($update_student);

                $data_new = array(
                    'student_id'    => $insert_id,
                    'class_id'      => $class_id,
                    'section_id'    => $section_id,
                    'session_id'    => $session,
                    //'fees_discount' => $fees_discount,
                );
                // $generate_biometric = $this->input->post('generate_biometric');
                // if(!empty( $generate_biometric ) ) {
                //     $biometric_insert = array(
                //         'utype' => 1,
                //         'user_id' => $insert_id
                //     );
                //     $this->db->insert('biometric_master', $biometric_insert);
                //     $bi = $this->db->insert_id();
                //     $this->db->where('id',$insert_id);
                //     $this->db->update('students',['biometric_id'=>$bi]);
                // }
                $student_session_id=$this->student_model->add_student_session($data_new);
                // $student_session_id= 1660;

            
         
                $monthsArray = array();
                $for_current_month = $this->input->post('for_current_month');
          
                if($for_current_month == "no"){
                    $session_detail                   = $this->session_model->get($session);
                    $session_from = $session_detail['from'];
                    $session_to = $session_detail['to'];
                    if($session_from && $session_to){
                        $current_date = date('Y-m-d');
                        $nMonths = 1;
                        $month_date = $this->endCycle($current_date, $nMonths);
                        $month_number = date('n',strtotime($month_date));
                        // $month_number = date('n',strtotime('+1 month'));
                        // $month_date = date('Y-m-d',strtotime('+1 month'));
                        $datetime1 = new DateTime($session_to);
                        $datetime2 = new DateTime($month_date);
                        $monthsArray = array();
                        while ($datetime2 < $datetime1) {
                            $monthsArray[] = $datetime2->format('n');
                            $datetime2->modify('+1 month');
                        }
                    } 
                }
                else{
                    $session_detail                   = $this->session_model->get($session);
                    $session_from = $session_detail['from'];
                    $session_to = $session_detail['to'];
                    if($session_from && $session_to){
                        $month_number = date('n');
                        $month_date = date('Y-m-d');
                        $datetime1 = new DateTime($session_to);
                        $datetime2 = new DateTime($month_date);
                        $monthsArray = array();
                        while ($datetime2 < $datetime1) {
                            $monthsArray[] = $datetime2->format('n');
                            $datetime2->modify('+1 month');
                        }
                    }
                  
                }
             
                if(!empty($monthsArray)){
                   
                    foreach ($monthsArray as $key => $month_number) {
                        $fee_group                   = $this->feegroup_model->getActiveFeeGroups($session,$month_number);
                      
                        if($fee_group){
                            $fee_group_id = $fee_group['id'];
                            $fee_group_feetype_id = $fee_group['fee_groups_feetype_id'];
                            $insert_array_2 = array(
                                'id'   => $fee_group_feetype_id,
                                'amount' => 25,
                            );
                            $inserted_fee_id_2 = $this->feegrouptype_model->add($insert_array_2);
                            $fee_session_group = $this->feesessiongroup_model->getFeeSessionGroupID($fee_group_id,$session);
                            if(!empty($fee_session_group)){
                                $fee_session_group_id = $fee_session_group['id'];
                                $insert_fee_array = array(
                                    'student_session_id'   => $student_session_id,
                                    'fee_session_group_id' => $fee_session_group_id,
                                );
                                $inserted_fee_id = $this->studentfeemaster_model->add($insert_fee_array);
                            }
                           
                        }
                     
                    }
                }

              
                // $user_password      = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                // $sibling_id         = $this->input->post('sibling_id');
                // $data_student_login = array(
                //     'username' => $this->student_login_prefix . $insert_id,
                //     'password' => $user_password,
                //     'user_id'  => $insert_id,
                //     'role'     => 'student',
                // );

                // $this->user_model->add($data_student_login);

                // if ($sibling_id > 0) {
                //     $student_sibling = $this->student_model->get($sibling_id);
                //     $update_student  = array(
                //         'id'        => $insert_id,
                //         'parent_id' => $student_sibling['parent_id'],
                //     );
                //     $student_sibling = $this->student_model->add($update_student);
                // } else {
                //     $parent_password   = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
                //     $temp              = $insert_id;
                //     $data_parent_login = array(
                //         'username' => $this->parent_login_prefix . $insert_id,
                //         'password' => $parent_password,
                //         'user_id'  => 0,
                //         'role'     => 'parent',
                //         'childs'   => $temp,
                //     );
                //     $ins_parent_id  = $this->user_model->add($data_parent_login);
                //     $update_student = array(
                //         'id'        => $insert_id,
                //         'parent_id' => $ins_parent_id,
                //     );
                //     $this->student_model->add($update_student);
                // }

                // if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                //     $fileInfo = pathinfo($_FILES["file"]["name"]);
                //     $img_name = $insert_id . '.' . $fileInfo['extension'];
                //     move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
                //     $data_img = array('id' => $insert_id, 'image' => 'uploads/student_images/' . $img_name);
                //     $this->student_model->add($data_img);
                // }

                // if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                //     $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
                //     $img_name = $insert_id . "father" . '.' . $fileInfo['extension'];
                //     move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                //     $data_img = array('id' => $insert_id, 'father_pic' => 'uploads/student_images/' . $img_name);
                //     $this->student_model->add($data_img);
                // }
                // if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                //     $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
                //     $img_name = $insert_id . "mother" . '.' . $fileInfo['extension'];
                //     move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                //     $data_img = array('id' => $insert_id, 'mother_pic' => 'uploads/student_images/' . $img_name);
                //     $this->student_model->add($data_img);
                // }

                // if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                //     $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
                //     $img_name = $insert_id . "guardian" . '.' . $fileInfo['extension'];
                //     move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                //     $data_img = array('id' => $insert_id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
                //     $this->student_model->add($data_img);
                // }

                // if (isset($_FILES["first_doc"]) && !empty($_FILES['first_doc']['name'])) {
                //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                //         die("Error creating folder $uploaddir");
                //     }
                //     $fileInfo    = pathinfo($_FILES["first_doc"]["name"]);
                //     $first_title = $this->input->post('first_title');
                //     $file_name   = $_FILES['first_doc']['name'];
                //     $exp         = explode(' ', $file_name);
                //     $imp         = implode('_', $exp);
                //     $img_name    = $uploaddir . $imp;
                //     move_uploaded_file($_FILES["first_doc"]["tmp_name"], $img_name);
                //     $data_img = array('student_id' => $insert_id, 'title' => $first_title, 'doc' => $imp);
                //     $this->student_model->adddoc($data_img);
                // }
                // if (isset($_FILES["second_doc"]) && !empty($_FILES['second_doc']['name'])) {
                //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                //         die("Error creating folder $uploaddir");
                //     }
                //     $fileInfo     = pathinfo($_FILES["second_doc"]["name"]);
                //     $second_title = $this->input->post('second_title');
                //     $file_name    = $_FILES['second_doc']['name'];
                //     $exp          = explode(' ', $file_name);
                //     $imp          = implode('_', $exp);
                //     $img_name     = $uploaddir . $imp;
                //     move_uploaded_file($_FILES["second_doc"]["tmp_name"], $img_name);
                //     $data_img = array('student_id' => $insert_id, 'title' => $second_title, 'doc' => $imp);
                //     $this->student_model->adddoc($data_img);
                // }

                // if (isset($_FILES["fourth_doc"]) && !empty($_FILES['fourth_doc']['name'])) {
                //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                //         die("Error creating folder $uploaddir");
                //     }
                //     $fileInfo     = pathinfo($_FILES["fourth_doc"]["name"]);
                //     $fourth_title = $this->input->post('fourth_title');
                //     $file_name    = $_FILES['fourth_doc']['name'];
                //     $exp          = explode(' ', $file_name);
                //     $imp          = implode('_', $exp);
                //     $img_name     = $uploaddir . $imp;
                //     move_uploaded_file($_FILES["fourth_doc"]["tmp_name"], $img_name);
                //     $data_img = array('student_id' => $insert_id, 'title' => $fourth_title, 'doc' => $imp);
                //     $this->student_model->adddoc($data_img);
                // }
                // if (isset($_FILES["fifth_doc"]) && !empty($_FILES['fifth_doc']['name'])) {
                //     $uploaddir = './uploads/student_documents/' . $insert_id . '/';
                //     if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                //         die("Error creating folder $uploaddir");
                //     }
                //     $fileInfo    = pathinfo($_FILES["fifth_doc"]["name"]);
                //     $fifth_title = $this->input->post('fifth_title');
                //     $file_name   = $_FILES['fifth_doc']['name'];
                //     $exp         = explode(' ', $file_name);
                //     $imp         = implode('_', $exp);
                //     $img_name    = $uploaddir . $imp;

                //     move_uploaded_file($_FILES["fifth_doc"]["tmp_name"], $img_name);
                //     $data_img = array('student_id' => $insert_id, 'title' => $fifth_title, 'doc' => $imp);
                //     $this->student_model->adddoc($data_img);
                // }
                // $sender_details = array('student_id' => $insert_id, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
                // $this->mailsmsconf->mailsms('student_admission', $sender_details);

                // $student_login_detail = array('id' => $insert_id, 'credential_for' => 'student', 'username' => $this->student_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('mobileno'), 'email' => $this->input->post('email'));
                // $this->mailsmsconf->mailsms('login_credential', $student_login_detail);

                // if ($sibling_id > 0) {

                // } else {
                //     $parent_login_detail = array('id' => $insert_id, 'credential_for' => 'parent', 'username' => $this->parent_login_prefix . $insert_id, 'password' => $parent_password, 'contact_no' => $this->input->post('guardian_phone'), 'email' => $this->input->post('guardian_email'));
                //     $this->mailsmsconf->mailsms('login_credential', $parent_login_detail);
                // }

                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
            
            // redirect('student/search');
                redirect('student/create');
            } 
            else {

             
                $data['error_message'] = $this->lang->line('admission_no') . ' ' . $admission_no . ' ' . $this->lang->line('already_exists');
                $this->load->view('layout/header', $data);
                $this->load->view('student/studentCreate', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }





















































    public function edit($id)
    {
        // redirect('student/search');
        if (!$this->rbac->hasPrivilege('student', 'can_edit')) {
            access_denied();
        }
        // var_dump( $this->input->post('gender'));
        $data['title']   = 'Edit Student';
        $data['id']      = $id;
        $student         = $this->student_model->get($id);
        $student_collections = $student['documents'];
        if($student_collections){
            $collection_array = explode(',',$student_collections);
        }
        else{
            $collection_array = [];  
        }
        $data['collection_array'] = $collection_array;
        // print_r($collection_array);
        // exit;
        $genderList      = $this->customlib->getGender();
        $data['student'] = $student;
     
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['genderList']      = $genderList;
        $session                 = $this->setting_model->getCurrentSession();
        $vehroute_result         = $this->vehroute_model->get();
        $data['vehroutelist']    = $vehroute_result;
        $class                   = $this->class_model->get();
        $setting_result          = $this->setting_model->get();

        $data["student_categorize"] = 'class';
        $data['classlist']          = $class;
        $category                   = $this->category_model->get();
        $data['categorylist']       = $category;
        $hostelList                 = $this->hostel_model->get();
        $data['hostelList']         = $hostelList;
        $houses                     = $this->student_model->gethouselist();
        $data['houses']             = $houses;
        $data["bloodgroup"]         = $this->blood_group;
        $siblings                   = $this->student_model->getMySiblings($student['parent_id'], $student['id']);
        $data['siblings']           = $siblings;
        $data['siblings_counts']    = count($siblings);
        $custom_fields              = $this->customfield_model->getByBelong('students');
        $data['sch_setting']        = $this->sch_setting_detail;

        foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
            if ($custom_fields_value['validation']) {
                $custom_fields_id   = $custom_fields_value['id'];
                $custom_fields_name = $custom_fields_value['name'];
                $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
            }
        }

        $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');

        // $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
        
        // $this->form_validation->set_rules('rte', $this->lang->line('rtl'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('guardian_phone', $this->lang->line('guardian_phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules(
            'roll_no', $this->lang->line('roll_no'), array('trim',
                array('check_exists', array($this->student_model, 'valid_student_roll')),
            )
        );

        if(!$this->sch_setting_detail->adm_auto_insert) {

            $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), array('required', array('check_admission_no_exists', array($this->student_model, 'valid_student_admission_no'))));
        }

        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        $this->form_validation->set_rules('father_pic', $this->lang->line('image'), 'callback_handle_father_upload');
        $this->form_validation->set_rules('mother_pic', $this->lang->line('image'), 'callback_handle_mother_upload');
        $this->form_validation->set_rules('guardian_pic', $this->lang->line('image'), 'callback_handle_guardian_upload');

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $custom_field_post  = $this->input->post("custom_fields[students]");
            $custom_value_array = array();
            foreach ($custom_field_post as $key => $value) {
                $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                $array_custom     = array(
                    'belong_table_id' => $id,
                    'custom_field_id' => $key,
                    'field_value'     => $field_value,
                );
                $custom_value_array[] = $array_custom;
            }
            $this->customfield_model->updateRecord($custom_value_array, $id, 'students');

            $student_id      = $this->input->post('student_id');
            $student         = $this->student_model->get($student_id);
            $sibling_id      = $this->input->post('sibling_id');
            $siblings_counts = $this->input->post('siblings_counts');
            $siblings        = $this->student_model->getMySiblings($student['parent_id'], $student_id);
            $total_siblings  = count($siblings);

            $class_id       = $this->input->post('class_id');
            

            $section_id = null;
            $getSections =   $this->classsection_model->getDefaultSection();
            if(!empty($getSections)){
                foreach ($getSections as $key => $get_section) {
                    $section_id = $get_section['id'];
                }
            }
            else{
                $getSectionsID = $this->classsection_model->addDefaultSection(['section'=>'A','is_active'=>'no']);
                $section_id = $getSectionsID;
            }
            // $section_id     = $this->input->post('section_id');
            $hostel_room_id = $this->input->post('hostel_room_id');
            $fees_discount  = $this->input->post('fees_discount');
            $vehroute_id    = $this->input->post('vehroute_id');
            if (empty($vehroute_id)) {
                $vehroute_id = 0;
            }
            if (empty($hostel_room_id)) {
                $hostel_room_id = 0;
            }

            $data = array(
                'id'                  => $id,
                'firstname'           => $this->input->post('firstname'),
                'issue'           => $this->input->post('issue'),
                'gp'           => $this->input->post('gp'),
                'reading_ability'           => $this->input->post('reading'),
                'quran_memorized'           => $this->input->post('memory'),
                'special_need'           => $this->input->post('special_need'),
                'other_notes'           => $this->input->post('notess'),
                'rte'                 => $this->input->post('rte'),
                'state'               => $this->input->post('state'),
                'city'                => $this->input->post('city'),
                'guardian_is'         => $this->input->post('guardian_is'),
                'pincode'             => $this->input->post('pincode'),
                'cast'                => $this->input->post('cast'),
                'previous_school'     => $this->input->post('previous_school'),
                'dob'                 => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'current_address'     => $this->input->post('current_address'),
                'permanent_address'   => $this->input->post('permanent_address'),
                //'image'               => 'uploads/student_images/no_image.png',
                'adhar_no'            => $this->input->post('adhar_no'),
                'samagra_id'          => $this->input->post('samagra_id'),
                'bank_account_no'     => $this->input->post('bank_account_no'),
                'bank_name'           => $this->input->post('bank_name'),
                'ifsc_code'           => $this->input->post('ifsc_code'),
                'guardian_occupation' => $this->input->post('guardian_occupation'),
                'guardian_email'      => $this->input->post('guardian_email'),
                // 'time_fees_plan'      => $this->input->post('time_fees_plan'),
                'time_fees_plan'      => 25,
                'waiting_status'      => $this->input->post('waiting_status'),
                'guardian_email_2'      => $this->input->post('guardian_email_2'),
                'gender'              => $this->input->post('gender'),
                'guardian_name'       => $this->input->post('guardian_name'),
                'guardian_relation'   => $this->input->post('guardian_relation'),
                'guardian_phone'      => $this->input->post('guardian_phone'),
                'guardian_address'    => $this->input->post('guardian_address'),
                // 'sort_code'    => $this->input->post('sort_code'),
                  'sort_code'    => '',
                'guardian_name_2'       => $this->input->post('guardian_name_2'),
                'guardian_relation_2'   => $this->input->post('guardian_relation_2'),
                'guardian_phone_2'      => $this->input->post('guardian_phone_2'),
         
                // 'family_number'       => $this->input->post('family_number'),
                'vehroute_id'         => $vehroute_id,
                'hostel_room_id'      => $hostel_room_id,
                'note'                => $this->input->post('note'),
                'is_active'           => 'yes',
            );
         

            $generate_biometric = $this->input->post('generate_biometric');
            if(!empty( $generate_biometric ) ) {
                $biometric_insert = array(
                    'utype' => 1,
                    'user_id' => $id
                );
                $this->db->insert('biometric_master', $biometric_insert);
                $bi = $this->db->insert_id();
                $this->db->where('id',$id);
                $this->db->update('students',['biometric_id'=>$bi]);
            }

            $house             = $this->input->post('house');
            $blood_group       = $this->input->post('blood_group');
            $collects       = $this->input->post('collect');
         
            $measurement_date  = $this->input->post('measure_date');
            $roll_no           = $this->input->post('roll_no');
            $lastname          = $this->input->post('lastname');
            $category_id       = $this->input->post('category_id');
            // $religion          = $this->input->post('religion');
            $mobileno          = $this->input->post('mobileno');
            $email             = $this->input->post('email');
            $admission_date    = $this->input->post('admission_date');
            $height            = $this->input->post('height');
            $weight            = $this->input->post('weight');
            $father_name       = $this->input->post('father_name');
            $father_phone      = $this->input->post('father_phone');
            $father_occupation = $this->input->post('father_occupation');
            $mother_name       = $this->input->post('mother_name');
            $mother_phone      = $this->input->post('mother_phone');
            $mother_occupation = $this->input->post('mother_occupation');

            if (isset($measurement_date)) {
                $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
            }

            if (isset($house)) {
                $data['school_house_id'] = $this->input->post('house');
            }

                if(isset($collects)){
            $aa=implode(",",$collects);
                }
                else{
                    $aa= null;   
                }
        
       
            if ((isset($aa))) {

                $data['documents'] = $aa;
                // var_dump($data_insert['documents']);
               
            }


            // if (isset($collects)) {
            //     $data['documents'] = $this->input->post('collect');
            // }

            if (isset($blood_group)) {

                $data['blood_group'] = $this->input->post('blood_group');
            }

            if (isset($roll_no)) {

                $data['roll_no'] = $this->input->post('roll_no');
            }

            if (isset($lastname)) {

                $data['lastname'] = $this->input->post('lastname');
            }

            if (isset($category_id)) {

                $data['category_id'] = $this->input->post('category_id');
            }

            if (isset($religion)) {

                $data['religion'] = $this->input->post('religion');
            }

            if (isset($mobileno)) {

                $data['mobileno'] = $this->input->post('mobileno');
            }

            if (isset($email)) {

                $data['email'] = $this->input->post('email');
            }

            if (isset($admission_date)) {

                $data['admission_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('admission_date')));
            }

            if (isset($height)) {

                $data['height'] = $this->input->post('height');
            }

            if (isset($weight)) {

                $data['weight'] = $this->input->post('weight');
            }

            if (isset($father_name)) {

                $data['father_name'] = $this->input->post('father_name');
            }

            if (isset($father_phone)) {

                $data['father_phone'] = $this->input->post('father_phone');
            }

            if (isset($father_occupation)) {

                $data['father_occupation'] = $this->input->post('father_occupation');
            }

            if (isset($mother_name)) {

                $data['mother_name'] = $this->input->post('mother_name');
            }

            if (isset($mother_phone)) {

                $data['mother_phone'] = $this->input->post('mother_phone');
            }

            if (isset($mother_occupation)) {

                $data['mother_occupation'] = $this->input->post('mother_occupation');
            }

            if (!$this->sch_setting_detail->adm_auto_insert) {

                $data['admission_no'] = $this->input->post('admission_no');
            }
            $this->student_model->add($data);
            $data_new = array(
                'student_id'    => $id,
                'class_id'      => $class_id,
                'section_id'    => $section_id,
                'session_id'    => $session,
                'fees_discount' => $fees_discount,
            );
            $insert_id = $this->student_model->add_student_session($data_new);

            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $fileInfo = pathinfo($_FILES["file"]["name"]);
                $img_name = $id . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'image' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                $fileInfo = pathinfo($_FILES["father_pic"]["name"]);
                $img_name = $id . "father" . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["father_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'father_pic' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                $fileInfo = pathinfo($_FILES["mother_pic"]["name"]);
                $img_name = $id . "mother" . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["mother_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'mother_pic' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {
                $fileInfo = pathinfo($_FILES["guardian_pic"]["name"]);
                $img_name = $id . "guardian" . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["guardian_pic"]["tmp_name"], "./uploads/student_images/" . $img_name);
                $data_img = array('id' => $id, 'guardian_pic' => 'uploads/student_images/' . $img_name);
                $this->student_model->add($data_img);
            }

            if (isset($siblings_counts) && ($total_siblings == $siblings_counts)) {
                //if there is no change in sibling
            } else if (!isset($siblings_counts) && $sibling_id == 0 && $total_siblings > 0) {
                // add for new parent
                $parent_password = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);

                $data_parent_login = array(
                    'username' => $this->parent_login_prefix . $student_id . "_1",
                    'password' => $parent_password,
                    'user_id'  => "",
                    'role'     => 'parent',
                );

                $update_student = array(
                    'id'        => $student_id,
                    'parent_id' => 0,
                );
                $ins_id = $this->user_model->addNewParent($data_parent_login, $update_student);
            } else if ($sibling_id != 0) {
                //join to student with new parent
                $student_sibling = $this->student_model->get($sibling_id);
                $update_student  = array(
                    'id'        => $student_id,
                    'parent_id' => $student_sibling['parent_id'],
                );
                $student_sibling = $this->student_model->add($update_student);
            } else {

            }

            $this->session->set_flashdata('msg', '<div student="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('student/search');
        }
    }



































    public function bulkdelete()
    {

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'bulkdelete');
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $class   = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search  = $this->input->post('search');

            $data['searchby']    = "filter";
            $data['class_id']    = $this->input->post('class_id');
            $data['section_id']  = $this->input->post('section_id');
            $data['search_text'] = $this->input->post('search_text');
            $resultlist          = $this->student_model->searchByClassSection($class, $section);
            $data['resultlist']  = $resultlist;
            $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
            $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
        }
        $this->load->view('layout/header', $data);
        $this->load->view('student/bulkdelete', $data);
        $this->load->view('layout/footer', $data);
    }




























































    public function search()
    {
        //echo "<pre>"; print_r($this->session); echo "<pre>";die;
        if (!$this->rbac->hasPrivilege('student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/search');
        $data['title']           = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;

        $userdata = $this->customlib->getUserData();
        $carray   = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }
        //echo "<pre>";  print_r($carray); echo "<pre>";die;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $search_text = $this->input->post('search_text');
            $resultlist          = $this->student_model->searchStudentFullText($search_text, $carray);
            $data['resultlist']  = $resultlist;
         
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $data['searchby']    = "filter";
                        $data['class_id']    = $this->input->post('class_id');
                        $data['section_id']  = $this->input->post('section_id');
                        $data['search_text'] = $this->input->post('search_text');
                        // $resultlist          = $this->student_model->searchByClassSection($class, $section);
                        $resultlist          = $this->student_model->searchStudentByClassSection($class, $section);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    // $resultlist          = $this->student_model->searchFullText($search_text, $carray);
                    $resultlist          = $this->student_model->searchStudentFullText($search_text, $carray);
                    $data['resultlist']  = $resultlist;
                    $data['title']       = 'Search Details: ' . $data['search_text'];
                }
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentSearch', $data);
            $this->load->view('layout/footer', $data);
        }
    }



































































    public function getByClassAndSection()
    {
        $class      = $this->input->get('class_id');
        $section    = $this->input->get('section_id');
        $resultlist = $this->student_model->searchByClassSection($class, $section);

        echo json_encode($resultlist);
    }


    public function getStudentByClassAndSection()
    {
        $class      = $this->input->get('class_id');
        $section    = $this->input->get('section_id');
        $resultlist = $this->student_model->searchStudentByClassSection($class, $section);
        
        echo json_encode($resultlist);
    }



    public function getByClassAndSectionExcludeMe()
    {
        $class      = $this->input->get('class_id');
        $section    = $this->input->get('section_id');
        $student_id = $this->input->get('current_student_id');
        $resultlist = $this->student_model->searchByClassSectionWithoutCurrent($class, $section, $student_id);
        echo json_encode($resultlist);
    }

    public function getStudentRecordByID()
    {
        $student_id = $this->input->get('student_id');
        $resultlist = $this->student_model->get($student_id);
        echo json_encode($resultlist);
    }

    public function uploadimage($id)
    {
        $data['title'] = 'Add Image';
        $data['id']    = $id;
        $this->load->view('layout/header', $data);
        $this->load->view('student/uploadimage', $data);
        $this->load->view('layout/footer', $data);
    }

    public function doupload($id)
    {
        $config = array(
            'upload_path'   => "./uploads/student_images/",
            'allowed_types' => "gif|jpg|png|jpeg|df",
            'overwrite'     => true,
        );
        $config['file_name'] = $id . ".jpg";
        $this->upload->initialize($config);
        $this->load->library('upload', $config);
        if ($this->upload->do_upload()) {
            $data        = array('upload_data' => $this->upload->data());
            $upload_data = $this->upload->data();
            $data_record = array('id' => $id, 'image' => $upload_data['file_name']);
            $this->setting_model->add($data_record);

            $this->load->view('upload_success', $data);
        } else {
            $error = array('error' => $this->upload->display_errors());

            $this->load->view('file_view', $error);
        }
    }

    public function getlogindetail()
    {
        if (!$this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) {
            access_denied();
        }
        $student_id   = $this->input->post('student_id');
        $examSchedule = $this->user_model->getStudentLoginDetails($student_id);
        echo json_encode($examSchedule);
    }

    public function getUserLoginDetails()
    {
        $studentid = $this->input->post("student_id");
        $result    = $this->user_model->getUserLoginDetails($studentid);
        echo json_encode($result);
    }

    public function guardianreport()
    {

        if (!$this->rbac->hasPrivilege('guardian_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/guardian_report');
        $data['title']           = 'Student Guardian Report';
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata                = $this->customlib->getUserData();
        $carray                  = array();

        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $class_id   = $this->input->post("class_id");
        $section_id = $this->input->post("section_id");

        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $resultlist         = $this->student_model->studentGuardianDetails($carray);
            $data["resultlist"] = "";
        } else {

            $resultlist         = $this->student_model->searchGuardianDetails($class_id, $section_id);
            $data["resultlist"] = $resultlist;
        }

        $this->load->view("layout/header", $data);
        $this->load->view("student/guardianReport", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudentslist()
    {
        if (!$this->rbac->hasPrivilege('disable_student', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/disablestudentslist');
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $result                  = $this->student_model->getdisableStudent();
        $data["resultlist"]      = array();
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $userdata                = $this->customlib->getUserData();
        $carray                  = array();
        $reason_list             = array();
        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {

        } else {
            $class       = $this->input->post('class_id');
            $section     = $this->input->post('section_id');
            $search      = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                    if ($this->form_validation->run() == false) {

                    } else {
                        $data['searchby']   = "filter";
                        $data['class_id']   = $this->input->post('class_id');
                        $data['section_id'] = $this->input->post('section_id');

                        $data['search_text'] = $this->input->post('search_text');
                        $resultlist          = $this->student_model->disablestudentByClassSection($class, $section);
                        $data['resultlist']  = $resultlist;
                        $title               = $this->classsection_model->getDetailbyClassSection($data['class_id'], $data['section_id']);
                        $data['title']       = 'Student Details for ' . $title['class'] . "(" . $title['section'] . ")";
                    }
                } else if ($search == 'search_full') {
                    $data['searchby'] = "text";

                    $data['search_text'] = trim($this->input->post('search_text'));
                    $resultlist          = $this->student_model->disablestudentFullText($search_text);

                    $data['resultlist'] = $resultlist;
                    $data['title']      = 'Search Details: ' . $data['search_text'];
                }
            }
        }

        $disable_reason = $this->disable_reason_model->get();

        foreach ($disable_reason as $key => $value) {
            $id               = $value['id'];
            $reason_list[$id] = $value;
        }

        $data['disable_reason'] = $reason_list;

        $this->load->view("layout/header", $data);
        $this->load->view("student/disablestudents", $data);
        $this->load->view("layout/footer", $data);
    }

    public function disablestudent($id)
    {

        $data = array('is_active' => "no", 'disable_at' => date("Y-m-d"));
        $this->student_model->disableStudent($id, $data);
        redirect("student/view/" . $id);
    }

    public function enablestudent($id)
    {

        $data = array('is_active' => "yes");
        
        $this->student_model->disableStudent($id, $data);
        echo "0";
        //redirect("student/view/" . $id);
    }

    public function savemulticlass()
    {

        $student_id       = '';
        $message          = "";
        $duplicate_record = 0;
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student_id', $this->lang->line('student_id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('row_count[]', 'row_count[]', 'trim|required|xss_clean');

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $total_rows = $this->input->post('row_count[]');
            foreach ($total_rows as $key_rowcount => $row_count) {

                $this->form_validation->set_rules('class_id_' . $row_count, $this->lang->line('class'), 'trim|required|xss_clean');

                $this->form_validation->set_rules('section_id_' . $row_count, $this->lang->line('section'), 'trim|required|xss_clean');
            }
        }

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_id'  => form_error('student_id'),
                'row_count[]' => form_error('row_count[]'),
            );

            if ($this->input->server('REQUEST_METHOD') == 'POST') {
                $total_rows = $this->input->post('row_count[]');
                foreach ($total_rows as $key_rowcount => $row_count) {

                    $msg['class_id_' . $row_count]   = form_error('class_id_' . $row_count);
                    $msg['section_id_' . $row_count] = form_error('section_id_' . $row_count);
                }
            }
            if (!empty($msg)) {
                $message = $this->lang->line('something_went_wrong'); 
            }

            $array = array('status' => '0', 'error' => $msg, 'message' => $message);
        } else {

            $rowcount            = $this->input->post('row_count[]');
            $class_section_array = array();
            $duplicate_array     = array();
            foreach ($rowcount as $key_rowcount => $value_rowcount) {

                $array = array(
                    'class_id'   => $this->input->post('class_id_' . $value_rowcount),
                    'session_id' => $this->setting_model->getCurrentSession(),
                    'student_id' => $this->input->post('student_id'),
                    'section_id' => $this->input->post('section_id_' . $value_rowcount),
                );

                $class_section_array[] = $array;
                $duplicate_array[]     = $this->input->post('class_id_' . $value_rowcount) . "-" . $this->input->post('section_id_' . $value_rowcount);
            }

            foreach (array_count_values($duplicate_array) as $val => $c) {

                if ($c > 1) {
                    $duplicate_record = 1;
                    break;
                }
            }
            if ($duplicate_record) {

                $array = array('status' => 0, 'error' => '', 'message' => $this->lang->line('duplicate_entry'));
            } else {
                $this->studentsession_model->add($class_section_array, $this->input->post('student_id'));

                $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message'));
            }
        }
        echo json_encode($array);
    }

    public function disable_reason()
    {

        $student_id = '';
        $this->form_validation->set_rules('reason', $this->lang->line('reason'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('note', $this->lang->line('note'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'reason' => form_error('reason'),
                // 'note'   => form_error('note'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            $data = array(
                'dis_reason' => $this->input->post('reason'),
                'dis_note'   => $this->input->post('note'),
                'id'         => $this->input->post('student_id'),
                'is_active'  => 'no',
            );

            $this->student_model->add($data);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function ajax_delete()
    {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('student[]', $this->lang->line('student'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student[]' => form_error('student[]'),
            );
            $array = array('status' => 0, 'error' => $msg, 'message' => '');
        } else 
        {
            $students = $this->input->post('student');

            foreach ($students as $student_key => $student_value) {

            }

            $this->student_model->bulkdelete($students);

            $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('delete_message'));
        }
        echo json_encode($array);
    }




























































    public function student_incident_list()
    {
        //echo "<pre>"; print_r($this->session); echo "<pre>";die;
        // if (!$this->rbac->hasPrivilege('student', 'can_view')) {
        //     access_denied();
        // }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/student_incident_list');
        $student_incident_result      = $this->student_model->student_incident_get();
        //print_r($student_result); exit;
        $data['title']           = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['student_incident_result']  = $student_incident_result;

        $userdata = $this->customlib->getUserData();
        $carray   = array();

            

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentIncidentList', $data);
            $this->load->view('layout/footer', $data);
    }



























































































































    public function student_incident_create()
    {
       
        if (!$this->rbac->hasPrivilege('student_incident', 'can_add')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/student_incident_list');

        $session            = $this->setting_model->getCurrentSession();
        $data['title']      = 'Exam Schedule';
        $data['subject_id'] = "";
        $data['class_id']   = "";
        $data['section_id'] = "";
        $exam               = $this->exam_model->get();
        $class              = $this->class_model->get('', $classteacher = 'yes');
        $data['examlist']   = $exam;
        $data['classlist']  = $class;
        $userdata           = $this->customlib->getUserData();
        $staff                   = $this->staff_model->getStaffbyrole(2);
        $data['staff']           = $staff;
        $data['subject']         = array();
        $feecategory             = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('staff_name', 'Staff Member Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_time_incident', 'Date & Time of incident', 'trim|required|xss_clean');
        $this->form_validation->set_rules('location_incident', 'Location of incident', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_recorded', 'Date Recorded', 'trim|required|xss_clean');
        $this->form_validation->set_rules('desc_incident', 'Description of the incident', 'trim|required|xss_clean');
        $this->form_validation->set_rules('people_name', 'Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('people_phone', 'Phone', 'trim|required|xss_clean');
        $this->form_validation->set_rules('read_by', 'Read By', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_received', 'Date Received', 'trim|required|xss_clean');
        $this->form_validation->set_rules('planned_action', 'Action Planned', 'trim|required|xss_clean');
        $this->form_validation->set_rules('result', 'Result', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_incident', 'Date Incident', 'trim|required|xss_clean');

    
        
            //echo "hiii";
        if ($this->form_validation->run() == false) {
            //echo "hiii"; exit;
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentIncidentCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            // print_r($_POST); exit;
            $data_insert = array(
                'staff_name'           => $this->input->post('staff_name'),
                'date_time_incident'                 => $this->input->post('date_time_incident'),
                'location_incident'               => $this->input->post('location_incident'),
                'date_recorded'                => $this->input->post('date_recorded'),
                'desc_incident'         => $this->input->post('desc_incident'),
                'people_name'             => $this->input->post('people_name'),
                'people_phone'                => $this->input->post('people_phone'),
                'people_name_2'     => $this->input->post('people_name_2'),
                'people_phone_2'     => $this->input->post('people_phone_2'),
                'witness_name'     => $this->input->post('witness_name'),
                'witness_phone'     => $this->input->post('witness_phone'),
                'witness_name_2'     => $this->input->post('witness_name_2'),
                'witness_phone_2'     => $this->input->post('witness_phone_2'),
                'witness_phone_3'     => $this->input->post('witness_phone_3'),
                'witness_phone_4'     => $this->input->post('witness_phone_4'),
                'witness_name_3'     => $this->input->post('witness_name_3'),
                'witness_name_4'     => $this->input->post('witness_name_4'),
                'people_name_3'     => $this->input->post('people_name_3'),
                'people_name_4'     => $this->input->post('people_name_4'),
                'people_phone_3'     => $this->input->post('people_phone_3'),
                'people_phone_4'     => $this->input->post('people_phone_4'),
                'read_by'     => $this->input->post('read_by'),
                'planned_action'     => $this->input->post('planned_action'),
                'date_received'     => $this->input->post('date_received'),
                'result'     => $this->input->post('result'),
                'date_incident'     => $this->input->post('date_incident'),

                


            );
       
         
            $insert_id = $this->student_model->student_incident_add($data_insert);
            if($insert_id)
            {
                   // ✅ If teacher created the report — send emails to all admins
            if ($userdata['role_id'] == 2) { // assuming role_id 2 = Teacher
                $admin_users = $this->staff_model->getStaffbyrole(1); // assuming role_id 1 = Admin

                if (!empty($admin_users)) {
                    $subject = "New Student Incident Report Created";
                    $message = "
                        <p>Dear Admin,</p>
                        <p>A new student incident report has been submitted by <strong>{$userdata['name']}</strong>.</p>
                        <p><strong>Incident Details:</strong></p>
                        <ul>
                            <li><strong>Staff Name:</strong> {$data_insert['staff_name']}</li>
                            <li><strong>Date & Time:</strong> {$data_insert['date_time_incident']}</li>
                            <li><strong>Location:</strong> {$data_insert['location_incident']}</li>
                            <li><strong>Description:</strong> {$data_insert['desc_incident']}</li>
                        </ul>
                        <p>You can view the full report in the admin panel.</p>
                        <p>Regards,</p>
                    ";

                    foreach ($admin_users as $admin) {
                        if (!empty($admin['email'])) {
                            $this->mailer->send_mail($admin['email'], $subject, $message);
                        }
                    }
                }
                $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
                redirect('student/student_incident_create');
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentIncidentCreate', $data);
            $this->load->view('layout/footer', $data);
        }
    }
    }
























































































































    public function student_incident_edit($id)
    {
        if (!$this->rbac->hasPrivilege('student_incident', 'can_edit')) {
            access_denied();
        }
        $student_incident = $this->student_model->student_incident_get($id);
        
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/student_incident_list');

        $session            = $this->setting_model->getCurrentSession();
        $data['title']      = 'Exam Schedule';
        $data['subject_id'] = "";
        $data['class_id']   = "";
        $data['section_id'] = "";
        $exam               = $this->exam_model->get();
        $class              = $this->class_model->get('', $classteacher = 'yes');
        $data['examlist']   = $exam;
        $data['classlist']  = $class;
        $userdata           = $this->customlib->getUserData();
        // echo "hiii"; exit;
        $staff                   = $this->staff_model->getStaffbyrole(2);
        $data['staff']           = $staff;
        $data['subject']         = array();
        $feecategory             = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $data['student_incident'] = $student_incident;
        $this->form_validation->set_rules('staff_name', 'Staff Member Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_time_incident', 'Date & Time of incident', 'trim|required|xss_clean');
        $this->form_validation->set_rules('location_incident', 'Location of incident', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_recorded', 'Date Recorded', 'trim|required|xss_clean');
        $this->form_validation->set_rules('desc_incident', 'Description of the incident', 'trim|required|xss_clean');
        $this->form_validation->set_rules('people_name', 'Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('people_phone', 'Phone', 'trim|required|xss_clean');
        $this->form_validation->set_rules('read_by', 'Read By', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_received', 'Date Received', 'trim|required|xss_clean');
        $this->form_validation->set_rules('planned_action', 'Action Planned', 'trim|required|xss_clean');
        $this->form_validation->set_rules('result', 'Result', 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_incident', 'Date Incident', 'trim|required|xss_clean');
        
         // Decode previous comments
        $existing_comments = [];
        if (!empty($student_incident['comments'])) {
            $existing_comments = json_decode($student_incident['comments'], true);
        }
        // print_r($existing_comments);
        // exit;
        $data['incident'] = $student_incident;
        $data['comments'] = $existing_comments;

       
            //echo "hiii";
        if ($this->form_validation->run() == false) {
            //echo "hiii"; exit;
            $this->load->view('layout/header', $data);
            $this->load->view('student/studentIncidentEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            
            $data_insert = array(
                'id'                     => $this->input->post('student_incident_id'),
                'staff_name'           => $this->input->post('staff_name'),
                'date_time_incident'                 => $this->input->post('date_time_incident'),
                'location_incident'               => $this->input->post('location_incident'),
                'date_recorded'                => $this->input->post('date_recorded'),
                'desc_incident'         => $this->input->post('desc_incident'),
                'people_name'             => $this->input->post('people_name'),
                'people_phone'                => $this->input->post('people_phone'),
                'people_name_2'     => $this->input->post('people_name_2'),
                'people_phone_2'     => $this->input->post('people_phone_2'),
                'witness_name'     => $this->input->post('witness_name'),
                'witness_phone'     => $this->input->post('witness_phone'),
                'witness_name_2'     => $this->input->post('witness_name_2'),
                'witness_phone_2'     => $this->input->post('witness_phone_2'),
                'witness_phone_3'     => $this->input->post('witness_phone_3'),
                'witness_phone_4'     => $this->input->post('witness_phone_4'),
                'witness_name_3'     => $this->input->post('witness_name_3'),
                'witness_name_4'     => $this->input->post('witness_name_4'),
                'people_name_3'     => $this->input->post('people_name_3'),
                'people_name_4'     => $this->input->post('people_name_4'),
                'people_phone_3'     => $this->input->post('people_phone_3'),
                'people_phone_4'     => $this->input->post('people_phone_4'),
                'read_by'     => $this->input->post('read_by'),
                'planned_action'     => $this->input->post('planned_action'),
                'date_received'     => $this->input->post('date_received'),
                'result'     => $this->input->post('result'),
                'date_incident'     => $this->input->post('date_incident'),
            );
       
            if ($userdata['role_id'] == 2) { // assuming role_id 2 = Teacher
                $data_insert['status'] = 0;
            }
            else if($userdata['role_id'] == 7  || $userdata['role_id'] == 1){
                  // Handle comments for admin users
                if ($this->rbac->hasPrivilege('admin', 'can_edit')) {
                    $new_comment = trim($this->input->post('admin_comment'));
                
                    if (!empty($new_comment)) {
                        $data_insert['status'] = 1;
                        $comment_entry = [
                            'comment' => $new_comment,
                            'user' => $this->customlib->getAdminSessionUserName(), // or use session username
                            'datetime' => date('Y-m-d H:i:s')
                        ];
                        $existing_comments[] = $comment_entry;
                        $data_insert['comments'] = json_encode($existing_comments);
                    }
                }
            }
           

            $insert_id = $this->student_model->student_incident_add($data_insert);
            if($insert_id)
            {
                $this->session->set_flashdata('msg', '<div student="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
                redirect('student/student_incident_list');
            }

            $this->load->view('layout/header', $data);
            $this->load->view('student/studentIncidentEdit', $data);
            $this->load->view('layout/footer', $data);
     
        }
    }




























































    public function student_waiting_list()
    {
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/student_waiting_list');
        $student_waiting_result      = $this->student_model->student_waiting_get();
        //print_r($student_incident_result); exit;
        $data['title']           = 'Student Search';
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['fields']          = $this->customfield_model->get_custom_fields('students', 1);
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['student_waiting_result']  = $student_waiting_result;

        $userdata = $this->customlib->getUserData();
        $carray   = array();
        $this->load->view('layout/header', $data);
        $this->load->view('student/studentWaitingList', $data);
        $this->load->view('layout/footer', $data);
    }
    public function update_waiting_status($id)
    {
        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'student/student_waiting_list');
        $this->student_model->update_waiting_status($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> Student status Confirmed !');
        redirect('student/student_waiting_list');
    }
    public function delete_incident($id)
    {
        $this->student_model->remove_incident($id);
        $this->session->set_flashdata('msg', '<i class="fa fa-check-square-o" aria-hidden="true"></i> ' . $this->lang->line('delete_message') . '');
        redirect('student/student_incident_list');
    }


    public function getFamilyData(){
        $family_number = $this->input->get('family_no');
        $student_data      = $this->student_model->get_student_family_data($family_number);
        $family_count      = $this->student_model->get_family_count($family_number);
        // print_r($family_count);
        // exit;
        $output_array = array();
        if($student_data){
            $output_array = [
                'guardian_name' => $student_data['guardian_name'],
                'guardian_relation' => $student_data['guardian_relation'],
                'guardian_phone' => $student_data['guardian_phone'],
                'guardian_email' => $student_data['guardian_email'],
                'guardian_name_2' => $student_data['guardian_name_2'],
                'guardian_relation_2' => $student_data['guardian_relation_2'],
                'guardian_phone_2' => $student_data['guardian_phone_2'],
                'guardian_email_2' => $student_data['guardian_email_2'],
                'family_count'=>$family_count
            ];
        }
        else{
            $output_array = [
                'guardian_name' => null,
                'guardian_relation' => null,
                'guardian_phone' =>null,
                'guardian_email' => null,
                'guardian_name_2' => null,
                'guardian_relation_2' => null,
                'guardian_phone_2' => null,
                'guardian_email_2' =>null,
                'family_count'=>$family_count
            ];
        }
        echo json_encode($output_array);
        // print_r($student_data);
        // exit;
    }




    public function getWitnessData(){
        $incident_id = $this->input->get('incident_id');
        $witness_data      = $this->student_model->student_incident_get_witness($incident_id);
        $output_array = array();
        if($witness_data){
            $output_array = [
                'witness_name' => $witness_data['witness_name'],
                'witness_phone' => $witness_data['witness_phone'],
                'witness_name_2' => $witness_data['witness_name_2'],
                'witness_phone_2' => $witness_data['witness_phone_2'],
                'witness_name_3' => $witness_data['witness_name_3'],
                'witness_phone_3' => $witness_data['witness_phone_3'],
                'witness_name_4' => $witness_data['witness_name_4'],
                'witness_phone_4' => $witness_data['witness_phone_4'],
            ];
        }
        else{
            $output_array = [
                'witness_name' => null,
                'witness_phone' => null,
                'witness_name_2' => null,
                'witness_phone_2' => null,
                'witness_name_3' => null,
                'witness_phone_3' => null,
                'witness_name_4' => null,
                'witness_phone_4' => null,
            ];
        }
        echo json_encode($output_array);
        // print_r($student_data);
        // exit;
    }


    public function studentprogressreport()
    {

        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_progress_report');
        $data['title']           = 'Student Progress Report';
        $student                   = $this->student_model->get();
        $data['studentlist']       = $student;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $userdata                = $this->customlib->getUserData();
        $sarray                  = array();

        if (!empty($data["studentlist"])) {
            foreach ($data["studentlist"] as $skey => $svalue) {

                $sarray[] = $svalue["id"];
            }
        }

        $teacherid       = $this->customlib->getStaffID();
        $role = $this->staffroles_model->getStaffRoles($teacherid);
        $role_id = $role[0]->role_id;

     
        $student_id   = $this->input->post("student_id");
        $filter_date = $this->input->post("filter_date"); // ✅ New date input
   
        $this->form_validation->set_rules('student_id', $this->lang->line('student'), 'trim|xss_clean');
        $this->form_validation->set_rules('filter_date', 'Date', 'trim|xss_clean');
  
        if ($this->form_validation->run() == false) {
            if($role_id == 7){
                $resultlist         = $this->student_model->studentProgressReportDetails($sarray);
            }
            else{
                $resultlist         = $this->student_model->studentProgressReportDetails($sarray,$teacherid);
            }
            $data["resultlist"] =  $resultlist;
         
        } else {
             // ✅ Handle filtering logic
            if ($student_id && $filter_date) {
                if ($role_id == 7) {
                    $resultlist = $this->student_model->searchStudentProgressReportDetailsByDate($student_id, $filter_date);
                } else {
                    $resultlist = $this->student_model->searchStudentProgressReportDetailsByDate($student_id, $filter_date, $teacherid);
                }
            } elseif ($student_id) {
                if ($role_id == 7) {
                    $resultlist = $this->student_model->searchStudentProgressReportDetails($student_id);
                } else {
                    $resultlist = $this->student_model->searchStudentProgressReportDetails($student_id, $teacherid);
                }
            } elseif ($filter_date) {
              
                if ($role_id == 7) {
                    $resultlist = $this->student_model->searchStudentProgressReportDetailsByDate(null, $filter_date);
                } else {
                    $resultlist = $this->student_model->searchStudentProgressReportDetailsByDate(null, $filter_date, $teacherid);
                }
            } else {
                if ($role_id == 7) {
                    $resultlist = $this->student_model->studentProgressReportDetails($sarray);
                } else {
                    $resultlist = $this->student_model->studentProgressReportDetails($sarray, $teacherid);
                }
            }

            // if($student_id){
            //     if($role_id == 7){
            //         $resultlist         = $this->student_model->searchStudentProgressReportDetails($student_id);
            //     }
            //     else{
            //         $resultlist         = $this->student_model->searchStudentProgressReportDetails($student_id, $teacherid);
            //     }
            // }
            // else{
            //     if($role_id == 7){
            //         $resultlist         = $this->student_model->studentProgressReportDetails($sarray);
            //     }
            //     else{
            //         $resultlist         = $this->student_model->studentProgressReportDetails($sarray,$teacherid);
            //     }
            // }
            $data["resultlist"] = $resultlist;
            $data["filter_date"] = $filter_date;
        }

        $this->load->view("layout/header", $data);
        $this->load->view("student/progressReport", $data);
        $this->load->view("layout/footer", $data);
    }



     public function student_progress_status_report()
    {

        if (!$this->rbac->hasPrivilege('student_progress_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/student_information');
        $this->session->set_userdata('subsub_menu', 'Reports/student_information/student_progress_status_report');
        $data['title'] = 'Student Progress Status Report';

        // ✅ Get all students
        $studentlist = $this->student_model->get();
      
      

        $data['studentlist'] = $studentlist;
        $data['sch_setting'] = $this->sch_setting_detail;

        $teacherid = $this->customlib->getStaffID();
        $role = $this->staffroles_model->getStaffRoles($teacherid);
        $role_id = $role[0]->role_id;

        // ✅ Fetch all progress records (depending on role)
        if ($role_id == 7) {
            $progressRecords = $this->student_model->getAllStudentProgressRecords();
        } else {
            $progressRecords = $this->student_model->getAllStudentProgressRecords($teacherid);
        }

        // Convert progress records into an associative array by student_id for fast lookup
        $progressMap = [];
        foreach ($progressRecords as $record) {
            $student_id = $record['student_id'];
            // Format date as d-m-Y
            $formatted_date = !empty($record['created_at']) ? date("d-m-Y", strtotime($record['created_at'])) : '';
            $month_year = !empty($record['month_year']) ? date("F-Y", strtotime($record['month_year'])) : ''; // assuming stored as Y-m format
            $teacher_name = htmlspecialchars($record['teacher_name'] ?? $record['staff_name'] ?? 'Unknown'); // adjust field name as needed

            $progressMap[$student_id] = [
                'status' => '<span class="badge badge-success">Created</span>',
                'date' => $formatted_date,
                'month_year' => $month_year,
                'teacher_name' => $teacher_name
            ];
        }
    
        // Convert progress records to array of student_ids
        // $progressStudentIds = array_column($progressRecords, 'student_id');

        // ✅ Build table-ready result list
        // Build table-ready result list
        $statusList = [];
        foreach ($studentlist as $student) {
            $student_id = $student['id'];

            if (isset($progressMap[$student_id])) {
                // Student has progress record
                $details = $progressMap[$student_id];
                $statusList[] = [
                    'id' => $student_id,
                    'student_name' => htmlspecialchars($student['firstname'] . ' ' . $student['lastname']),
                    'class' => isset($student['class']) ? htmlspecialchars($student['class']) : '',
                    'section' => isset($student['section']) ? htmlspecialchars($student['section']) : '',
                    'status' => $details['status'],
                    'date' => $details['date'],
                    'month_year' => $details['month_year'],
                    'teacher_name' => $details['teacher_name']
                ];
            } else {
                // No progress record
                $statusList[] = [
                    'id' => $student_id,
                    'student_name' => htmlspecialchars($student['firstname'] . ' ' . $student['lastname']),
                    'class' => isset($student['class']) ? htmlspecialchars($student['class']) : '',
                    'section' => isset($student['section']) ? htmlspecialchars($student['section']) : '',
                    'status' => '<span class="badge badge-danger">Not Created</span>',
                    'date' => '',
                    'month_year' => '',
                    'teacher_name' => ''
                ];
            }
        }

     
        $data['statusList'] = $statusList;

        $this->load->view('layout/header', $data);
        $this->load->view('student/progressStatusReport', $data);
        $this->load->view('layout/footer', $data);
    }



}
