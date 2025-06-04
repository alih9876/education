

<?php
if (!isset($user_type_id)) {
    $user_type_id = "Teacher"; // default value
}
?>

<style type="text/css">
    .radio {
        padding-left: 20px; }
    .radio label {
        display: inline-block;
        vertical-align: middle;
        position: relative;
        padding-left: 5px; }
    .radio label::before {
        content: "";
        display: inline-block;
        position: absolute;
        width: 17px;
        height: 17px;
        left: 0;
        margin-left: -20px;
        border: 1px solid #cccccc;
        border-radius: 50%;
        background-color: #fff;
        -webkit-transition: border 0.15s ease-in-out;
        -o-transition: border 0.15s ease-in-out;
        transition: border 0.15s ease-in-out; }
    .radio label::after {
        display: inline-block;
        position: absolute;
        content: " ";
        width: 11px;
        height: 11px;
        left: 3px;
        top: 3px;
        margin-left: -20px;
        border-radius: 50%;
        background-color: #555555;
        -webkit-transform: scale(0, 0);
        -ms-transform: scale(0, 0);
        -o-transform: scale(0, 0);
        transform: scale(0, 0);
        -webkit-transition: -webkit-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        -moz-transition: -moz-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        -o-transition: -o-transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33);
        transition: transform 0.1s cubic-bezier(0.8, -0.33, 0.2, 1.33); }
    .radio input[type="radio"] {
        opacity: 0;
        z-index: 1; }
    .radio input[type="radio"]:focus + label::before {
        outline: thin dotted;
        outline: 5px auto -webkit-focus-ring-color;
        outline-offset: -2px; }
    .radio input[type="radio"]:checked + label::after {
        -webkit-transform: scale(1, 1);
        -ms-transform: scale(1, 1);
        -o-transform: scale(1, 1);
        transform: scale(1, 1); }
    .radio input[type="radio"]:disabled + label {
        opacity: 0.65; }
    .radio input[type="radio"]:disabled + label::before {
        cursor: not-allowed; }
    .radio.radio-inline {
        margin-top: 0; }
    .radio-primary input[type="radio"] + label::after {
        background-color: #337ab7; }
    .radio-primary input[type="radio"]:checked + label::before {
        border-color: #337ab7; }
    .radio-primary input[type="radio"]:checked + label::after {
        background-color: #337ab7; }
    .radio-danger input[type="radio"] + label::after {
        background-color: #d9534f; }
    .radio-danger input[type="radio"]:checked + label::before {
        border-color: #d9534f; }
    .radio-danger input[type="radio"]:checked + label::after {
        background-color: #d9534f; }
    .radio-info input[type="radio"] + label::after {
        background-color: #5bc0de; }
    .radio-info input[type="radio"]:checked + label::before {
        border-color: #5bc0de; }
    .radio-info input[type="radio"]:checked + label::after {
        background-color: #5bc0de;}
    @media (max-width:767px){
        .radio.radio-inline {display: inherit;}
    }    
</style>

<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1><i class="fa fa-sitemap"></i> <?php echo $this->lang->line('human_resource'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <!-- <div class="box-header ptbnull"></div> -->

                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <form id='form1' action="<?php echo site_url('admin/staffattendance/index') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                        <div class="flash_message">
<?php if ($this->session->flashdata('msg')) {?>
<?php echo $this->session->flashdata('msg') ?>
<?php }?>
                                        </div>
                            <div class="row">
                            <?php echo $this->customlib->getCSRF(); 
                            if(isset($_SESSION['admin']['roles']['Teacher'])){
                            ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('role'); ?></label>

                                        <select autofocus="" id="class_id" name="user_id" class="form-control" >
                                            <option value="Teacher">Teacher</option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                            <?php
                            }else{
                            ?> 
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('role'); ?></label>

                                        <select autofocus="" id="class_id" name="user_id" class="form-control" >
                                            <!-- <option value="select"><?php echo $this->lang->line('select'); ?></option> -->
                                            <?php
                                            foreach ($classlist as $key => $class) {
                                                ?>
                                                <option value="<?php echo $class["type"] ?>"   <?php
                                                if ($class["type"] == $user_type_id) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php print_r($class["type"]) ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">
                                            <?php echo $this->lang->line('attendance'); ?>
                                            <?php echo $this->lang->line('date'); ?>
                                        </label>

                                           <?php  if(!isset($_SESSION['admin']['roles']['Teacher'])) { // ADMIN SUPER   ?>
                                                    <input  name="date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>"/>
                                            <?php } else {
                                          
                                                ?>
                                                    <input  name="date" placeholder="" type="text" class="form-control"  value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="readonly"/>
                                            <?php } ?>
                                     
                                            <!-- <input  name="date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>"/> -->
                                        <span class="text-danger"><?php echo form_error('date'); ?></span>
                                    </div>
                                </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                <button type="submit" name="search" value="search" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                              </div>  
                            </div>   
                            </div>
                        </div>

                    </form>
              
                <?php
                if (isset($resultlist)) {
                    // print_r($resultlist);exit;
                    ?>
                  <div class="box-header ptbnull"></div>  
                    
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-users"></i> <?php echo $this->lang->line('staff'); ?> <?php echo $this->lang->line('list'); ?></h3>
                            <div class="box-tools pull-right">
                            </div>
                        </div>
                        <div class="box-body">
                            <?php
                            if (!empty($resultlist)) {
                                $checked = "";
                                if (!isset($msg)) {
                                    if ($resultlist[0]['staff_attendance_type_id'] != "") {
                                        if ($resultlist[0]['staff_attendance_type_id'] != 5) {
                                            if(isset($_SESSION['admin']['roles']['Teacher'])){
                                            ?>
                                            <div class="alert alert-success"><?php echo "Attendance Already Marked"; ?></div>
                                            <?php } else{ ?>
                                                <div class="alert alert-success"><?php echo $this->lang->line('attendance_already_submitted_you_can_edit_record'); ?></div>
                                        <?php    }
                                        } else {
                                            if(isset($_SESSION['admin']['roles']['Teacher'])){
                                            $checked = "checked='checked'";
                                            ?>
                                                <div class="alert alert-success"><?php echo "Attendance Already Marked As Holiday"; ?></div>
                                            <?php
                                        } else {  ?>
                                            <div class="alert alert-warning"><?php echo $this->lang->line('attendance_already_submitted_as_holiday'); ?>. <?php echo $this->lang->line('you_can_edit_record'); ?></div>
                               <?php  }}
                                    }
                                } else {
                                    ?>
                                    <div class="alert alert-success"><?php echo $this->lang->line('attendance_saved_successfully'); ?></div>
                                    <?php
                                }
                                ?>
                                <form id="attendanceForm" action="<?php echo site_url('admin/staffattendance/index') ?>" method="post">
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <div class="mailbox-controls">
                                        <span class="button-checkbox">
                                            <!-- <button type="button" class="btn btn-sm btn-primary" data-color="primary"><?php echo $this->lang->line('mark_as_holiday'); ?></button> -->
                                            <input type="checkbox" id="checkbox1" class="hidden" name="holiday" value="checked" <?php echo $checked; ?>/>
                                        </span>
                                        <div class="pull-right">
                                        
                                            <?php if ($this->rbac->hasPrivilege('staff_attendance', 'can_add')) { ?>
                                                <?php  if (!empty($resultlist)) { 
                                                    if (!isset($msg)) {
                                                        if ($resultlist[0]['staff_attendance_type_id'] != "") {
                                                       
                                                            if ($resultlist[0]['staff_attendance_type_id'] != 5) {
                                                                if(isset($_SESSION['admin']['roles']['Teacher'])){
                                                        ?>           
                                                <!-- <button type="submit" name="search" value="saveattendence" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-save"></i> <?php echo $this->lang->line('save_attendance'); ?> </button> -->
                                            <?php } else{ ?>
                                                <button type="submit" name="search" value="saveattendence" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-save"></i> <?php echo $this->lang->line('save_attendance'); ?> </button>
                                     <?php   } }
                                            else{  ?>
                                                <button type="submit" name="search" value="saveattendence" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-save"></i> <?php echo $this->lang->line('save_attendance'); ?> </button>   
                                            
                                        
                                       <?php }}
                                        else{ ?>
                                            <button type="submit" name="search" value="saveattendence" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-save"></i> <?php echo $this->lang->line('save_attendance'); ?> </button>   
                                         
                                  <?php     }
                                    }}} ?>
                                        </div>
                                    </div>
                                    <input type="hidden" name="user_id" value="<?php echo $user_type_id; ?>">
                                    <input type="hidden" name="section_id" value="">
                                    <input type="hidden" name="date" value="<?php echo $date; ?>">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped example">
                                            <thead>
                                                <tr>
                                                    <!-- <th>#</th> -->
                                                    <th><?php echo $this->lang->line('staff_id'); ?></th>
                                                    <th><?php echo $this->lang->line('name'); ?></th>
                                                    <th><?php echo $this->lang->line('role'); ?></th>
                                                       <?php  if(!isset($_SESSION['admin']['roles']['Teacher'])) {   ?>
                                                                <th><?php echo $this->lang->line('attendance'); ?></th>
                                                        <?php  } ?>

                                                    <?php  if(!isset($_SESSION['admin']['roles']['Teacher'])) {   ?>
                                                        <th><?php echo $this->lang->line('Update Attendance'); ?></th>
                                                    <?php } else{  ?>
                                                        <th><?php echo $this->lang->line('Attendance'); ?></th>
                                                    <?php   } ?>

                                                    <!-- <th><?php echo $this->lang->line('time'); ?></th> -->
                                                    <?php  if(isset($_SESSION['admin']['roles']['Teacher'])) {   ?>
                                                    <th><?php echo 'Att Time'; ?></th>
                                                    <?php } ?>
                                                    <th><?php echo 'Time'; ?></th>
                                                    <th><?php echo $this->lang->line('note'); ?></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $row_count = 1;
                                                $previous_staff_id = null;
                                                foreach ($resultlist as $key => $value) {
                                                    $is_checkout_row = $value['staff_attendance_type_id'] == 7;
                                                    $is_new_staff = $previous_staff_id !== $value['staff_id'];
                                                    $akey = $key;
                                                    $attendendence_id = 0;
                                                    $attendendence_ids = array();
                                                    ?>
                                                    <tr>
                                                     
                                                            <input type="hidden" name="student_session[]" value="<?php echo $value['staff_id']; ?>">
                                                            <?php 
                                                            if(!$is_checkout_row){
                                                                    
                                                                    $attendendence_id = $value["id"];
                                                                 
                                                            }
                                                            else{
                                                           
                                                                $attendendence_id = $value["id"];
                                                            }
                                                             
                                                            ?>
                                                            
                                                            
                                                            <input  type="hidden" value="<?php echo $attendendence_id ?>"  name="attendendence_id<?php echo $value["staff_id"]; ?>">
                                                            <input type="hidden" name="attendance_ids[<?php echo $value['staff_id']; ?>][]" value="<?php echo $attendendence_id; ?>">
                                                          
                                                               <?php 
                                                            if($is_checkout_row){
                                                                continue;
                                                            }
                                                                ?>
                                                        <!-- <td>
                                                        </td> -->
                                                        <td>
                                                            <?php echo $value['employee_id']; ?>
                                                        </td>
                                                        <td>
                                                            <!-- <?php echo $value['name'] . " " . $value['surname']; ?> -->
                                                            <?php 
                                                                $name = $value['name'] . " " . $value['surname']; 
                                                                if (empty($value['staff_attendance_type_id'])) {
                                                                    echo "<span style='color:red;'>$name</span>";
                                                                } else {
                                                                    echo $name;
                                                                }
                                                            ?>
                                                        </td>
                                                        <td><?php echo $value['user_type']; ?></td>

                                                        <?php  if(!isset($_SESSION['admin']['roles']['Teacher'])) {   ?>
                                                                <td>
                                                                    <?php if (($value['date'] != 'xxx')) {
                                                                            if($value['attendance_date']){
                                                                                $datetime2 = new DateTime($value['attendance_date'], new DateTimeZone('UTC'));
                                                                                $datetime2->setTimezone(new DateTimeZone('Europe/London'));
                                                                                $datatime2Admin = $datetime2->format('H:i:s');
                                                                            }
                                                                            else{
                                                                                $datatime2Admin = null;
                                                                            }    
                                                                          ?>
                                                                            <?php if ($is_checkout_row) { //IS CHECKOUT ROW   
                                                                             ?> 
                                                                                
                                                                                <div>
                                                                                    <label for="attendencetype7; ?>">
                                                                                        <?php echo 'Checkout -'.$datatime2Admin; ?>
                                                                                    </label>
                                                                                </div>
                                                                            <?php }
                                                                             else {  // IS NORMAL ROW
                                                                                $c_edit_admin = 1;
                                                                                $count_edit_admin = 0;
                                                                                $isPresentOrLateEditAdmin = ($value['date'] == 'xxx');
                                                                                $has_record_edit_admin = !empty($value['staff_attendance_type_id']);
                                                                                if ($has_record_edit_admin) {
                                                                                $current_type_admin = array_search($value['staff_attendance_type_id'], array_column($attendencetypeslist, 'id'));
                                                                                if ($current_type_admin !== false) {
                                                                                    $type = $attendencetypeslist[$current_type_admin];
                                                                                    if ($type['key_value'] != "H" && $type['id'] != 7) {
                                                                                        ?>
                                                                                        <div>
                                                                                            <label for="attendencetype<?php echo $type['id'] ?>; ?>">
                                                                                                <?php echo $type['type'].' - '.$datatime2Admin; ?>
                                                                                            </label>
                                                                                            <?php
                                                                                                $checkCheckout=checkCheckoutEntry($value['staff_id'], $value['date']);
                                                                                            ?>
                                                                                            <?php if($checkCheckout){
                                                                                                if($checkCheckout['created_at']){
                                                                                                    $datetime3 = new DateTime($checkCheckout['created_at'], new DateTimeZone('UTC'));
                                                                                                    $datetime3->setTimezone(new DateTimeZone('Europe/London'));
                                                                                                    $datatime3Admin = $datetime3->format('H:i:s');
                                                                                                }
                                                                                                else{
                                                                                                    $datatime3Admin = null;
                                                                                                }   
                                                                                                ?>
                                                                                                <label for="attendencetype7; ?>">
                                                                                                <?php echo 'Checkout - '.$datatime3Admin; ?>
                                                                                                </label>
                                                                                            <?php } ?>
                                                                                        </div>
                                                                                        <?php
                                                                                        $count_edit_admin++;
                                                                                    }
                                                                                }
                                                                            }

                                                                            ?>
                                                                                
                                                                          <?php   }
                                                                } ?>
                                                                </td>
                                                        <?php  } ?>

                                                        
                                                        <td>
                                                            <?php if (($value['date'] == 'xxx')) {
                                                                // NEW RECORD ?>
                                                                        
                                                                        <?php
                                                                $c = 1;
                                                                $count = 0;

                                                                $isPresentOrLate = ($value['date'] == 'xxx');
                                                                foreach ($attendencetypeslist as $key => $type) {
                                                                    if ($type['key_value'] != "H") {
                                                                        $att_type = str_replace(" ", "_", strtolower($type['type']));
                                                                        $has_record = !empty($value['staff_attendance_type_id']);  // check if attendance is marked
                                                                    if ($has_record && ($att_type == "present" || $att_type == "late")) {
                                                                        $isPresentOrLate = in_array($value['staff_attendance_type_id'], [$attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id'], $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']]);
                                                                    }
                                                                        ?>
                                                                        <div class="radio radio-info radio-inline">
                                                                            <input 
                                                                                type="radio"
                                                                                class="attendance-radio"
                                                                                data-staff-id="<?php echo $value['staff_id']; ?>"
                                                                                id="attendencetype<?php echo $value['staff_id'] . "-" . $count; ?>"
                                                                                value="<?php echo $type['id']; ?>"
                                                                                name="attendencetype<?php echo $value['staff_id']; ?>"
                                                                                <?php 
                                                                                    // Check only if staff has a record
                                                                                    if ($has_record && $value['staff_attendance_type_id'] == $type['id']) {
                                                                                        echo "checked";
                                                                                    }
                                                                                    elseif (!$has_record && $att_type == "present" && $c == 1) {
                                                                                        echo "checked";
                                                                                    }
                                                                                ?>
                                                                                onchange="toggleCheckout(<?php echo $value['staff_id']; ?>, this.value, {'Present': '<?php echo $attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id']; ?>', 'Late': '<?php echo $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']; ?>'})"
                                                                            >
                                                                            <label for="attendencetype<?php echo $value['staff_id'] . "-" . $count; ?>">
                                                                                <?php echo $type['type']; ?>
                                                                            </label>
                                                                        </div>
                                                                        <?php
                                                                        $count++;
                                                                    }
                                                                    }
                                                                ?>
                                                                                                            
                                                                    <div class="checkbox checkbox-info checkbox-inline" id="checkout_div_<?php echo $value['staff_id']; ?>" 
                                                                         style="display: <?php echo $isPresentOrLate || ($value['date'] == 'xxx' && $att_type == 'present') ? 'inline-block' : 'none'; ?>">
                                                                        <input type="checkbox" 
                                                                               name="checkout[<?php echo $value['staff_id']; ?>]" 
                                                                               id="checkout_<?php echo $value['staff_id']; ?>" 
                                                                               value="7" 
                                                                               <?php echo !empty($value['checkout_attendance_id']) ? 'checked' : ''; ?>>
                                                                        <label for="checkout_<?php echo $value['staff_id']; ?>">Checkout</label>
                                                                    </div>


                                                            <?php } 
                                                            else {  // OLD RECORD
                                                                if(isset($_SESSION['admin']['roles']['Teacher'])){ 
                                                                     // TEACHER ?>
                                                                        <?php if ($is_checkout_row) { //IS CHECKOUT ROW ?>
                                                                            <div class="radio radio-info radio-inline">
                                                                                    <input 
                                                                                        type="radio"
                                                                                        class="attendance-radio"
                                                                                        data-staff-id="<?php echo 7; ?>"
                                                                                        value="<?php echo 7; ?>"
                                                                                        name="attendencetypeteacher7; ?>"
                                                                                        checked
                                                                                    >
                                                                                    <label for="attendencetype7; ?>">
                                                                                        <?php echo 'Checkout'; ?>
                                                                                    </label>
                                                                            </div>
                                                                        <?php  } 
                                                                        else{     // IS NORMAL ROW       
                                                                            $c_edit_teacher = 1;
                                                                            $count_edit_teacher = 0;
                                                                            $isPresentOrLateEditTeacher = ($value['date'] == 'xxx');
                                                                            $has_record_edit_teacher = !empty($value['staff_attendance_type_id']);
                                                                                                                                // If record exists, only show the checked radio button
                                                                            if ($has_record_edit_teacher) {
                                                                                $current_type = array_search($value['staff_attendance_type_id'], array_column($attendencetypeslist, 'id'));
                                                                                if ($current_type !== false) {
                                                                                    $type = $attendencetypeslist[$current_type];
                                                                                    if ($type['key_value'] != "H" && $type['id'] != 7) {
                                                                                        $att_type = str_replace(" ", "_", strtolower($type['type']));
                                                                                        ?>
                                                                                        <div class="radio radio-info radio-inline">
                                                                                            <input 
                                                                                                type="radio"
                                                                                                class="attendance-radio"
                                                                                                data-staff-id="<?php echo $value['staff_id']; ?>"
                                                                                                id="attendencetype<?php echo $value['staff_id'] . "-" . $count_edit_teacher; ?>"
                                                                                                value="<?php echo $type['id']; ?>"
                                                                                                name="attendencetype<?php echo $value['staff_id']; ?>"
                                                                                                checked
                                                                                                onchange="toggleCheckout(<?php echo $value['staff_id']; ?>, this.value, {'Present': '<?php echo $attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id']; ?>', 'Late': '<?php echo $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']; ?>'})"
                                                                                            >
                                                                                            <label for="attendencetype<?php echo $value['staff_id'] . "-" . $count_edit_teacher; ?>">
                                                                                                <?php echo $type['type']; ?>
                                                                                            </label>
                                                                                        </div>
                                                                                        <?php
                                                                                        $count_edit_teacher++;
                                                                                    }
                                                                                }
                                                                            }
                                                                            else{
                                                                                foreach ($attendencetypeslist as $type) {
                                                                                    if ($type['key_value'] != "H" && $type['id'] != 7) {
                                                                                        $att_type = str_replace(" ", "_", strtolower($type['type']));
                                                                                        $has_record = !empty($value['staff_attendance_type_id']);
                                                                                        if ($has_record && ($att_type == "present" || $att_type == "late")) {
                                                                                            $isPresentOrLateEditTeacher = in_array($value['staff_attendance_type_id'], [$attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id'], $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']]);
                                                                                        }
                                                                                        ?>
                                                                                        <div class="radio radio-info radio-inline">
                                                                                            <input 
                                                                                                type="radio"
                                                                                                class="attendance-radio"
                                                                                                data-staff-id="<?php echo $value['staff_id']; ?>"
                                                                                                id="attendencetype<?php echo $value['staff_id'] . "-" . $count_edit_teacher; ?>"
                                                                                                value="<?php echo $type['id']; ?>"
                                                                                                name="attendencetype<?php echo $value['staff_id']; ?>"
                                                                                                <?php 
                                                                                                    if ($has_record && $value['staff_attendance_type_id'] == $type['id']) {
                                                                                                        echo "checked";
                                                                                                    } elseif (!$has_record && $att_type == "present" && $c_edit_teacher == 1) {
                                                                                                        echo "checked";
                                                                                                    }
                                                                                                ?>
                                                                                                onchange="toggleCheckout(<?php echo $value['staff_id']; ?>, this.value, {'Present': '<?php echo $attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id']; ?>', 'Late': '<?php echo $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']; ?>'})"
                                                                                            >
                                                                                            <label for="attendencetype<?php echo $value['staff_id'] . "-" . $count_edit_teacher; ?>">
                                                                                                <?php echo $type['type']; ?>
                                                                                            </label>
                                                                                        </div>
                                                                                        <?php
                                                                                        $count_edit_teacher++;
                                                                                    }
                                                                                }
                                                                            }  
                                                                           ?>
                                                                        <?php } ?>
                                                                    <div>
                                                                    </div>
                                                                <?php   } 
                                                                else{//ADMIN  ?>
                                                                    <?php if ($is_checkout_row) { //IS CHECKOUT ROW ?>
                                                                            <div class="radio radio-info radio-inline">
                                                                                    <input 
                                                                                        type="radio"
                                                                                        class="attendance-radio"
                                                                                        data-staff-id="<?php echo 7; ?>"
                                                                                        value="<?php echo 7; ?>"
                                                                                        name="attendencetypeadmin7; ?>"
                                                                                        checked
                                                                                    >
                                                                                    <label for="attendencetype7; ?>">
                                                                                        <?php echo 'Checkout'; ?>
                                                                                    </label>
                                                                            </div>
                                                                    <?php  } else{ // IS NORMAL ROW ?>
                                                                                    <?php
                                                                                $c_admin_2 = 1;
                                                                                $count_admin_2 = 0;

                                                                                $isPresentOrLateAdmin2 = ($value['date'] == 'xxx');
                                                                                foreach ($attendencetypeslist as $key => $type) {
                                                                                    if ($type['key_value'] != "H") {
                                                                                        $att_type = str_replace(" ", "_", strtolower($type['type']));
                                                                                        $has_record_admin_2 = !empty($value['staff_attendance_type_id']);  // check if attendance is marked
                                                                                    if ($has_record_admin_2 && ($att_type == "present" || $att_type == "late")) {
                                                                                        $isPresentOrLateAdmin2 = in_array($value['staff_attendance_type_id'], [$attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id'], $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']]);
                                                                                    }
                                                                                        ?>
                                                                                        <div class="radio radio-info radio-inline">
                                                                                            <input 
                                                                                                type="radio"
                                                                                                class="attendance-radio"
                                                                                                data-staff-id="<?php echo $value['staff_id']; ?>"
                                                                                                id="attendencetype<?php echo $value['staff_id'] . "-" . $count_admin_2; ?>"
                                                                                                value="<?php echo $type['id']; ?>"
                                                                                                name="attendencetype<?php echo $value['staff_id']; ?>"
                                                                                                <?php 
                                                                                                    // Check only if staff has a record
                                                                                                    if ($has_record_admin_2 && $value['staff_attendance_type_id'] == $type['id']) {
                                                                                                        echo "checked";
                                                                                                    }
                                                                                                    elseif (!$has_record_admin_2 && $att_type == "present" && $c_admin_2 == 1) {
                                                                                                        echo "checked";
                                                                                                    }
                                                                                                ?>
                                                                                                onchange="toggleCheckout(<?php echo $value['staff_id']; ?>, this.value, {'Present': '<?php echo $attendencetypeslist[array_search('Present', array_column($attendencetypeslist, 'type'))]['id']; ?>', 'Late': '<?php echo $attendencetypeslist[array_search('Late', array_column($attendencetypeslist, 'type'))]['id']; ?>'})"
                                                                                            >
                                                                                            <label for="attendencetype<?php echo $value['staff_id'] . "-" . $count_admin_2; ?>">
                                                                                                <?php echo $type['type']; ?>
                                                                                            </label>
                                                                                        </div>
                                                                                        <?php
                                                                                        $count_admin_2++;
                                                                                    }
                                                                                    }
                                                                                ?>

                                                                                    <div class="checkbox checkbox-info checkbox-inline" id="checkout_div_<?php echo $value['staff_id']; ?>" 
                                                                                         style="display: <?php echo $isPresentOrLateAdmin2 || ($value['date'] == 'xxx' && $att_type == 'present') ? 'inline-block' : 'none'; ?>">
                                                                                        <input type="checkbox" 
                                                                                               name="checkout[<?php echo $value['staff_id']; ?>]" 
                                                                                               id="checkout_<?php echo $value['staff_id']; ?>" 
                                                                                               value="7" 
                                                                                               <?php echo !empty($value['checkout_attendance_id']) ? 'checked' : ''; ?>>
                                                                                        <label for="checkout_<?php echo $value['staff_id']; ?>">Checkout</label>
                                                                                    </div>
                                                                                
                                                                                
                                                                            <?php } ?>
                                                                    <div>
                                                                    </div>
                                                                <?php 
                                                                    }
                                                                }
                                                                  ?>
                                                             

                                                                    <div>
                                                                    
                                                                    </div>
                                                        

                                                    
                                                        </td>

                                                        
                                                        <?php  if(isset($_SESSION['admin']['roles']['Teacher'])) {   ?>
                                                        <td>
                                                            <?php
                                                                if($value['attendance_date']){
                                                                    $datetime = new DateTime($value['attendance_date'], new DateTimeZone('UTC'));
                                                                    $datetime->setTimezone(new DateTimeZone('Europe/London'));
                                                                    echo $datetime->format('H:i:s');
                                                                }
                                                                else{
                                                                    echo null;
                                                                }
                                                             
                                                            ?>
                                                        </td>
                                                        <?php } ?>
                                                        <td>
                                                            <?php echo !empty($value['check_time']) ? date('h:i:s a', strtotime($value['check_time'])) : 'N/A';?>
                                                        </td>
                                                        <?php if ($value["date"] == 'xxx') { ?> 
                                                            <td><input type="text" name="remark<?php echo $value["staff_id"] ?>" >
                                                        
                                                        </td>
                                                        <?php } else { ?>

                                                            <td><input type="text" name="remark<?php echo $value["staff_id"] ?>" value="<?php echo $value["remark"]; ?>" ></td>
                                                        <?php } ?>
                                                    </tr>
                                                    <?php
                                                    $row_count++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                                <?php
                            } else {
                                ?>
                                <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                }
                ?>
                </section>
            </div>

            <script type="text/javascript">
            

            function toggleCheckout(staffId, selectedTypeId, typeMapping) {
                const checkoutDiv = document.getElementById('checkout_div_' + staffId);
                const presentId = typeMapping['Present'];
                const lateId = typeMapping['Late'];

                if (selectedTypeId == presentId || selectedTypeId == lateId) {
                    checkoutDiv.style.display = 'inline-block';
                } else {
                    checkoutDiv.style.display = 'none';
                    document.getElementById('checkout_' + staffId).checked = false;
                }
            }


$(document).ready(function () {
    // $('#attendanceForm').submit(function(e) {
    //     let isValid = true;
    //     let errorMessage = '';

    //     // Get all staff IDs
    //     const staffIds = [];
    //     $('.attendance-radio').each(function() {
    //         const staffId = $(this).data('staff-id');
    //         if (staffIds.indexOf(staffId) === -1) {
    //             staffIds.push(staffId);
    //         }
    //     });

    //     // Check each staff ID group
    //     staffIds.forEach(function(staffId) {
    //         if ($('input[name="attendencetype' + staffId + '"]:checked').length === 0) {
    //             isValid = false;
    //             errorMessage += 'Please select attendance for staff ID ' + staffId + '\n';
    //         }
    //     });

    //     if (!isValid) {
    //         alert(errorMessage);
    //         e.preventDefault();
    //     }
    // });
});

 $(document).ready(function(){
        $('.date').datepicker({
            format: 'dd.mm.yyyy',
            autoclose: true,
            todayHighlight: true
        });
    });


                $(document).ready(function () {
            
                    // $.extend($.fn.dataTable.defaults, {
                    //     searching: false,
                    //     ordering: true,
                    //     paging: false,
                    //     retrieve: true,
                    //     destroy: true,
                    //     info: false
                    // });
                    // var table = $('.example').DataTable();
                    // table.buttons('.export').remove();
                });
            </script>       
    

            <script type="text/javascript">


                window.onload = function xy() {


                    var ch = '<?php
                if (!empty($resultlist)) {
                    echo $resultlist[0]['staff_attendance_type_id'];
                }
                ?>';

                    if (ch == 5) {

                        $("input[type=radio]").attr('disabled', true);

                    } else {

                        $("input[type=radio]").attr('disabled', false);
                    }

                };
                $(document).ready(function () {


                 


                    $('#checkbox1').change(function () {

                        if (this.checked) {
                            var returnVal = confirm("<?php echo $this->lang->line('are_you_sure');?>");
                            $(this).prop("checked", returnVal);

                            $("input[type=radio]").attr('disabled', true);


                        } else {
                            $("input[type=radio]").attr('disabled', false);
                            $("input[type=radio][value='1']").attr("checked", "checked");

                        }

                    });
                });


            </script>
            <script type="text/javascript">
                $(function () {
                    $('.button-checkbox').each(function () {
                        var $widget = $(this),
                                $button = $widget.find('button'),
                                $checkbox = $widget.find('input:checkbox'),
                                color = $button.data('color'),
                                settings = {
                                    on: {
                                        icon: 'glyphicon glyphicon-check'
                                    },
                                    off: {
                                        icon: 'glyphicon glyphicon-unchecked'
                                    }
                                };
                        $button.on('click', function () {
                            $checkbox.prop('checked', !$checkbox.is(':checked'));
                            $checkbox.triggerHandler('change');
                            updateDisplay();
                        });
                        $checkbox.on('change', function () {
                            updateDisplay();
                        });

                        function updateDisplay() {
                            var isChecked = $checkbox.is(':checked');
                            $button.data('state', (isChecked) ? "on" : "off");
                            $button.find('.state-icon')
                                    .removeClass()
                                    .addClass('state-icon ' + settings[$button.data('state')].icon);
                            if (isChecked) {
                                $button
                                        .removeClass('btn-success')
                                        .addClass('btn-' + color + ' active');
                            } else {
                                $button
                                        .removeClass('btn-' + color + ' active')
                                        .addClass('btn-primary');
                            }
                        }

                        function init() {
                          
                            //   updateDisplay();
                            // if ($button.find('.state-icon').length == 0) {
                            //     $button.prepend('<i class="state-icon ' + settings[$button.data('state')].icon + '"></i> ');
                            // }
                        }
                        init();
                    });
                });
            </script>        