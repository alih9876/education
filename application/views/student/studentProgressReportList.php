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
<div style="flex: 1; margin-left: 10px; display: flex; align-items: center; justify-content: space-between;">
        <a href="http://localhost/student/search" style="background-color: #6c757d; padding: 5px 10px; color: white; text-decoration: none; font-size: 14px; border-radius: 4px; display: inline-flex; align-items: center;" data-toggle="tooltip" title="Search Student">
            <i class="fa fa-arrow-left" style="margin-right: 5px;"></i> Back
        </a>
        <div align="right" style="margin-right: 10px;">
    <?php
    if ($this->rbac->hasPrivilege('student_progress_report', 'can_add')) {
    ?>
        <a href="<?php echo base_url(); ?>student/progress_create/<?php echo $student_id; ?>/<?php echo $student_session_id; ?>" class="btn btn-primary" data-toggle="tooltip" title="<?php echo $this->lang->line('add'); ?>">
            Add Progress Report
        </a>
    <?php } ?>
    
    <!-- Print Button -->
    <button onclick="printContent()" class="btn btn-info" data-toggle="tooltip" title="Print Report">
        <i class="fa fa-print"></i> Print Report
    </button>
</div>
    </div>
   
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?> <small><?php echo $this->lang->line('student1'); ?></small></h1>
        </section>

        <h3 class="box-title" style="margin-left: 10px;"></i>Student Progress Report List</h3>
       

        <!-- Main content -->
        <section class="content" id="printable">
            
        <div class="row">

            <div class="col-md-3"> 

                <div class="box box-primary"  >
               
                    <div class="box-body box-profile">

                        <ul class="list-group list-group-unbordered">
                        <?php
                            if (!empty($progress_reports)) {
                                // Get the first user's name (assuming it's the same across the reports)
                                $first_user_name = $progress_reports[0]['user_name'];
                                $first_user_email = $progress_reports[0]['user_email'];
                                $first_user_teacher_name = $progress_reports[0]['teacher_name'];
                                ?>
                                <!-- Display student information -->
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('Student Name'); ?></b>
                                    <a class="pull-right text-aqua"><?php echo $student_info['firstname'] . ' ' . $student_info['lastname']; ?></a>
                                </li>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('Class'); ?></b>
                                    <a class="pull-right text-aqua"><?php echo $student_info['class'] . ' (' . $student_info['section'] . ')'; ?></a>
                                </li>
                                <li class="list-group-item listnoback">
                                    <b><?php echo $this->lang->line('Parent Name'); ?></b>
                                    <a class="pull-right text-aqua"><?php echo $first_user_name; ?></a>
                                </li>
                                <li class="list-group-item listnoback">
                            <b><?php echo $this->lang->line('Parent Email'); ?></b>
                            <a class="pull-right text-aqua"><?php echo $first_user_email; ?></a>
                        </li>
                        <li class="list-group-item listnoback">
                            <b><?php echo $this->lang->line('Edit By'); ?></b>
                            <a class="pull-right text-aqua"><?php echo $first_user_teacher_name; ?></a>
                        </li>
                                <?php
                            }
                        ?>
                       
                       
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-9">

                <div class="nav-tabs-custom theme-shadow">
                 
                    <div class="tab-content">
                    <?php
if (empty($progress_reports)) {
    // No reports, nothing to show
} else {
    $count = 0;
    $shown_progress = []; // Array to store shown progress values (Quran or Qaida)
    $tabs = [];
    $tab_contents = [];

    // Group reports by progress type (Quran or Qaida)
    foreach ($progress_reports as $index => $report) {
        $progress_type = ($report['progress_in'] == 1) ? 'Quran' : 'Qaida';
        
        // Check if the progress type is already shown in the tabs
        if (!in_array($progress_type, $shown_progress)) {
            $tabs[] = $progress_type; // Add the new tab (Quran or Qaida) to tabs
            $shown_progress[] = $progress_type;
        }

        // Store the report for each type to display in the corresponding tab
        $tab_contents[$progress_type][] = $report;
    }

    // Generate tabs
    echo '<ul class="nav nav-tabs">';
    foreach ($tabs as $index => $tab) {
        $active_class = ($index === 0) ? 'active' : ''; // Set the first tab as active
        echo "<li class='{$active_class}'>
                <a href='#tab{$tab}' data-toggle='tab' aria-expanded='true'>{$tab}</a>
              </li>";
    }
    echo '</ul>';

    // Generate tab contents
    echo '<div class="tab-content">';
    foreach ($tabs as $index => $tab) {
        $active_class = ($index === 0) ? 'active' : ''; // Set the first tab content as active
        echo "<div class='tab-pane {$active_class}' id='tab{$tab}'>
                <div class='tshadow mb25 bozero'>
                    <div class='table-responsive around10 pt0'>
                        <table class='table table-hover table-striped tmb0'>
                            <tbody>";

        // Loop through each report in this tab and display its details
        foreach ($tab_contents[$tab] as $report) {
            // Display different data based on the tab type (Quran or Qaida)
            if ($tab == 'Quran') {
                // Data for Quran tab
                echo "
              
                  <tr>
                    <td><strong>Date:</strong></td>
                    <td>" . date('d-m-Y', strtotime($report['date'])) . "</td>
                  </tr>
                  <tr>
                    <td><strong>Nazra:</strong></td>
                    <td>{$report['surat_name']}</td>
                  </tr>
                  <tr>
                    <td><strong>Ayat Number:</strong></td>
                    <td>{$report['ayat_number']}</td>
                  </tr>
                  <tr>
                    <td><strong>Quran Memorization:</strong></td>
                    <td>{$report['quran_memorization']}</td>
                  </tr>
                  <tr>
                    <td><strong>Islamic Studies:</strong></td>
                    <td>{$report['islamic_studies']}</td>
                  </tr>
                  <tr>
                    <td><strong>Names of Allah:</strong></td>
                    <td>{$report['names_of_Allah']}</td>
                  </tr>
                  <tr>
                    <td><strong>Hadith:</strong></td>
                    <td>{$report['hadith']}</td>
                  </tr>
                    <tr>
                        <td><strong>Edit By:</strong></td>
                        <td>{$report['teacher_name']}</td>
                    </tr>
                  
                  "
                  
                  ;
            } 
            elseif ($tab == 'Qaida') {
                // Data for Qaida tab
                echo "
                

                  <tr>
                    <td><strong>Date:</strong></td>
                    <td>" . date('d-m-Y', strtotime($report['date'])) . "</td>
                  </tr>
                  <tr>
                    <td><strong>Lesson Number:</strong></td>
                    <td>{$report['lesson_number']}</td>
                  </tr>
                  <tr>
                    <td><strong>Hadith:</strong></td>
                    <td>{$report['hadith']}</td>
                  </tr>
                    <tr>
                        <td><strong>Edit By:</strong></td>
                        <td>{$report['teacher_name']}</td>
                    </tr>
                  
                  ";
            }

         
            // Action buttons (View, Edit, Delete) at the end of each report
            ?>
            <tr>
                <td>
                    <strong>Action:</strong>
                </td>
                <td>
                  

                    <?php
                    // Edit button (if the user has permission)
                    if ($this->rbac->hasPrivilege('student_progress_report', 'can_edit')) {
                        ?>
                        <a href="<?php echo base_url(); ?>student/progress_edit/<?php echo $report['id']; ?>/<?php echo $report['student_id']; ?>/<?php echo $report['student_session_id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                            <i class="fa fa-pencil"></i>
                        </a>
                    <?php } ?>

                    <?php
                    // Delete button (if the user has permission)
                    if ($this->rbac->hasPrivilege('student_progress_report', 'can_delete')) {
                        ?>
                        <a data-placement="left" href="<?php echo base_url(); ?>student/progress_delete/<?php echo $report['id']; ?>/<?php echo $report['student_id']; ?>/<?php echo $report['student_session_id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm'); ?>');">
                            <i class="fa fa-remove"></i>
                        </a>
                    <?php } ?>
                </td>
            </tr>
            <?php
            echo "<tr><td colspan='2'><br><hr class='custom-hr'></td></tr>";
        
        }
        

        echo "    
        </tbody>
                    </table>
                </div>
            </div>
          </div>";  // End of tab content div
    }
    echo '</div>';  // End of tab-content div
}
?>

                    </div>
                </div>
            </div>
    </section>
      
</div>
<script type="text/javascript">
    
    function printContent() {
        var printContents = document.getElementById('printable').innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
 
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