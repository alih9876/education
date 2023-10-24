<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?> <small><?php echo $this->lang->line('student1'); ?></small></h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-search"></i>Student Waiting List</h3>
                        </div>
                        <div class="box-body flash_message">
                            <?php if ($this->session->flashdata('msg')) { ?> <div class="alert alert-success">  <?php echo $this->session->flashdata('msg') ?> </div> <?php } ?>
                        </div>
                        
                        <?php
                        // if (isset($resultlist)) {
                            ?>
                            <div class="nav-tabs-custom border0 navnoshadow">
                              <div class="box-header ptbnull"></div>  
                              <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true"><i class="fa fa-list"></i> <?php echo $this->lang->line('list'); ?>  <?php echo $this->lang->line('view'); ?></a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="download_label"><?php echo $title; ?></div>
                                <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                    <table class="table table-striped table-bordered table-hover example" cellspacing="0" width="100%">
                                    <thead>
                                            <tr>
                                                
                                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                <th>Bio. ID</th>
                                                
                                                <th><?php echo $this->lang->line('student_name'); ?></th>
                                                <!-- <th><?php //echo $this->lang->line('class'); ?></th> -->
                                                <?php if ($sch_setting->father_name) {  ?>
                                                    <th><?php echo $this->lang->line('father_name'); ?></th>
                                                <?php } ?>
                                                <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                                <th><?php echo $this->lang->line('gender'); ?></th>
                                                <?php if ($sch_setting->category) {
                                                  ?>
                                                  <?php if ($sch_setting->category) {  ?>
                                                    <th><?php echo $this->lang->line('category'); ?></th>
                                                <?php }
                                            } if ($sch_setting->mobile_no) {
                                             ?>
                                             <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                             <?php 
                                         }
                                        ?>

                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($student_waiting_result)) {
                                        ?>
                                        
                                        <?php
                                    } else {
                                        $count = 1;
                                        foreach ($student_waiting_result as $student) {
                                            ?>
                                            <tr>
                                                
                                                <td><?php echo $student['admission_no']; ?></td>
                                                <td>
                                                 <?php echo $student['biometric_id'];?>                                 
                                             </td>
                                             <td>
                                                <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>"><?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                            </a>
                                        </td>
                                        <!-- <td><?php //echo $student['class'] . "(" . $student['section'] . ")" ?></td> -->
                                        <?php if ($sch_setting->father_name) {  ?>
                                           <td><?php echo $student['father_name']; ?></td>
                                       <?php }?>
                                       <td><?php
                                       if ($student["dob"] != null) {
                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob']));
                                    }
                                    ?></td>
                                    <td><?php echo $student['gender']; ?></td>
                                    <?php if ($sch_setting->category) {  ?>
                                        <td><?php echo $student['category']; ?></td>
                                    <?php } if ($sch_setting->mobile_no) {  ?>
                                        <td><?php echo $student['mobileno']; ?></td>
                                    <?php } ?>
                               

                                <td class="pull-right">
                                    <!-- <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('show'); ?>" >
                                        <i class="fa fa-reorder"></i>
                                    </a> -->
                                    <?php
                                    if ($this->rbac->hasPrivilege('student', 'can_edit')) {
                                        ?>
                                        <a href="<?php echo base_url(); ?>student/update_waiting_status/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="Confirm Status" onclick="return confirm('Do you want to Confirm Student?');">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <?php
                                    } ?>
                                    <!-- if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) {
                                        ?>
                                        <a href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['student_session_id'] ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="" data-original-title="<?php echo $this->lang->line('add_fees'); ?>">
                                            <span ><?php echo $currency_symbol; ?></span>
                                        </a>
                                    <?php// } ?> -->
                                </td>
                            </tr>
                            <?php
                            $count++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>                                                                      
        </div>                                                         
    </div>
</div><!--./box box-primary -->   
<?php
// }
?>
</div>  
</div> 
</section>
</div>
<script type="text/javascript">

 
    function getSectionByClass(class_id, section_id) {
        if (class_id != "" && section_id != "") {
            $('#section_id').html("");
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
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        }
    }
    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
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
                    $('#section_id').append(div_data);
                }
            });
        });
    });
</script>