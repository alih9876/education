<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-line-chart"></i> <?php echo $title; ?></h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo $title; ?></h3>
            </div>
            <div class="box-body table-responsive">
                <table id="progressStatusTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr#</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($statusList)) {
                            $count = 1;
                            foreach ($statusList as $row) {
                                echo "<tr>";
                                echo "<td>" . $count++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['class']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['section']) . "</td>";
                                echo "<td>" . $row['status'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo '<tr><td colspan="5" class="text-center text-muted">No students found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- ✅ Include DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

<!-- ✅ Initialize DataTables -->
<script>
$(document).ready(function () {
    $('#progressStatusTable').DataTable({
        pageLength: 25,        // show 25 per page
        lengthMenu: [10, 25, 50, 100, 250, 500],
        ordering: true,
        searching: true,
        responsive: true,
        autoWidth: false,
        language: {
            search: "Search Student:",
            lengthMenu: "Show _MENU_ records per page",
            zeroRecords: "No matching students found",
            info: "Showing _START_ to _END_ of _TOTAL_ students",
            infoEmpty: "No students available",
            infoFiltered: "(filtered from _MAX_ total records)"
        }
    });
});
</script>

<style>
.badge-success {
    background-color: #28a745;
    color: #fff;
    padding: 6px 10px;
    border-radius: 5px;
}

.badge-danger {
    background-color: #dc3545;
    color: #fff;
    padding: 6px 10px;
    border-radius: 5px;
}
</style>