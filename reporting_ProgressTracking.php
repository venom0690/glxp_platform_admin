<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';



$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once('platformAdminnav.php');
$college = mysqli_fetch_array(mysqli_query($coni,"select institute_name from ins_institute where generated_username = '$user_name'"));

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
              <h4 class="page-title"><img src="../images/Dashboard01.png" alt="" width="32px;" height="32px;"/>
                    `<?php echo $college['institute_name'];?>` Dashboard </h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="reportingAndAnalytics.php">Reporting and analystics</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                    Progress Tracking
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
                        <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Progress Tracking Analytics Parameters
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
                    <div row>
                    <ul class="nav nav-tabs" id="myTabs">
                        <!-- Add 'border-bottom' class to remove default border from the tabs -->
                        <li class="nav-item border-bottom" id="basic" onclick="showTab('basic')">
                            <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic-content">
                                <i class="mdi mdi-library fs-4" aria-hidden="true"></i> Basic Metrics 
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="performance" onclick="showTab('performance')">
                            <a class="nav-link" id="performance-tab" data-toggle="tab" href="#performance-content">
                                <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Performance
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="goal" onclick="showTab('goal')">
                            <a class="nav-link" id="goal-tab" data-toggle="tab" href="#goal-content">
                                <i class="mdi mdi-play-protected-content fs-4" aria-hidden="true"></i> Goal Achievement
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="completion" onclick="showTab('completion')">
                            <a class="nav-link" id="completion-tab" data-toggle="tab" href="#completion-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Completion 
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="engagement" onclick="showTab('engagement')">
                            <a class="nav-link border-bottom" id="engagement-tab" data-toggle="tab" href="#engagement-content">
                                <i class="mdi mdi-account-star-variant fs-4" aria-hidden="true"></i> Engagement
                            </a>
                        </li>
						 <li class="nav-item" id="progress" onclick="showTab('progress')">
                            <a class="nav-link" id="progress-tab" data-toggle="tab" href="#progress-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Progress Visualization
                            </a>
                        </li>
                        <li class="nav-item" id="learning" onclick="showTab('learning')">
                            <a class="nav-link" id="learning-tab" data-toggle="tab" href="#learning-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Learning Path 
                            </a>
                        </li>
                        <li class="nav-item" id="assessment" onclick="showTab('assessment')">
                            <a class="nav-link" id="assessment-tab" data-toggle="tab" href="#assessment-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Assessment and Feedback
                            </a>
                        </li>
                        <li class="nav-item" id="skill" onclick="showTab('skill')">
                            <a class="nav-link" id="skill-tab" data-toggle="tab" href="#skill-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Skill Development 
                            </a>
                        </li>
                        <li class="nav-item" id="retention" onclick="showTab('retention')">
                            <a class="nav-link" id="retention-tab" data-toggle="tab" href="#retention-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Retention and Dropout
                            </a>
                        </li>
                        
                        
                    </ul>
                    <div class="tab-content">
                        <!-- Basic Metrics -->
                        <div class="tab-pane fade show active" id="basic-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye    "></i> Progress Completion</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Time Spent</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Activity Completion Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">10 hrs</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">70%</a></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        <!-- Performance Metrics -->
                        <div class="tab-pane fade" id="performance-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-multiple-outline"></i> Performance Trends</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-outline"></i> Mastery Level</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Achievement Milestones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">70%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">75%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Goal Achievement -->
                        <div class="tab-pane fade" id="goal-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-mouse"></i> Goal Progress</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Goal Attainment Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-link"></i> Goal Completion Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">60%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">10 hrs</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Completion Analysis: -->
                        <div class="tab-pane fade" id="completion-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> Module/Unit Completion</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Assessment Completion</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Assignment Submission</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">60%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Engagement Metrics -->
                        <div class="tab-pane fade" id="engagement-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-walk"></i> Interaction Frequency</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-arrow-down-drop-circle"></i> Active Learning Time</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-arrow-down-drop-circle"></i> Engagement Patterns</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">5 hrs</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">6 hrs</td>
                                    
                                </tbody>
                            </table>

                        </div>
						<!-- Progress Visualization: -->
                        <div class="tab-pane fade" id="progress-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-variant"></i> Progress Overview Dashboard</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-descending"></i> Progress Tracking Graphs</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-descending"></i> Progress Heatmaps</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">65%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">55%</td>
                                        
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Learning Path Analysis: -->
                        <div class="tab-pane fade" id="learning-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> Path Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Path Switching</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Path Efficiency</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">48%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">55%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Assessment and Feedback Integration-->
                        <div class="tab-pane fade" id="assessment-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> Assessment Performance Impact</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Feedback Incorporation</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Continuous Improvement Loop</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">87%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">79%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Skill Development Tracking -->
                        <div class="tab-pane fade" id="skill-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> Skill Acquisition Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Skill Proficiency Growth</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Skill Gap Identification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">85%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">79%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">45%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Retention and Dropout Analysis -->
                        <div class="tab-pane fade" id="retention-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> User Retention Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Dropout Prediction</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Dropout Intervention Strategies</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">79%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">30%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">40%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
                <br/><br/>

                <div id="tabContent">

                  <!-- Basic Metrics -->
                    <div id="basicTab" >
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsBasic"
                                onclick="showTable('coordinatorsBasic')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesBasic"
                                onclick="showTable('facultiesBasic')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersBasic"
                                onclick="showTable('learnersBasic')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsBasicTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Progress Completion</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Time Spent</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Activity Completion Rate:</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesBasicTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Progress Completion</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Time Spent</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Activity Completion Rate:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersBasicTable" style="display: none;">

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
                                                <i class="mdi mdi-account"></i>Progress Completion</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Time Spent</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Activity Completion Rate:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                  <!-- Basic Tab Content ends -->
                  <!-- Performance  Tab Content Begins -->
                <div id="performanceTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsPerformance"
                                onclick="showTable('coordinatorsPerformance')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesPerformance"
                                onclick="showTable('facultiesPerformance')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersPerformance"
                                onclick="showTable('learnersPerformance')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsPerformanceTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i> Performance Trends</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>   Mastery Level</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Achievement Milestones</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                705</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                75%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesPerformanceTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i> Performance Trends</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>   Mastery Level</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Achievement Milestones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                705</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                75%</td>
                                </tbody>
                            </table>
                            </div>
                            
                            <div id="learnersPerformanceTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i> Performance Trends</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>   Mastery Level</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Achievement Milestones</th>   
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                705</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                75%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                  <!-- Performance Tab Content ends -->

                <!-- Goal Achievement Tab Content Begins -->
                <div id="goalTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsGoal"
                                onclick="showTable('coordinatorsGoal')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesGoal"
                                onclick="showTable('facultiesGoal')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersGoal"
                                onclick="showTable('learnersGoal')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsGoalTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Coordinators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Goal Progress</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Goal Attainment Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Goal Completion Time</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesGoalTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Goal Progress</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Goal Attainment Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Goal Completion Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersGoalTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Goal Progress</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Goal Attainment Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Goal Completion Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Goal Achievement Tab Content ends -->

                <!-- Completion Tab Content Begins -->
                
                <div id="completionTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsCompletion"
                                onclick="showTable('coordinatorsCompletion')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesCompletion"
                                onclick="showTable('facultiesCompletion')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersCompletion"
                                onclick="showTable('learnersCompletion')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsCompletionTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Coordinators </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Module/Unit Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>  Assignment Submission</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesCompletionTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Module/Unit Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>  Assignment Submission</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersCompletionTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Module/Unit Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>  Assignment Submission</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Completion Tab Content ends -->

                <!-- Engagement Tab Content Begins -->
                <div id="engagementTab" style="display: none;">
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
                        <br/>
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
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Interaction Frequency	</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Active Learning Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Engagement Patterns</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                5 hrs</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">
                                                6 hrs</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesEngagementTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Interaction Frequency	</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Active Learning Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Engagement Patterns</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                5 hrs</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">
                                                6 hrs</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersEngagementTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Interaction Frequency	</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Active Learning Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Engagement Patterns</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                5 hrs</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">
                                                6 hrs</td>
                                        
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Engagement Tab Content ends -->

                <!-- Progress Visualization Tab Content Begins -->
                <div id="progressTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsProgress"
                                onclick="showTable('coordinatorsProgress')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesProgress"
                                onclick="showTable('facultiesProgress')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersProgress"
                                onclick="showTable('learnersProgress')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsProgressTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators
                                            </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Progress Overview Dashboard</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Progress Tracking Graphs</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Progress Heatmaps</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                65%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 55%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesProgressTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Progress Overview Dashboard</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Progress Tracking Graphs</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Progress Heatmaps</th>                         
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                65%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 55%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersProgressTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Progress Overview Dashboard</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Progress Tracking Graphs</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Progress Heatmaps</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                65%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 55%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Progress Visualization Tab Content ends -->

                 <!-- Learning Path Tab Content Begins -->
                 <div id="learningTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsLearning"
                                onclick="showTable('coordinatorsLearning')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesLearning"
                                onclick="showTable('facultiesLearning')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersLearning"
                                onclick="showTable('learnersLearning')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsLearningTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators
                                            </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Path Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Path Switching</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Path Efficiency</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                48%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                55%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesLearningTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Path Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Path Switching</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Path Efficiency</th>                         
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                48%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                55%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersLearningTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Path Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Path Switching</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Path Efficiency</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                48%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                55%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Learning Path Tab Content ends -->

                 <!-- Assessment and Feedback  Tab Content Begins -->
                 <div id="assessmentTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsAssessment"
                                onclick="showTable('coordinatorsAssessment')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesAssessment"
                                onclick="showTable('facultiesAssessment')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersAssessment"
                                onclick="showTable('learnersAssessment')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsAssessmentTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators
                                            </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Assessment Performance Impact</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Feedback Incorporation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Continuous Improvement Loop</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                87%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesAssessmentTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Assessment Performance Impact</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Feedback Incorporation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Continuous Improvement Loop</th>                     
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                87%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersAssessmentTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Assessment Performance Impact</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Feedback Incorporation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Continuous Improvement Loop</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                87%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Assessment and Feedback Tab Content ends -->

                 <!-- Skill Development Tab Content Begins -->
                 <div id="skillTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsSkill"
                                onclick="showTable('coordinatorsSkill')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesSkill"
                                onclick="showTable('facultiesSkill')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersSkill"
                                onclick="showTable('learnersSkill')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsSkillTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators
                                            </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Skill Acquisition Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Skill Proficiency Growth</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Skill Gap Identification</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                85%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 45%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesSkillTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Skill Acquisition Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Skill Proficiency Growth</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Skill Gap Identification</th>                    
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                85%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 45%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersSkillTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Skill Acquisition Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Skill Proficiency Growth</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Skill Gap Identification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                85%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 45%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Skill Development Tab Content ends -->

                 <!-- Retention and Dropout  Tab Content Begins -->
                 <div id="retentionTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsRetention"
                                onclick="showTable('coordinatorsRetention')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesRetention"
                                onclick="showTable('facultiesRetention')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersRetention"
                                onclick="showTable('learnersRetention')">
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
                        <br/>
                        <div id="tableContainer">
                            <div id="coordinatorsRetentionTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators
                                            </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>User Retention Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Dropout Prediction</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Dropout Intervention Strategies</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                30%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">40%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesRetentionTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>User Retention Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Dropout Prediction</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Dropout Intervention Strategies</th>                    
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                30%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">40%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersRetentionTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>User Retention Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Dropout Prediction</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Dropout Intervention Strategies</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                79%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                30%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">40%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Retention and Dropout Tab Content ends -->




                
                </div>












            </div>

            </div>
        </div>
    </div>
</section>
			<!-- </div>
			</div>
			</div>
            </div>
        </div>
    </section> -->
    <!-- END / COURSE CONCERN -->

 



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