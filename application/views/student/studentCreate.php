<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="pull-right box-tools impbtntitle">
                        <?php if ($this->rbac->hasPrivilege('import_student', 'can_view')) {   ?>
                            <a href="<?php echo site_url('student/import') ?>">
                                <button class="btn btn-primary btn-sm"><i class="fa fa-upload"></i> <?php echo $this->lang->line('import_student'); ?></button>
                            </a>
                        <?php } 

                        ?>
                    </div>






























            <form id="form1" action="<?php echo site_url('student/create') ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                       <?php //echo validation_errors(); ?>
                       <div class="">
                          <div class="bozero">
                             <h4 class="pagetitleh-whitebg"><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('admission'); ?> </h4>
                             <div class="around10">
                             <div class="row">
                             <div class="flash_message">
<?php if ($this->session->flashdata('msg')) {?>
<?php echo $this->session->flashdata('msg') ?>
<?php }?>
                                        </div>
                                <?php if (isset($error_message)) {  ?>
                                    <div class="alert alert-warning error_message"><?php echo $error_message; ?></div>
                                <?php } ?>
                                <?php echo $this->customlib->getCSRF(); ?>
                                <!-- <input type="hidden" name="sibling_name" value="<?php //echo set_value('sibling_name'); ?>" id="sibling_name_next">
                                <input type="hidden" name="sibling_id" value="<?php //echo set_value('sibling_id', 0); ?>" id="sibling_id"> -->
                                <!-- <div class="row">
                                    <?php if (!$adm_auto_insert) {  ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('admission_no'); ?></label> <small class="req"> *</small>

                                                <input autofocus="" id="admission_no" name="admission_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('admission_no'); ?>" />
                                                <span class="text-danger"><?php echo form_error('admission_no'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <?php if ($sch_setting->roll_no) {  ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('roll_no'); ?></label>
                                                <input id="roll_no" name="roll_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('roll_no'); ?>" />
                                                <span class="text-danger"><?php echo form_error('roll_no'); ?></span>
                                            </div>
                                        </div>-->
                                    <?php } ?>
                                    

                                
                                

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
                                            <input id="firstname" name="firstname" placeholder="" type="text" class="form-control"  value="<?php echo set_value('firstname'); ?>" />
                                            <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->lastname) {  ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('last_name'); ?></label>
                                                <input id="lastname" name="lastname" placeholder="" type="text" class="form-control"  value="<?php echo set_value('lastname'); ?>" />
                                                <span class="text-danger"><?php echo form_error('lastname'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputFile"> <?php echo $this->lang->line('gender'); ?></label><small class="req"> *</small>
                                            <select class="form-control" name="gender">
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($genderList as $key => $value) {
                                                    ?>
                                                    <option value="<?php echo $key; ?>" <?php if (set_value('gender') == $key) {
                                                        echo "selected";
                                                    }
                                                    ?>><?php echo $value; ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('gender'); ?></span>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php //echo $this->lang->line('address'); ?></label><small class="req"> *</small>
                                            <input id="address" name="address" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('address'); ?>" />
                                            <span class="text-danger"><?php //echo form_error('address'); ?></span>
                                        </div>
                                    </div> -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('date_of_birth'); ?></label><small class="req"> *</small>
                                            <input id="dob" name="dob" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('dob'); ?>" />
                                            <span class="text-danger"><?php echo form_error('dob'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('phone_number'); ?></label>
                                            <input id="mobileno" name="mobileno" placeholder="" type="text" class="form-control"  value="<?php echo set_value('mobileno'); ?>" />
                                            <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                            <select  id="class_id" name="class_id" class="form-control"  >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($classlist as $class) {
                                                    ?>
                                                    <option value="<?php echo $class['id'] ?>"<?php if (set_value('class_id') == $class['id']) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>><?php echo $class['class'] ?></option>
                                                    <?php

                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                            <select  id="section_id" name="section_id" class="form-control" >
                                                <option value=""   ><?php echo $this->lang->line('select'); ?></option>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                        </div>
                                    </div> -->
                                    <!-- <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Time & Fees Plans</label>
                                            <select  id="time_fees_plan" name="time_fees_plan" class="form-control" >
                                                <option value="">Select Plans</option>
                                                <option value="1"<?php if (set_value('time_fees_plan') == 1) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>2 Days Madrassah (Tue & Thurs) - £20</option>
                                                <option value="2"<?php if (set_value('time_fees_plan') == 2) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>3 Days Madrassah (Mon, Wed & Fri) - £25</option>
                                                <option value="3"<?php if (set_value('time_fees_plan') == 3) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>5 Days Madrassah (Mon to Fri) - £40</option>
                                                <option value="4"<?php if (set_value('time_fees_plan') == 4) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Nursery Class (Tue & Thurs) - £10</option>
                                                <option value="5"<?php if (set_value('time_fees_plan') == 5) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Urdu Class (Sat & Sun) - £20</option>
                                                <option value="6"<?php if (set_value('time_fees_plan') == 6) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Weekend Madrassah (Sat & Sun) - TBC</option>
                                                <option value="7"<?php if (set_value('time_fees_plan') == 7) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Arabic Class (Sat & Sun) - £20</option>
                                                <option value="8"<?php if (set_value('time_fees_plan') == 8) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Arabic & Islamic Studies (Tue, Wed & Thursday) - £45</option>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('time_fees_plan'); ?></span>
                                        </div>
                                    </div> -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Waiting Status</label><small class="req"> *</small>
                                            <select  id="waiting_status" name="waiting_status" class="form-control" >
                                                <option value="2"<?php if (set_value('waiting_status') == 2) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Waiting</option>
                                                <option value="1"<?php if (set_value('waiting_status') == 1) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>>Confirmed</option>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('waiting_status'); ?></span>
                                        </div>
                                    </div>

                                    <!-- <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('Fee Group'); ?></label><small class="req"> *</small>
                                            <select  id="fee_group_id" name="fee_group_id" class="form-control"  required>
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($feeGroupList as $feeGroup) {
                                                    ?>
                                                    <option value="<?php echo $feeGroup['id'] ?>"<?php if (set_value('fee_group_id') == $feeGroup['id']) {
                                                        echo "selected=selected";
                                                    }
                                                    ?>><?php echo $feeGroup['name'] ?></option>
                                                    <?php

                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('fee_group_id'); ?></span>
                                        </div>
                                    </div> -->

                                <div class="col-md-3">
                                    <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('Fees For Current Month'); ?></label><small class="req"> *</small>
                                    <br>
                                    <label for="yes">Yes</label>
                                            <input  type="radio" name="for_current_month" id="yes" value="yes"
                                            <?php if (set_value('for_current_month') == "yes") {
                                                        echo "checked=checked";
                                                    }
                                            ?>>

                                    <label for="no">No</label>
                                            <input type="radio" name="for_current_month" id="no" value="no"  checked
                                            <?php if (set_value('for_current_month') == "no") {
                                                        echo "checked=checked";
                                                    }
                                            ?>>
                                    </div>
                                </div>



                                 <div class="col-md-3">
                                    <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('Special Need'); ?></label>
                                    <br>
                                    <label for="yes">Yes</label>
                                            <input  type="radio" name="special_need" id="1" value="1"
                                            <?php if (set_value('special_need') == 1) {
                                                        echo "checked=checked";
                                                    }
                                            ?>>

                                    <label for="no">No</label>
                                            <input type="radio" name="special_need" id="0" value="0"  checked
                                            <?php if (set_value('special_need') == 0) {
                                                        echo "checked=checked";
                                                    }
                                            ?>>
                                    </div>
                                </div>


                                </div>
                                </div> 
                                
                                <!-- <div class="row">
                                  <?php if ($sch_setting->category) {  ?>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('category'); ?></label>
                                            <select  id="category_id" name="category_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php foreach ($categorylist as $category) {   ?>
                                                    <option value="<?php echo $category['id'] ?>" <?php if (set_value('category_id') == $category['id']) {  echo "selected=selected";  } ?>><?php echo $category['category'] ?></option>
                                                    <?php $count++; } ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('category_id'); ?></span>
                                            </div>
                                        </div>
                                    <?php } if ($sch_setting->religion) {  ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('religion'); ?></label>
                                                <input id="religion" name="religion" placeholder="" type="text" class="form-control"  value="<?php echo set_value('religion'); ?>" />
                                                <span class="text-danger"><?php echo form_error('religion'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="generate_biometric">Generate Biometric ID</label>
                                            <input id="generate_biometric" name="generate_biometric" placeholder="" type="checkbox" value="1" />
                                        </div>
                                    </div>
                                    <?php if ($sch_setting->cast) {  ?>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('cast'); ?></label>
                                                <input id="cast" name="cast" placeholder="" type="text" class="form-control"  value="<?php echo set_value('cast'); ?>" />
                                                <span class="text-danger"><?php echo form_error('cast'); ?></span>
                                            </div>
                                        </div>
                                    <?php } if ($sch_setting->mobile_no) {  ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('mobile_no'); ?></label>
                                                <input id="mobileno" name="mobileno" placeholder="" type="text" class="form-control"  value="<?php echo set_value('mobileno'); ?>" />
                                                <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                                            </div>
                                        </div>
                                    <?php } if ($sch_setting->student_email) {  ?>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('email'); ?></label>
                                                <input id="email" name="email" placeholder="" type="text" class="form-control"  value="<?php echo set_value('email'); ?>" />
                                                <span class="text-danger"><?php echo form_error('email'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div> -->
                                <!-- <div class="row">
                                  <?php if ($sch_setting->admission_date) {  ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('admission_date'); ?></label>
                                            <input id="admission_date" name="admission_date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('admission_date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="readonly" />
                                            <span class="text-danger"><?php echo form_error('admission_date'); ?></span>
                                        </div>
                                    </div>
                                <?php }  if ($sch_setting->student_photo) {  ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputFile"><?php echo $this->lang->line('student') . " " . $this->lang->line('photo'); ?></label>
                                            <div><input class="filestyle form-control" type='file' name='file' id="file" size='20' />
                                            </div>
                                            <span class="text-danger"><?php echo form_error('file'); ?></span></div>
                                        </div>
                                    <?php }
                                    if ($sch_setting->is_blood_group) {
                                        ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('blood_group'); ?></label>
                                                <?php

                                                ?>
                                                <select class="form-control" rows="3" placeholder="" name="blood_group">
                                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                                    <?php foreach ($bloodgroup as $bgkey => $bgvalue) {
                                                        ?>
                                                        <option value="<?php echo $bgvalue ?>"><?php echo $bgvalue ?></option>

                                                    <?php }?>
                                                </select>

                                                <span class="text-danger"><?php echo form_error('blood_group'); ?></span>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    if ($sch_setting->is_student_house) {
                                        ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('house') ?></label>
                                                <select class="form-control" rows="3" placeholder="" name="house">
                                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                                    <?php foreach ($houses as $hkey => $hvalue) {
                                                        ?>
                                                        <option value="<?php echo $hvalue["id"] ?>"><?php echo $hvalue["house_name"] ?></option>

                                                    <?php }?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('house'); ?></span>
                                            </div>
                                        </div>

                                        <?php
                                    }

                                    ?>


                                    <?php if ($sch_setting->student_height) {  ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('height'); ?></label>
                                                <?php

                                                ?>
                                                <input type="text" name="height" class="form-control" value="<?php echo set_value('height'); ?>" >
                                                <span class="text-danger"><?php echo form_error('height'); ?></span>
                                            </div>
                                        </div>
                                    <?php } if ($sch_setting->student_weight) { ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('weight'); ?></label>
                                                <?php

                                                ?>
                                                <input type="text" name="weight" class="form-control" value="<?php echo set_value('weight'); ?>">
                                                <span class="text-danger"><?php echo form_error('weight'); ?></span>
                                            </div>
                                        </div>
                                    <?php } if ($sch_setting->measurement_date) { ?>
                                        <div class="col-md-3 col-xs-12">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('measurement_date'); ?></label>
                                                <?php

                                                ?>
                                                <input type="text" id="measure_date" value="<?php echo set_value('measure_date', date($this->customlib->getSchoolDateFormat())); ?>" name="measure_date" class="form-control date">
                                                <span class="text-danger"><?php echo form_error('measure_date'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-3" style="display:none;">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_discount'); ?></label>
                                            <input id="fees_discount" name="fees_discount" placeholder="" type="text" class="form-control"  value="<?php echo set_value('fees_discount', 0); ?>"  />
                                            <span class="text-danger"><?php echo form_error('fees_discount'); ?></span>
                                        </div>
                                    </div>

                                    <div class="col-md-3 pt25">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <button type="button" class="btn btn-sm mysiblings anchorbtn "><i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?> <?php echo $this->lang->line('sibling'); ?></button>
                                            </div>
                                            <div class="col-md-6">
                                                <div id='sibling_id' class="pt6"> <span id="sibling_name" class="label label-success "><?php echo set_value('sibling_name'); ?></span></div>
                                            </div>
                                        </div>
                                    </div>

                                </div> -->
                                <!-- <div class="row">
                                    <?php
                                     //echo display_custom_fields('students');
                                    ?>
                                </div> -->

                            </div>
                        </div>
                        <div class="bozero">
                            <h4 class="pagetitleh2"><?php echo $this->lang->line('parent_guardian_detail'); ?></h4>
                            <div class="around10">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                    <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('Family Number'); ?></label><small class="req">*</small>
                                                    <input id="family_number" name="family_number" placeholder="" type="number" class="form-control"  value="<?php echo set_value('family_number'); ?>" required />
                                                    <span class="text-danger"><?php echo form_error('family_number'); ?></span>

                                                </div>    
                                            </div>




                                            <div style="display:none" id="discount_box" class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('Discount').'(%)'; ?></label><small class="req"></small>
                                                    <input id="discount_value" name="discount_value" placeholder="" type="number" class="form-control"  value="<?php echo set_value('discount_value'); ?>"/>
                                                    <span class="text-danger"><?php echo form_error('discount_value'); ?></span>

                                                </div>  
                                            </div>
                                            </div>


                                            
                                        <div class="row">
                                       

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_name'); ?></label><small class="req"> *</small>
                                                    <input id="guardian_name" name="guardian_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_name'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_name'); ?></span>
                                                </div>
                                            </div>
                                            <?php  if ($sch_setting->guardian_relation) { ?>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_relation'); ?></label>
                                                        <input id="guardian_relation" name="guardian_relation" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_relation'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('guardian_relation'); ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_phone'); ?></label><small class="req"> *</small>
                                                    <input id="guardian_phone" name="guardian_phone" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_phone'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_phone'); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('guardian_email'); ?></label>
                                                    <input id="guardian_email" name="guardian_email" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_email'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_email'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">2nd <?php echo $this->lang->line('guardian_name'); ?></label><small class="req"> *</small>
                                                    <input id="guardian_name_2" name="guardian_name_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_name_2'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_name_2'); ?></span>
                                                </div>
                                            </div>
                                            <?php  if ($sch_setting->guardian_relation) { ?>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">2nd <?php echo $this->lang->line('guardian_relation'); ?></label>
                                                        <input id="guardian_relation_2" name="guardian_relation_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_relation_2'); ?>" />
                                                        <span class="text-danger"><?php echo form_error('guardian_relation_2'); ?></span>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">2nd <?php echo $this->lang->line('guardian_phone'); ?></label><small class="req"> *</small>
                                                    <input id="guardian_phone_2" name="guardian_phone_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_phone_2'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_phone_2'); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">2nd <?php echo $this->lang->line('guardian_email'); ?></label>
                                                    <input id="guardian_email_2" name="guardian_email_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('guardian_email_2'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('guardian_email_2'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>



                            <div class="bozero">
                            <h4 class="pagetitleh2"><?php echo "Complaints"; ?></h4>
                            <div class="around10">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="row around10">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Is there any matter the institute should be aware of(such as special needs, allergies or dietary restrictions)?"; ?></label>
                                                        <textarea id="issue" name="issue" placeholder=""  class="form-control" ><?php echo set_value('issue'); ?></textarea>
                                                        <span class="text-danger"><?php echo form_error('issue'); ?></span>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>


                                        </div>
                                    </div>


                                    
                                    <div class="row">
                                <div class="col-md-12">
                                  
                                <!-- <div class="row">
                                    
                                <div class="col-md-3">
                                    
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "GP name and number" ; ?></label>
                                                    <input id="gp" name="gp" placeholder="" type="text" class="form-control"  value="<?php echo set_value('gp'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('gp'); ?></span>
                                                </div>
                                </div>
                                </div> -->
                                </div>
                                </div>
                            </div>
                                </div>

                                


                               



                                
                            <div class="box-group collapsed-box">
                             <div class="panel box collapsed-box border0 mb0">
                                <div class="addmoredetail-title">

                                    <!-- <a data-widget="collapse" data-original-title="Collapse" class="collapsed btn boxplus"> -->
                                        <i class="fa fa-fw fa-plus"></i><?php echo $this->lang->line('add_more_details'); ?>
                                    <!-- </a>  -->

                                </div>
                                <div class="box-body" style="display:block;">
                                    <div class="mb25 bozero">
                                        <h4 class="pagetitleh2"><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('address'); ?> <?php echo $this->lang->line('details'); ?></h4>


                                        <div class="row around10">
                                           <?php if ($sch_setting->current_address) { ?>
                                            <div class="col-md-6">
                                                <!-- <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="autofill_current_address" onclick="return auto_fill_guardian_address();">
                                                        <?php //echo $this->lang->line('if_guardian_address_is_current_address'); ?>
                                                    </label>
                                                </div> -->
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('current_address'); ?></label>
                                                    <textarea id="current_address" name="current_address" placeholder=""  class="form-control" ><?php echo set_value('current_address'); ?><?php echo set_value('current_address'); ?></textarea>
                                                    <span class="text-danger"><?php echo form_error('current_address'); ?></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>

                                </div>
                                <?php if ($sch_setting->route_list) { ?>
                                  <?php

                                  if ($this->module_lib->hasActive('transport')) {
                                    ?>
                                    <div class="tshadow mb25 bozero">
                                        <h4 class="pagetitleh2">
                                            <?php echo $this->lang->line('transport') . " " . $this->lang->line('details'); ?>
                                        </h4>

                                        <div class="row around10">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('route_list'); ?></label>
                                                    <select class="form-control" id="vehroute_id" name="vehroute_id">

                                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                        <?php
                                                        foreach ($vehroutelist as $vehroute) {
                                                            ?>
                                                            <optgroup label=" <?php echo $vehroute->route_title; ?>">
                                                                <?php
                                                                $vehicles = $vehroute->vehicles;
                                                                if (!empty($vehicles)) {
                                                                    foreach ($vehicles as $key => $value) {
                                                                        ?>

                                                                        <option value="<?php echo $value->vec_route_id ?>" <?php echo set_select('vehroute_id', $value->vec_route_id); ?> data-fee="<?php echo $vehroute->fare; ?>">
                                                                            <?php echo $value->vehicle_no ?>
                                                                        </option>
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </optgroup>
                                                            <?php
                                                        }
                                                        ?>
                                                    </select>
                                                    <span class="text-danger"><?php echo form_error('transport_fees'); ?></span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                <?php }?>
                                <?php

                                if ($this->module_lib->hasActive('hostel')) {
                                    ?>
                                    <?php if ($sch_setting->hostel_id) {  ?>
                                       <div class="tshadow mb25 bozero">
                                        <h4 class="pagetitleh2">
                                            <?php echo $this->lang->line('hostel'); ?></label> <?php echo $this->lang->line('details'); ?></label>
                                        </h4>

                                        <div class="row around10">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('hostel'); ?></label>

                                                    <select class="form-control" id="hostel_id" name="hostel_id">

                                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                        <?php

                                                        foreach ($hostelList as $hostel_key => $hostel_value) {
                                                            ?>

                                                            <option value="<?php echo $hostel_value['id'] ?>" <?php echo set_select('hostel_id', $hostel_value['id']); ?>>
                                                                <?php

                                                                echo $hostel_value['hostel_name']; ?>
                                                            </option>
                                                            <?php
                                                        }
                                                        ?>
                                                    </select>
                                                    <span class="text-danger"><?php echo form_error('hostel_id'); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('room_no'); ?></label>
                                                    <select  id="hostel_room_id" name="hostel_room_id" class="form-control" >
                                                        <option value=""   ><?php echo $this->lang->line('select'); ?></option>
                                                    </select>
                                                    <span class="text-danger"><?php echo form_error('hostel_room_id'); ?></span>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                <?php }?> <?php } }?>
                                <div class="tshadow mb25 bozero">
                                    <h4 class="pagetitleh2"><?php echo $this->lang->line('miscellaneous_details'); ?>
                                </h4>
                                <!-- <?php if ($sch_setting->bank_account_no) { ?>
                                    <div class="row around10">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('bank_account_no'); ?></label>
                                                <input id="bank_account_no" name="bank_account_no" placeholder="" type="text" class="form-control"  value="<?php echo set_value('bank_account_no'); ?>" />
                                                <span class="text-danger"><?php echo form_error('bank_account_no'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1"><?php echo $this->lang->line('bank_name'); ?></label>
                                                <input id="bank_name" name="bank_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('bank_name'); ?>" />
                                                <span class="text-danger"><?php echo form_error('bank_name'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Sort Code </label>
                                                <input id="sort_code" name="sort_code" placeholder="" type="text" class="form-control"  value="<?php echo set_value('sort_code'); ?>" />
                                                <span class="text-danger"><?php echo form_error('sort_code'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?> -->
                                <div class="row around10">
                                   <?php //if ($sch_setting->national_identification_no) { ?>
                                    <!-- <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">
                                                Account Holder's Name
                                            </label>
                                            <input id="bank_account_holder_name" name="bank_account_holder_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('bank_account_holder_name'); ?>" />
                                            <span class="text-danger"><?php echo form_error('bank_account_holder_name'); ?></span>
                                        </div>
                                    </div> -->
                                    <!-- <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">
                                                Account Holder's Address
                                            </label>
                                            <input id="bank_account_holder_address" name="bank_account_holder_address" placeholder="" type="text" class="form-control"  value="<?php echo set_value('bank_account_holder_address'); ?>" />
                                            <span class="text-danger"><?php echo form_error('bank_account_holder_address'); ?></span>
                                        </div>
                                    </div> -->
                                <?php //} if ($sch_setting->local_identification_no) { ?>
                                    <!-- <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">
                                                <?php echo $this->lang->line('local_identification_no'); ?>
                                            </label>
                                            <input id="samagra_id" name="samagra_id" placeholder="" type="text" class="form-control"  value="<?php echo set_value('samagra_id'); ?>" />
                                            <span class="text-danger"><?php echo form_error('samagra_id'); ?></span>
                                        </div>
                                    </div> -->
                                <!-- <?php //} if ($sch_setting->rte) { ?>
                                   <div class="col-md-4">
                                    <label><?php //echo $this->lang->line('rte'); ?></label>
                                    <div class="radio" style="margin-top: 2px;">
                                        <label><input class="radio-inline" type="radio" name="rte" value="Yes"  <?php
                                        //echo set_value('rte') == "yes" ? "checked" : "";
                                        ?>  ><?php //echo $this->lang->line('yes'); ?></label>
                                        <label><input class="radio-inline" checked="checked" type="radio" name="rte" value="No" <?php
                                       // echo set_value('rte') == "no" ? "checked" : "";
                                        ?>  ><?php //echo $this->lang->line('no'); ?></label>
                                    </div>
                                    <span class="text-danger"><?php //echo form_error('rte'); ?></span>
                                </div> -->
                            <?php //} if ($sch_setting->previous_school_details) {  ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('previous_school_details'); ?></label>
                                        <input id="previous_school" name="previous_school" placeholder="" type="text" class="form-control"  value="<?php echo set_value('previous_school'); ?>" />
                                        <!-- <textarea class="form-control" rows="3" placeholder="" name="previous_school"></textarea> -->
                                        <span class="text-danger"><?php echo form_error('previous_school'); ?></span>
                                    </div>
                                </div>
                            <?php // } if ($sch_setting->student_note) {  ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Amount of time in Institute</label>
                                        <input id="prev_amount_of_time" name="prev_amount_of_time" placeholder="" type="text" class="form-control"  value="<?php echo set_value('prev_amount_of_time'); ?>" />
                                        <!-- <textarea class="form-control" rows="3" placeholder="" name="note"></textarea> -->
                                        <span class="text-danger"><?php //echo form_error('note'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Reason Left</label>
                                        <textarea class="form-control" rows="3" placeholder="" name="reason_left"></textarea>
                                        <span class="text-danger"><?php //echo form_error('note'); ?></span>
                                    </div>
                                </div>
                            <?php //} ?>

                        </div>
                    </div>




                    <div class="tshadow mb25 bozero">
                                    <h4 class="pagetitleh2"><?php echo "Office Use Only:"; ?>
                                </h4>
                        <div class="row around10">
                            <div class="col-md-6">
                            <?php echo "I have collected:"; ?>
                                <label  for="exampleInputEmail1"  class="checkbox-inline">
                                    <input type="checkbox" class="checkbox" name="collect[]" value="Standing Order" id="Standing Order"
                                    /> Standing Order<br>
                                    <span class="text-danger"><?php echo form_error('collect[]'); ?></span>
                                </label>

                                <label  for="exampleInputEmail1"  class="checkbox-inline">
                                    <input type="checkbox" class="checkbox" name="collect[]" value="Admission Fee" id="Admission Fee"
                                    /> Admission Fee<br>
                                    <span class="text-danger"><?php echo form_error('collect[]'); ?></span>
                                </label>

                                <label  for="exampleInputEmail1"  class="checkbox-inline">
                                    <input type="checkbox" class="checkbox" name="collect[]" value="Test" id="Test"
                                   /> Test<br>
                                    <span class="text-danger"><?php echo form_error('collect[]'); ?></span>
                                </label>

                                <label  for="exampleInputEmail1"  class="checkbox-inline">
                                    <input type="checkbox" class="checkbox" name="collect[]" value="Application Form" id="Application Form"
                                   /> Application Form<br>
                                    <span class="text-danger"><?php echo form_error('collect[]'); ?></span>
                                </label>
                            </div>
                        </div>


                        <div class="row around10">
                            <div class="col-md-6">
                            <h4><?php echo "Please Test"; ?></h4>
                            </div>
                        </div>

                        
                        <div class="row around10">
                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Reading Ability"; ?></label>
                                        <input id="reading" name="reading" placeholder="" type="text" class="form-control"  value="<?php echo set_value('reading'); ?>" />
                                        <!-- <textarea class="form-control" rows="3" placeholder="" name="previous_school"></textarea> -->
                                        <span class="text-danger"><?php echo form_error('reading'); ?></span>
                                    </div>
                            </div>

                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Quran memorized"; ?></label>
                                        <input id="memory" name="memory" placeholder="" type="text" class="form-control"  value="<?php echo set_value('memory'); ?>" />
                                        <!-- <textarea class="form-control" rows="3" placeholder="" name="previous_school"></textarea> -->
                                        <span class="text-danger"><?php echo form_error('memory'); ?></span>
                                    </div>
                            </div>

                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Notes"; ?></label>
                                        <textarea class="form-control" rows="3" placeholder="" name="notess"><?php echo set_value('notess'); ?></textarea>
                                        <!-- <textarea class="form-control" rows="3" placeholder="" name="previous_school"></textarea> -->
                                        <span class="text-danger"><?php echo form_error('notess'); ?></span>
                                    </div>
                            </div>

                        </div>

                    </div>
                    <!-- <div id='upload_documents_hide_show'>
                     <?php 	//if ($sch_setting->upload_documents) {  ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="tshadow bozero">
                                    <h4 class="pagetitleh2"><?php echo $this->lang->line('upload_documents'); ?></h4>

                                    <div class="row around10">
                                        <div class="col-md-6">
                                            <table class="table">
                                                <tbody><tr>
                                                    <th style="width: 10px">#</th>
                                                    <th><?php //echo $this->lang->line('title'); ?></th>
                                                    <th><?php //echo $this->lang->line('documents'); ?></th>
                                                </tr>
                                                <tr>
                                                    <td>1.</td>
                                                    <td><input type="text" name='first_title' class="form-control" placeholder=""></td>
                                                    <td>
                                                        <input class="filestyle form-control" type='file' name='first_doc' id="doc1" >
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>2.</td>
                                                    <td><input type="text" name='second_title' class="form-control" placeholder=""></td>
                                                    <td>
                                                        <input class="filestyle form-control" type='file' name='second_doc' id="doc1" >
                                                    </td>
                                                </tr>

                                            </tbody></table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table">
                                                <tbody><tr>
                                                    <th style="width: 10px">#</th>
                                                    <th><?php //echo $this->lang->line('title'); ?></th>
                                                    <th><?php //echo $this->lang->line('documents'); ?></th>
                                                </tr>
                                                <tr>
                                                    <td>3.</td>
                                                    <td><input type="text" name='fourth_title' class="form-control" placeholder=""></td>
                                                    <td>
                                                        <input class="filestyle form-control" type='file' name='fourth_doc' id="doc1" >
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>4.</td>
                                                    <td><input type="text" name='fifth_title' class="form-control" placeholder=""></td>
                                                    <td>
                                                        <input class="filestyle form-control" type='file' name='fifth_doc' id="doc1" >
                                                    </td>
                                                </tr>
                                            </tbody></table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php //} ?>
                </div> -->
            </div>
        </div>
    </div>
    <div class="box-footer">
        <button type="submit" class="btn btn-info pull-right" id="submit_btn"><?php echo $this->lang->line('save'); ?></button>
    </div>
</form>
</div>
</div>
</div>
</div>
</section>
</div>



<div class="modal fade" id="mySiblingModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title modal_title"></h4>
            </div>
            <div class="modal-body">
                <div class="form-horizontal">
                    <div class="box-body">
                        <div class="sibling_msg">

                        </div>
                        <input  type="hidden" class="form-control" id="transport_student_session_id"  value="0" readonly="readonly"/>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-2 control-label"><?php echo $this->lang->line('class'); ?></label>
                            <div class="col-sm-10">
                                <select  id="sibiling_class_id" name="sibiling_class_id" class="form-control"  >
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php
                                    foreach ($classlist as $class) {
                                        ?>
                                        <option value="<?php echo $class['id'] ?>"<?php if (set_value('sibiling_class_id') == $class['id']) {
                                            echo "selected=selected";
                                        }
                                        ?>><?php echo $class['class'] ?></option>
                                        <?php
                                        $count++;
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-2 control-label"><?php echo $this->lang->line('section'); ?></label>
                            <div class="col-sm-10">
                                <select  id="sibiling_section_id" name="sibiling_section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger" id="transport_amount_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-2 control-label"><?php echo $this->lang->line('student'); ?>
                        </label>

                        <div class="col-sm-10">
                            <select  id="sibiling_student_id" name="sibiling_student_id" class="form-control" >
                                <option value=""   ><?php echo $this->lang->line('select'); ?></option>
                            </select>
                            <span class="text-danger" id="transport_amount_fine_error"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">

            <button type="button" class="btn btn-primary add_sibling" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><i class="fa fa-user"></i> <?php echo $this->lang->line('add'); ?></button>
        </div>
    </div>
</div>
</div>



<script type="text/javascript">


    $(document).ready(function () {

    $('#form1').on('submit', function(e) {
        // Disable the button to prevent multiple clicks
        $('#submit_btn').prop('disabled', true).text('Processing...');
        // Allow form submission
    });


    if ($('.error_message').length > 0) { 
        $('#submit_btn').prop('disabled', false).text('Save'); 
    }


        $(document).on('change keyup', '#family_number', function (e) {
            var family_no = $(this).val();
            $.ajax({
                    type: "GET",
                    url: base_url + "student/getFamilyData",
                    data: {'family_no': family_no},
                    dataType: "json",
                //     beforeSend: function(){
                //        $('#section_id').addClass('dropdownloading');
                //    },
                   success: function (data) {
                    console.log(data.guardian_name)
                    $('#guardian_name').val(data.guardian_name);
                    $('#guardian_relation').val(data.guardian_relation);
                    $('#guardian_phone').val(data.guardian_phone);
                    $('#guardian_email').val(data.guardian_email);
                    $('#guardian_name_2').val(data.guardian_name_2);
                    $('#guardian_relation_2').val(data.guardian_relation_2);
                    $('#guardian_phone_2').val(data.guardian_phone_2);
                    $('#guardian_email_2').val(data.guardian_email_2);
                    if(data.family_count == 2){
                        $('#discount_box').css('display','block');
                    }
                    else{
                        $('#discount_box').css('display','none');
                    } 
                },
            //     complete: function(){
            //       $('#section_id').removeClass('dropdownloading');
            //   }
          });
        });  

     


        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id', 0) ?>';
        var hostel_id = $('#hostel_id').val();
        var hostel_room_id = '<?php echo set_value('hostel_room_id', 0) ?>';
        getHostel(hostel_id, hostel_room_id);
        getSectionByClass(class_id, section_id);

        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            getSectionByClass(class_id, 0);
        });



        $('.datetime').datetimepicker({

        });
        $(".color").colorpicker();

        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });


        $(document).on('change', '#hostel_id', function (e) {
            var hostel_id = $(this).val();
            getHostel(hostel_id, 0);

        });

        function getSectionByClass(class_id, section_id) {

            if (class_id != "" ) {
                $('#section_id').html("");
                var base_url = '<?php echo base_url() ?>';
                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                var url = "<?php $userdata = $this->customlib->getUserData();
                if (($userdata["role_id"] == 2)) {echo "getClassTeacherSection";} else {echo "getByClass";}?>";

                $.ajax({
                    type: "GET",
                    url: base_url + "sections/getByClass",
                    data: {'class_id': class_id},
                    dataType: "json",
                    beforeSend: function(){
                       $('#section_id').addClass('dropdownloading');
                   },
                   success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function(){
                  $('#section_id').removeClass('dropdownloading');
              }
          });
            }
        }


        function getHostel(hostel_id, hostel_room_id) {
         if(hostel_room_id == ""){
            hostel_room_id=0;
        }

        if (hostel_id != "") {

          $('#hostel_room_id').html("");


          var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
          $.ajax({
            type: "GET",
            url: baseurl + "admin/hostelroom/getRoom",
            data: {'hostel_id': hostel_id},
            dataType: "json",
            beforeSend: function(){
               $('#hostel_room_id').addClass('dropdownloading');
           },
           success: function (data) {
            $.each(data, function (i, obj)
            {
                var sel = "";
                if (hostel_room_id == obj.id) {
                    sel = "selected";
                }

                div_data += "<option value=" + obj.id + " " + sel + ">" + obj.room_no+" ("+obj.room_type+")" + "</option>";

            });
            $('#hostel_room_id').append(div_data);
        },
        complete: function(){
          $('#hostel_room_id').removeClass('dropdownloading');
      }
  });
      }
  }

});
    function auto_fill_guardian_address() {
        if ($("#autofill_current_address").is(':checked'))
        {
            $('#current_address').val($('#guardian_address').val());
        }
    }
    function auto_fill_address() {
        if ($("#autofill_address").is(':checked'))
        {
            $('#permanent_address').val($('#current_address').val());
        }
    }
    $('input:radio[name="guardian_is"]').change(
        function () {
            if ($(this).is(':checked')) {
                var value = $(this).val();
                if (value == "father") {
                    $('#guardian_name').val($('#father_name').val());
                    $('#guardian_phone').val($('#father_phone').val());
                    $('#guardian_occupation').val($('#father_occupation').val());
                    $('#guardian_relation').val("Father")
                } else if (value == "mother") {
                    $('#guardian_name').val($('#mother_name').val());
                    $('#guardian_phone').val($('#mother_phone').val());
                    $('#guardian_occupation').val($('#mother_occupation').val());
                    $('#guardian_relation').val("Mother")
                } else {
                    $('#guardian_name').val("");
                    $('#guardian_phone').val("");
                    $('#guardian_occupation').val("");
                    $('#guardian_relation').val("")
                }
            }
        });


    </script>

    <script type="text/javascript">
        $(".mysiblings").click(function () {
            $('.sibling_msg').html("");
            $('.modal_title').html('<b>' + "<?php echo $this->lang->line('sibling'); ?>" + '</b>');
            $('#mySiblingModal').modal({
                backdrop: 'static',
                keyboard: false,
                show: true
            });
        });
    </script>

    <script type="text/javascript">

        $(document).on('change', '#sibiling_class_id', function (e) {
            $('#sibiling_section_id').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#sibiling_section_id').append(div_data);
                }
            });
        });

        $(document).on('change', '#sibiling_section_id', function (e) {
            getStudentsByClassAndSection();
        });

        function getStudentsByClassAndSection() {
            $('#sibiling_student_id').html("");
            var class_id = $('#sibiling_class_id').val();
            var section_id = $('#sibiling_section_id').val();
            var student_id = '<?php echo set_value('student_id') ?>';
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "student/getByClassAndSection",
                data: {'class_id': class_id, 'section_id': section_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected=selected";
                        }
                        div_data += "<option value=" + obj.id + ">" + obj.firstname + " " + obj.lastname +" ("+obj.roll_no+") "+ "</option>";
                    });
                    $('#sibiling_student_id').append(div_data);
                }
            });
        }

        $(document).on('click', '.add_sibling', function () {
            var student_id = $('#sibiling_student_id').val();
            var base_url = '<?php echo base_url() ?>';
            if (student_id.length > 0) {
                $.ajax({
                    type: "GET",
                    url: base_url + "student/getStudentRecordByID",
                    data: {'student_id': student_id},
                    dataType: "json",
                    success: function (data) {
                        $('#sibling_name').text("Sibling: " + data.firstname + " " + data.lastname);
                        $('#sibling_name_next').val(data.firstname + " " + data.lastname);
                        $('#sibling_id').val(student_id);
                        $('#father_name').val(data.father_name);
                        $('#father_phone').val(data.father_phone);
                        $('#father_occupation').val(data.father_occupation);
                        $('#mother_name').val(data.mother_name);
                        $('#mother_phone').val(data.mother_phone);
                        $('#mother_occupation').val(data.mother_occupation);
                        $('#guardian_name').val(data.guardian_name);
                        $('#guardian_relation').val(data.guardian_relation);
                        $('#guardian_address').val(data.guardian_address);
                        $('#guardian_phone').val(data.guardian_phone);
                        $('#state').val(data.state);
                        $('#city').val(data.city);
                        $('#pincode').val(data.pincode);
                        $('#current_address').val(data.current_address);
                        $('#permanent_address').val(data.permanent_address);
                        $('#guardian_occupation').val(data.guardian_occupation);
                        $("input[name=guardian_is][value='" + data.guardian_is + "']").prop("checked", true);
                        $('#mySiblingModal').modal('hide');
                    }
                });
            } else {
                $('.sibling_msg').html("<div class='alert alert-danger'>No Student Selected</div>");
            }

        });
    </script>
    <script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>