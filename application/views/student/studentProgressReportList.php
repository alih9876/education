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
                            <h3 class="box-title"><i class="fa fa-search"></i>Student Progress Report List</h3>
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
                                <div align="right">
                                <?php
                                    if ($this->rbac->hasPrivilege('student_progress_report', 'can_add')) {
                                        ?>
                            <a href="<?php echo base_url(); ?>student/progress_create/<?php echo $student_id; ?>/<?php echo $student_session_id; ?>" class="btn btn-primary"  data-toggle="tooltip" title="<?php echo $this->lang->line('add'); ?>" >
                                    Add Progress Report   
                                    </a>
                                    <?php } ?>
                                    </div>
                                <div class="download_label"><?php echo $title; ?></div>
                                <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                    <table class="table table-striped table-bordered table-hover example" cellspacing="0" width="100%">
                                    <thead>
                                            <tr>
                                                
                                                <th><?php echo $this->lang->line('SR No. '); ?></th>
                                                <th><?php echo $this->lang->line('Parent Name'); ?></th>
                                                
                                                <th><?php echo $this->lang->line('Parent Email'); ?></th>
                                                <!-- <th><?php //echo $this->lang->line('class'); ?></th> -->
                                                <th><?php echo $this->lang->line('Teacher Name'); ?></th>
                                                <!-- <th><?php echo $this->lang->line('Progress'); ?></th> -->
                                                <th><?php echo $this->lang->line('Date'); ?></th>
                                                <th><?php echo $this->lang->line('Month/Year'); ?></th>
                                                <th><?php echo $this->lang->line('Progress In'); ?></th>
                                                <th><?php echo $this->lang->line('Lesson Number'); ?></th>
                                                <th><?php echo $this->lang->line('Nazra'); ?></th>
                                                <th><?php echo $this->lang->line('Ayat Number'); ?></th>
                                                <th><?php echo $this->lang->line('Quran Memorization'); ?></th>
                                                <th><?php echo $this->lang->line('Islamic Studies'); ?></th>
                                                <th><?php echo $this->lang->line('Names Of Allah'); ?></th>
                                                <th><?php echo $this->lang->line('Hadith'); ?></th>
                                                
                                                
                                                
                                                
                                               
                                             
                                            

                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($progress_reports)) {
                                        ?>
                                        
                                        <?php
                                    } else {
                                        $count = 0;
                                        foreach ($progress_reports as $report) {
                                            ?>
                                            <tr>
                                                
                                                <td><?php echo ++$count; ?></td>
                                                <td>
                                                 <?php echo $report['user_name'];?>                                 
                                             </td>
                                             <td>
                                                 <?php echo $report['user_email'];?>                                 
                                             </td>
                                        <!-- <td><?php //echo $student['class'] . "(" . $student['section'] . ")" ?></td> -->
                                        <td>
                                                 <?php echo $report['teacher_name'];?>                                 
                                             </td>
                                             <!-- <td>
                                                 <?php echo $report['progress'];?>                                 
                                             </td> -->
                                               <td>
                                              
                                                 <?php echo date('d-m-Y',strtotime($report['date']));?>    
                                                </td>

                                             <td>
                                                 <!-- <?php    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($report['date']));?>                                  -->
                                                 <?php echo $report['month_year'];?>    
                                                </td>
                                   
                               
                                                <td>
                                                    <?php
                                                        if($report['progress_in'] == 1){
                                                            echo 'Quran';
                                                        }
                                                        else{
                                                            echo 'Qaida';
                                                        }
                                                    ?>
                                                </td>


                                                <td>
                                                     <?php echo $report['lesson_number'];?>    
                                                </td>

                                                 <td>
                                                     <?php echo $report['surat_name'];?>    
                                                </td>

                                                <td>
                                                     <?php echo $report['ayat_number'];?>    
                                                </td>


                                                <td>
                                                     <?php echo $report['quran_memorization'];?>    
                                                </td>
                                                
                                                <td>
                                                     <?php echo $report['islamic_studies'];?>    
                                                </td>


                                                <td>
                                                     <?php echo $report['names_of_Allah'];?>    
                                                </td>

                                                <td>
                                                     <?php echo $report['hadith'];?>    
                                                </td>

                                              


                                             
                                              
                                              
                                <td class="pull-right">
                                <?php
                                    if ($this->rbac->hasPrivilege('student_progress_report', 'can_view')) {
                                        ?>
                                    <a href="<?php echo base_url(); ?>student/progress_view/<?php echo $report['id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('show'); ?>" >
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <?php } ?>
                                    <?php
                                    if ($this->rbac->hasPrivilege('student_progress_report', 'can_edit')) {
                                        ?>
                                        <a href="<?php echo base_url(); ?>student/progress_edit/<?php echo $report['id'] ?>/<?php echo $report['student_id'] ?>/<?php echo $report['student_session_id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <?php
                                    } ?>


<?php
                                    if ($this->rbac->hasPrivilege('student_progress_report', 'can_delete')) {
                                        ?>
                                         <a data-placement="left" href="<?php echo base_url(); ?>student/progress_delete/<?php echo $report['id'] ?>/<?php echo $report['student_id'] ?>/<?php echo $report['student_session_id'] ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                    <i class="fa fa-remove"></i>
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