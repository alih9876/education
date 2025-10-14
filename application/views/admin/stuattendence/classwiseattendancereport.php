<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calendar"></i> Class-wise Attendance Report</h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> Select Criteria</h3>
            </div>

            <form action="<?php echo site_url('admin/stuattendence/classwiseattendancereport'); ?>" method="post" role="form">
                <div class="box-body">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Month <small class="req">*</small></label>
                                <select name="month" class="form-control">
                                    <option value="">Select Month</option>
                                    <?php foreach ($monthlist as $key => $value) { ?>
                                        <option value="<?php echo $key; ?>" <?php echo ($month_selected == $key) ? "selected" : ""; ?>>
                                            <?php echo $value; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('month'); ?></span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Year</label>
                                <select name="year" class="form-control">
                                    <?php
                                    $current_year = date("Y");
                                    for ($y = $current_year - 5; $y <= $current_year + 1; $y++) {
                                        $selected = ($year_selected == $y) ? "selected" : "";
                                        echo "<option value='{$y}' {$selected}>{$y}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-sm form-control">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($resultlist)) { ?>
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-list"></i> Summary for <?php echo $month_selected . ' ' . $year_selected; ?></h3>
                </div>

                <div class="box-body table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>IN</th>
                                <th>X</th>
                                <th>L</th>
                                <th>PA</th>
                                <th>H</th>
                                <th>F</th>
                                <th>OUT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultlist as $row) { ?>
                                <tr>
                                    <td><?php echo $row['class_name']; ?></td>
                                    <td><?php echo $row['in']; ?></td>
                                    <td><?php echo $row['x']; ?></td>
                                    <td><?php echo $row['l']; ?></td>
                                    <td><?php echo $row['pa']; ?></td>
                                    <td><?php echo $row['h']; ?></td>
                                    <td><?php echo $row['f']; ?></td>
                                    <td><?php echo $row['out']; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    </section>
</div>