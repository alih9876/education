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
                            <h3 class="box-title"><i class="fa fa-search"></i>Student Incident Report List</h3>
                            <?php
							if ($this->rbac->hasPrivilege('student_incident', 'can_add')) {
								?>
                            <div class="box-tools pull-right">
                                <a href="<?php echo base_url(); ?>student/student_incident_create" class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Add Student Incident Report" >
                                    <i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?>
                                </a>
                            </div>

                            <?php  } ?>
                        </div>
                        <div class="flash_message">
<?php if ($this->session->flashdata('msg')) {?>
<?php echo $this->session->flashdata('msg') ?>
<?php }?>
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
                                                <th>#</th>
                                                <th>Staff Name</th>
                                                <th>Date & Time of incident</th>
                                                
                                                <th>Location of incident</th>
                                                <th>Date Recorded</th>
                                                <th>Created at</th>
                                                <th>Status</th>
                                                <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                            </tr>
                                        </thead>
                                <tbody>
                                    <?php
                                    if (empty($student_incident_result)) {
                                        ?>
                                        
                                        <?php
                                    } else {
                                        $count = 1;
                                        foreach ($student_incident_result as $student) {
                                            ?>
                                            <tr>
                                                <td><?php echo $count; ?></td>
                                                <td><?php echo $student['staff_name']; ?></td>
                                                <td><?php echo $student['date_time_incident'];?></td>
                                                <td><?php echo $student['location_incident'];?></td>
                                                <td><?php echo $student['date_recorded'];?></td>
                                                <td><?php echo $student['created_at'];?></td>
                                                <td>
                                                     <?php if (isset($student['status']) && $student['status'] == 1) { ?>
                                                        <span class="badge" style="background-color: green;">Read</span>
                                                    <?php } else { ?>
                                                        <span class="badge" style="background-color: orange;">Unread</span>
                                                    <?php } ?>
                                                </td>
                                <td class="pull-right">
                                
                                               <?php
                                               
							if ($this->rbac->hasPrivilege('student_incident', 'can_edit')) {
								?>
                                        <a href="<?php echo base_url(); ?>student/student_incident_edit/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                <?php }  ?>
                                        <?php
							if ($this->rbac->hasPrivilege('student_incident', 'can_view')) {
								?>
                                        <a href="<?php echo base_url(); ?>student/student_incident_view1/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="View">
                                            <i class="fa fa-reorder"></i>
                                        </a>
                                        <?php }  ?>
                                        <!-- <?php
                                    //} ?> -->

                            <?php
							if ($this->rbac->hasPrivilege('student_incident', 'can_delete')) {
								?>
                                    <a data-placement="left" href="<?php echo base_url(); ?>student/delete_incident/<?php echo $student['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                        <i class="fa fa-remove"></i>
                                    </a>
                                    <?php }  ?>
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