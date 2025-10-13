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
                    <form id="form1" action="<?php echo site_url('student/student_incident_edit/'.$student_incident['id']) ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                       <?php //echo validation_errors(); ?>
                       <div class="">
                          <div class="bozero">
                             <h4 class="pagetitleh-whitebg"> Student Incident Report </h4>
                             <div class="around10">
                             <div class="flash_message">
<?php if ($this->session->flashdata('msg')) {?>
<?php echo $this->session->flashdata('msg') ?>
<?php }?>
                                        </div>
                                <?php if (isset($error_message)) {  ?>
                                    <div class="alert alert-warning"><?php echo $error_message; ?></div>
                                <?php } ?>
                                <?php echo $this->customlib->getCSRF(); ?>
                                <input type="hidden" name="student_incident_id" value="<?php echo set_value('id', $student_incident['id']); ?>">
                               
                        <div class="bozero">
                            <h4 class="pagetitleh2">Student Incident Report Detail</h4>
                        <div class="around10">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Staff Member Name</label><small class="req"> *</small>
                                        <input id="staff_name" name="staff_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('staff_name',$student_incident['staff_name']); ?>" />
                                        <span class="text-danger"><?php echo form_error('staff_name'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Date & Time of incident</label><small class="req"> *</small>
                                        <input id="date_time_incident" name="date_time_incident" placeholder="" type="text" class="form-control datetime"  value="<?php echo set_value('date_time_incident',$student_incident['date_time_incident']); ?>" />
                                        <span class="text-danger"><?php echo form_error('date_time_incident'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Location of incident</label><small class="req"> *</small>
                                        <input id="location_incident" name="location_incident" placeholder="" type="text" class="form-control"  value="<?php echo set_value('location_incident',$student_incident['location_incident']); ?>" />
                                        <span class="text-danger"><?php echo form_error('location_incident'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Date Recorded</label><small class="req"> *</small>
                                        <input id="date_recorded" name="date_recorded" placeholder="" type="date" class="form-control"  value="<?php echo set_value('date_recorded',$student_incident['date_recorded']); ?>" />
                                        <span class="text-danger"><?php echo form_error('date_recorded'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Description of the incident</label>
                                        <textarea class="form-control" rows="3" placeholder="" name="desc_incident"><?php echo set_value('desc_incident',$student_incident['desc_incident']); ?></textarea>
                                        <span class="text-danger"><?php echo form_error('desc_incident'); ?></span>
                                    </div>
                                </div>
                            </div>        
                        </div>
                    </div>
                    <div class="bozero">
                        <h4 class="pagetitleh2">People Involved</h4>
                        <div class="around10">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Name</label><small class="req"> *</small>
                                                <input id="people_name" name="people_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_name',$student_incident['people_name']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_name'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Phone</label><small class="req"> *</small>
                                                <input id="people_phone" name="people_phone" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_phone',$student_incident['people_phone']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_phone'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">2nd Name</label>
                                                <input id="people_name_2" name="people_name_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_name_2',$student_incident['people_name_2']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_name_2'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">2nd Phone</label>
                                                <input id="people_phone_2" name="people_phone_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_phone_2',$student_incident['people_phone_2']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_phone_2'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">3rd Name</label>
                                                <input id="people_name_3" name="people_name_3" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_name_3',$student_incident['people_name_3']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_name_3'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">3rd Phone</label>
                                                <input id="people_phone_3" name="people_phone_3" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_phone_3',$student_incident['people_phone_3']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_phone_3'); ?></span>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">4th Name</label>
                                                <input id="people_name_4" name="people_name_4" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_name_4',$student_incident['people_name_4']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_name_4'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">4th Phone</label>
                                                <input id="people_phone_4" name="people_phone_4" placeholder="" type="text" class="form-control"  value="<?php echo set_value('people_phone_4',$student_incident['people_phone_4']); ?>" />
                                                <span class="text-danger"><?php echo form_error('people_phone_4'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bozero">
                        <h4 class="pagetitleh2">Witnessses <small>(If Any)</small></h4>
                        <div class="around10">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Incident ID</label>
                                                <input id="incident_id" name="incident_id" placeholder="" type="number" class="form-control"  value="<?php echo set_value('incident_id'); ?>" />
                                                <span class="text-danger"><?php echo form_error('incident_id'); ?></span>
                                            </div>
                                        </div>
                                </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Witness Name</label>
                                                <input id="witness_name" name="witness_name" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_name',$student_incident['witness_name']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_name'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Witness Phone</label>
                                                <input id="witness_phone" name="witness_phone" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_phone',$student_incident['witness_phone']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_phone'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">2nd Witness Name</label>
                                                <input id="witness_name_2" name="witness_name_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_name_2',$student_incident['witness_name_2']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_name_2'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">2nd Witness Phone</label>
                                                <input id="witness_phone_2" name="witness_phone_2" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_phone_2',$student_incident['witness_phone_2']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_phone_2'); ?></span>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">3rd Witness Name</label>
                                                <input id="witness_name_3" name="witness_name_3" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_name_3',$student_incident['witness_name_3']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_name_3'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">3rd Witness Phone</label>
                                                <input id="witness_phone_3" name="witness_phone_3" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_phone_3',$student_incident['witness_phone_3']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_phone_3'); ?></span>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">4th Witness Name</label>
                                                <input id="witness_name_4" name="witness_name_4" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_name_4',$student_incident['witness_name_4']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_name_4'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">4th Witness Phone</label>
                                                <input id="witness_phone_4" name="witness_phone_4" placeholder="" type="text" class="form-control"  value="<?php echo set_value('witness_phone_4',$student_incident['witness_phone_4']); ?>" />
                                                <span class="text-danger"><?php echo form_error('witness_phone_4'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <?php
							if ($this->rbac->hasPrivilege('student_incident_management', 'can_edit')) {
								?>
                    <div class="bozero">
                            <h4 class="pagetitleh2">Management Use</h4>
                        <div class="around10">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Report read by</label>
                                                <input id="read_by" name="read_by" placeholder="" type="text" class="form-control"  value="<?php echo set_value('read_by',$student_incident['read_by']); ?>" />
                                                <span class="text-danger"><?php echo form_error('read_by'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Date Received</label>
                                                <input id="date_received" name="date_received" placeholder="" type="date" class="form-control"  value="<?php echo set_value('date_received',$student_incident['date_received']); ?>" />
                                                <span class="text-danger"><?php echo form_error('date_received'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Planned action</label>
                                                <textarea class="form-control" rows="3" placeholder="" name="planned_action"><?php echo set_value('planned_action',$student_incident['planned_action']); ?></textarea>
                                                <span class="text-danger"><?php echo form_error('planned_action'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Result after action</label>
                                                <textarea class="form-control" rows="3" placeholder="" name="result"><?php echo set_value('result',$student_incident['result']); ?></textarea>
                                                <span class="text-danger"><?php echo form_error('result'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Date Incident closed</label>
                                                <input id="date_incident" name="date_incident" placeholder="" type="date" class="form-control"  value="<?php echo set_value('date_incident',$student_incident['date_incident']); ?>" />
                                                <span class="text-danger"><?php echo form_error('date_incident'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                    
                        </div>
                    </div>
                    <?php }  ?>

                   <?php if ($this->rbac->hasPrivilege('admin', 'can_edit')): ?>
                    <style>
                        /* --- Admin Comments Styling --- */
                        .admin-comments-card {
                            border: 1px solid #dee2e6;
                            border-radius: 10px;
                            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
                            background-color: #fff;
                            margin-top: 1.5rem;
                        }
                    
                        .admin-comments-card .card-header {
                            background: #f8f9fa;
                            border-bottom: 1px solid #dee2e6;
                            font-weight: 600;
                            color: #333;
                        }
                    
                        .comment-box {
                            border-left: 4px solid #28a745;
                            background: #f9f9f9;
                            padding: 10px 12px;
                            border-radius: 6px;
                            margin-bottom: 10px;
                            transition: background 0.2s ease;
                        }
                    
                        .comment-box:hover {
                            background: #f1f1f1;
                        }
                    
                        .comment-meta {
                            font-size: 13px;
                            color: #777;
                            margin-bottom: 4px;
                        }
                    
                        .comment-user {
                            font-weight: 600;
                            color: #333;
                        }
                    
                        #admin_comment {
                            resize: none;
                            border-radius: 8px;
                            border-color: #ccc;
                        }
                    
                        #admin_comment:focus {
                            border-color: #28a745;
                            box-shadow: 0 0 0 0.15rem rgba(40,167,69,0.25);
                        }
                    
                        .add-comment-btn {
                            width: 42px;
                            height: 42px;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 18px;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                        }
                    
                        .add-comment-btn i {
                            margin: 0;
                        }
                    
                        .add-comment-btn:disabled {
                            opacity: 0.6;
                            cursor: not-allowed;
                        }
                    </style>

                    <div class="card admin-comments-card">
                        <div class="card-header">
                            <i class="fa fa-comments me-1"></i> Admin Comments
                        </div>
                        <div class="card-body">
                            <!-- Existing Comments -->
                            <div id="comment-list">
                                <?php if (!empty($comments)): ?>
                                    <?php foreach ($comments as $c): ?>
                                        <div class="comment-box">
                                            <div class="comment-meta">
                                                <span class="comment-user"><?php echo htmlspecialchars($c['user']); ?></span>
                                                <span class="float-end text-muted"><?php echo date('d M Y H:i', strtotime($c['datetime'])); ?></span>
                                            </div>
                                            <div><?php echo nl2br(htmlspecialchars($c['comment'])); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted mb-2">No comments yet.</p>
                                <?php endif; ?>
                            </div>
                                
                            <!-- New Comment Input -->
                            <div class="d-flex align-items-start gap-2 mt-3">
                                <textarea id="admin_comment" name="admin_comment" class="form-control" placeholder="Write a comment..." rows="2" style="flex: 1;"></textarea>
                                <button type="button" id="add-comment" class="btn btn-success add-comment-btn" title="Add Comment">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <small class="text-muted d-block mt-2">
                                You can add only one comment per update. Your comment will be visible to other admins.
                            </small>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('update'); ?></button>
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


<script>
document.addEventListener('DOMContentLoaded', function() {
    const addBtn = document.getElementById('add-comment');
    const textarea = document.getElementById('admin_comment');
    const commentList = document.getElementById('comment-list');

    addBtn?.addEventListener('click', function() {
        const comment = textarea.value.trim();
        if (!comment) {
            alert('Please enter a comment.');
            return;
        }

        const now = new Date();
        const timestamp = now.toLocaleString();

        // Show preview immediately
        const commentBox = document.createElement('div');
        commentBox.className = 'border p-2 mb-2 rounded bg-light';
        commentBox.innerHTML = `
            <strong>You</strong>
            <small class="text-muted float-end">${timestamp}</small>
            <div class="mt-1">${comment.replace(/\n/g, '<br>')}</div>
        `;
        commentList.appendChild(commentBox);

        // Disable adding another comment until save
        textarea.readOnly = true;
        addBtn.disabled = true;
    });
});
</script>

<script type="text/javascript">


    $(document).ready(function () {

        $(document).on('change keyup', '#incident_id', function (e) {
            var incident_id = $(this).val();
        
            $.ajax({
                    type: "GET",
                    url: base_url + "student/getWitnessData",
                    data: {
                        'incident_id': incident_id,
                },
                    dataType: "json",
                //     beforeSend: function(){
                //        $('#section_id').addClass('dropdownloading');
                //    },
                   success: function (data) {
                    $('#witness_name').val(data.witness_name);
                    $('#witness_phone').val(data.witness_phone);
                    $('#witness_name_2').val(data.witness_name_2);
                    $('#witness_phone_2').val(data.witness_phone_2);
                    $('#witness_name_3').val(data.witness_name_3);
                    $('#witness_phone_3').val(data.witness_phone_3);
                    $('#witness_name_4').val(data.witness_name_4);
                    $('#witness_phone_4').val(data.witness_phone_4);
                 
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
            format: 'YYYY-MM-DD HH:mm:ss',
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