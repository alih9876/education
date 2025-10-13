<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo "Edit Student Progress Form"; ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="pull-right box-tools impbtntitle">
                       
                    </div>


















<?php
$surah_list = [
    ['id' => 1, 'name' => 'Al-Fatiha'],
    ['id' => 2, 'name' => 'Al-Baqarah'],
    ['id' => 3, 'name' => 'Al-Imran'],
    ['id' => 4, 'name' => 'An-Nisa'],
    ['id' => 5, 'name' => 'Al-Maidah'],
    ['id' => 6, 'name' => 'Al-Anam'],
    ['id' => 7, 'name' => 'Al-Araf'],
    ['id' => 8, 'name' => 'Al-Anfal'],
    ['id' => 9, 'name' => 'At-Tawbah'],
    ['id' => 10, 'name' => 'Yunus'],
    ['id' => 11, 'name' => 'Hud'],
    ['id' => 12, 'name' => 'Yusuf'],
    ['id' => 13, 'name' => 'Ar-Rad'],
    ['id' => 14, 'name' => 'Ibrahim'],
    ['id' => 15, 'name' => 'Al-Hijr'],
    ['id' => 16, 'name' => 'An-Nahl'],
    ['id' => 17, 'name' => 'Al-Isra'],
    ['id' => 18, 'name' => 'Al-KACHERF'],
    ['id' => 19, 'name' => 'Maryam'],
    ['id' => 20, 'name' => 'Ta-Ha'],
    ['id' => 21, 'name' => 'Al-Anbiya'],
    ['id' => 22, 'name' => 'Al-Hajj'],
    ['id' => 23, 'name' => 'Al-Muminun'],
    ['id' => 24, 'name' => 'An-Nur'],
    ['id' => 25, 'name' => 'Al-Furqan'],
    ['id' => 26, 'name' => 'Ash-Shuara'],
    ['id' => 27, 'name' => 'An-Naml'],
    ['id' => 28, 'name' => 'Al-Qasas'],
    ['id' => 29, 'name' => 'Al-Ankabut'],
    ['id' => 30, 'name' => 'Ar-Rum'],
    ['id' => 31, 'name' => 'Luqman'],
    ['id' => 32, 'name' => 'As-Sajdah'],
    ['id' => 33, 'name' => 'Al-Ahzab'],
    ['id' => 34, 'name' => 'Saba'],
    ['id' => 35, 'name' => 'Fatir'],
    ['id' => 36, 'name' => 'Ya-Sin'],
    ['id' => 37, 'name' => 'As-Saffat'],
    ['id' => 38, 'name' => 'Sad'],
    ['id' => 39, 'name' => 'Az-Zumar'],
    ['id' => 40, 'name' => 'Ghafir'],
    ['id' => 41, 'name' => 'Fussilat'],
    ['id' => 42, 'name' => 'Ash-Shura'],
    ['id' => 43, 'name' => 'Az-Zukhruf'],
    ['id' => 44, 'name' => 'Ad-Dukhan'],
    ['id' => 45, 'name' => 'Al-Jathiyah'],
    ['id' => 46, 'name' => 'Al-Ahqaf'],
    ['id' => 47, 'name' => 'Muhammad'],
    ['id' => 48, 'name' => 'Al-Fath'],
    ['id' => 49, 'name' => 'Al-Hujurat'],
    ['id' => 50, 'name' => 'Qaf'],
    ['id' => 51, 'name' => 'Adh-Dhariyat'],
    ['id' => 52, 'name' => 'At-Tur'],
    ['id' => 53, 'name' => 'An-Najm'],
    ['id' => 54, 'name' => 'Al-Qamar'],
    ['id' => 55, 'name' => 'Ar-Rahman'],
    ['id' => 56, 'name' => 'Al-Waqiah'],
    ['id' => 57, 'name' => 'Al-Hadid'],
    ['id' => 58, 'name' => 'Al-Mujadilah'],
    ['id' => 59, 'name' => 'Al-Hashr'],
    ['id' => 60, 'name' => 'Al-Mumtahanah'],
    ['id' => 61, 'name' => 'As-Saff'],
    ['id' => 62, 'name' => 'Al-Jumuah'],
    ['id' => 63, 'name' => 'Al-Munafiqun'],
    ['id' => 64, 'name' => 'At-Taghabun'],
    ['id' => 65, 'name' => 'At-Talaq'],
    ['id' => 66, 'name' => 'At-Tahrim'],
    ['id' => 67, 'name' => 'Al-Mulk'],
    ['id' => 68, 'name' => 'Al-Qalam'],
    ['id' => 69, 'name' => 'Al-Haqqah'],
    ['id' => 70, 'name' => 'Al-Maarij'],
    ['id' => 71, 'name' => 'Nuh'],
    ['id' => 72, 'name' => 'Al-Jinn'],
    ['id' => 73, 'name' => 'Al-Muzzammil'],
    ['id' => 74, 'name' => 'Al-Muddaththir'],
    ['id' => 75, 'name' => 'Al-Qiyamah'],
    ['id' => 76, 'name' => 'Al-Insan'],
    ['id' => 77, 'name' => 'Al-Mursalat'],
    ['id' => 78, 'name' => 'An-Naba'],
    ['id' => 79, 'name' => 'An-Naziat'],
    ['id' => 80, 'name' => 'Abasa'],
    ['id' => 81, 'name' => 'At-Takwir'],
    ['id' => 82, 'name' => 'Al-Infitar'],
    ['id' => 83, 'name' => 'Al-Mutaffifin'],
    ['id' => 84, 'name' => 'Al-Inshiqaq'],
    ['id' => 85, 'name' => 'Al-Buruj'],
    ['id' => 86, 'name' => 'At-Tariq'],
    ['id' => 87, 'name' => 'Al-Ala'],
    ['id' => 88, 'name' => 'Al-Ghashiyah'],
    ['id' => 89, 'name' => 'Al-Fajr'],
    ['id' => 90, 'name' => 'Al-Balad'],
    ['id' => 91, 'name' => 'Ash-Shams'],
    ['id' => 92, 'name' => 'Al-Layl'],
    ['id' => 93, 'name' => 'Ad-Duha'],
    ['id' => 94, 'name' => 'Ash-Sharh'],
    ['id' => 95, 'name' => 'At-Tin'],
    ['id' => 96, 'name' => 'Al-Alaq'],
    ['id' => 97, 'name' => 'Al-Qadr'],
    ['id' => 98, 'name' => 'Al-Bayyinah'],
    ['id' => 99, 'name' => 'Az-Zalzalah'],
    ['id' => 100, 'name' => 'Al-Adiyat'],
    ['id' => 101, 'name' => 'Al-Qariah'],
    ['id' => 102, 'name' => 'At-Takathur'],
    ['id' => 103, 'name' => 'Al-Asr'],
    ['id' => 104, 'name' => 'Al-Humazah'],
    ['id' => 105, 'name' => 'Al-Fil'],
    ['id' => 106, 'name' => 'Quraysh'],
    ['id' => 107, 'name' => 'Al-Maun'],
    ['id' => 108, 'name' => 'Al-Kawthar'],
    ['id' => 109, 'name' => 'Al-Kafirun'],
    ['id' => 110, 'name' => 'An-Nasr'],
    ['id' => 111, 'name' => 'Al-Masad'],
    ['id' => 112, 'name' => 'Al-Ikhlas'],
    ['id' => 113, 'name' => 'Al-Falaq'],
    ['id' => 114, 'name' => 'An-Nas'],
];
?>













                    <form id="form1" action="<?php echo site_url('student/progress_edit/'.$id.'/'.$student_id.'/'.$student_session_id) ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                       <?php //echo validation_errors(); ?>
                       <div class="">
                          <div class="bozero">
                             <h4 class="pagetitleh-whitebg"><?php echo "Edit Student Progress Form"; ?> </h4>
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
                                                <input id="student_id" name="student_id" placeholder="" type="hidden" class="form-control"  value="<?php echo $student_id; ?>"/>
                                                <input id="student_session_id" name="student_session_id" placeholder="" type="hidden" class="form-control"  value="<?php echo $student_session_id; ?>" readonly />
                                                    <label for="exampleInputEmail1"><?php echo "Student Name:"; ?></label><small class="req"> </small>
                                                    <input id="student_name" name="student_name" placeholder="" type="text" class="form-control"  value="<?php echo $student_name; ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('student_name'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                <input id="teacher_id" name="teacher_id" placeholder="" type="hidden" class="form-control"  value="<?php echo $teacher_id; ?>"/>
                                                    <label for="exampleInputEmail1"><?php echo "Teacher Name:"; ?></label><small class="req"> </small>
                                                    <input id="teacher_name" name="teacher_name" placeholder="" type="text" class="form-control"  value="<?php echo $teacher_name; ?>" readonly />
                                                    <span class="text-danger"><?php echo form_error('student_name'); ?></span>
                                                    <!-- <select  id="teacher_id" name="teacher_id" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php foreach ($teachers as $teacher) {
                                                        ?>
                                                        <option value="<?php echo $teacher['id'] ?>"><?php echo $teacher['name'] ?></option>
                                                    <?php } ?>
                                                </select> -->
                                                    <span class="text-danger"><?php echo form_error('teacher_name'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                      

                                        <!-- <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Month/Year"; ?></label><small class="req"> *</small>
                                                    <select  id="month_year" name="month_year" class="form-control" required>
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php if(!empty($month_years)){ ?>
                                                    <?php foreach ($month_years as $month_year) {
                                                        ?>
                                                        <option value="<?php echo $month_year; ?>"<?php if($month_year == $progress_report['month_year']){ echo "selected";} ?>><?php echo $month_year; ?></option>
                                                    <?php } } ?>
                                                </select>
                                                    <span class="text-danger"><?php echo form_error('month_year'); ?></span>
                                                </div>
                                            </div>
                                        </div> -->


                                         <div class="row">
                                       <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="attendance_date_view">Date</label><small class="req"> *</small>
                                            <input 
                                                type="text" 
                                                required
                                                disabled
                                                name="date_view" 
                                                id="attendance_date_view" 
                                                class="form-control datepicker" 
                                                value="<?php echo isset($progress_report['date']) ? date('d-m-Y',strtotime($progress_report['date'])) : date('d-m-Y'); ?>" 
                                                autocomplete="off"
                                            >
                                            <input type="hidden" id="attendance_date" name="date" value="<?php echo isset($progress_report['date']) ? date('d-m-Y',strtotime($progress_report['date'])) : date('d-m-Y'); ?>">
                                        </div>
                                         </div>
                                           </div>


                                        <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1"><?php echo "Progress:"; ?></label><small class="req"> *</small>
                                                    <textarea  style="height: 300px !important; width: 100% !important;" required id="progress" name="progress" placeholder=""  class="form-control" ><?php echo $progress_report['progress'];?></textarea >
                                                    <span class="text-danger"><?php echo form_error('progress'); ?></span>
                                                </div>
                                            </div>
                                          
                                        </div>


                                        <!-- Radio Buttons for Quran / Qaida -->
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Progress In:</label><small class="req"> *</small><br>
                                                    <label><input type="radio" name="progress_in" value="1" <?php echo ($progress_report['progress_in'] == 1) ? 'checked' : ''; ?> onclick="toggleFields()" required /> Quran Memorization</label>
                                                    <label style="margin-left: 10px;"><input type="radio" name="progress_in" value="2" <?php echo ($progress_report['progress_in'] == 2) ? 'checked' : ''; ?> onclick="toggleFields()" /> Qaida</label>
                                                    <span class="text-danger"><?php echo form_error('progress_in'); ?></span>
                                                </div>
                                            </div>



                                              <!-- Quran Fields -->
                                            <div class="col-md-3 quran-fields" style="display:none;">
                                                <div class="form-group">
                                                    <label>Surah Name:</label>
                                                    <select class="form-control" name="surat_name" id="surat_name">
                                                        <option value="">Select Surah</option>
                                                        <?php foreach ($surah_list as $surah): ?>
                                                            <option value="<?php echo $surah['name']; ?>"
                                                            <?php echo ($progress_report['surat_name'] == $surah['name']) ? 'selected' : ''; ?>>
                                                            <?php echo $surah['id'] . '. ' . $surah['name']; ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>

                                              <div class="col-md-3 quran-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Ayat Number:</label>
                                                        <input type="text" class="form-control" name="ayat_number" id="ayat_number" value="<?php echo htmlspecialchars($progress_report['ayat_number']); ?>" />
                                                    </div>
                                               </div>


                                              <div class="col-md-3 quran-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Quran Memorization:</label>
                                                        <input type="text" class="form-control" name="quran_memorization" id="quran_memorization" value="<?php echo htmlspecialchars($progress_report['quran_memorization']); ?>" />
                                                    </div>
                                               </div>

                                            



                                              <div class="col-md-3 quran-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Hadith:</label>
                                                        <input type="text" class="form-control" name="hadith" id="hadith" value="<?php echo htmlspecialchars($progress_report['hadith']); ?>" />
                                                    </div>
                                               </div>


                                              <div class="col-md-3 quran-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Islamic Studies:</label>
                                                        <input type="text" class="form-control" name="islamic_studies" id="islamic_studies" value="<?php echo htmlspecialchars($progress_report['islamic_studies']); ?>" />
                                                    </div>
                                               </div>



                                                 <div class="col-md-3 quran-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Name Of Allah (SWT):</label>
                                                        <input type="text" class="form-control" name="names_of_Allah" id="names_of_Allah" value="<?php echo htmlspecialchars($progress_report['names_of_Allah']); ?>" />
                                                    </div>
                                               </div>






                                               <!-- Qaida Fields -->
                                                <div class="col-md-3 qaida-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Lesson Number:</label>
                                                        <input type="number" class="form-control" name="lesson_number" id="lesson_number" value="<?php echo htmlspecialchars($progress_report['lesson_number']); ?>" />
                                                    </div>
                                                </div>

                                                <div class="col-md-3 qaida-fields" style="display:none;">
                                                    <div class="form-group">
                                                        <label>Hadith:</label>
                                                        <input type="text" class="form-control" name="hadith_2" id="hadith_2" value="<?php echo htmlspecialchars($progress_report['hadith']); ?>" />
                                                    </div>
                                                </div>


                                              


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



                           <div class="box-footer">
        <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('Update'); ?></button>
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
       $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true
    });
});


function toggleFields() {
    const selected = document.querySelector('input[name="progress_in"]:checked').value;
    const quranFields = document.querySelectorAll('.quran-fields');
    const qaidaFields = document.querySelectorAll('.qaida-fields');

   
    // const ayatNumber = document.getElementById('ayat_number');
    // const lessonNumber = document.getElementById('lesson_number');

    const ayatNumber = document.getElementById('ayat_number');
    const namesOfAllah = document.getElementById('names_of_Allah');
    const quranMemorization = document.getElementById('quran_memorization');
    const suratName = document.getElementById('surat_name');
    const hadith = document.getElementById('hadith');
    const islamicStudies = document.getElementById('islamic_studies');

    const hadith_2 = document.getElementById('hadith_2');
    const lessonNumber = document.getElementById('lesson_number');


    if (selected === "1") {
        quranFields.forEach(el => el.style.display = 'block');
        qaidaFields.forEach(el => el.style.display = 'none');
         // Add required to Quran fields

        suratName.setAttribute('required', 'required');
        ayatNumber.setAttribute('required', 'required');

        // quranMemorization.setAttribute('required', 'required');
        // suratName.setAttribute('required', 'required');
        // hadith.setAttribute('required', 'required');
        // islamicStudies.setAttribute('required', 'required');

        // Remove required from Qaida field
        // hadith_2.removeAttribute('required');
        hadith_2.value = '';
        lessonNumber.removeAttribute('required');
        lessonNumber.value = '';
    } else {
        quranFields.forEach(el => el.style.display = 'none');
        qaidaFields.forEach(el => el.style.display = 'block');
         // Add required to Qaida field
        lessonNumber.setAttribute('required', 'required');
        // hadith_2.setAttribute('required', 'required');

        // Remove required from Quran fields
        // hadith.removeAttribute('required');
        // islamicStudies.removeAttribute('required');
        suratName.removeAttribute('required');
        ayatNumber.removeAttribute('required');
        // quranMemorization.removeAttribute('required');
        hadith.value = '';
        islamicStudies.value = '';
        suratName.value = '';
        ayatNumber.value = '';
        namesOfAllah.value = '';
        quranMemorization.value = '';
    }
}




        // Run once when page loads to show correct fields
        window.onload = function() {
            const selected = document.querySelector('input[name="progress_in"]:checked');
            if (selected) {
                toggleFields();
            }
        };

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