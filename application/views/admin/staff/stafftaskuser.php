<div class="content-wrapper">  
    <section class="content-header">
        <h1><i class="fa fa-sitemap"></i> <?php echo $this->lang->line('human_resource'); ?>
            <?php
            if ($this->rbac->hasPrivilege('approve_leave_request', 'can_add')) {
                ?>
                <!-- <small class="pull-right"><a href="#addleave" onclick="addLeave()" role="button" class="btn btn-primary btn-sm checkbox-toggle pull-right edit_setting" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $this->lang->line('add'); ?> <?php echo $this->lang->line('leave_request'); ?></a></small> -->
            <?php } ?></h1>


    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Task Management</h3> <?php
            if ($this->rbac->hasPrivilege('approve_leave_request', 'can_add')) {
                ?>
                <!-- <small class="pull-right"><a href="#addleave" onclick="addLeave()" role="button" class="btn btn-primary btn-sm checkbox-toggle pull-right edit_setting" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $this->lang->line('add'); ?> Task</a></small> -->
            <?php } ?>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="row"> 
                            <div class="col-md-12">
                                <div class="tab-pane active table-responsive no-padding">
                                    <div class="download_label"><?php echo $this->lang->line('approve_leave_request'); ?></div>
                                    <table class="table table-striped table-bordered table-hover example">
                                        <thead>

                                        <th>#</th>
                                        <th><?php echo $this->lang->line('staff'); ?></th>
                                        <th>Task Description</th>
                                        <th>Deadline Date</th>
                                        <th><?php echo $this->lang->line('status'); ?></th>
                                        <th class="text-right no-print"><?php echo $this->lang->line('action'); ?></th>

                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            foreach ($task_request as $key => $value) {
                                                ?>
                                                <tr>   

                                                <td><?php echo $i ?></td>
                                                    <td><span data-toggle="popover" class="detail_popover" data-original-title="" title=""><?php echo $value['name'] . " " . $value['surname']; ?></span>
                                                        <div class="fee_detail_popover" style="display: none"><?php echo $this->lang->line('staff_id'); ?>: <?php echo $value['employee_id']; ?></div></td>
                                                    <td><?php echo $value["task_desc"] ?></td>
                                                    <td><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($value["deadline_date"])); ?></td>
                                                    <?php
                                                    if ($value["status"] == "2") {
                                                        // $label = "class='label label-success'";
                                                        $label = "<span data-toggle=\"popover\" class=\"detail_popover\" data-original-title=\"\" title=\"\"><small class=\"label label-warning\">Pending</small></span>";
                                                    } else if ($value["status"] == "1") {
                                                        // $label = "class='label label-warning'";
                                                        $label = "<span data-toggle=\"popover\" class=\"detail_popover\" data-original-title=\"\" title=\"\"><small class=\"label label-success\">Complete</small></span>";
                                                    }
                                                    ?>
                                                    <td><?php echo $label ?></td>
                                                    <!-- <td><?php //echo date($this->customlib->getSchoolDateFormat(), strtotime($value["leave_from"])) ?> - <?php //echo date($this->customlib->getSchoolDateFormat(), strtotime($value["leave_to"])) ?></td> -->

                                                    <!-- <td><?php  //echo $value["leave_days"]; ?></td> -->
                                                    
                                                    

                                                        <!-- <div class="fee_detail_popover" style="display: none"><?php //echo $this->lang->line('submitted_by'); ?>: <?php //echo $value['applied_by']; ?></div></td> -->
                                                    <td class="pull-right no-print">
                                                    <?php
                                                            if ($this->rbac->hasPrivilege('assigned_task_notes', 'can_view')) {
                                                                ?> 
                                                    <a data-placement="left" href="#viewtasknotes" onclick="viewNotes('<?php echo $value["id"] ?>')" role="button" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo "View Notes"; ?>" ><i class="fa fa-eye"></i></a>
                                                    <?php
                                                            }
                                                                ?> 

                                                    <?php
                                                            if ($this->rbac->hasPrivilege('assigned_task_notes', 'can_add')) {
                                                                ?> 
                                                    <a data-placement="left" href="#addtasknote" onclick="addNote('<?php echo $value["id"] ?>')" role="button" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo "Add Note"; ?>" ><i class="fa fa-plus"></i></a>
                                                    <?php
                                                            }
                                                                ?> 
                                                        <a data-placement="left" href="#leavedetails" onclick="getRecord('<?php echo $value["id"] ?>')" role="button" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('view'); ?>" ><i class="fa fa-reorder"></i></a>
                                                                <a data-placement="left" href="#editleave" onclick="editRecord('<?php echo $value["id"] ?>')" role="button" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>" ><i class="fa fa-pencil"></i></a>
                                                                                   
                                                    </td>

                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                            ?>                         


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>               
                </div>
            </div> </div>

    </section>
</div>

<div id="leavedetail" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('details'); ?></h4>
            </div>
            <div class="modal-body">

            <div class="row">
                    <form role="form" id="edit2task_form" method="post" enctype="multipart/form-data" action="">

                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label>
                                <?php echo $this->lang->line('role'); ?></label><small class="req"> *</small>
                            <select name="role1" id="role1"  class="form-control" onchange="getEmployeeName(this.value)" disabled>
                                <option value="" ><?php echo $this->lang->line('select') ?></option>
                                <?php foreach ($staffrole as $rolekey => $rolevalue) {
                                    ?>
                                    <option value="<?php echo $rolevalue["id"] ?>"><?php echo $rolevalue["type"] ?></option>
                                <?php } ?>
                            </select>
                            <span class="text-danger"><?php echo form_error('role'); ?></span>
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('name'); ?></label><small class="req"> *</small>
                            <select name="empname1" id="empname1" value=""onchange="   getLeaveTypeDDL(this.value)"  class="form-control" disabled>
                                <option value="" selected><?php echo $this->lang->line('select') ?></option>
                            </select> 
                            <span class="text-danger"><?php echo form_error('empname'); ?></span>
                        </div>
                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label>Deadline  <?php echo $this->lang->line('date'); ?></label>
                            <input type="text" id="deadline_date1" name="deadline_date1" value="<?php echo date($this->customlib->getSchoolDateFormat()) ?>" class="form-control date" disabled>

                        </div>

                        <!-- <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6 ">
                            <label>
                                <?php echo $this->lang->line('leave_type'); ?></label><small class="req"> *</small>
                            <div id="leavetypeddl">
                                <select name="leave_type" id="leave_type" class="form-control" >
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php foreach ($leavetype as $leave_key => $leave_value) {
                                        ?>
                                        <option value="<?php echo $leave_value["id"] ?>"><?php echo $leave_value["type"] ?></option>
                                    <?php }
                                    ?>
                                </select>
                            </div>
                            <span class="text-danger"><?php echo form_error('leave_type'); ?></span>
                        </div> -->
                        <!-- <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <label><?php echo $this->lang->line('leave'); ?> <?php echo $this->lang->line('date'); ?>:</label>

                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" readonly name="leavedates" class="form-control pull-right" id="reservation">
                            </div>

                            <!-- /.input group 
                        </div> -->

                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('status'); ?> </label>
                            <br/>
                            <label class="radio-inline">

                            <input type="radio" value="2" name="addstatus1" checked disabled><?php echo $status["pending"] ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" value="1"  name="addstatus1" disabled>Complete</label>
                            <label class="radio-inline">

                                <!-- <input type="radio" value="<?php echo "disapprove" ?>"  name="addstatus"><?php echo $status["disapprove"] ?></label> -->


                            <span class="text-danger"><?php echo form_error('addstatus'); ?></span>
                        </div>
                        <!-- <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('reason'); ?></label><br/>
                            <textarea name="reason" id="reason" style="resize: none;" rows="4" class="form-control"></textarea>
                            
                        </div> -->
                        <input type="hidden" name="task_id" id="task_id">
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12" id="reason">
                            <label>Task Description</label>

                            <textarea class="form-control" style="resize: none;" rows="4" id="task_desc1" name="task_desc1" placeholder="" disabled></textarea>
                            <span class="text-danger"><?php echo form_error('task_desc'); ?></span>

                        </div>
                        <!-- <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('attach_document'); ?></label>
                            <input type="file" id="file" name="userfile" class="filestyle form-control">
                            <input type="hidden" id="filename" name="filename" > 
                        </div> -->

                        


                        <div class="clearfix"></div>

                        

                        <!-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <button type="submit" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('save'); ?></button>
                            <input type="reset"  name="resetbutton" id="resetbutton" style="display:none">
                            <button type="button" style="display: none;" id="clearform" onclick="clearForm(this.form)" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('clear'); ?></button>

                        </div> -->




                    </form>                  
                </div>
            </div>
        </div>
    </div>
</div>


<div id="addleave" class="modal fade " role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('add'); ?>&nbsp;<?php echo $this->lang->line('details'); ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form" id="addtask_form" method="post" enctype="multipart/form-data" action="">

                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label>
                                <?php echo $this->lang->line('role'); ?></label><small class="req"> *</small>
                            <select name="role" id="role"  class="form-control" onchange="getEmployeeName(this.value)" disabled>
                                <option value="" ><?php echo $this->lang->line('select') ?></option>
                                <?php foreach ($staffrole as $rolekey => $rolevalue) {
                                    ?>
                                    <option value="<?php echo $rolevalue["id"] ?>"><?php echo $rolevalue["type"] ?></option>
                                <?php } ?>
                            </select>
                            <span class="text-danger"><?php echo form_error('role'); ?></span>
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('name'); ?></label><small class="req"> *</small>
                            <select name="empname" id="empname" value=""onchange="   getLeaveTypeDDL(this.value)"  class="form-control" disabled>
                                <option value="" selected><?php echo $this->lang->line('select') ?></option>
                            </select> 
                            <span class="text-danger"><?php echo form_error('empname'); ?></span>
                        </div>
                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label>Deadline  <?php echo $this->lang->line('date'); ?></label>
                            <input type="text" id="deadline_date" name="deadline_date" value="<?php echo date($this->customlib->getSchoolDateFormat()) ?>" class="form-control date" disabled>

                        </div>

                        <!-- <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6 ">
                            <label>
                                <?php echo $this->lang->line('leave_type'); ?></label><small class="req"> *</small>
                            <div id="leavetypeddl">
                                <select name="leave_type" id="leave_type" class="form-control" >
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php foreach ($leavetype as $leave_key => $leave_value) {
                                        ?>
                                        <option value="<?php echo $leave_value["id"] ?>"><?php echo $leave_value["type"] ?></option>
                                    <?php }
                                    ?>
                                </select>
                            </div>
                            <span class="text-danger"><?php echo form_error('leave_type'); ?></span>
                        </div> -->
                        <!-- <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <label><?php echo $this->lang->line('leave'); ?> <?php echo $this->lang->line('date'); ?>:</label>

                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" readonly name="leavedates" class="form-control pull-right" id="reservation">
                            </div>

                            <!-- /.input group 
                        </div> -->

                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('status'); ?> </label>
                            <br/>
                            <label class="radio-inline">

                            <input type="radio" value="2" name="addstatus" checked><?php echo $status["pending"] ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" value="1"  name="addstatus" >Complete</label>
                            <label class="radio-inline">

                                <!-- <input type="radio" value="<?php echo "disapprove" ?>"  name="addstatus"><?php echo $status["disapprove"] ?></label> -->


                            <span class="text-danger"><?php echo form_error('addstatus'); ?></span>
                        </div>
                        <!-- <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('reason'); ?></label><br/>
                            <textarea name="reason" id="reason" style="resize: none;" rows="4" class="form-control"></textarea>
                            
                        </div> -->
                        <input type="hidden" name="task_id" id="task_id">
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12" id="reason">
                            <label>Task Description</label>

                            <textarea class="form-control" style="resize: none;" rows="4" id="task_desc" name="task_desc" placeholder="" disabled></textarea>
                            <span class="text-danger"><?php echo form_error('task_desc'); ?></span>

                        </div>
                        <!-- <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('attach_document'); ?></label>
                            <input type="file" id="file" name="userfile" class="filestyle form-control">
                            <input type="hidden" id="filename" name="filename" > 
                        </div> -->

                        


                        <div class="clearfix"></div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <button type="submit" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('save'); ?></button>
                            <input type="reset"  name="resetbutton" id="resetbutton" style="display:none">
                            <button type="button" style="display: none;" id="clearform" onclick="clearForm(this.form)" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('clear'); ?></button>

                        </div>




                    </form>                  
                </div>
            </div>
        </div>
    </div>
</div>



<div id="editleave" class="modal fade " role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('edit'); ?>&nbsp;<?php echo $this->lang->line('details'); ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form" id="edittask_form" method="post" enctype="multipart/form-data" action="">

                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label>
                                <?php echo $this->lang->line('role'); ?></label><small class="req"> *</small>
                            <select name="edit_role" id="edit_role"  class="form-control" onchange="getEmployeeNameEdit(this.value)">
                                <option value="" ><?php echo $this->lang->line('select') ?></option>
                                <?php foreach ($staffrole as $rolekey => $rolevalue) {
                                    if($rolevalue["type"] == "Admin" || $rolevalue["type"] == "Super Admin" || $rolevalue["type"] == "Teacher"){
                                    ?>
                                    <option value="<?php echo $rolevalue["id"] ?>"><?php echo $rolevalue["type"] ?></option>
                                <?php }} ?>
                            </select>
                            <span class="text-danger"><?php echo form_error('edit_role'); ?></span>
                        </div>
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('name'); ?></label><small class="req"> *</small>
                            <select name="edit_empname" id="edit_empname" value=""onchange="   getLeaveTypeDDL(this.value)"  class="form-control">
                                <option value="" selected><?php echo $this->lang->line('select') ?></option>
                            </select> 
                            <span class="text-danger"><?php echo form_error('edit_empname'); ?></span>
                        </div>
                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label>Deadline  <?php echo $this->lang->line('date'); ?></label>
                            <input type="text" id="edit_deadline_date" name="edit_deadline_date" value="<?php echo date($this->customlib->getSchoolDateFormat()) ?>" class="form-control date">

                        </div>

                        <!-- <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6 ">
                            <label>
                                <?php echo $this->lang->line('leave_type'); ?></label><small class="req"> *</small>
                            <div id="leavetypeddl">
                                <select name="leave_type" id="leave_type" class="form-control" >
                                    <option value=""><?php echo $this->lang->line('select') ?></option>
                                    <?php foreach ($leavetype as $leave_key => $leave_value) {
                                        ?>
                                        <option value="<?php echo $leave_value["id"] ?>"><?php echo $leave_value["type"] ?></option>
                                    <?php }
                                    ?>
                                </select>
                            </div>
                            <span class="text-danger"><?php echo form_error('leave_type'); ?></span>
                        </div> -->
                        <!-- <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <label><?php echo $this->lang->line('leave'); ?> <?php echo $this->lang->line('date'); ?>:</label>

                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" readonly name="leavedates" class="form-control pull-right" id="reservation">
                            </div>

                            <!-- /.input group 
                        </div> -->

                        <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('status'); ?> </label>
                            <br/>
                            <label class="radio-inline">

                            <input type="radio" value="2" name="editstatus" checked><?php echo $status["pending"] ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" value="1"  name="editstatus">Complete</label>
                            <label class="radio-inline">

                          


                            <span class="text-danger"><?php echo form_error('editstatus'); ?></span>
                        </div>
                        <!-- <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('reason'); ?></label><br/>
                            <textarea name="reason" id="reason" style="resize: none;" rows="4" class="form-control"></textarea>
                            
                        </div> -->
                        <input type="hidden" name="edit_task_id" id="edit_task_id">
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12" id="reason">
                            <label>Task Description</label>

                            <textarea class="form-control" style="resize: none;" rows="4" id="edit_task_desc" name="edit_task_desc" placeholder=""></textarea>
                            <span class="text-danger"><?php echo form_error('edit_task_desc'); ?></span>

                        </div>
                        <!-- <div class="form-group  col-xs-12 col-sm-12 col-md-12 col-lg-6">
                            <label><?php echo $this->lang->line('attach_document'); ?></label>
                            <input type="file" id="file" name="userfile" class="filestyle form-control">
                            <input type="hidden" id="filename" name="filename" > 
                        </div> -->

                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <label>Update</label>

                            <textarea class="form-control" style="resize: none;" rows="4" id="edit_task_update" name="edit_task_update" placeholder=""></textarea>
                            <span class="text-danger"><?php echo form_error('edit_task_update'); ?></span>

                        </div>

                        


                        <div class="clearfix"></div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <button type="submit" class="btn btn-primary submit_editLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('edit'); ?></button>
                            <input type="reset"  name="resetbutton" id="resetbutton" style="display:none">
                            <button type="button" style="display: none;" id="clearform" onclick="clearForm(this.form)" class="btn btn-primary submit_editLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('clear'); ?></button>

                        </div>




                    </form>                  
                </div>
            </div>
        </div>
    </div>
</div>

<div id="addnote" class="modal fade " role="dialog" style="overflow:auto">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('add'); ?>&nbsp;<?php echo "Note"; ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form" id="addnote_form" method="post" enctype="multipart/form-data" action="">

                      
                     

                        <input type="hidden" name="note_task_id" id="note_task_id">
                        <div class="form-group col-xs-12 col-sm-12 col-md-12 col-lg-12" id="reason">
                            <label>Note Content</label>

                       
                            <textarea class="form-control" id="note_content" name="note_content" placeholder=""></textarea>
                            <span class="text-danger"><?php echo form_error('note_content'); ?></span>

                        </div>
                     

                        


                        <div class="clearfix"></div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <button type="submit" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('save'); ?></button>
                            <input type="reset"  name="resetbutton" id="resetbutton" style="display:none">
                            <button type="button" style="display: none;" id="clearform" onclick="clearForm(this.form)" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('clear'); ?></button>

                        </div>




                    </form>                  
                </div>
            </div>
        </div>
    </div>
</div>




<div id="viewnotes" class="modal fade " role="dialog" >
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('view'); ?>&nbsp;<?php echo "Notes"; ?></h4>
            </div>
            <div style="max-height:500px;overflow:auto" class="modal-body">

                <div class="row">
            
                      
                  <ul id="itemList">
                    <!-- <li>
                    111111111111111111
                    </li> -->
                  
                  </ul>
</div>
                        


                        <div class="clearfix"></div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <input type="reset"  name="resetbutton" id="resetbutton" style="display:none">
                            <button type="button" style="display: none;" id="clearform" onclick="clearForm(this.form)" class="btn btn-primary submit_addLeave pull-right" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('clear'); ?></button>

          
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    /*--dropify--*/
    $(document).ready(function () {
        // Basic
        $('.filestyle').dropify();
    });
    /*--end dropify--*/
</script>

<script type="text/javascript">

    $(document).ready(function () {
        // $('#role').prop('readonly', true);
        // $('#deadline_date').prop('readonly', true);
        document.getElementById("deadline_date").readOnly = true; 
        $('.detail_popover').popover({
            placement: 'right',
            title: '',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });

        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';

        $('#leavefrom,#leaveto').datepicker({
            format: date_format,
            autoclose: true
        });
        $('#reservation').daterangepicker();
    });

    function addLeave() {
        $('input:radio[name=addstatus]').attr('checked', false);
        $('input[type=text]').val('');
        $('textarea[name="reason"]').text('');
        $('textarea[name="remark"]').text('');
        $("#resetbutton").click();
        $("#clearform").click();
        $('input:radio[name=addstatus]')[0].checked = true;

        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';

        
        $('#reservation').daterangepicker();
        var date = '<?php echo date("Y-m-d") ?>';
        $('input[type=text][name=applieddate]').val(new Date(date).toString("MM/dd/yyyy"));

        $('#addleave').modal({
            show: true,
            backdrop: 'static',
            keyboard: false
        });
    }



    function viewNotes(id) {

  var base_url = '<?php echo base_url() ?>';
  $.ajax({
            url: base_url + 'admin/taskrequest/viewTaskNotes',
            type: 'POST',
            data: {id: id},
            dataType: "json",
            success: function (result) {
                var noteList = $('#itemList');
                noteList.empty(); // Clear any existing items
                if (result.length === 0) {
          noteList.append('<h4 align="center">No Task Notes Available.</h4>'); // Message if no data is returned
        } else {
          // Loop through the response and append each item to the UL
          $.each(result, function(index, note) {
            noteList.append('<li>' + '<div style="margin:5px"><strong>Content:</strong> ' + note.note_content + '</div>' + '<div style="margin:5px"><strong>Created By:</strong> ' + note.created_by + '</div>' +'<div style="margin:5px"><strong>Date Time:</strong> ' + note.created_datetime + '</div>'+ '</li>'); // Adjust according to your data structure
            noteList.append('<br>'); // Adjust according to your data structure
          });
        }
                console.log(result)
            }
        });
        $('#viewnotes').modal({
            show: true,
            backdrop: 'static',
            keyboard: false
        });

    }
    function getRecord(id) {
        // $('input:radio[name=addstatus]').attr('checked', false);
        $('input:radio[name=addstatus1]').attr('checked', false);
        var base_url = '<?php echo base_url() ?>';
        $.ajax({
            url: base_url + 'admin/taskrequest/taskRecord',
            type: 'POST',
            data: {id: id},
            dataType: "json",
            success: function (result) {
                
                setEmployeeName(result[0].role_id, result[0].staff_id);
                // getLeaveTypeDDL(result.staff_id, result.lid);
               $('#role1').val(result[0].role_id);
                //$('#empname').val(result[0].staff_id);
                
                $('input[name="deadline_date1"]').val(new Date(result[0].deadline_date).toString("MM/dd/yyyy"));
                // $('input[name="leavefrom"]').val(new Date(result.leave_from).toString("MM/dd/yyyy"));
                // $('input[name="filename"]').val(result.document_file);
                // $('input[name="leavedates"]').val(result.leavefrom + '-' + result.leaveto);

                $('input[name="task_id1"]').val(id);
                $('textarea[name="task_desc1"]').text(result[0].task_desc);
                // $('textarea[name="remark"]').text(result.admin_remark);

                if (result[0].status == 1) {

                    $('input:radio[name=addstatus1]')[1].checked = true;

                } else if (result[0].status == 2) {
                    $('input:radio[name=addstatus1]')[0].checked = true;

                } 


            }
        });
     
        $('#leavedetails').modal({
            show: true,
            backdrop: 'static',
            keyboard: false
        });
    }
    ;



    $(document).on('click', '.submit_schsetting', function (e) {
        var $this = $(this);
        $this.button('loading');
        $.ajax({
            url: '<?php echo site_url("admin/leaverequest/leaveStatus") ?>',
            type: 'post',
            data: $('#leavedetails_form').serialize(),
            dataType: 'json',
            success: function (data) {

                if (data.status == "fail") {

                    var message = "";
                    $.each(data.error, function (index, value) {

                        message += value;
                    });
                    errorMsg(message);
                } else {

                    successMsg(data.message);
                    window.location.reload(true);
                }

                $this.button('reset');
            }
        });
    });

    function checkStatus(status) {


        if (status == 'approve') {

            $("#reason").hide();
        } else if (status == 'pending') {

            $("#reason").hide();
        } else if (status == 'disapprove') {

            $("#reason").show();
        }

    }


    $(document).ready(function (e) {
        $("#addnote_form").on('submit', (function (e) {
            e.preventDefault();
            $.ajax({
                url: "<?php echo site_url("admin/taskrequest/addTaskNote") ?>",
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                success: function (data)
                {
                    //alert(data);
                    if (data.status == "fail") {

                        var message = "";
                        $.each(data.error, function (index, value) {

                            message += value;
                        });
                        errorMsg(message);
                    } else {

                        successMsg(data.message);
                        window.location.reload(true);
                    }
                }
            });
         
        }));
        $("#addtask_form").on('submit', (function (e) {

            e.preventDefault();
            $.ajax({
                url: "<?php echo site_url("admin/taskrequest/updateStatus") ?>",
                type: "POST",
                data: new FormData(this),
                dataType: 'json',
                contentType: false,
                cache: false,
                processData: false,
                success: function (data)
                {
                    //alert(data);
                    if (data.status == "fail") {

                        var message = "";
                        $.each(data.error, function (index, value) {

                            message += value;
                        });
                        errorMsg(message);
                    } else {

                        successMsg(data.message);
                        window.location.reload(true);
                    }
                }
            });
        }));




        $("#edittask_form").on('submit', (function (e) {

e.preventDefault();
$.ajax({
    url: "<?php echo site_url("admin/taskrequest/editTask") ?>",
    type: "POST",
    data: new FormData(this),
    dataType: 'json',
    contentType: false,
    cache: false,
    processData: false,
    success: function (data)
    {
        // alert('hi');
        if (data.status == "fail") {

            var message = "";
            $.each(data.error, function (index, value) {

                message += value;
            });
            errorMsg(message);
        } else {

            successMsg(data.message);
            window.location.reload(true);
        }
    }
});
}));


    });


    function getEmployeeName(role) {
        var ne = "";
        var base_url = '<?php echo base_url() ?>';
        $("#empname").html('<option value=><?php echo $this->lang->line('select') ?></option>');
        var div_data = "";
        $.ajax({
            type: "POST",
            url: base_url + "admin/staff/getEmployeeByRole",
            data: {'role': role},
            dataType: "json",
            success: function (data) {
                $.each(data, function (i, obj)
                {


                    div_data += "<option value='" + obj.id + "' >" + obj.name + " " + obj.surname + " " + "(" + obj.employee_id + ")</option>";
                });

                $('#empname').append(div_data);
            }
        });
    }

    function getEmployeeNameEdit(role) {
        var ne = "";
        var base_url = '<?php echo base_url() ?>';
        $("#edit_empname").html('<option value=><?php echo $this->lang->line('select') ?></option>');
        var div_data = "";
        $.ajax({
            type: "POST",
            url: base_url + "admin/staff/getEmployeeByRole",
            data: {'role': role},
            dataType: "json",
            success: function (data) {
                $.each(data, function (i, obj)
                {


                    div_data += "<option value='" + obj.id + "' >" + obj.name + " " + obj.surname + " " + "(" + obj.employee_id + ")</option>";
                });

                $('#edit_empname').append(div_data);
            }
        });
    }

    function setEmployeeName(role, id = '') {
        var ne = "";
        var base_url = '<?php echo base_url() ?>';
        $("#empname").html("<option value=><?php echo $this->lang->line('select') ?></option>");
        var div_data = "";
        $.ajax({
            type: "POST",
            url: base_url + "admin/staff/getEmployeeByRole",
            data: {'role': role},
            dataType: "json",
            success: function (data) {
                // console.log(data);
                $.each(data, function (i, obj)
                {
                    if (obj.id == id) {
                        ne = 'selected';
                    } else {
                        ne = "";
                    }

                    div_data += "<option value='" + obj.id + "' " + ne + " >" + obj.name + " " + obj.surname + " " + "(" + obj.employee_id + ")</option>";
                });

                $('#empname').append(div_data);

            }
        });

    }



    function setEmployeeNameEdit(role, id = '') {
        var ne = "";
        var base_url = '<?php echo base_url() ?>';
        $("#edit_empname").html("<option value=><?php echo $this->lang->line('select') ?></option>");
        var div_data = "";
        $.ajax({
            type: "POST",
            url: base_url + "admin/staff/getEmployeeByRole",
            data: {'role': role},
            dataType: "json",
            success: function (data) {
                console.log(data);
                $.each(data, function (i, obj)
                {
                    if (obj.id == id) {
                        ne = 'selected';
                    } else {
                        ne = "";
                    }

                    div_data += "<option value='" + obj.id + "' " + ne + " >" + obj.name + " " + obj.surname + " " + "(" + obj.employee_id + ")</option>";
                });

                $('#edit_empname').append(div_data);

            }
        });

    }


    function getLeaveTypeDDL(id, lid = '') {
        var base_url = '<?php echo base_url() ?>';
        $.ajax({
            url: base_url + 'admin/leaverequest/countLeave/' + id,
            type: 'POST',
            data: {lid: lid},
            //dataType: "json",
            success: function (result) {

                $("#leavetypeddl").html(result);


            }

        });
    }
    function addNote(id) {

      
        $('input[name="note_task_id"]').val(id);
        $('#addnote').modal({
            show: true,
            backdrop: 'static',
            keyboard: false
        });
    }
    function editRecord(id) {
   
        // var leave_from = '05/01/2018';
        // var leave_to = '05/10/2018';
        
        $('textarea[name="edit_task_desc"]').text('');

        // $('textarea[name="remark"]').text('');
        $('input:radio[name=editstatus]').attr('checked', false);

        var base_url = '<?php echo base_url() ?>';
        $.ajax({
            url: base_url + 'admin/taskrequest/taskRecord',
            type: 'POST',
            data: {id: id},
            dataType: "json",
            success: function (result) {
                //console.log(result[0].task_desc);

                // leave_from = result.leavefrom;
                // leave_to = result.leaveto;

                
                setEmployeeNameEdit(result[0].role_id, result[0].staff_id);
                // getLeaveTypeDDL(result.staff_id, result.lid);
               $('#edit_role').val(result[0].role_id);
                //$('#empname').val(result[0].staff_id);
                
                $('input[name="edit_deadline_date"]').val(new Date(result[0].deadline_date).toString("MM/dd/yyyy"));
                // $('input[name="leavefrom"]').val(new Date(result.leave_from).toString("MM/dd/yyyy"));
                // $('input[name="filename"]').val(result.document_file);
                // $('input[name="leavedates"]').val(result.leavefrom + '-' + result.leaveto);

                $('input[name="edit_task_id"]').val(id);
                $('textarea[name="edit_task_desc"]').text(result[0].task_desc);
                $('textarea[name="edit_task_update"]').text(result[0].task_update);
                // $('textarea[name="remark"]').text(result.admin_remark);

                if (result[0].status == 1) {

                    $('input:radio[name=editstatus]')[1].checked = true;

                } else if (result[0].status == 2) {
                    $('input:radio[name=editstatus]')[0].checked = true;

                } 

                // $('#reservation').daterangepicker({
                //     startDate: leave_from,
                //     endDate: leave_to
                // });
                //$('#empname').val(result[0].staff_id);
            }
        });
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['m' => 'mm', 'd' => 'dd', 'Y' => 'yyyy',]) ?>';

      


        $('#editleave').modal({
            show: true,
            backdrop: 'static',
            keyboard: false
        });
    }
    ;

    function clearForm(oForm) {

        var elements = oForm.elements;



        for (i = 0; i < elements.length; i++) {

            field_type = elements[i].type.toLowerCase();

            switch (field_type) {

                case "text":
                case "password":

                case "hidden":

                    elements[i].value = "";
                    break;

                case "select-one":
                case "select-multi":
                    elements[i].selectedIndex = "";
                    break;

                default:
                    break;
            }
        }
    }

</script>