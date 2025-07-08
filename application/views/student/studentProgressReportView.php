<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo "View Student Progress Report"; ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="pull-right box-tools impbtntitle">
                       
                    </div>






























                    <!-- <form id="form1" action="<?php echo site_url('student/progress_create/'.$student_id.'/'.$student_session_id) ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data"> -->
                       <?php //echo validation_errors(); ?>
                       <div class="">
                          <div class="bozero">
                             <h4 class="pagetitleh-whitebg"><?php echo "View Student Progress Report"; ?> </h4>
                             <div class="around10">
                                <div class="row">
                                <div class="flash_message">
<?php if ($this->session->flashdata('msg')) {?>
<?php echo $this->session->flashdata('msg') ?>
<?php }?>
                                        </div>
                                <?php if (isset($error_message)) {  ?>
                                    <div class="alert alert-warning"><?php echo $error_message; ?></div>
                                <?php } ?>
                                <?php echo $this->customlib->getCSRF(); ?>
                                   
                                            </div>
                                            </div>
                           
                            <div class="around10">
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Student Name:"; ?></label><small class="req"> </small>
                                                    <input id="student_name" name="student_name" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['firstname'] .' '.$progress_report['lastname'];  ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('student_name'); ?></span>
                                                </div>
                                            </div>
                                        </div>

                                         <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Class:"; ?></label><small class="req"> </small>
                                                    <input id="class" name="class" placeholder="" type="text" class="form-control"  value="<?php echo $student_info['class'] .' ('.$student_info['section'].')';  ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('class'); ?></span>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                           
                                                    <label for="exampleInputEmail1"><?php echo "Teacher Name:"; ?></label><small class="req"> </small>
                                                    <input id="teacher_name" name="teacher_name" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['teacher_name']; ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('teacher_name'); ?></span>
                                                 
                                                    
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                           
                                                    <label for="exampleInputEmail1"><?php echo "Month/Year:"; ?></label><small class="req"> </small>
                                                    <input id="month_year" name="month_year" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['month_year']; ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('month_year'); ?></span>
                                                 
                                                    
                                                </div>
                                            </div>
                                        </div>

                                      
                                        <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Progress:"; ?></label><small class="req"> </small>
                                                
                                                    <textarea style="width:100%;height:300px" readonly id="progress" name="progress" placeholder=""  class="form-control" ><?php echo $progress_report['progress']; ?><?php echo set_value('progress');?></textarea >
                                                    <span class="text-danger"><?php echo form_error('progress'); ?></span>
                                                </div>
                                            </div>
                                          
                                        </div>



                                          <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Progress In:"; ?></label><small class="req"> </small>

                                                    <?php
                                                        if($progress_report['progress_in'] == 1){
                                                            $progressIn = 'Quran';
                                                        }
                                                        else{
                                                             $progressIn = 'Qaida';
                                                        }
                                                    ?>
                                                     <input id="progress_in" name="progress_in" placeholder="" type="text" class="form-control"  value="<?php echo $progressIn; ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('progress_in'); ?></span>
                                                </div>
                                            </div>
                                          
                                        </div>



                                        <?php if($progress_report['progress_in'] == 1){  ?>


                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Nazra:"; ?></label><small class="req"> </small>

                                                         <input id="surat_name" name="surat_name" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['surat_name']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('surat_name'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>




                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Ayat Number:"; ?></label><small class="req"> </small>

                                                         <input id="ayat_number" name="ayat_number" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['ayat_number']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('ayat_number'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>



                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Quran Memorization:"; ?></label><small class="req"> </small>

                                                         <input id="quran_memorization" name="quran_memorization" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['quran_memorization']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('quran_memorization'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>



                                          


                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Hadith:"; ?></label><small class="req"> </small>

                                                         <input id="hadith" name="hadith" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['hadith']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('hadith'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>


                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Islamic Studies:"; ?></label><small class="req"> </small>

                                                         <input id="islamic_studies" name="islamic_studies" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['islamic_studies']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('islamic_studies'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>




                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Names Of Allah (SWT):"; ?></label><small class="req"> </small>

                                                         <input id="names_of_Allah" name="names_of_Allah" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['names_of_Allah']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('names_of_Allah'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>




                                        <?php  } else{   ?>


                                              <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Lesson Number:"; ?></label><small class="req"> </small>

                                                         <input id="lesson_number" name="lesson_number" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['lesson_number']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('lesson_number'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>

                                            
                                            <div class="row">
                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1"><?php echo "Hadith:"; ?></label><small class="req"> </small>

                                                         <input id="hadith_2" name="hadith_2" placeholder="" type="text" class="form-control"  value="<?php echo $progress_report['hadith']; ?>" readonly />
                                                        <span class="text-danger"><?php echo form_error('hadith_2'); ?></span>
                                                    </div>
                                                </div>
                                                        
                                            </div>


                                          

                                      <?php  } ?>
                                        




                                        <!-- <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Agreed action:"; ?></label><small class="req"> *</small>
                                                    <textarea id="agreed_action" name="agreed_action" placeholder=""  class="form-control" ><?php echo set_value('agreed_action');?></textarea>
                                                    <span class="text-danger"><?php echo form_error('agreed_action'); ?></span>
                                                </div>
                                            </div>
                                          
                                        </div> -->
                                    </div>

                                    </div>
                                </div>
                            </div>
                            </div>


                          
                              
                          
                               
                                    <!-- <div class="col-md-12">
                                        <div class="row">
                                            <div class="row around10">
                                                <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Date:"; ?></label><small class="req"> *</small>
                                                    <input id="date" name="date" placeholder="" type="date" class="form-control"  value="<?php echo set_value('date'); ?>" />
                                                    <span class="text-danger"><?php echo form_error('date'); ?></span>
                                                </div>

                                                                                      
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div> -->



                           <!-- <div class="box-footer">
        <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
    </div> -->
<!-- </form> -->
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