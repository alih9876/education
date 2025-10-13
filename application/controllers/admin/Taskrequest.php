<?php

/**
 * 
 */
class Taskrequest extends Admin_Controller {

    function __construct() {
        parent::__construct();

        $this->config->load("payroll");

        $this->load->model("staff_model");
        $this->load->model("taskrequest_model");
        $this->contract_type = $this->config->item('contracttype');
        $this->marital_status = $this->config->item('marital_status');
        $this->staff_attendance = $this->config->item('staffattendance');
        $this->payroll_status = $this->config->item('payroll_status');
        $this->payment_mode = $this->config->item('payment_mode');
        $this->status = $this->config->item('status');
    }













    






















    function taskmanagement() {
        // if (!$this->rbac->hasPrivilege('approve_leave_request', 'can_view')) {
        //     access_denied();
        // }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/taskmanagament/taskmanagament');
        //print_r($_POST); exit;
        $id=NULL;
        if(isset($_POST['id']) && $_POST['id']!=NULL){
            $id = $_POST['id'];
        }
        $task_request = $this->taskrequest_model->task_request($id);

        $data["task_request"] = $task_request;

        //$LeaveTypes = $this->staff_model->getLeaveType();
        $userdata = $this->customlib->getUserData();

        //$data["leavetype"] = $LeaveTypes;
        $staffRole = $this->staff_model->getStaffRole();
        $data["staffrole"] = $staffRole;
        $data["status"] = $this->status;

        $this->load->view("layout/header", $data);
        $this->load->view("admin/staff/stafftaskmanagement", $data);
        $this->load->view("layout/footer", $data);
    }




































    function taskmanagementuser() {
        // if (!$this->rbac->hasPrivilege('approve_leave_request', 'can_view')) {
        //     access_denied();
        // }

        // $this->session->set_userdata('top_menu', 'HR');
            $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/taskmanagament/taskmanagament');
        //print_r($_POST); exit;
        $id=NULL;
        if(isset($_POST['id']) && $_POST['id']!=NULL){
            $id = $_POST['id'];
        }
        $task_request = $this->taskrequest_model->task_request($id);

        $data["task_request"] = $task_request;

        //$LeaveTypes = $this->staff_model->getLeaveType();
        $userdata = $this->customlib->getUserData();

        //$data["leavetype"] = $LeaveTypes;
        $staffRole = $this->staff_model->getStaffRole();
        $data["staffrole"] = $staffRole;
        $data["status"] = $this->status;

        $this->load->view("layout/header", $data);
        $this->load->view("admin/staff/stafftaskuser", $data);
        $this->load->view("layout/footer", $data);
    }
























    function countLeave($id) {
        $lid = $this->input->post("lid");
        $alloted_leavetype = $this->leaverequest_model->allotedLeaveType($id);
   
        $i = 0;
        $html = "<select  name='leave_type' id='leave_type' class='form-control'><option value=''>".$this->lang->line('select')."</option>";
        $data = array();
        if (!empty($alloted_leavetype[0]["alloted_leave"])) {
            foreach ($alloted_leavetype as $key => $value) {
                $count_leaves[] = $this->leaverequest_model->countLeavesData($id, $value["leave_type_id"]);
                $data[$i]['type'] = $value["type"];
                $data[$i]['id'] = $value["leave_type_id"];
                $data[$i]['alloted_leave'] = $value["alloted_leave"];
                $data[$i]['approve_leave'] = $count_leaves[$i]['approve_leave'];


                $i++;
            }

            foreach ($data as $dkey => $dvalue) {
                if (!empty($dvalue["alloted_leave"])) {
                    if ($lid == $dvalue["id"]) {
                        $a = "selected";
                    } else {
                        $a = "";
                    }
                   
                    if ($dvalue["alloted_leave"] == "") {

                        $available = $dvalue["approve_leave"];
                    } else {
                        $available = $dvalue["alloted_leave"] - $dvalue["approve_leave"];
                    }
                    if ($available > 0) {

                        $html .= "<option value=" . $dvalue["id"] . " $a>" . $dvalue["type"] . " (" . $available . ")" . "</option>";
                    }
                }
            }
        }
        $html .= "</select>";
        echo $html;
    }

    function leaveStatus() {
        if ((!$this->rbac->hasPrivilege('approve_leave_request', 'can_edit'))) {
            access_denied();
        }
        $leave_request_id = $this->input->post("leave_request_id");
        $status = $this->input->post("status");
        $adminRemark = $this->input->post("detailremark");
        $data = array('status' => $status, 'admin_remark' => $adminRemark);
        $this->leaverequest_model->changeLeaveStatus($data, $leave_request_id);
        $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        echo json_encode($array);
    }





































    function taskRecord() {

        $id = $this->input->post("id");
 
        $result = $this->taskrequest_model->task_request_edit($id);

        // $leave_from = date("m/d/Y", strtotime($result->leave_from));
        // $result->leavefrom = $leave_from;
        // $leave_to = date("m/d/Y", strtotime($result->leave_to));
        // $result->leaveto = $leave_to;
        // $result->days = $this->dateDifference($result->leave_from, $result->leave_to);
       
        echo json_encode($result);
    }




    function viewTaskNotes() {

        $task_id = $this->input->post("id");
        $main_result_array = array();
        $result = $this->taskrequest_model->get_notes_by_task_id($task_id);
        if(!empty($result)){
            foreach ($result as $key => $value) {
                $user_id = $value['created_by'];
                $getUser = $this->staff_model->get_name_by_id($user_id);
                if(!empty($getUser)){
                    $created_user_name = $getUser['name'].' '.$getUser['surname'];
                }
                $main_result_array[] =[
                    'note_content' => $value['notes'],
                    'created_by' => $created_user_name,
                    'created_datetime' => date('d-m-Y h:i:a',strtotime($value['created_at'])),
                ];
             
            }
        }
      
      
       
        echo json_encode($main_result_array);
    }

    




















    
    function dateDifference($date_1, $date_2, $differenceFormat = '%a') {
        $datetime1 = date_create($date_1);
        $datetime2 = date_create($date_2);

        $interval = date_diff($datetime1, $datetime2);

        return $interval->format($differenceFormat) + 1;
    }






























































    function addTask() {

        //print_r($_POST); exit;
        $role = $this->input->post("role");
        $empid = $this->input->post("empname");
        $deadline_date = $this->input->post("deadline_date");
        // $leavetype = $this->input->post("leave_type");

        $task_desc = $this->input->post("task_desc");
        //$remark = $this->input->post("remark");
        $status = $this->input->post("addstatus");
        $task_id = $this->input->post("task_id");
        $update=$this->input->post("task_update");

        $this->form_validation->set_rules('role', $this->lang->line('role'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('empname', $this->lang->line('name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('deadline_date', 'Deadline Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('task_desc', 'Task Description', 'trim|required|xss_clean');
        $this->form_validation->set_rules('task_update', 'Update', 'trim|required|xss_clean');
   

        if ($this->form_validation->run() == FALSE) {
          

            $msg = array(
                'role' => form_error('role'),
                'empname' => form_error('empname'),
                'deadline_date' => form_error('deadline_date'),
                'task_desc' => form_error('task_desc'),
                'task_update' => form_error('task_update'),
                //  'leave_type' => form_error('leave_type'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            if (!empty($task_id)) {


                $data = array(
                    'id' => $task_id,
                    'role_id' => $role,
                    'staff_id' => $empid,
                    'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    'task_desc' => $task_desc,
                    'task_update' => $update,
                    'status' => $status
                );
            } else {

                $data = array(
                    'role_id' => $role,
                    'staff_id' => $empid,
                    'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    'task_desc' => $task_desc,
                    'task_update' => $update,
                    'status' => $status
                );
            }


            $this->taskrequest_model->addTaskRequest($data);
                 // ✅ 2. Get assigned staff details
            $staff = $this->staff_model->get($empid);
            if (!empty($staff)) {

                $staff_email = $staff['email'];
                $staff_name = $staff['name'] . ' ' . $staff['surname'];

                // ✅ 3. Prepare email content
                $subject = "New Task Assigned - " . $this->sch_setting[0]['name'];
                $body = "<p>Dear <b>{$staff_name}</b>,</p>
                         <p>You have been assigned a new task:</p>
                         <p><b>Task:</b> {$task_desc}</p>
                         <p><b>Deadline:</b> " . date('d M Y', strtotime($deadline_date)) . "</p>
                         <p><b>Status:</b> {$status}</p>
                         <p>Kindly review and update progress accordingly.</p>
                         <br>
                         <p>Regards,</p>";

                // ✅ 4. Send email using Mailer library
                $this->load->library('mailer');
                // $mail_status = $this->mailer->send_mail($staff_email, $subject, $body);
                $mail_status = $this->mailer->send_mail('ali.750hz@gmail.com', $subject, $body);
                print_r($mail_status);
                exit;
            }
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }





        function editTask() {

        //print_r($_POST); exit;
        $role = $this->input->post("edit_role");
        $empid = $this->input->post("edit_empname");
        $deadline_date = $this->input->post("edit_deadline_date");
        // $leavetype = $this->input->post("leave_type");

        $task_desc = $this->input->post("edit_task_desc");
        //$remark = $this->input->post("remark");
        $status = $this->input->post("editstatus");
        $task_id = $this->input->post("edit_task_id");
        $update=$this->input->post("edit_task_update");

        $this->form_validation->set_rules('edit_role', $this->lang->line('role'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('edit_empname', $this->lang->line('name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('edit_deadline_date', 'Deadline Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('edit_task_desc', 'Task Description', 'trim|required|xss_clean');
        $this->form_validation->set_rules('edit_task_update', 'Update', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('leavedates', $this->lang->line('leave_from_date'), 'trim|required|xss_clean');
        //  $this->form_validation->set_rules('leave_type', $this->lang->line('leave') . " " . $this->lang->line('type') , 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
          

            $msg = array(
                'role' => form_error('edit_role'),
                'empname' => form_error('edit_empname'),
                'deadline_date' => form_error('edit_deadline_date'),
                'task_desc' => form_error('edit_task_desc'),
                'task_update' => form_error('edit_task_update'),
                //  'leave_type' => form_error('leave_type'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            if (!empty($task_id)) {


                $data = array(
                    'id' => $task_id,
                    'role_id' => $role,
                    'staff_id' => $empid,
                    'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    'task_desc' => $task_desc,
                    'task_update' => $update,
                    'status' => $status
                );
            } else {

                $data = array(
                    'role_id' => $role,
                    'staff_id' => $empid,
                    'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    'task_desc' => $task_desc,
                    'task_update' => $update,
                    'status' => $status
                );
            }


            $this->taskrequest_model->addTaskRequest($data);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }










































    function addTask1() {

        //print_r($_POST); exit;
        $role = $this->input->post("role1");
        $empid = $this->input->post("empname1");
        $deadline_date = $this->input->post("deadline_date1");
        // $leavetype = $this->input->post("leave_type");

        $task_desc = $this->input->post("task_desc1");
        $update = $this->input->post("task_update");

       
        
        //$remark = $this->input->post("remark");
        $status = $this->input->post("addstatus1");
        $task_id = $this->input->post("task_id");

        // $this->form_validation->set_rules('role', $this->lang->line('role'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('empname', $this->lang->line('name'), 'trim|required|xss_clean');
        // $this->form_validation->set_rules('deadline_date', 'Deadline Date', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('task_desc', 'Task Description', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('leavedates', $this->lang->line('leave_from_date'), 'trim|required|xss_clean');
        //  $this->form_validation->set_rules('leave_type', $this->lang->line('leave') . " " . $this->lang->line('type') , 'trim|required|xss_clean');
        $this->form_validation->set_rules('task_update', "Update", 'trim|required|xss_clean');


        if ($this->form_validation->run() == FALSE) {
          

            $msg = array(
                // 'role' => form_error('role'),
                // 'empname' => form_error('empname'),
                // 'deadline_date' => form_error('deadline_date'),
                // 'task_desc' => form_error('task_desc'),
                //  'leave_type' => form_error('leave_type'),
                'task_update' => form_error('task_update'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {

            if (!empty($task_id)) {


                $data = array(
                    'id' => $task_id,
                    'role_id' => $role,
                    'staff_id' => $empid,
                    'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    'task_desc' => $task_desc,
                    'task_update' => $update,
                    'status' => $status
                );
            } else {

                $data = array(
                    'role_id' => $role,
                    'staff_id' => $empid,
                    'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    'task_desc' => $task_desc,
                    'task_update' => $update,
                    'status' => $status
                );
            }


            // var_dump($update);
            // exit("Hiiii");
            $this->taskrequest_model->addTaskRequest($data);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }












































    function updateStatus() {

        $status = $this->input->post("addstatus");
        $task_id = $this->input->post("task_id");

            if (!empty($task_id)) {


                $data = array(
                    'id' => $task_id,
                    // 'role_id' => $role,
                    // 'staff_id' => $empid,
                    // 'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    // 'task_desc' => $task_desc,
                    'status' => $status
                );
            } else {

                $data = array(
                    // 'role_id' => $role,
                    // 'staff_id' => $empid,
                    // 'deadline_date' => date('Y-m-d', strtotime($deadline_date)),
                    // 'task_desc' => $task_desc,
                    'status' => $status
                );
            }


            $this->taskrequest_model->addTaskRequest($data);
            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        // }

        echo json_encode($array);
    }





    

    function addTaskNote() {

      
      
        $task_id = $this->input->post("note_task_id");
        $content = $this->input->post("note_content");
        
        $userdata = $this->customlib->getUserData();
        $role_id = $userdata["role_id"];
        $user_id = $userdata["id"];
        $name = $userdata["name"].' '.$userdata["surname"];

        $this->form_validation->set_rules('note_content', "Note Content", 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
          

            $msg = array(
                'note_content' => form_error('note_content'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
         
            $data = array(
                'task_id' => $task_id,
                'notes' => $content,
                'created_at' => date ("Y-m-d H:i:s"),
                'created_by' => $user_id,
            );
        
                $this->taskrequest_model->addTaskNoteRequest($data);
                $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
            // }
    
        
        }
        echo json_encode($array);
    }












































    public function add_staff_leave() {


        $userdata = $this->customlib->getUserData();
        $applied_date = $this->input->post("applieddate");
        $leavetype = $this->input->post("leave_type");

        $reason = $this->input->post("reason");
        $remark = '';
        $status = 'pending';
        $request_id = $this->input->post("leaverequestid");


        $this->form_validation->set_rules('applieddate', $this->lang->line('applied_date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('leavedates', $this->lang->line('leave_from_date'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('leave_type', $this->lang->line('available')." ".$this->lang->line('leave'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {


            $msg = array(
                'applieddate' => form_error('applieddate'),
                'leavedates' => form_error('leavedates'),
                'leave_type' => form_error('leave_type'),
            );

            $array = array('status' => 'fail', 'error' => $msg, 'message' => '');
        } else {
            $a = $this->input->post("leavedates");
            $b = explode('-', trim($a));

            $leavefrom = date("Y-m-d", strtotime($b[0]));
            $leaveto = date("Y-m-d", strtotime($b[1]));

            $staff_id = $userdata["id"];
            if (isset($_FILES["userfile"]) && !empty($_FILES['userfile']['name'])) {
                $uploaddir = './uploads/staff_documents/' . $staff_id . '/';
                if (!is_dir($uploaddir) && !mkdir($uploaddir)) {
                    die("Error creating folder $uploaddir");
                }
                $fileInfo = pathinfo($_FILES["userfile"]["name"]);
                $document = basename($_FILES['userfile']['name']);
                $img_name = $uploaddir . basename($_FILES['userfile']['name']);
                move_uploaded_file($_FILES["userfile"]["tmp_name"], $img_name);
            } else {

                $document = $this->input->post("filename");
            }

            $applied_by = $this->customlib->getAdminSessionUserName();
            $leave_days = $this->dateDifference($leavefrom, $leaveto);
            if (!empty($request_id)) {


                $data = array('id' => $request_id,
                    'staff_id' => $staff_id,
                    'date' => date('Y-m-d', $this->customlib->datetostrtotime($applied_date)),
                    'leave_type_id' => $leavetype,
                    'leave_days' => $leave_days,
                    'leave_from' => $leavefrom,
                    'leave_to' => $leaveto, 'employee_remark' => $reason, 'status' => $status, 'admin_remark' => $remark, 'applied_by' => $applied_by, 'document_file' => $document);
            } else {

                $data = array('staff_id' => $staff_id, 'date' => date("Y-m-d", strtotime($applied_date)), 'leave_days' => $leave_days, 'leave_type_id' => $leavetype, 'leave_from' => $leavefrom, 'leave_to' => $leaveto, 'employee_remark' => $reason, 'status' => $status, 'admin_remark' => $remark, 'applied_by' => $applied_by, 'document_file' => $document);
            }


            $this->leaverequest_model->addLeaveRequest($data);

            $array = array('status' => 'success', 'error' => '', 'message' => $this->lang->line('success_message'));
        }
        echo json_encode($array);
    }

    public function test() {

        $data = Array
            (
            "staff_id" => 5,
            "date" => '2018-06-25',
            "leave_days" => 1,
            "leave_type_id" => 5,
            "leave_from" => '2018-06-25',
            "leave_to" => '2018-06-25',
            "employee_remark" => 'safsdf',
            "status" => 'pending',
            "admin_remark" => '',
            "applied_by" => 'admin',
            "document_file" => '',
        );

        $this->db->insert("staff_leave_request", $data);
    }

    
    function taskdelete($id) {
        $this->taskrequest_model->taskdelete($id);
        redirect('admin/taskrequest/taskmanagement');
    }

}

?>