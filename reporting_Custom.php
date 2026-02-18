<!DOCTYPE html>
<html lang="en">

<?php
include_once '../config.php';



$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once ('platformAdminnav.php');
$college = mysqli_fetch_array(mysqli_query($coni, "select institute_name from ins_institute where generated_username = '$user_name'"));

// SQL query
$sql = "SELECT COUNT(DISTINCT gu.id) AS distinct_users,
               COUNT(DISTINCT gu.userType) AS distinct_user_types
        FROM geequsers gu
        WHERE gu.created_by = '$user_name'";

$result = $coni->query($sql);

if ($result === false) {
    die("Error executing the query: " . $coni->error);
}

// Fetch the result
$row = $result->fetch_assoc();


?>
<style>
    #load {
        background-color: #007bff;
        border-radius: 5px;
        width: 100px;
        padding: 8px;
        color: white;
        border: none;
        cursor: pointer;
        text-align: center;
        font-size: 14px;
        font-weight: bold;
    }

    #load {
        background-color: #0056b3;
    }

    .tab-content {
        margin-top: 0px;
        border: 1px solid #ddd;
        /* Add a border to the tab content */
        padding: 3vw;
    }

    .nav-tabs {
        border-bottom: 1px solid #6897c7;
        background-color: #edebeb;
        border-radius: 5px;
    }

    .nav-tabs .nav-link {
        border: 1px solid #ddd;
        /* Add a border to the tabs */
        border-radius: 5px 5px 0 0;
        /* Rounded corners for the top of the tabs */
        color: #333;
        /* Tab text color */
        background-color: #f8f9fa;
        /* Tab background color */
        padding: 5px 10px;
    }

    .nav-tabs .nav-link.active {
        border-bottom-color: transparent !important;
        color: #dfe5eb;
        background-color: #636deb;
        border-radius: 5px 5px 0 0;
    }

    .tab-content .tab-pane.active {
        border: 0px solid transparent;
        /* Set border to transparent for the active tab content */
        border-top: 0;
        /* Remove top border for alignment with tabs */
    }

    .mdi {
        margin-right: 0.5rem;
    }

    .row {
        justify-content: space-evenly;
    }

    h4.card-title.mb-0 {
        text-align: center;
        background-color: #636deb;
        color: #ffffff;
        /* Add appropriate text color for better visibility */
        padding: 10px;
        /* Optional: Add padding to improve the visual appearance */
        border-radius: 8px;
    }

    .btn {
        float: right;
    }

    .nav-tabs .nav-item.show .nav-link,
    .nav-tabs .nav-link.active {
        background-color: rgb(86, 86, 241);
        color: white;
    }
</style>

<!-- ============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title"><img src="../images/Dashboard01.png" alt="" width="32px;" height="32px;" />
                    `
                    <?php echo $college['institute_name']; ?>` Dashboard
                </h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="reportingAndAnalytics.php">Reporting and analystics</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                            Build Custom Reports
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div><br>


    <!-- COURSE CONCERN -->
    <section id="course-concern" class="course-concern">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">




                            <section id="course-concern" class="course-concern">
                                <div class="container">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">

                                                <?php
                                                // Sample data for demonstration
                                                $data = array(
                                                    array("Name", "Age", "Gender"),
                                                    array("John", 30, "Male"),
                                                    array("Jane", 25, "Female"),
                                                    array("Doe", 40, "Male"),
                                                );

                                                // Function to generate and download report in XLS format
                                                function downloadXLS($data)
                                                {
                                                    header('Content-Type: application/vnd.ms-excel');
                                                    header('Content-Disposition: attachment; filename="report.xls"');

                                                    $output = fopen('php://output', 'w');
                                                    foreach ($data as $row) {
                                                        fputcsv($output, $row, "\t");
                                                    }
                                                    fclose($output);
                                                }

                                                // Function to generate and download report in PDF format
                                                function downloadPDF($data)
                                                {
                                                    // Include library for PDF generation, e.g., TCPDF, FPDF
                                                    // Sample code for TCPDF
                                                    require_once ('tcpdf/tcpdf.php');

                                                    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

                                                    // Set document information
                                                    $pdf->SetCreator(PDF_CREATOR);
                                                    $pdf->SetAuthor('Your Name');
                                                    $pdf->SetTitle('Report');
                                                    $pdf->SetSubject('Report');
                                                    $pdf->SetKeywords('Report');

                                                    // Add a page
                                                    $pdf->AddPage();

                                                    // Set font
                                                    $pdf->SetFont('helvetica', '', 10);

                                                    // Add data to PDF
                                                    foreach ($data as $row) {
                                                        $pdf->Cell(40, 10, implode("\t", $row), 0, 1);
                                                    }

                                                    // Close and output PDF
                                                    $pdf->Output('report.pdf', 'D');
                                                }

                                                // Function to generate and download report in LRS format
                                                function downloadLRS($data)
                                                {
                                                    // Code to generate LRS file
                                                    // This is just a placeholder, replace it with your actual LRS generation code
                                                
                                                    // Sample code to generate LRS file
                                                    $lrs_data = '';
                                                    foreach ($data as $row) {
                                                        $lrs_data .= implode("\t", $row) . "\n";
                                                    }

                                                    // Save LRS data to a file
                                                    file_put_contents('report.lrs', $lrs_data);

                                                    // Download the file
                                                    header('Content-Type: application/octet-stream');
                                                    header('Content-Disposition: attachment; filename="report.lrs"');
                                                    readfile('report.lrs');
                                                }

                                                // Call the appropriate function based on the requested format
                                                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["format"])) {
                                                    $format = $_POST["format"];
                                                    switch ($format) {
                                                        case 'xls':
                                                            downloadXLS($data);
                                                            break;
                                                        case 'pdf':
                                                            downloadPDF($data);
                                                            break;
                                                        case 'lrs':
                                                            downloadLRS($data);
                                                            break;
                                                        default:
                                                            // Invalid format
                                                            break;
                                                    }
                                                }
                                                ?>


                                                <div style="text-align: right;">
                                                    <h4>Download Report</h4>
                                                    <form method="post">
                                                        <label>Select Format:</label>
                                                        <select name="format">
                                                            <option value="xls">XLS</option>
                                                            <option value="pdf">PDF</option>
                                                            <option value="lrs">LRS</option>
                                                        </select>
                                                        <button type="submit">Download</button>
                                                    </form>
                                                </div>

                                                <h4 class="card-title mb-0">
                                                    <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Build
                                                    Custom Reports
                                                </h4>
                                                <p>&nbsp;</p>
                                                <!--1 ----------------------------------------------------------------- -->
                                                <div>
                                                    <ul class="nav nav-tabs" id="myTabs">
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link active" id="target1-tab"
                                                                data-toggle="tab" href="#target1-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i> Tables
                                                            </a>
                                                        </li>
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link" id="target2-tab" data-toggle="tab"
                                                                href="#target2-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i> Filters
                                                            </a>
                                                        </li>


                                                    </ul>
                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" id="target1-content">

                                                            <label for="selectTable">Select table</label>
                                                            <select multiple class="form-control" size="5"
                                                                style="height: auto">
                                                                <option>items</option>
                                                                <option>orders</option>
                                                                <option>employees</option>
                                                                <option>customers</option>
                                                            </select>

                                                        </div>
                                                        <div class="tab-pane fade" id="target2-content">

                                                            <label for="selectTable">Select table</label>
                                                            <select multiple class="form-control" size="5"
                                                                style="height: auto">
                                                                <option>items</option>
                                                                <option>orders</option>
                                                                <option>employees</option>
                                                                <option>customers</option>
                                                            </select>

                                                        </div>
                                                        <button class="btn btn-primary">Select</button>
                                                    </div>

                                                </div>
                                                <br /><br />
                                                <!--2 ----------------------------------------------------------------- -->
                                                <div>
                                                    <ul class="nav nav-tabs" id="myTabs">
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link active" id="columns-tab"
                                                                data-toggle="tab" href="#columns-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i>
                                                                columns
                                                            </a>
                                                        </li>
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link" id="labels-tab" data-toggle="tab"
                                                                href="#labels-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i>
                                                                Labels
                                                            </a>
                                                        </li>
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link" id="aggregation-tab" data-toggle="tab"
                                                                href="#aggregation-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i>
                                                                Aggregation Functions
                                                            </a>
                                                        </li>


                                                    </ul>


                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" id="columns-content">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="card">
                                                                        <div class="card-body">
                                                                            <div class="form-group">
                                                                                <h5 for="availableFields">Available
                                                                                    Fields</h5>
                                                                                <select class="form-control"
                                                                                    id="availableFields" size="6"
                                                                                    style="height: auto">
                                                                                    <option>Rating</option>
                                                                                    <option>discontinued</option>
                                                                                    <option>Category</option>
                                                                                    <option>Manufacturing Date</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="col-md-4 d-flex align-items-center justify-content-center">
                                                                    <div class="btn-group-vertical" role="group"
                                                                        aria-label="Basic example">
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="addSelected">&gt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="addAllSelected">&gt;&gt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="removeSelected">&lt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="removeAllSelected">&lt;&lt;</button>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="card">
                                                                        <div class="card-body">
                                                                            <h5 class="card-title">Selected Fields</h5>
                                                                            <div class="form-group">
                                                                                <select class="form-control"
                                                                                    id="selectedFields" size="6"
                                                                                    style="height: auto"></select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <!-- <div class="tab-pane fade" id="labels-content">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="card">
                                                                        <div class="card-body">
                                                                            <div class="form-group">
                                                                                <h5 for="availableFields">Available
                                                                                    Fields2</h5>
                                                                                <select class="form-control"
                                                                                    id="availableFields" size="5"
                                                                                    style="height: auto">
                                                                                    <option>Rating</option>
                                                                                    <option>discontinued</option>
                                                                                    <option>Category</option>
                                                                                    <option>Manufacturing Date</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="col-md-4 d-flex align-items-center justify-content-center">
                                                                    <div class="btn-group-vertical" role="group"
                                                                        aria-label="Basic example">
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="addSelected">&gt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="addAllSelected">&gt;&gt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="removeSelected">&lt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="removeAllSelected">&lt;&lt;</button>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="card">
                                                                        <div class="card-body">
                                                                            <h5 class="card-title">Selected Fields</h5>
                                                                            <div class="form-group">
                                                                                <select class="form-control"
                                                                                    id="selectedFields" size="5"
                                                                                    style="height: auto"></select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div> -->
                                                        <!-- <div class="tab-pane fade" id="aggregation-content">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="card">
                                                                        <div class="card-body">
                                                                            <div class="form-group">
                                                                                <h5 for="availableFields">Available
                                                                                    Fields3</h5>
                                                                                <select class="form-control"
                                                                                    id="availableFields" size="5"
                                                                                    style="height: auto">
                                                                                    <option>Rating</option>
                                                                                    <option>discontinued</option>
                                                                                    <option>Category</option>
                                                                                    <option>Manufacturing Date</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="col-md-4 d-flex align-items-center justify-content-center">
                                                                    <div class="btn-group-vertical" role="group"
                                                                        aria-label="Basic example">
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="addSelected">&gt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="addAllSelected">&gt;&gt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="removeSelected">&lt;</button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            id="removeAllSelected">&lt;&lt;</button>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="card">
                                                                        <div class="card-body">
                                                                            <h5 class="card-title">Selected Fields</h5>
                                                                            <div class="form-group">
                                                                                <select class="form-control"
                                                                                    id="selectedFields" size="5"
                                                                                    style="height: auto"></select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div> -->
                                                        <button class="btn btn-primary">Select</button>
                                                    </div>

                                                </div>



                                                <br /><br />


                                                <!-- 3----------------------------------------------------------------- -->
                                                <div>
                                                    <ul class="nav nav-tabs" id="myTabs">
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link active" id="appearance-tab"
                                                                data-toggle="tab" href="#appearance-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i>
                                                                Appearance
                                                            </a>
                                                        </li>
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link" id="security-tab" data-toggle="tab"
                                                                href="#security-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i>
                                                                Security
                                                            </a>
                                                        </li>
                                                        <li class="nav-item border-bottom">
                                                            <a class="nav-link" id="titles-tab" data-toggle="tab"
                                                                href="#titles-content">
                                                                <i class="mdi mdi-account-switch fs-4"
                                                                    aria-hidden="true"></i>
                                                                Titles
                                                            </a>
                                                        </li>


                                                    </ul>
                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" id="titles-content">
                                                            <div class="form-group">
                                                                <label for="reportTitle">Report Title</label>
                                                                <input type="text" class="form-control" id="reportTitle"
                                                                    placeholder="Stock Summary report">
                                                            </div>


                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-check">
                                                                        <input type="radio" name="categoryOption"
                                                                            id="existingCategory" checked>
                                                                        <label for="existingCategory">Existing Category
                                                                            &nbsp;</label>
                                                                        <select class="form-control"
                                                                            id="existingFields">
                                                                            <option>Category 1</option>
                                                                            <option>Category 2</option>
                                                                            <option>Category 3</option>
                                                                            <option>Category 4</option>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-check">
                                                                        <input type="radio" name="categoryOption"
                                                                            id="newCategory">
                                                                        <label for="newCategory">New Category</label>
                                                                        <input type="text" class="form-control"
                                                                            id="newCategoryInput">
                                                                    </div>
                                                                </div>
                                                            </div>





                                                            <div class="form-group">
                                                                <label for="reportLanguage">Report
                                                                    Language</label>
                                                                <select class="form-control" id="reportLanguage">
                                                                    <option>English</option>
                                                                    <option>Spanish</option>
                                                                    <option>French</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="saveTemplate">
                                                                <label class="form-check-label" for="saveTemplate">Save
                                                                    this
                                                                    report
                                                                    as a
                                                                    template</label>
                                                            </div>
                                                            <div>
                                                                <label>Report Footer</label><br />
                                                                <input class="form-control" type="text">
                                                            </div>
                                                            <div>
                                                                <label>Report Header</label><br />
                                                                <input class="form-control" type="text">
                                                            </div>
                                                            <div>
                                                                <label>Report Name</label><br />
                                                                <input class="form-control" type="text">
                                                            </div>
                                                            <div>
                                                                <label>Records per page</label><br />
                                                                <input class="form-control" type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <br /><br />


                        <!-- <img src="../images/custom1.png"> -->

                    </div>
                </div>
            </div>
        </div>
</div>
</section>
<!-- END / COURSE CONCERN -->





</div>
<!-- END / PAGE WRAP -->
<script>
    $(document).ready(function () {
        $('#addSelected').click(function () {
            $('#availableFields option:selected').appendTo('#selectedFields');
        });

        $('#addAllSelected').click(function () {
            $('#availableFields option').appendTo('#selectedFields');
        });

        $('#removeSelected').click(function () {
            $('#selectedFields option:selected').appendTo('#availableFields');
        });

        $('#removeAllSelected').click(function () {
            $('#selectedFields option').appendTo('#availableFields');
        });
    });

</script>
<!-- footer -->
        <!-- ============================================================== -->
        <?php include_once('admin_footer.php'); ?>
        <!-- ============================================================== -->
    <!-- End footer -->
<!-- jQuery CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap tether Core JavaScript -->
<script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
<script src="../assets/extra-libs/sparkline/sparkline.js"></script>
<!--Wave Effects -->
<script src="../dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="../dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="../dist/js/custom.min.js"></script>
<!-- this page js -->
<script src="../assets/extra-libs/multicheck/datatable-checkbox-init.js"></script>
<script src="../assets/extra-libs/multicheck/jquery.multicheck.js"></script>
<script src="../assets/extra-libs/DataTables/datatables.min.js"></script>
</body>

</html>