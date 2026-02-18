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
                            User Segmentation 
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
                                                <h4 class="card-title mb-0">
                                                    <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> User Segmentation Analytics Parameters
                                                </h4>
                                                <p>&nbsp;</p>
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
        <button type="submit">Download</button>
    </form>
</div>

                                                <!-- Tabs Part -->
                                                <ul class="nav nav-tabs" id="myTabs">
                                                    <!-- Add 'border-bottom' class to remove default border from the tabs -->
                                                    <li class="nav-item border-bottom" id="demographic"
                                                        onclick="showTab('demographic')">
                                                        <a class="nav-link active" id="target-tab" data-toggle="tab"
                                                            href="#target-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Demographic Segmentation
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="behavioral"
                                                        onclick="showTab('behavioral')">
                                                        <a class="nav-link" id="behavioral-tab" data-toggle="tab"
                                                            href="#behavioral-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Behavioral Segmentation
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="psychographic"
                                                        onclick="showTab('psychographic')">
                                                        <a class="nav-link" id="learningObjectives-tab"
                                                            data-toggle="tab" href="#learningObjectives-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Psychographic Segmentation
                                                        </a>
                                                    </li>

                                                    <li class="nav-item border-bottom" id="engagement"
                                                        onclick="showTab('engagement')">
                                                        <a class="nav-link border-bottom" id="engagement-tab"
                                                            data-toggle="tab" href="#engagement-content">
                                                            <i class="mdi mdi-account-star-variant fs-4"
                                                                aria-hidden="true"></i> Engagement Segmentation
                                                        </a>
                                                    </li>


                                                    <li class="nav-item border-bottom" id="lifecycle"
                                                        onclick="showTab('lifecycle')">
                                                        <a class="nav-link border-bottom" id="lifecycle-tab"
                                                            data-toggle="tab" href="#lifecycle-content">
                                                            <i class="mdi mdi-account-star-variant fs-4"
                                                                aria-hidden="true"></i> Lifecycle Stage Segmentation
                                                        </a>
                                                    </li>



                                                    <li class="nav-item" id="segDevice"
                                                        onclick="showTab('segDevice')">
                                                        <a class="nav-link" id="segDevice-tab" data-toggle="tab"
                                                            href="#segDevice-content">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Segmentation by Device Usage
                                                        </a>
                                                    </li>


                                                    <li class="nav-item" id="segCustomer" onclick="showTab('segCustomer')">
                                                        <a class="nav-link" id="segCustomer-tab" data-toggle="tab"
                                                            href="#segCustomer-content">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Segmentation by Customer Value
                                                        </a>
                                                    </li>




                                                    <li class="nav-item" id="segEngagement" onclick="showTab('segEngagement')">
                                                        <a class="nav-link" id="segEngagement-tab" data-toggle="tab"
                                                            href="#segEngagement-content">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Segmentation by Engagement Channel
                                                        </a>
                                                    </li>


                                                    

                                                </ul>

                                                <div class="tab-content">
                                                    <!-- Demographic Segmentation -->
                                                    <div class="tab-pane fade show active" id="target-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Age 
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Gender 
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Location
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Language
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        22</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Male</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Bangalore</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Kannada</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Behavioral Segmentation -->
                                                    <div class="tab-pane fade" id="behavioral-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-call-merge"></i> User Activity
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-call-received"></i> Purchase Behavior
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-pie"></i> Browsing Behavior
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-pie"></i> Content Consumption
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                         80%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        ---------</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        --------</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        --------</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Psychographic Segmentation -->
                                                    <div class="tab-pane fade" id="learningObjectives-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Interests and Preferences
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Lifestyle
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Personality Traits
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Values and Beliefs
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        ---</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                       -----</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        --------</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        --------</td>
                                                                        
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Engagement Segmentation -->
                                                    <div class="tab-pane fade" id="engagement-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer"></i>Active Users vs Passive Users
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> High vs Low Engagers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Repeat Visitors vs One-Time Visitors
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Loyal Customers vs Churned Customers
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        30 </td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        15</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        45 </td>
                                                                     <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        40</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Lifecycle Stage Segmentation -->
                                                    <div class="tab-pane fade" id="lifecycle-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> New Users vs Returning Users
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Trial Users vs Paid Users
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i> Prospects vs Customers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i> Advocates vs Detractors
                                                                    </th>
                                                                    
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        New User</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Paid Users</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Customer</td>
                                                                        <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Advocate</td>
                                                                 </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Segmentation by Device Usage -->
                                                    <div class="tab-pane fade" id="segDevice-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Desktop Users vs Mobile Users
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-trending-up"></i> Operating System
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Browser
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Device Type
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Desktop User</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Windows</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Chrome</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Desktop</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Segmentation by Customer Value-->
                                                    <div class="tab-pane fade" id="segCustomer-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> High-Value Customers vs Low-Value Customers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-trending-up"></i> VIP Customers vs Regular Customers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Frequent Buyers vs Occasional Buyers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Discount Seekers vs Full-Price Buyers
                                                                    </th>


                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Low-Value Customers</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Regular Customers</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Frequent Buyers</td>
                                                                        <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Full-Price Buyers</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>


                                                    </div>

                                                    <!-- Segmentation by Engagement Channel -->
                                                    <div class="tab-pane fade" id="segEngagement-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Social Media Users
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i> Email Subscribers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>App Users
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>Website Visitors
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        25%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        45%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        10%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        20%</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    

                                                </div> <!--tab-content ends-->
                                                <br><br>


<!-- Demographic Segmentation Tab Content Begins -->

<div id="tabContent">
    <div id="demographicTab" >
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsDemographic"
                onclick="showTable('coordinatorsDemographic')">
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
            <div class="col-md-6 col-lg-3 col-xlg-3" id="facilitatorsDemographic"
                onclick="showTable('facilitatorsDemographic')">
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
            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersDemographic"
                onclick="showTable('learnersDemographic')">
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
            <div id="coordinatorsDemographicTable" style="display: none;">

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
                                <i class="mdi mdi-account"></i> Age
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-timer-sand"></i>Gender
                                
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> Location	
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Language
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
                                20</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Female</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Belgaum</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Hindi</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsDemographicTable" style="display: none;">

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
                                <i class="mdi mdi-account"></i> Age
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-timer-sand"></i>Gender
                                
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> Location	
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Language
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
                                20</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Female</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Belgaum</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Hindi</td>
                    </tbody>
                </table>
            </div>
            <div id="learnersDemographicTable" style="display: none;">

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
                                <i class="mdi mdi-account"></i> Age
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-timer-sand"></i>Gender
                                
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> Location	
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Language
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
                                20</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Female</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Belgaum</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Hindi</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Demographic Segmentation Tab Content ends -->

    <!-- Behavioral Segmentation Tab Content Begins -->
    <div id="behavioralTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsBehavioral"
                onclick="showTable('coordinatorsBehavioral')">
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
                id="facilitatorsBehavioral"
                onclick="showTable('facilitatorsBehavioral')">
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
                id="learnersBehavioral"
                onclick="showTable('learnersBehavioral')">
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

            <div id="coordinatorsBehavioralTable"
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
                            User Activity
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-timer-sand"></i>
                            Purchase Behavior
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-autorenew"></i> Browsing Behavior
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-google-pages"></i> Content Consumption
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
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div id="facilitatorsBehavioralTable" style="display: none;">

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
                            User Activity
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-timer-sand"></i>
                            Purchase Behavior
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-autorenew"></i> Browsing Behavior
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-google-pages"></i> Content Consumption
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
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="learnersBehavioralTable" style="display: none;">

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
                            User Activity
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-timer-sand"></i>
                            Purchase Behavior
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-autorenew"></i> Browsing Behavior
                        </th>
                        <th
                            style="border: 1px solid #dee2e6; text-align: center;">
                            <i class="mdi mdi-google-pages"></i> Content Consumption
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
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                -</td>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Behavioral Segmentation Tab Content ends -->

    <!-- Psychographic Segmentation Tab Content Begins -->

    <div id="psychographicTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsPsychographic"
                onclick="showTable('coordinatorsPsychographic')">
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
                id="facilitatorsPsychographic"
                onclick="showTable('facilitatorsPsychographic')">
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
                id="learnersPsychographic"
                onclick="showTable('learnersPsychographic')">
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
            <div id="coordinatorsPsychographicTable"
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
                                <i class="mdi mdi-account"></i> Interests and Preferences

                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-timer-sand"></i>  Lifestyle

                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-google-pages"></i> Personality Traits
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-google-pages"></i>  Values and Beliefs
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
                                --</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsPsychographicTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i> Interests and Preferences

                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-timer-sand"></i>  Lifestyle

                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-google-pages"></i> Personality Traits
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-google-pages"></i>  Values and Beliefs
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
                                --</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="learnersPsychographicTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i> Interests and Preferences

                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-timer-sand"></i>  Lifestyle

                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-google-pages"></i> Personality Traits
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-google-pages"></i>  Values and Beliefs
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
                                --</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                --</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Psychographic Segmentation Tab Content ends -->

    <!-- Engagement Segmentation Tab Content Begins -->
    <div id="engagementTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsEngagement"
                onclick="showTable('coordinatorsEngagement')">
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
                id="facilitatorsEngagement"
                onclick="showTable('facilitatorsEngagement')">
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
                id="learnersEngagement"
                onclick="showTable('learnersEngagement')">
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

            <div id="coordinatorsEngagementTable" style="display: none;">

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
                                <i class="mdi mdi-account"></i>Active Users vs Passive Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i
                                    class="mdi mdi-timer-sand"></i>High vs Low Engagers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Repeat Visitors vs One-Time Visitors
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Loyal Customers vs Churned Customers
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
                                30</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                15 </td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                45</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                40</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsEngagementTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i>Active Users vs Passive Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i
                                    class="mdi mdi-timer-sand"></i>High vs Low Engagers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Repeat Visitors vs One-Time Visitors
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Loyal Customers vs Churned Customers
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
                                30</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                15 </td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                45</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                40</td>
                        </tr>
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
                                <i class="mdi mdi-account"></i>Active Users vs Passive Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i
                                    class="mdi mdi-timer-sand"></i>High vs Low Engagers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Repeat Visitors vs One-Time Visitors
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Loyal Customers vs Churned Customers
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
                                30</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                15 </td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                45</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                40</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Engagement Segmentation Tab Content ends -->

    <!-- Lifecycle Stage Segmentation Tab Content Begins -->
    <div id="lifecycleTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsLifecycle"
                onclick="showTable('coordinatorsLifecycle')">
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
                id="facilitatorsLifecycle"
                onclick="showTable('facilitatorsLifecycle')">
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
                id="learnersLifecycle"
                onclick="showTable('learnersLifecycle')">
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
            <div id="coordinatorsLifecycleTable"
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
                                <i class="mdi mdi-account"></i>New Users vs Returning Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Trial Users vs Paid Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Prospects vs Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Advocates vs Detractors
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
                                New User</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Paid Users</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Customer</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Advocate</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsLifecycleTable"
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
                                <i class="mdi mdi-account"></i>New Users vs Returning Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Trial Users vs Paid Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Prospects vs Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Advocates vs Detractors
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
                                New User</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Paid Users</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Customer</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Advocate</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="learnersLifecycleTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i>New Users vs Returning Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Trial Users vs Paid Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Prospects vs Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Advocates vs Detractors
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
                                New User</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Paid Users</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Customer</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Advocate</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Lifecycle Tab Content ends -->


 <!--Segmentation by Device Usage Tab Content Begins -->
    <div id="segDeviceTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsSegDevice"
                onclick="showTable('coordinatorsSegDevice')">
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
                id="facilitatorsSegDevice"
                onclick="showTable('facilitatorsSegDevice')">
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
                id="learnersSegDevice"
                onclick="showTable('learnersSegDevice')">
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
            <div id="coordinatorsSegDeviceTable"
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
                                <i class="mdi mdi-account"></i>Desktop Users vs Mobile Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> Operating System
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Browser
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Device Type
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
                                Desktop User</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Windows</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Chrome</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Desktop</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsSegDeviceTable"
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
                                <i class="mdi mdi-account"></i>Desktop Users vs Mobile Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> Operating System
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Browser
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Device Type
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
                                Desktop User</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Windows</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Chrome</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Desktop</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="learnersSegDeviceTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i>Desktop Users vs Mobile Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> Operating System
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Browser
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Device Type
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
                                Desktop User</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Windows</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Chrome</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Desktop</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Segmentation by Device Tab Content ends -->


<!-- Segmentation by Customer Value Tab Content Begins -->
<div id="segCustomerTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsSegCustomer"
                onclick="showTable('coordinatorsSegCustomer')">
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
                id="facilitatorsSegCustomer"
                onclick="showTable('facilitatorsSegCustomer')">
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
                id="learnersSegCustomer"
                onclick="showTable('learnersSegCustomer')">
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
            <div id="coordinatorsSegCustomerTable"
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
                                <i class="mdi mdi-account"></i> High-Value Customers vs Low-Value Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> VIP Customers vs Regular Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Frequent Buyers vs Occasional Buyers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Discount Seekers vs Full-Price Buyers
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
                                Low-Value Customers</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Regular Customers</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Frequent Buyers</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Full-Price Buyers</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsSegCustomerTable"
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
                                <i class="mdi mdi-account"></i> High-Value Customers vs Low-Value Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> VIP Customers vs Regular Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Frequent Buyers vs Occasional Buyers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Discount Seekers vs Full-Price Buyers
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
                                Low-Value Customers</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Regular Customers</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Frequent Buyers</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Full-Price Buyers</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="learnersSegCustomerTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i> High-Value Customers vs Low-Value Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i> VIP Customers vs Regular Customers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Frequent Buyers vs Occasional Buyers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Discount Seekers vs Full-Price Buyers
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
                                Low-Value Customers</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Regular Customers</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Frequent Buyers</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                Full-Price Buyers</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Segmentation by Customer Value Tab Content ends -->

<!-- Segmentation by Engagement Channel Tab Content Begins -->
<div id="segEngagementTab" style="display: none;">
        <div class="row">

            <div class="col-md-6 col-lg-3 col-xlg-3"
                id="coordinatorsSegEngagement"
                onclick="showTable('coordinatorsSegEngagement')">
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
                id="facilitatorsSegEngagement"
                onclick="showTable('facilitatorsSegEngagement')">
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
                id="learnersSegEngagement"
                onclick="showTable('learnersSegEngagement')">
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
            <div id="coordinatorsSegEngagementTable"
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
                                <i class="mdi mdi-account"></i>Social Media Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Email Subscribers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>App Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Website Visitors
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
                               25%</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                30%</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                30%r</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                15%</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="facilitatorsSegEngagementTable"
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
                                <i class="mdi mdi-account"></i>Social Media Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Email Subscribers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>App Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Website Visitors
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
                               25%</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                30%</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                30%r</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                15%</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="learnersSegEngagementTable" style="display: none;">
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
                                <i class="mdi mdi-account"></i>Social Media Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Email Subscribers
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>App Users
                            </th>
                            <th
                                style="border: 1px solid #dee2e6; text-align: center;">
                                <i class="mdi mdi-autorenew"></i>Website Visitors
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
                               25%</td>
                            <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                30%</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                30%r</td>
                                <td
                                style="border: 1px solid #dee2e6; text-align: center;">
                                15%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Segmentation by Engagement Channel Tab Content ends -->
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