<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<style type="text/css">
@media print {
	.page-break	{ display: block; page-break-before: always; }
}
    @media print {
        .page-break	{ display: block; page-break-before: always; }
        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
            float: left;
        }
        .col-sm-12 {
            width: 100%;
        }
        .col-sm-11 {
            width: 91.66666667%;
        }
        .col-sm-10 {
            width: 83.33333333%;
        }
        .col-sm-9 {
            width: 75%;
        }
        .col-sm-8 {
            width: 66.66666667%;
        }
        .col-sm-7 {
            width: 58.33333333%;
        }
        .col-sm-6 {
            width: 50%;
        }
        .col-sm-5 {
            width: 41.66666667%;
        }
        .col-sm-4 {
            width: 33.33333333%;
        }
        .col-sm-3 {
            width: 25%;
        }
        .col-sm-2 {
            width: 16.66666667%;
        }
        .col-sm-1 {
            width: 8.33333333%;
        }
        .col-sm-pull-12 {
            right: 100%;
        }
        .col-sm-pull-11 {
            right: 91.66666667%;
        }
        .col-sm-pull-10 {
            right: 83.33333333%;
        }
        .col-sm-pull-9 {
            right: 75%;
        }
        .col-sm-pull-8 {
            right: 66.66666667%;
        }
        .col-sm-pull-7 {
            right: 58.33333333%;
        }
        .col-sm-pull-6 {
            right: 50%;
        }
        .col-sm-pull-5 {
            right: 41.66666667%;
        }
        .col-sm-pull-4 {
            right: 33.33333333%;
        }
        .col-sm-pull-3 {
            right: 25%;
        }
        .col-sm-pull-2 {
            right: 16.66666667%;
        }
        .col-sm-pull-1 {
            right: 8.33333333%;
        }
        .col-sm-pull-0 {
            right: auto;
        }
        .col-sm-push-12 {
            left: 100%;
        }
        .col-sm-push-11 {
            left: 91.66666667%;
        }
        .col-sm-push-10 {
            left: 83.33333333%;
        }
        .col-sm-push-9 {
            left: 75%;
        }
        .col-sm-push-8 {
            left: 66.66666667%;
        }
        .col-sm-push-7 {
            left: 58.33333333%;
        }
        .col-sm-push-6 {
            left: 50%;
        }
        .col-sm-push-5 {
            left: 41.66666667%;
        }
        .col-sm-push-4 {
            left: 33.33333333%;
        }
        .col-sm-push-3 {
            left: 25%;
        }
        .col-sm-push-2 {
            left: 16.66666667%;
        }
        .col-sm-push-1 {
            left: 8.33333333%;
        }
        .col-sm-push-0 {
            left: auto;
        }
        .col-sm-offset-12 {
            margin-left: 100%;
        }
        .col-sm-offset-11 {
            margin-left: 91.66666667%;
        }
        .col-sm-offset-10 {
            margin-left: 83.33333333%;
        }
        .col-sm-offset-9 {
            margin-left: 75%;
        }
        .col-sm-offset-8 {
            margin-left: 66.66666667%;
        }
        .col-sm-offset-7 {
            margin-left: 58.33333333%;
        }
        .col-sm-offset-6 {
            margin-left: 50%;
        }
        .col-sm-offset-5 {
            margin-left: 41.66666667%;
        }
        .col-sm-offset-4 {
            margin-left: 33.33333333%;
        }
        .col-sm-offset-3 {
            margin-left: 25%;
        }
        .col-sm-offset-2 {
            margin-left: 16.66666667%;
        }
        .col-sm-offset-1 {
            margin-left: 8.33333333%;
        }
        .col-sm-offset-0 {
            margin-left: 0%;
        }
        .visible-xs {
            display: none !important;
        }
        .hidden-xs {
            display: block !important;
        }
        table.hidden-xs {
            display: table;
        }
        tr.hidden-xs {
            display: table-row !important;
        }
        th.hidden-xs,
        td.hidden-xs {
            display: table-cell !important;
        }
        .hidden-xs.hidden-print {
            display: none !important;
        }
        .hidden-sm {
            display: none !important;
        }
        .visible-sm {
            display: block !important;
        }
        table.visible-sm {
            display: table;
        }
        tr.visible-sm {
            display: table-row !important;
        }
        th.visible-sm,
        td.visible-sm {
            display: table-cell !important;
        }
        .font-17
        {
            font-size: 17px;
        }
    }
</style>

<html lang="en">
    <head>
        <title><?php echo $this->lang->line('fees_receipt'); ?></title>
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
    </head>
    <body>       
        <div class="container">
        
        <div class="row">
                <div id="content" class="col-lg-12 col-sm-12 ">
                    <div class="invoice">
                        <h2 class="text-center">Contract of Employment</h2>
                        <h3><u>1. Details of Parties</u></h3>
                        <p class="text-left" style="font-size: 17px;"><b>Employer: IslamNelson Academy, Nelson, Lanca. BB9 9QL (Located in Muhammadi Mosque)</b></p>
                        <div class="row">
                            <div class="col-md-9 pl-5 font-17" >
                                <b>Employee :&nbsp;&nbsp; <?php echo $staff['name']." ".$staff['surname'] ?> </b>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-9 pl-5 font-17">
                                <b>Address :&nbsp;&nbsp; <?php echo $staff['local_address']; ?></b>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6 col-sm-6 font-17">
                                <b>D . O . B :&nbsp;&nbsp; <?php echo $staff['dob']; ?></b>
                            </div>
                            <div class="col-md-6 col-sm-6 font-17">
                                <b>Email Address :&nbsp;&nbsp; <?php echo $staff['email']; ?></b>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6 col-sm-6 font-17">
                                <b>Contact No. :&nbsp;&nbsp; <?php echo $staff['contact_no']; ?></b>
                            </div>
                            <div class="col-md-6 col-sm-6 font-17">
                                <b>Insurance No. :&nbsp;&nbsp; <?php echo $staff['national_insurance_no']; ?></b>
                            </div>
                        </div>
                        <h3><u>2. Details of Appointment</u></h3>
                        <div class="row">
                            <div class="col-md-9 pl-5 font-17">
                                <b>Job Title :&nbsp;&nbsp;&nbsp; <?php echo $role." (".$department_name.")"; ?> </b>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                        <div class="col-md-3">
                            <div class="form-group font-17">
                                <label for="contract_type">Contract Type :&nbsp;&nbsp;&nbsp;</label>
                                <label class="radio-inline">
                                <input type="radio" name="contract_type_time" value="1" <?php if($staff['contract_type_time']==1){echo 'checked';} ?> >Full Time
                                </label>
                                <label class="radio-inline">
                                <input type="radio" name="contract_type_time" value="2" <?php if($staff['contract_type_time']==2){echo 'checked';} ?>>Part Time
                                </label>
                            </div>
                        </div>
                        </div>
                        <h3><u>3. Hours of Work</u></h3>
                        <div class="col-md-6 pl-5">
                            Normal hours of work: &nbsp;&nbsp; <?php echo $staff['hours_work']; ?>  per week during Madrassah hours.
                            </div>
                            <div class="col-md-6 pl-5">
                            Teaching Days specified:&nbsp;&nbsp;&nbsp; <?php echo $teach_days; ?>
                            </div>
                        <h3><u>4. Terms of Employmen</u></h3>
                        <!-- </div> -->
            
                        <ul>
                            <li>You job description is primarily a teacher and educator of students. This includes formal and informal teaching and Tarbiyyah during Madrassah hours and in the Masjid in general.</li>
                            <br>
                            <li>You are expected to arrive in the Masjid reasonably prior to teaching and leave after the students have left.</li>
                            <br>
                            <li>From time to time, you may be required to work different hours to meet the needs of the Madrassah such as attending staff meetings, parent's evenings, liaisons and presentation days.</li>
                            <br>
                            <li>The curriculum of the Masjid must be implemented, and is subject to constant review and modification. No other curriculum or subjects can be taught without prior permission of the Education Management Team.</li>
                            <br>
                            <li>Lesson planning and resource designing will be completed in your own time and at any place your choosing</li>
                        </ul>
                        <h3><u>5. Confidentiality</u></h3>
                        <p>You shall not make use of, divulge or communicate to any person confidential information relating to
                                the Employer as well as all students. This restriction shall continue to apply after the termination of
                                your employment without limit in point of time. This includes taking of or sharing photos/videos of
                                students, or discussion of records or parental and disciplinary issues.
                        </p>
                        <h3><u>6. Notice of termination</u></h3>
                        <p>
                            If you wish to terminate your contract, you must give, in writing, a notice of three months from the
                            beginning of the next month.
                        </p>
                        <h3><u>7. Professional Development</u></h3>
                        <p>
                            There is an expectation for you to attend the Friday lessons in the Masjid, as well as other courses
                            of reasonable length and distance as part of your continuous Professional Development (CPD).
                            These will be organised by the Academy,
                        </p>
                        <h3><u>8. Procedures and policies</u></h3>
                        <p>
                            You will be provided a folder with a copy of all procedures and policies including: admission,
                            discipline, grievance and incident report forms. You are expected to follow all procedures and
                            policies stipulated by the Education Management Team.
                            I have read, understood and accept the terms and conditions of employment as detailed in this
                            contract.
                        </p>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                                Signed: ...................................................
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                               (Employee)
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                                Signed: ...................................................
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                               (Representative of the Education Management Team)
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                                Date
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                                FOR OFFICE USE ONLY:
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                            Employment Commencement date:....................
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                            Employment termination date:.....................
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                            Employment termination date:.....................
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 pl-5">
                            Reasons for termination:..................................................................................................................................
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       
        <div class="clearfix"></div>

    </body>
</html>
