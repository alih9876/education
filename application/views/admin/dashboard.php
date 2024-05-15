<div class=" content-wrapper">
    <div class="dashboard">

        <?php if ($this->module_lib->hasActive('front_office')) {
            if (($this->rbac->hasPrivilege('admission_enquiry', 'can_view') ||
                $this->rbac->hasPrivilege('visitor_book', 'can_view') ||
                $this->rbac->hasPrivilege('phon_call_log', 'can_view') ||
                $this->rbac->hasPrivilege('postal_dispatch', 'can_view') ||
                $this->rbac->hasPrivilege('postal_receive', 'can_view') ||
                $this->rbac->hasPrivilege('complaint', 'can_view') ||
                $this->rbac->hasPrivilege('setup_font_office', 'can_view'))) {
        ?>
                <div class="ditem" onclick="showList('fro-off')" style="background: #ED3729">
                    <i class="icon fa fa-ioxhost ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('front_office'); ?>
                    </span>
                </div>
                <div id="fro-off" class="dlist">
                    <h4><?php echo $this->lang->line('front_office'); ?></h4>
                    <svg onclick="Close('fro-off')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon" <?php if ($this->rbac->hasPrivilege('admission_enquiry', 'can_view')) { ?> <div class="dlist-item <?php echo set_Submenu('admin/enquiry'); ?>">
                        <a href="<?php echo base_url(); ?>admin/enquiry">
                            <?php echo $this->lang->line('admission_enquiry'); ?>
                        </a>
                    </div>
                <?php } ?>

                <?php if ($this->rbac->hasPrivilege('visitor_book', 'can_view')) { ?>
                    <div class="dlist-item <?php echo set_Submenu('admin/visitors'); ?>">
                        <a href="<?php echo base_url(); ?>admin/visitors">
                            <?php echo $this->lang->line('visitor_book'); ?>
                        </a>
                    </div>
                <?php }

                if ($this->rbac->hasPrivilege('phone_call_log', 'can_view')) { ?>
                    <div class="dlist-item <?php echo set_Submenu('admin/generalcall'); ?>">
                        <a href="<?php echo base_url(); ?>admin/generalcall">
                            <?php echo $this->lang->line('phone_call_log'); ?>
                        </a>
                    </div>
                <?php }

                if ($this->rbac->hasPrivilege('postal_dispatch', 'can_view')) { ?>
                    <div class="dlist-item <?php echo set_Submenu('admin/dispatch'); ?>">
                        <a href="<?php echo base_url(); ?>admin/dispatch">
                            <?php echo $this->lang->line('postal_dispatch'); ?>
                        </a>
                    </div>
                <?php }

                if ($this->rbac->hasPrivilege('postal_receive', 'can_view')) { ?>
                    <div class="dlist-item <?php echo set_Submenu('admin/receive'); ?>">
                        <a href="<?php echo base_url(); ?>admin/receive">
                            <?php echo $this->lang->line('postal_receive'); ?>
                        </a>
                    </div>
                <?php }

                if ($this->rbac->hasPrivilege('complaint', 'can_view')) { ?>
                    <div class="dlist-item <?php echo set_Submenu('admin/complaint'); ?>">
                        <a href="<?php echo base_url(); ?>admin/complaint">
                            <?php echo $this->lang->line('complain'); ?>
                        </a>
                    </div>
                <?php }

                if ($this->rbac->hasPrivilege('setup_font_office', 'can_view')) { ?>
                    <div class="dlist-item <?php echo set_Submenu('admin/visitorspurpose'); ?>">
                        <a href="<?php echo base_url(); ?>admin/visitorspurpose">
                            <?php echo $this->lang->line('setup_front_office'); ?>
                        </a>
                    </div>
                <?php } ?>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('student_information')) {
            if (($this->rbac->hasPrivilege('student', 'can_view') ||
                $this->rbac->hasPrivilege('student', 'can_add') ||
                $this->rbac->hasPrivilege('student_history', 'can_view') ||
                $this->rbac->hasPrivilege('student_categories', 'can_view') ||
                $this->rbac->hasPrivilege('student_houses', 'can_view') ||
                $this->rbac->hasPrivilege('disable_student', 'can_view') || $this->rbac->hasPrivilege('disable_reason', 'can_view') || $this->rbac->hasPrivilege('online_admission', 'can_view') || $this->rbac->hasPrivilege('multiclass_student', 'can_view') || $this->rbac->hasPrivilege('disable_reason', 'can_view'))) {
        ?>
                <div class="ditem" onclick="showList('stu-info')" style="background: #198754">
                    <i class="icon fa fa-user ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('student_information'); ?>
                    </span>
                </div>
                <div id="stu-info" class="dlist">
                    <h4><?php echo $this->lang->line('student_information'); ?></h4>
                    <svg onclick="Close('stu-info')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>
                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('student', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('student/search'); ?>">
                                <a href="<?php echo base_url(); ?>student/search">
                                    <?php echo $this->lang->line('student_details'); ?>
                                </a>
                            </div>
                        <?php } ?>

                        <div class="dlist-item <?php echo set_Submenu('student/student_waiting_list'); ?>">
                            <a href="<?php echo base_url(); ?>student/student_waiting_list">
                                Student Waiting List
                            </a>
                        </div>

                        <?php if ($this->rbac->hasPrivilege('student', 'can_add')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('student/create'); ?>">
                                <a href="<?php echo base_url(); ?>student/create">
                                    <?php echo $this->lang->line('student_admission'); ?>
                                </a>
                            </div>
                        <?php } ?>

                        <?php if ($this->module_lib->hasActive('online_admission')) {
                            if ($this->rbac->hasPrivilege('online_admission', 'can_view')) { ?>
                                <div class="dlist-item <?php echo set_Submenu('onlinestudent'); ?>">
                                    <a href="<?php echo site_url('admin/onlinestudent'); ?>">
                                        <?php echo $this->lang->line('online') . " " . $this->lang->line('admission'); ?>
                                    </a>
                                </div>
                            <?php }
                        }

                        if ($this->rbac->hasPrivilege('disable_student', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('student/disablestudentslist'); ?>">
                                <a href="<?php echo base_url(); ?>student/disablestudentslist">
                                    <?php echo $this->lang->line('disabled_students'); ?>
                                </a>
                            </div>
                            <?php }

                        if ($this->module_lib->hasActive('multi_class')) {
                            if ($this->rbac->hasPrivilege('multi_class_student', 'can_view')) { ?>
                                <div class="dlist-item <?php echo set_Submenu('student/multiclass'); ?>">
                                    <a href="<?php echo base_url(); ?>student/multiclass">
                                        <?php echo $this->lang->line('multiclass') . " " . $this->lang->line('student'); ?>
                                    </a>
                                </div>
                            <?php }
                        }

                        if ($this->rbac->hasPrivilege('student', 'can_delete')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('bulkdelete'); ?>">
                                <a href="<?php echo site_url('student/bulkdelete'); ?>">
                                    <?php echo $this->lang->line('bulk') . " " . $this->lang->line('delete'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('student_categories', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('category/index'); ?>">
                                <a href="<?php echo base_url(); ?>category">
                                    <?php echo $this->lang->line('student_categories'); ?>
                                </a>
                            </div>
                        <?php } ?>

                        <?php if ($this->rbac->hasPrivilege('student_houses', 'can_view')) {
                        ?>
                        <?php }

                        if ($this->rbac->hasPrivilege('disable_reason', 'can_view')) {
                        ?>
                        <?php } ?>

                        <div class="dlist-item <?php echo set_Submenu('student/student_incident_list'); ?>">
                            <a href="<?php echo base_url(); ?>student/student_incident_list">
                                Student Incident
                            </a>
                        </div>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('fees_collection')) {
            if (($this->rbac->hasPrivilege('collect_fees', 'can_view') ||
                $this->rbac->hasPrivilege('search_fees_payment', 'can_view') ||
                $this->rbac->hasPrivilege('search_due_fees', 'can_view') ||
                $this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                $this->rbac->hasPrivilege('fees_carry_forward', 'can_view') ||
                $this->rbac->hasPrivilege('fees_master', 'can_view') ||
                $this->rbac->hasPrivilege('fees_group', 'can_view') ||
                $this->rbac->hasPrivilege('fees_type', 'can_view') ||
                $this->rbac->hasPrivilege('fees_discount', 'can_view') ||
                $this->rbac->hasPrivilege('accountants', 'can_view'))) {
        ?>
                <div class="ditem" onclick="showList('fee')" style="background: #0d6efd">
                    <i class="icon fa fa-money ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('fees_collection'); ?>
                    </span>
                </div>
                <div id="fee" class="dlist">
                    <h4><?php echo $this->lang->line('fees_collection'); ?></h4>
                    <svg onclick="Close('fee')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('studentfee/index'); ?>"><a href="<?php echo base_url(); ?>studentfee"> <?php echo $this->lang->line('collect_fees'); ?>
                                </a></div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('studentfee/searchpayment'); ?>"><a href="<?php echo base_url(); ?>studentfee/searchpayment"> <?php echo $this->lang->line('search_fees_payment'); ?>
                                </a></div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('studentfee/feesearch'); ?>"><a href="<?php echo base_url(); ?>studentfee/feesearch"> <?php echo $this->lang->line('search_due_fees'); ?>
                                </a></div>
                        <?php
                        }

                        if ($this->rbac->hasPrivilege('fees_master', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/feemaster'); ?>"><a href="<?php echo base_url(); ?>admin/feemaster"> <?php echo $this->lang->line('fees_master'); ?>
                                </a></div>
                        <?php
                        }

                      ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('student_attendance')) {
            if (($this->rbac->hasPrivilege('student_attendance', 'can_view') || $this->rbac->hasPrivilege('student_attendance_report', 'can_view') || $this->rbac->hasPrivilege('attendance_report', 'can_view'))) { ?>
                <div class="ditem" onclick="showList('stu-att')" style="background:#574476">
                    <i class="icon fa fa-calendar-check-o ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('attendance'); ?>
                    </span>
                </div>
                <div id="stu-att" class="dlist">
                    <h4><?php echo $this->lang->line('attendance'); ?></h4>
                    <svg onclick="Close('stu-att')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if (!is_subAttendence()) {
                            if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) { ?>
                                <div class="dlist-item <?php echo set_Submenu('stuattendence/index'); ?>">
                                    <a href="<?php echo base_url(); ?>admin/stuattendence">
                                        <?php echo $this->lang->line('student_attendance'); ?>
                                    </a>
                                </div>
                            <?php }
                            if ($this->rbac->hasPrivilege('attendance_by_date', 'can_view')) { ?>
                                <div class="dlist-item <?php echo set_Submenu('stuattendence/attendenceReport'); ?>">
                                    <a href="<?php echo base_url(); ?>admin/stuattendence/attendencereport">
                                        <?php echo $this->lang->line('attendance_by_date'); ?>
                                    </a>
                                </div>
                            <?php }

                        } else {
                            if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) {
                            ?>
                                <div class="dlist-item <?php echo set_Submenu('subjectattendence/index'); ?>">
                                    <a href="<?php echo base_url(); ?>admin/subjectattendence">
                                        <?php echo $this->lang->line('period') . " " . $this->lang->line('attendance'); ?>
                                    </a>
                                </div>
                            <?php
                            }
                            if ($this->rbac->hasPrivilege('attendance_by_date', 'can_view')) { ?>
                                <div class="dlist-item <?php echo set_Submenu('subjectattendence/reportbydate'); ?>">
                                    <a href="<?php echo site_url('admin/subjectattendence/reportbydate'); ?>">
                                        <?php echo $this->lang->line('period') . " " . $this->lang->line('attendance') . " " . $this->lang->line('by') . " " . $this->lang->line('date'); ?>
                                    </a>
                                </div>
                            <?php }
                        }
                        if ($this->rbac->hasPrivilege('approve_leave', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('Attendance/approve_leave'); ?>">
                                <a href="<?php echo base_url(); ?>admin/approve_leave">
                                    <?php echo $this->lang->line('approve') . " " . $this->lang->line('leave'); ?>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('online_examination')) {
            if (($this->rbac->hasPrivilege('online_examination', 'can_view') || $this->rbac->hasPrivilege('question_bank', 'can_view'))) { ?>
                <div class="ditem" onclick="showList('online')" style="background: #dc3545">
                    <i class="icon fa fa-rss ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('online') . " " . $this->lang->line('examinations'); ?>
                    </span>
                </div>
                <div id="online" class="dlist">
                    <h4><?php echo $this->lang->line('online') . " " . $this->lang->line('examinations'); ?></h4>
                    <svg onclick="Close('online')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('online_examination', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('Online_Examinations/Onlineexam'); ?>">
                                <a href="<?php echo base_url(); ?>admin/onlineexam">
                                    <?php echo $this->lang->line('online') . " " . $this->lang->line('exam'); ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('question_bank', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('Online_Examinations/question'); ?>">
                                <a href="<?php echo base_url(); ?>admin/question">
                                    <?php echo $this->lang->line('question') . " " . $this->lang->line('bank'); ?>
                                </a>
                            </div>
                            <div class="dlist-item <?php echo set_Submenu('Online_Examinations/question_print'); ?>">
                                <a href="<?php echo base_url(); ?>admin/question/question_print">
                                    <?php echo 'Questions Print'; ?>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('lesson_plan')) {
            if (($this->rbac->hasPrivilege('manage_lesson_plan', 'can_view')) || ($this->rbac->hasPrivilege('manage_syllabus_status', 'can_view')) || ($this->rbac->hasPrivilege('lesson', 'can_view')) || ($this->rbac->hasPrivilege('topic', 'can_view'))) { ?>
                <div class="ditem" onclick="showList('lesson')" style="background: #c99c15">
                    <i class="icon fa fa-list-alt ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('lesson_plan'); ?>
                    </span>
                </div>
                <div id="lesson" class="dlist">
                    <h4><?php echo $this->lang->line('lesson_plan'); ?></h4>
                    <svg onclick="Close('lesson')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('manage_lesson_plan', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/syllabus'); ?>">
                                <a href="<?php echo base_url(); ?>admin/syllabus">
                                    <?php echo $this->lang->line('manage_lesson_plan'); ?>
                                </a>
                            </div>
                        <?php } ?>
                        <?php if ($this->rbac->hasPrivilege('manage_syllabus_status', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/lessonplan'); ?>">
                                <a href="<?php echo base_url(); ?>admin/syllabus/status">
                                    <?php echo $this->lang->line('manage_syllabus_status'); ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('lesson', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/lessonplan/lesson'); ?>">
                                <a href="<?php echo base_url(); ?>admin/lessonplan/lesson">
                                    <?php echo $this->lang->line('lesson'); ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('topic', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/lessonplan/topic'); ?>">
                                <a href="<?php echo base_url(); ?>admin/lessonplan/topic">
                                    <?php echo $this->lang->line('topic'); ?>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('academics')) {
            if (($this->rbac->hasPrivilege('class_timetable', 'can_view') ||
                $this->rbac->hasPrivilege('teachers_timetable', 'can_view') ||
                $this->rbac->hasPrivilege('assign_class_teacher', 'can_view') ||
                $this->rbac->hasPrivilege('promote_student', 'can_view') ||
                $this->rbac->hasPrivilege('subject_group', 'can_view') ||
                $this->rbac->hasPrivilege('section', 'can_view') ||
                $this->rbac->hasPrivilege('subject', 'can_view') ||
                $this->rbac->hasPrivilege('class', 'can_view') ||
                $this->rbac->hasPrivilege('section', 'can_view'))) { ?>
                <div class="ditem" onclick="showList('academics')" style="background: #F98A00">
                    <i class="icon fa fa-mortar-board ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('academics'); ?>
                    </span>
                </div>
                <div id="academics" class="dlist">
                    <h4><?php echo $this->lang->line('academics'); ?></h4>
                    <svg onclick="Close('academics')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('class_timetable', 'can_view')) { ?>
                            <!-- <div class="dlist-item <?php echo set_Submenu('Academics/timetable'); ?>"><a href="<?php echo base_url(); ?>admin/timetable/classreport"> <?php echo $this->lang->line('class_timetable'); ?></a></div> -->
                        <?php }

                        if ($this->rbac->hasPrivilege('teachers_time_table', 'can_view')) { ?>
                            <!-- <div class="dlist-item <?php echo set_Submenu('Academics/timetable/mytimetable'); ?>"><a href="<?php echo base_url(); ?>admin/timetable/mytimetable"> <?php echo $this->lang->line('teachers') . " " . $this->lang->line('timetable') ?></a></div> -->
                        <?php }

                        if ($this->rbac->hasPrivilege('assign_class_teacher', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/teacher/assign_class_teacher'); ?>">
                                <a href="<?php echo base_url(); ?>admin/teacher/assign_class_teacher">
                                    <?php echo $this->lang->line('assign_class_teacher'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('promote_student', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('stdtransfer/index'); ?>">
                                <a href="<?php echo base_url(); ?>admin/stdtransfer">
                                    <?php echo $this->lang->line('promote_students'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('subject_group', 'can_view')) { ?>
                            <!-- <div class="dlist-item <?php echo set_Submenu('subjectgroup/index'); ?>"><a href="<?php echo base_url('admin/subjectgroup'); ?>"> <?php echo $this->lang->line('subject') . " " . $this->lang->line('group') ?></a></div> -->
                        <?php }

                        if ($this->rbac->hasPrivilege('subject', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('Academics/subject'); ?>">
                                <a href="<?php echo base_url(); ?>admin/subject">
                                    <?php echo $this->lang->line('subjects'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('class', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('classes/index'); ?>">
                                <a href="<?php echo base_url(); ?>classes">
                                    <?php echo $this->lang->line('class'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('section', 'can_view')) { ?>
                            <!-- <div class="dlist-item <?php echo set_Submenu('sections/index'); ?>"><a href="<?php echo base_url(); ?>sections"> <?php echo $this->lang->line('sections'); ?></a></div> -->
                        <?php } ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('human_resource')) {
            if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) { ?>
                <a class="ditem" href="<?php echo base_url(); ?>admin/staffattendance" style="background: #c7af44">
                   <svg class="icon fa fa-angle-double-right ftlayer svg"  fill="white" viewBox="0 -64 640 640" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm89.6 32h-16.7c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16h-16.7C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-74.2-60.2-134.4-134.4-134.4zm323-128.4l-27.8-28.1c-4.6-4.7-12.1-4.7-16.8-.1l-104.8 104-45.5-45.8c-4.6-4.7-12.1-4.7-16.8-.1l-28.1 27.9c-4.7 4.6-4.7 12.1-.1 16.8l81.7 82.3c4.6 4.7 12.1 4.7 16.8.1l141.3-140.2c4.6-4.7 4.7-12.2.1-16.8z"></path></g></svg>
                    <span class="dtitle">
                        Teacher Attendance
                    </span>
                </a>
            <?php } ?>

            <a class="ditem" href="<?php echo base_url(); ?>admin/taskrequest/taskmanagementuser" style="background: #f65144">
                <svg class="icon fa fa-angle-double-right ftlayer svg2"  viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="white"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill="white" fill-rule="evenodd" d="M4,4 L9,4 C9.55228,4 10,3.55228 10,3 C10,2.44772 9.55228,2 9,2 L4,2 C2.89543,2 2,2.89543 2,4 L2,12 C2,13.1046 2.89543,14 4,14 L12,14 C13.1046,14 14,13.1046 14,12 L14,10 C14,9.44771 13.5523,9 13,9 C12.4477,9 12,9.44771 12,10 L12,12 L4,12 L4,4 Z M15.2071,2.29289 C14.8166,1.90237 14.1834,1.90237 13.7929,2.29289 L8.5,7.58579 L7.70711,6.79289 C7.31658,6.40237 6.68342,6.40237 6.29289,6.79289 C5.90237,7.18342 5.90237,7.81658 6.29289,8.20711 L7.79289,9.70711 C7.98043,9.89464 8.23478,10 8.5,10 C8.76522,10 9.01957,9.89464 9.20711,9.70711 L15.2071,3.70711 C15.5976,3.31658 15.5976,2.68342 15.2071,2.29289 Z"></path> </g></svg>
                <span class="dtitle">
                    Assigned Task
                </span>
            </a>

            <?php if (($this->rbac->hasPrivilege('staff', 'can_view') || $this->rbac->hasPrivilege('approve_leave_request', 'can_view') ||
                $this->rbac->hasPrivilege('apply_leave', 'can_view') || $this->rbac->hasPrivilege('leave_types', 'can_view') ||
                $this->rbac->hasPrivilege('teachers_rating', 'can_view') || $this->rbac->hasPrivilege('department', 'can_view') ||
                $this->rbac->hasPrivilege('designation', 'can_view') || $this->rbac->hasPrivilege('disable_staff', 'can_view'))) {
            ?>
                <div class="ditem" onclick="showList('staff')" style="background: #3344ad">
                    <i class="icon fa fa-sitemap ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('human_resource'); ?>
                    </span>
                </div>
                <div id="staff" class="dlist">
                    <h4><?php echo $this->lang->line('human_resource'); ?></h4>
                    <svg onclick="Close('staff')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('staff', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('HR/staff'); ?>">
                                <a href="<?php echo base_url(); ?>admin/staff">
                                    <?php echo $this->lang->line('staff_directory'); ?>
                                </a>
                            </div>
                        <?php } ?>

                        <div class="dlist-item <?php echo set_Submenu('HR/taskrequest/taskmanagement'); ?>">
                            <a href="<?php echo base_url(); ?>admin/taskrequest/taskmanagement">
                                Task Management
                            </a>
                        </div>
                        <?php if ($this->rbac->hasPrivilege('staff_payroll', 'can_view')) { ?>
                            <!-- <div class="<?php echo set_Submenu('admin/payroll'); ?>"><a href="<?php echo base_url(); ?>admin/payroll"> <?php echo $this->lang->line('payroll'); ?></a></div>
						<div class="<?php echo set_Submenu('admin/payroll/master'); ?>"><a href="<?php echo base_url(); ?>admin/payroll/master"> <?php echo 'Payroll Master'; ?></a></div> -->
                        <?php }


                        if ($this->rbac->hasPrivilege('apply_leave', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/staff/leaverequest'); ?>">
                                <a href="<?php echo base_url(); ?>admin/staff/leaverequest">
                                    <?php echo $this->lang->line('apply_leave'); ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('leave_types', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/leavetypes'); ?>">
                                <a href="<?php echo base_url(); ?>admin/leavetypes">
                                    <?php echo $this->lang->line('leave_type'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('teachers_rating', 'can_view')) { ?>
                            <!-- <div class="<?php echo set_Submenu('HR/rating'); ?>"><a href="<?php echo base_url(); ?>admin/staff/rating"> <?php echo $this->lang->line('teachers') . " " . $this->lang->line('rating'); ?></a></div> -->
                        <?php }

                        if ($this->rbac->hasPrivilege('department', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/department/department'); ?>">
                                <a href="<?php echo base_url(); ?>admin/department/department">
                                    <?php echo $this->lang->line('department'); ?>
                                </a>
                            </div>
                        <?php }

                        if ($this->rbac->hasPrivilege('designation', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/designation/designation'); ?>">
                                <a href="<?php echo base_url(); ?>admin/designation/designation">
                                    <?php echo $this->lang->line('designation'); ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('disable_staff', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('HR/staff/disablestafflist'); ?>">
                                <a href="<?php echo base_url(); ?>admin/staff/disablestafflist">
                                    <?php echo $this->lang->line('disabled_staff'); ?>
                                </a>
                            </div>
                        <?php }   if ($this->rbac->hasPrivilege('approve_leave_request', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/leaverequest/leaverequest'); ?>">
                                <a href="<?php echo base_url(); ?>admin/leaverequest/leaverequest">
                                    <?php echo $this->lang->line('approve_leave_request'); ?>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('communicate')) {
            if (($this->rbac->hasPrivilege('notice_board', 'can_view') || $this->rbac->hasPrivilege('email', 'can_view') ||
                $this->rbac->hasPrivilege('sms', 'can_view') || $this->rbac->hasPrivilege('email_sms_log', 'can_view'))) { ?>
                <div class="ditem" onclick="showList('communicate')" style="background: #df38e0">
                    <i class="icon fa fa-bullhorn ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('communicate'); ?>
                    </span>
                </div>
                <div id="communicate" class="dlist">
                    <h4><?php echo $this->lang->line('communicate'); ?></h4>
                    <svg onclick="Close('communicate')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php if ($this->rbac->hasPrivilege('notice_board', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('notification/index'); ?>">
                                <a href="<?php echo base_url(); ?>admin/notification">
                                    <?php echo $this->lang->line('notice_board'); ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('email', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('Communicate/mailsms/compose'); ?>">
                                <a href="<?php echo base_url(); ?>admin/mailsms/compose">
                                    <?php echo $this->lang->line('send') . " " . $this->lang->line('email') ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('sms', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('mailsms/compose_sms'); ?>">
                                <a href="<?php echo base_url(); ?>admin/mailsms/compose_sms">
                                    <?php echo $this->lang->line('send') . " " . $this->lang->line('sms') ?>
                                </a>
                            </div>
                        <?php }
                        if ($this->rbac->hasPrivilege('email_sms_log', 'can_view')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('mailsms/index'); ?>">
                                <a href="<?php echo base_url(); ?>admin/mailsms/index">
                                    <?php echo $this->lang->line('email_/_sms_log'); ?>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
        <?php }
        } ?>

        <?php if ($this->module_lib->hasActive('reports')) {
            if (($this->rbac->hasPrivilege('student_report', 'can_view') ||
                $this->rbac->hasPrivilege('guardian_report', 'can_view') ||
                $this->rbac->hasPrivilege('student_history', 'can_view') ||
                $this->rbac->hasPrivilege('student_login_credential_report', 'can_view') ||
                $this->rbac->hasPrivilege('class_subject_report', 'can_view') ||
                $this->rbac->hasPrivilege('admission_report', 'can_view') ||
                $this->rbac->hasPrivilege('sibling_report', 'can_view') ||
                $this->rbac->hasPrivilege('evaluation_report', 'can_view') ||
                $this->rbac->hasPrivilege('student_profile', 'can_view') ||
                $this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                $this->rbac->hasPrivilege('balance_fees_report', 'can_view') ||
                $this->rbac->hasPrivilege('fees_collection_report', 'can_view') ||
                $this->rbac->hasPrivilege('online_fees_collection_report', 'can_view') ||
                $this->rbac->hasPrivilege('income_report', 'can_view') ||
                $this->rbac->hasPrivilege('expense_report', 'can_view') ||
                $this->rbac->hasPrivilege('payroll_report', 'can_view') ||
                $this->rbac->hasPrivilege('income_group_report', 'can_view') ||
                $this->rbac->hasPrivilege('expense_group_report', 'can_view') ||
                $this->rbac->hasPrivilege('attendance_report', 'can_view') ||
                $this->rbac->hasPrivilege('staff_attendance_report', 'can_view') ||
                $this->rbac->hasPrivilege('exam_marks_report', 'can_view') ||
                $this->rbac->hasPrivilege('online_exam_wise_report', 'can_view') ||
                $this->rbac->hasPrivilege('online_exams_report', 'can_view') ||
                $this->rbac->hasPrivilege('online_exams_attempt_report', 'can_view') ||
                $this->rbac->hasPrivilege('online_exams_rank_report', 'can_view') ||
                $this->rbac->hasPrivilege('payroll_report', 'can_view') ||
                $this->rbac->hasPrivilege('transport_report', 'can_view') ||
                $this->rbac->hasPrivilege('hostel_report', 'can_view') ||
                $this->rbac->hasPrivilege('audit_trail_report', 'can_view') ||
                $this->rbac->hasPrivilege('user_log', 'can_view') ||
                $this->rbac->hasPrivilege('book_issue_report', 'can_view') ||
                $this->rbac->hasPrivilege('book_due_report', 'can_view') ||
                $this->rbac->hasPrivilege('book_inventory_report', 'can_view') ||
                $this->rbac->hasPrivilege('stock_report', 'can_view') ||
                $this->rbac->hasPrivilege('add_item_report', 'can_view') ||
                $this->rbac->hasPrivilege('issue_inventory_report', 'can_view') ||
                $this->rbac->hasPrivilege('syllabus_status_report', 'can_view') ||
                $this->rbac->hasPrivilege('teacher_syllabus_status_report', 'can_view'))) {
        ?>
                <div class="ditem" onclick="showList('reports')" style="background: #049be3">
                    <i class="icon fa fa-line-chart ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('reports'); ?>
                    </span>
                </div>
                <div id="reports" class="dlist">
                    <h4><?php echo $this->lang->line('reports'); ?></h4>
                    <svg onclick="Close('reports')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php
                        if (($this->rbac->hasPrivilege('student_report', 'can_view') ||
                            $this->rbac->hasPrivilege('guardian_report', 'can_view') ||
                            $this->rbac->hasPrivilege('student_history', 'can_view') ||
                            $this->rbac->hasPrivilege('student_login_credential_report', 'can_view') ||
                            $this->rbac->hasPrivilege('class_subject_report', 'can_view') ||
                            $this->rbac->hasPrivilege('admission_report', 'can_view') ||
                            $this->rbac->hasPrivilege('sibling_report', 'can_view') ||
                            $this->rbac->hasPrivilege('evaluation_report', 'can_view') ||
                            $this->rbac->hasPrivilege('student_profile', 'can_view'))) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('Reports/student_information'); ?>">
                                <a href="<?php echo base_url(); ?>report/studentinformation">
                                    <?php echo $this->lang->line('student_information'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if (($this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                            $this->rbac->hasPrivilege('balance_fees_report', 'can_view') ||
                            $this->rbac->hasPrivilege('fees_collection_report', 'can_view') ||
                            $this->rbac->hasPrivilege('online_fees_collection_report', 'can_view') ||
                            $this->rbac->hasPrivilege('income_report', 'can_view') ||
                            $this->rbac->hasPrivilege('expense_report', 'can_view') ||
                            $this->rbac->hasPrivilege('payroll_report', 'can_view') ||
                            $this->rbac->hasPrivilege('income_group_report', 'can_view') ||
                            $this->rbac->hasPrivilege('expense_group_report', 'can_view'))) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('Reports/finance'); ?>">
                                <a href="<?php echo base_url(); ?>report/finance">
                                    <?php echo $this->lang->line('finance'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if (($this->rbac->hasPrivilege('attendance_report', 'can_view') ||
                            $this->rbac->hasPrivilege('staff_attendance_report', 'can_view'))) {
                        ?>

                            <div class="dlist-item <?php echo set_Submenu('Reports/attendance'); ?>">
                                <a href="<?php echo base_url(); ?>report/attendance">
                                    <?php echo $this->lang->line('attendance'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
        <?php
            }
        } ?>

        <?php if ($this->module_lib->hasActive('system_settings')) {
            if (($this->rbac->hasPrivilege('general_setting', 'can_edit') ||
                $this->rbac->hasPrivilege('session_setting', 'can_view') ||
                $this->rbac->hasPrivilege('email_setting', 'can_edit') ||
                $this->rbac->hasPrivilege('languages', 'can_view') ||
                $this->rbac->hasPrivilege('languages', 'can_add') ||
                $this->rbac->hasPrivilege('backup_restore', 'can_view') ||
                $this->rbac->hasPrivilege('front_cms_setting', 'can_edit'))) {
        ?>

                <div class="ditem" onclick="showList('system')" style="background: #a733a8">
                    <i class="icon fa fa-gears ftlayer"></i>
                    <span class="dtitle">
                        <?php echo $this->lang->line('system_settings'); ?>
                    </span>
                </div>
                <div id="system" class="dlist">
                    <h4><?php echo $this->lang->line('system_settings'); ?></h4>
                    <svg onclick="Close('system')" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#0F0F0F"></path> </g></svg>

                    <div class="dflexcon">
                        <?php
                        if ($this->rbac->hasPrivilege('general_setting', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('schsettings/index'); ?>">
                                <a href="<?php echo base_url(); ?>schsettings">
                                    <?php echo $this->lang->line('general_settings'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('session_setting', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('sessions/index'); ?>">
                                <a href="<?php echo base_url(); ?>sessions">
                                    <?php echo $this->lang->line('session_setting'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('email_setting', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('emailconfig/index'); ?>">
                                <a href="<?php echo base_url(); ?>emailconfig">
                                    <?php echo $this->lang->line('email_setting'); ?>
                                </a>
                            </div>
                        <?php
                        }

                        if ($this->module_lib->hasActive('front_cms')) {
                            if ($this->rbac->hasPrivilege('front_cms_setting', 'can_view')) {
                            ?>
                                <div class="dlist-item <?php echo set_Submenu('admin/frontcms/index'); ?>">
                                    <a href="<?php echo base_url(); ?>admin/frontcms">
                                        <?php echo $this->lang->line('front_cms_setting'); ?>
                                    </a>
                                </div>
                        <?php
                            }
                        }
                        ?>
                        <?php if ($this->rbac->hasPrivilege('superadmin')) { ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/roles'); ?>">
                                <a href="<?php echo base_url(); ?>admin/roles">
                                    <?php echo $this->lang->line('roles_permissions'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('backup', 'can_view')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('admin/backup'); ?>">
                                <a href="<?php echo base_url(); ?>admin/admin/backup">
                                    <?php echo $this->lang->line('backup / restore'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('languages', 'can_add')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('language/index'); ?>">
                                <a href="<?php echo base_url(); ?>admin/language">
                                    <?php echo $this->lang->line('languages'); ?>
                                </a>
                            </div>
                        <?php
                        }
                        if ($this->rbac->hasPrivilege('superadmin')) {
                        ?>
                            <div class="dlist-item <?php echo set_Submenu('System Settings/module'); ?>">
                                <a href="<?php echo base_url(); ?>admin/module">
                                    <?php echo $this->lang->line('modules'); ?>
                                </a>
                            </div>
                        <?php }

                       ?>
                    </div>
                </div>
        <?php
            }
        } ?>


    </div>
</div>

<script>
    function showList(value) {
        const sections = [
            "front-off", "stu-info", "fee", "stu-att", "online",
            "lesson", "academics", "staff", "communicate",
            "reports", "system"
        ];

        sections.forEach(section => {
            const element = document.getElementById(section);
            if (element) {
                element.style.display = section === value ? "block" : "none";
            } else {
                console.warn(`Element with ID '${section}' not found.`);
            }
        });
    }

    function Close(value){
        const sections = [
            "front-off", "stu-info", "fee", "stu-att", "online",
            "lesson", "academics", "staff", "communicate",
            "reports", "system"
        ];

        sections.forEach(section => {
            const element = document.getElementById(section);
            if (element) {
                element.style.display = section === value ? "none" : "none";
            } else {
                console.warn(`Element with ID '${section}' not found.`);
            }
        });
    }


</script>

<style>

    .content-wrapper {
        margin-top: 3vw !important;
        padding: 3vw 1vw 1vw 1vw !important;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .dashboard {
        width: 100vw !important;
        display: flex;
        justify-content: flex-start;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .ditem {
        width: 18%;
        height: 12vw;
        margin: 1vw 0.8vw;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 0.4vw;
        color: white;
        border-radius: 0.4vw;
        box-shadow: 0 0 10px #00000069;
    }

    .ditem:hover {
        cursor: pointer;
        color: white;
    }

    .dlist {
        min-height: 14vw;
        max-height: max-content;
        width: 40vw;
        position: absolute;
        top: 8vw;
        left: 30vw;
        z-index: 99999;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(8px);
        padding: 0.8vw 0.8vw 1vw 0.8vw;
        box-shadow: 0 0 20px rgb(0 0 0 / 18%);
        border-radius: 0.4vw;
        display: none;
    }

    svg{
        position: absolute;
        width: 2vw;
        height: 2vw;
        right: 0.4vw;
        top: 0.6vw;
    }

    svg:hover{
        cursor: pointer;
    }

    .dflexcon {
        display: flex;
        flex-wrap: wrap;
    }

    .dlist h4 {
        text-align: center;
        font-weight: 600;
        font-size: 1.6vw;
    }

    .dlist .dlist-item {
        width: 50%;
        padding: 0.4vw;
    }

    .dlist .dlist-item a {
        color: black;
        font-weight: 500;
        margin-left: 1vw;
        font-size: 1.2vw;
    }

    .dlist .dlist-item a:hover{
        color: #d58c3f;
        transition: 0.06s 0.25s ease-in;
    }

    .icon {
        font-size: 7vw;
        color: white;
        fill: white;
        position: relative;
        margin-bottom: 1vw;
    }

    .dtitle {
        font-size: 1.4vw;
        font-weight: 600;
        text-align: center;
    }

    .svg{
        width: 7vw;
        height: 7vw;
        margin-left: 2.2vw;
        fill: white;
    }

    .svg2{
        width: 7vw;
        height: 7vw;
        fill: white;
    }
    }
</style>
}
}