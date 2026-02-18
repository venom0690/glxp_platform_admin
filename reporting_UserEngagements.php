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
<head>
    <style>
        #load{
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

#load{
    background-color: #0056b3;
}


    </style>
</head>
<body>
    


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
                                User Engagement Analytics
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

                            <style>
                                .tab-content {
                                    margin-top: 0px;
                                    border: 1px solid #ddd;
                                    /* Add a border to the tab content */
                                    padding: 5px;
                                }

                                .nav-tabs {
    border-bottom: 1px solid #6897c7;
    background-color: #edebeb;}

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
                                    text-align:center;
                                        background-color: #636deb;
    color: #ffffff; /* Add appropriate text color for better visibility */
    padding: 10px; /* Optional: Add padding to improve the visual appearance */
    border-radius:8px;
}

                            </style>


                            <section id="course-concern" class="course-concern">
                                <div class="container">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <h4 class="card-title mb-0">
                                                    <img src="../images/add-user.png" alt=""> User
                                                    Engagement Metrics
                                                </h4>
                                                <br>
												<?php 
												// Sample data for demonstration
$data = array(
    array("Name", "Age", "Gender"),
    array("John", 30, "Male"),
    array("Jane", 25, "Female"),
    array("Doe", 40, "Male"),
);

// Function to generate and download report in XLS format
function downloadXLS($data) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="report.xls"');
    
    $output = fopen('php://output', 'w');
    foreach ($data as $row) {
        fputcsv($output, $row, "\t");
    }
    fclose($output);
}

// Function to generate and download report in PDF format
function downloadPDF($data) {
    // Include library for PDF generation, e.g., TCPDF, FPDF
    // Sample code for TCPDF
    require_once('tcpdf/tcpdf.php');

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
function downloadLRS($data) {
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
        <button type="submit" id="load">Download</button>
    </form>
</div>

                                                <p>&nbsp;</p>
                                                <!-- Tabs Part -->
                                                <ul class="nav nav-tabs" id="myTabs">
                                                    <!-- Add 'border-bottom' class to remove default border from the tabs -->
                                                    <li class="nav-item border-bottom" id="engagement"
                                                        onclick="showTab('engagement')">
                                                        <a class="nav-link active" id="target-tab" data-toggle="tab"
                                                            href="#target-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Engagement
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="interaction"
                                                        onclick="showTab('interaction')">
                                                        <a class="nav-link" id="courseDescription-tab" data-toggle="tab"
                                                            href="#courseDescription-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Interaction
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="acquisition"
                                                        onclick="showTab('acquisition')">
                                                        <a class="nav-link" id="learningObjectives-tab"
                                                            data-toggle="tab" href="#learningObjectives-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Acquisition
                                                        </a>
                                                    </li>
                                                    <!-- <li class="nav-item border-bottom" id="retention" onclick="showTab('retention')">
                                                        <a class="nav-link" id="learningOutcomes-tab" data-toggle="tab"
                                                            href="#learningOutcomes-content">
                                                            <i class="mdi mdi-checkbox-multiple-marked-outline fs-4"
                                                                aria-hidden="true"></i> Retention
                                                        </a>
                                                    </li> -->
                                                    <li class="nav-item border-bottom" id="behavior"
                                                        onclick="showTab('behavior')">
                                                        <a class="nav-link border-bottom" id="keyskills-tab"
                                                            data-toggle="tab" href="#keyskills-content">
                                                            <i class="mdi mdi-account-star-variant fs-4"
                                                                aria-hidden="true"></i> Behavior
                                                        </a>
                                                    </li>
                                                    <!-- <li class="nav-item" id="satisfaction" onclick="showTab('satisfaction')">
                                                        <a class="nav-link" id="addon-tab" data-toggle="tab"
                                                            href="#addon-content">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Satisfaction
                                                        </a>
                                                    </li> -->
                                                    <li class="nav-item" id="accessibility"
                                                        onclick="showTab('accessibility')">
                                                        <a class="nav-link" id="accessibility-tab" data-toggle="tab"
                                                            href="#accessibility-content">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Accessibility
                                                        </a>
                                                    </li>
                                                    <!-- <li class="nav-item" id="security" onclick="showTab('security')">
                                                        <a class="nav-link" id="security-tab" data-toggle="tab"
                                                            href="#security-content">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Security
                                                        </a>
                                                    </li> -->

                                                </ul>
                                                <div class="tab-content">
                                                    <!-- User Engagement Metrics -->
                                                    <div class="tab-pane fade show active" id="target-content">

                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Engagement Metrics</h4> -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Number of
                                                                        Sessions</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Session
                                                                        Duration</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i> Session
                                                                        Frequency</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-google-pages"></i>
                                                                        Pages/Screen per Session</th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <a href="#"> 1000 </a></td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15 minutes</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        2 times per week</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        5</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- User Interaction Metrics -->
                                                    <div class="tab-pane fade" id="courseDescription-content">
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Interaction Metrics</h4> -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Click-through
                                                                        Rate (CTR)</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Conversion
                                                                        Rate</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i> Bounce Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-google-pages"></i> Scroll
                                                                        Depth</th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        1000</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15 minutes</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        2 times per week</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        5</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- User Acquisition Metrics -->
                                                    <div class="tab-pane fade" id="learningObjectives-content">
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Acquisition Metrics</h4> -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Traffic Sources
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> User
                                                                        Demographics</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-google-pages"></i> New vs
                                                                        Returning Users</th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        1000</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15 minutes</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        2 times per week</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- User Retention Metrics -->
                                                    <!-- <div class="tab-pane fade" id="learningOutcomes-content"> -->
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Retention Metrics</h4> -->
                                                        <!-- <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i>Churn Rate</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i>Retention Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i>Cohort Analysis
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        1000</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15 minutes</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        2 times per week</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> -->

                                                    <!-- User Behavior Metrics -->
                                                    <div class="tab-pane fade" id="keyskills-content">
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Behavior Metrics</h4> -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i>Event Tracking
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i>Heatmaps</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i>Funnel Analysis
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        1000</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15 minutes</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        2 times per week</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- User Satisfaction Metrics -->
                                                    <!-- <div class="tab-pane fade" id="addon-content"> -->
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Satisfaction Metrics</h4> -->
                                                        <!-- <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i>Net Promoter
                                                                        Score (NPS)</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i>Customer
                                                                        Satisfaction Score (CSAT)</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i>Sentiment
                                                                        Analysis</th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        80</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        75%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> -->

                                                    <!-- User Accessibility Metrics -->
                                                    <div class="tab-pane fade" id="accessibility-content">
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Accessibility Metrics</h4> -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i>Device and
                                                                        Browser Compatibility</th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i>Page Load Time
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        1000</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15 minutes</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- User Security Metrics -->
                                                    <!-- <div class="tab-pane fade" id="security-content"> -->
                                                        <!-- <h4><i class="mdi mdi-account-switch"></i> User Security Metrics</h4> -->
                                                        <!-- <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i>Login Attempts
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-autorenew"></i>Account
                                                                        Activity</th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        10</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        20 minutes</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> -->
                                                </div>
                                                <br><br>
<!-- Engagement Tab Content Begins -->

<div id="tabContent">
                                                    <div id="engagementTab" >
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsEngagement"
                                                                onclick="showTable('coordinatorsEngagement')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-cyan text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i
                                                                                    class="mdi mdi-account-multiple-plus"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Coordinators </h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesEngagement"
                                                                onclick="showTable('facultiesEngagement')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-warning text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Facilitators </h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersEngagement"
                                                                onclick="showTable('learnersEngagement')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-danger text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Learners </h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div id="tableContainer">
                                                            <div id="coordinatorsEngagementTable" style="display: none;">

                                                                <table class="table "
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i
                                                                                    class="mdi mdi-account"></i>Coordinators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Total
                                                                                Sessions
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>Total
                                                                                Duration
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Total
                                                                                Frequency
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Pages
                                                                                per Session
                                                                            </th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Coordinator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                5</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facultiesEngagementTable" style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Facilitators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Total
                                                                                Sessions
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>Total
                                                                                Duration
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Total
                                                                                Frequency
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Pages
                                                                                per Session
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Facilitator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                5</td>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div id="learnersEngagementTable" style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Learners
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Total
                                                                                Sessions
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>Total
                                                                                Duration
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Total
                                                                                Frequency
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Pages
                                                                                per Session
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Learner 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                5</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Engagement Tab Content ends -->

                                                    <!-- Interaction Tab Content Begins -->
                                                    <div id="interactionTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsInteraction"
                                                                onclick="showTable('coordinatorsInteraction')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-cyan text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i
                                                                                    class="mdi mdi-account-multiple-plus"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Coordinators </h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="facultiesInteraction"
                                                                onclick="showTable('facultiesInteraction')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-warning text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Facilitators</h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="learnersInteraction"
                                                                onclick="showTable('learnersInteraction')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-danger text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Learners</h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div id="tableContainer">

                                                            <div id="coordinatorsInteractionTable"
                                                                style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>
                                                                            Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>
                                                                            Click-through
                                                                            Rate (CTR)
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Conversion
                                                                            Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Bounce
                                                                            Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-google-pages"></i> Scroll
                                                                            Depth
                                                                        </th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Coordinator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div id="facultiesInteractionTable" style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>
                                                                                Facilitators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>
                                                                                Click-through
                                                                                Rate (CTR)
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Conversion
                                                                                Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i> Bounce
                                                                                Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-google-pages"></i>
                                                                                Scroll
                                                                                Depth
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Facilitator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="learnersInteractionTable" style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>
                                                                                Learners
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>
                                                                                Click-through
                                                                                Rate (CTR)
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Conversion
                                                                                Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i> Bounce
                                                                                Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-google-pages"></i>
                                                                                Scroll
                                                                                Depth
                                                                            </th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Learner 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Interaction Tab Content ends -->
                                                    <!-- Acquisition Tab Content Begins -->

                                                    <div id="acquisitionTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsAcquisition"
                                                                onclick="showTable('coordinatorsAcquisition')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-cyan text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i
                                                                                    class="mdi mdi-account-multiple-plus"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Coordinators </h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="facultiesAcquisition"
                                                                onclick="showTable('facultiesAcquisition')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-warning text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Facilitators</h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="learnersAcquisition"
                                                                onclick="showTable('learnersAcquisition')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-danger text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Learners</h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div id="tableContainer">
                                                            <div id="coordinatorsAcquisitionTable"
                                                                style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>
                                                                                Coordinators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i> Traffic
                                                                                Sources

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i> User
                                                                                Demographics

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-google-pages"></i> New
                                                                                vs Returning Users
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Coordinator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facultiesAcquisitionTable" style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>
                                                                                Facilitators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i> Traffic
                                                                                Sources

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i> User
                                                                                Demographics

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-google-pages"></i> New
                                                                                vs Returning Users
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Facilitator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="learnersAcquisitionTable" style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i> Learners
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i> Traffic
                                                                                Sources
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i> User
                                                                                Demographics
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-google-pages"></i> New
                                                                                vs
                                                                                Returning Users
                                                                            </th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Learner 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Acquisition Tab Content ends -->

                                                    <!-- Behavior Tab Content Begins -->
                                                    <div id="behaviorTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsBehavior"
                                                                onclick="showTable('coordinatorsBehavior')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-cyan text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i
                                                                                    class="mdi mdi-account-multiple-plus"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Coordinators</h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="facultiesBehavior"
                                                                onclick="showTable('facultiesBehavior')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-warning text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Facilitators</h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>


                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="learnersBehavior"
                                                                onclick="showTable('learnersBehavior')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-danger text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Learners</h6>

                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <br>


                                                        <div id="tableContainer">

                                                            <div id="coordinatorsBehaviorTable" style="display: none;">

                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i
                                                                                    class="mdi mdi-account"></i>Coordinators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Event
                                                                                Tracking
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i
                                                                                    class="mdi mdi-timer-sand"></i>Heatmaps
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Funnel
                                                                                Analysis
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Coordinator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facultiesBehaviorTable" style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Facilitators

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Event
                                                                                Tracking
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i
                                                                                    class="mdi mdi-timer-sand"></i>Heatmaps

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Funnel
                                                                                Analysis
                                                                            </th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Facilitator 1</td>

                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="learnersBehaviorTable" style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Learners

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Event
                                                                                Tracking
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i
                                                                                    class="mdi mdi-timer-sand"></i>Heatmaps

                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Funnel
                                                                                Analysis
                                                                            </th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Learner 1</td>

                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                2 times per week</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Behavior Tab Content ends -->

                                                    <!-- Accessibility Tab Content Begins -->
                                                    <div id="accessibilityTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsAccessibility"
                                                                onclick="showTable('coordinatorsAccessibility')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-cyan text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i
                                                                                    class="mdi mdi-account-multiple-plus"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Coordinators
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>


                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="facultiesAccessibility"
                                                                onclick="showTable('facultiesAccessibility')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-warning text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Facilitators</h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>


                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="learnersAccessibility"
                                                                onclick="showTable('learnersAccessibility')">
                                                                <a href="#">
                                                                    <div class="card card-hover">
                                                                        <div class="box bg-danger text-center">
                                                                            <h1 class="font-light text-white">
                                                                                <i class="mdi mdi-collage"></i>
                                                                            </h1>
                                                                            <h6 class="text-white">Learners</h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <div id="tableContainer">
                                                            <div id="coordinatorsAccessibilityTable"
                                                                style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i
                                                                                    class="mdi mdi-account"></i>Coordinators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Device
                                                                                and Browser Compatibility
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Page
                                                                                Load Time
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Coordinator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facultiesAccessibilityTable"
                                                                style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Facilitators
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Device
                                                                                and
                                                                                Browser Compatibility
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Page
                                                                                Load Time
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Facilitator 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="learnersAccessibilityTable" style="display: none;">
                                                                <table class="table"
                                                                    style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                                    <thead style="background-color: #f2f2f2;">
                                                                        <tr style="background-color: #f2f2f2;">
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Learners
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account"></i>Device
                                                                                and
                                                                                Browser Compatibility
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Page
                                                                                Load Time
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                Learner 1</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                1000</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                15 minutes</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Accessibility Tab Content ends -->
                                                </div>
                            </section>

                        </div>
                        <!-- END / PAGE WRAP -->
                        <script>
                            function showTable(type) {
                                // Hide all tables first
                                var allTables = document.querySelectorAll('#tableContainer > div');
                                allTables.forEach(table => {
                                    table.style.display = 'none';
                                });

                                // Show the selected table
                                var selectedTable = document.getElementById(type + 'Table');
                                selectedTable.style.display = 'block';
                            }

                            function showTab(type) {
                                // Hide all tab content containers first
                                var allTabContents = document.querySelectorAll('#tabContent > div');
                                allTabContents.forEach(content => {
                                    content.style.display = 'none';
                                });

                                // Show the selected tab content container
                                var selectedTabContent = document.getElementById(type + 'Tab');
                                selectedTabContent.style.display = 'block';
                            }
                        </script>









                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- User Engagement metrics(UEM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Engagement Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Number of Sessions</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Session Duration</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Session Frequency</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-google-pages"></i> Pages/Screen per Session</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">2 times per week</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">5</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Engagement metrics(UEM) ends -->

                            <!-- <br> -->
                            <!-- User Interaction metrics(UIM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Interaction Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Click-through Rate (CTR)</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Conversion Rate</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Bounce Rate</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-google-pages"></i> Scroll Depth</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">2 times per week</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">5</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Interaction metrics(UIM) ends -->

                            <!-- <br> -->
                            <!-- User Acquisition Metrics(UAM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Acquisition Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Traffic Sources</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> User Demographics</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-google-pages"></i> New vs Returning Users</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">2 times per week</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Acquisition metrics(UAM) ends -->

                            <!-- <br> -->

                            <!-- User Retention Metrics(URM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Retention Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i>Churn Rate</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i>Retention Rate</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i>Cohort Analysis</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">2 times per week</td>
            </tr>
        </tbody> -->
                            <!-- </table> -->
                            <!-- User Retention metrics(URM) ends -->

                            <!-- <br> -->

                            <!-- User Behavior Metrics(UBM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Behavior Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i>Event Tracking</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i>Heatmaps</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i>Funnel Analysis</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">2 times per week</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Behavior metrics(UBM) ends -->

                            <!-- <br> -->

                            <!-- User Satisfaction Metrics(USM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Satisfaction Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i>Net Promoter Score (NPS)</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i>Customer Satisfaction Score (CSAT)</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i>Sentiment Analysis</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">70</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">80</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">75%</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Satisfaction metrics(USM) ends -->


                            <!-- <br> -->

                            <!-- User Accessibility Metrics(UAM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Accessibility Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i>Device and Browser Compatibility</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i>Page Load Time</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Accessibility metrics(UAM) ends -->

                            <!-- <br> -->

                            <!-- User Security Metrics(USM) begin -->

                            <!-- <h4><i class="mdi mdi-account-switch"></i> User Security Metrics</h4>
    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
        <thead style= "background-color: #f2f2f2;">
           <tr style="background-color: #f2f2f2;">
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i>Login Attempts</th>
    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i>Account Activity</th>
</tr>

        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #dee2e6; text-align: center;">10</td>
                <td style="border: 1px solid #dee2e6; text-align: center;">20 minutes</td>
            </tr>
        </tbody>
    </table> -->
                            <!-- User Security metrics(USM) ends -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END / COURSE CONCERN -->





</div>
<!-- END / PAGE WRAP -->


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