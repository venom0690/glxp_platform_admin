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
                    Predictive Analytics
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
                        <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Predictive Analytics Parameters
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
                        <li class="nav-item border-bottom" id="historical" onclick="showTab('historical')">
                            <a class="nav-link active" id="historical-tab" data-toggle="tab" href="#historical-content">
                                <i class="mdi mdi-library fs-4" aria-hidden="true"></i> Historical Data 
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="development" onclick="showTab('development')">
                            <a class="nav-link" id="development-tab" data-toggle="tab" href="#development-content">
                                <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Predictive Model Development
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="engineering" onclick="showTab('engineering')">
                            <a class="nav-link" id="engineering-tab" data-toggle="tab" href="#engineering-content">
                                <i class="mdi mdi-play-protected-content fs-4" aria-hidden="true"></i> Feature Engineering
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="performance" onclick="showTab('performance')">
                            <a class="nav-link" id="performance-tab" data-toggle="tab" href="#performance-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Predictive Model Performance
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="interpretability" onclick="showTab('interpretability')">
                            <a class="nav-link" id="interpretability-tab" data-toggle="tab" href="#interpretability-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Model Interpretability and Explainability
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="deployment" onclick="showTab('deployment')">
                            <a class="nav-link" id="deployment-tab" data-toggle="tab" href="#deployment-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Predictive Model Deployment
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="applications" onclick="showTab('applications')">
                            <a class="nav-link" id="applications-tab" data-toggle="tab" href="#applications-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Predictive Analytics Applications
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="governance" onclick="showTab('governance')">
                            <a class="nav-link" id="governance-tab" data-toggle="tab" href="#governance-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Predictive Analytics Governance
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <!-- Historical Data Analysis -->
                        <div class="tab-pane fade show active" id="historical-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye"></i> Data Quality</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Data Preprocessing</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Feature Selection</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">70%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">75%</a></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        <!-- Predictive Model Development -->
                        <div class="tab-pane fade" id="development-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-multiple-outline"></i> Model Selection</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-outline"></i> Model Training</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Model Evaluation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">69%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">70%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Feature Engineering -->
                        <div class="tab-pane fade" id="engineering-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-mouse"></i> Feature Creation</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Feature Scaling</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-link"></i> Feature Importance Analysis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">45%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">60%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Predictive Model Performance Metrics -->
                        <div class="tab-pane fade" id="performance-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> Accuracy</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Precision</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Recall</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-view-headline"></i> F1 Score</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">90%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">70%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">75%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                         <!-- Model Interpretability and Explainability -->
                         <div class="tab-pane fade show" id="interpretability-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye"></i> Model Interpretation</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Feature Importance Analysis</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Model Explainability</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">70%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">85% </a></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                         <!-- Predictive Model Deployment -->
                         <div class="tab-pane fade show" id="deployment-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye"></i> Model Integration</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Deployment Monitoring</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Model Maintenance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">60%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">70%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                         <!-- Predictive Analytics Applications -->
                         <div class="tab-pane fade show" id="applications-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye"></i> Customer Segmentation</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Churn Prediction</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Demand Forecasting</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Fraud Detection</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Risk Assessment</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Personalized Recommendations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">90%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">85%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">20%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">10%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">40%</a></td>

                                    </tr>
                                </tbody>
                            </table>

                        </div>

                         <!-- Predictive Analytics Governance -->
                         <div class="tab-pane fade show" id="governance-content">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye"></i> Data Privacy and Security</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Ethical Considerations</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Regulatory Compliance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">70%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">75%</a></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        

                       
                    </div>
                </div>
                <br/><br/>

                <div id="tabContent">

                  <!-- Overview Tab Content Begins -->
                    <div id="historicalTab" >
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsHistorical"
                                onclick="showTable('coordinatorsHistorical')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesHistorical"
                                onclick="showTable('facultiesHistorical')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersHistorical"
                                onclick="showTable('learnersHistorical')">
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
                            <div id="coordinatorsHistoricalTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Data Quality</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Data Preprocessing</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Feature Selection</th>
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
                                                70%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                75%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesHistoricalTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Data Quality</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Data Preprocessing</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Feature Selection</th>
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
                                                70%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                75%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersHistoricalTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Data Quality</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Data Preprocessing</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Feature Selection</th>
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
                                                70%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                75%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                  <!-- Historical Tab Content ends -->
                  <!-- Predictive Model Development Tab Content Begins -->
                <div id="developmentTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsDevelopment"
                                onclick="showTable('coordinatorsDevelopment')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesDevelopment"
                                onclick="showTable('facultiesDevelopment')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersDevelopment"
                                onclick="showTable('learnersDevelopment')">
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
                            <div id="coordinatorsDevelopmentTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Model Selection</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Model Training</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>  Model Evaluation</th>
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
                                                69%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesDevelopmentTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Model Selection</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Model Training</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>  Model Evaluation</th>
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
                                                69%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                </tbody>
                            </table>
                            </div>
                            
                            <div id="learnersDevelopmentTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Model Selection</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Model Training</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>  Model Evaluation</th>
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
                                                69%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                  <!-- Predictive Model Development Content ends -->

                <!-- Engineering Tab Content Begins -->
                <div id="engineeringTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsEngineering"
                                onclick="showTable('coordinatorsEngineering')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesEngineering"
                                onclick="showTable('facultiesEngineering')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersEngineering"
                                onclick="showTable('learnersEngineering')">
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
                            <div id="coordinatorsEngineeringTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Coordinators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Feature Creation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Feature Scaling</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Feature Importance Analysis</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                45%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesEngineeringTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Feature Creation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Feature Scaling</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Feature Importance Analysis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                45%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersEngineeringTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Feature Creation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Feature Scaling</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Feature Importance Analysis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                45%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                60%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Engineering Tab Content ends -->

                <!-- Performance Tab Content Begins -->
                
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
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Coordinators </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Accuracy</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Precision</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Recall</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>F1 Score</th>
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
                                                90%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 75%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesPerformanceTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Accuracy</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Precision</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Recall</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>F1 Score</th>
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
                                                90%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 75%</td>

                                </tbody>
                            </table>
                            </div>
                            <div id="learnersPerformanceTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Accuracy</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Precision</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Recall</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>F1 Score</th>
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
                                                90%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 75%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Performance Tab Content ends -->

                <!-- Interpretability and Explainability Tab Content Begins -->
                <div id="interpretabilityTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsInterpretability"
                                onclick="showTable('coordinatorsInterpretability')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesInterpretability"
                                onclick="showTable('facultiesInterpretability')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersInterpretability"
                                onclick="showTable('learnersInterpretability')">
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
                            <div id="coordinatorsInterpretabilityTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i> Model Interpretation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Feature Importance Analysis</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Model Explainability</th>
                                            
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
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 85%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesInterpretabilityTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Model Interpretation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Feature Importance Analysis</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Model Explainability</th>
                                            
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
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 85%</td>

                                </tbody>
                            </table>
                            </div>
                            <div id="learnersInterpretabilityTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Model Interpretation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Feature Importance Analysis</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Model Explainability</th>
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
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 85%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!--Interpretability and Explainability Tab Content ends -->

                <!-- Predictive Model Deployment Tab Content Begins -->
                <div id="deploymentTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsDeployment"
                                onclick="showTable('coordinatorsDeployment')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesDeployment"
                                onclick="showTable('facultiesDeployment')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersDeployment"
                                onclick="showTable('learnersDeployment')">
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
                            <div id="coordinatorsDeploymentTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Model Integration</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Deployment Monitoring</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Model Maintenance</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesDeploymentTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Model Integration</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Deployment Monitoring</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Model Maintenance</th>                                       
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 60%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>

                                </tbody>
                            </table>
                            </div>
                            <div id="learnersDeploymentTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Model Integration</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Deployment Monitoring</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Model Maintenance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 60%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 80%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Predictive Model Deployment Content ends -->

                 <!-- Predictive Analytics Applications Tab Content Begins -->
                 <div id="applicationsTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsApplications"
                                onclick="showTable('coordinatorsApplications')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesApplications"
                                onclick="showTable('facultiesApplications')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersApplications"
                                onclick="showTable('learnersApplications')">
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
                            <div id="coordinatorsApplicationsTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Customer Segmentation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Churn Prediction</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Demand Forecasting</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Fraud Detection</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Risk Assessment</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Personalized Recommendations</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                90%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 85%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 20%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 10%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 40%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesApplicationsTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Customer Segmentation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Churn Prediction</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Demand Forecasting</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Fraud Detection</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Risk Assessment</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Personalized Recommendations</th>                                         
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                90%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 85%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 20%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 10%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 40%</td>
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersApplicationsTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Customer Segmentation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Churn Prediction</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Demand Forecasting</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Fraud Detection</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Risk Assessment</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Personalized Recommendations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                90%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 85%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 20%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 10%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 40%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Predictive Analytics Applications Tab Content ends -->

                 <!-- Predictive Analytics Governance Tab Content Begins -->
                 <div id="governanceTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsGovernance"
                                onclick="showTable('coordinatorsGovernance')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesGovernance"
                                onclick="showTable('facultiesGovernance')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersGovernance"
                                onclick="showTable('learnersGovernance')">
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
                            <div id="coordinatorsGovernanceTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Data Privacy and Security</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Ethical Considerations</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Regulatory Compliance</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">75%</td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesGovernanceTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Data Privacy and Security</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Ethical Considerations</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Regulatory Compliance</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">75%</td>

                                </tbody>
                            </table>
                            </div>
                            <div id="learnersGovernanceTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Data Privacy and Security</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Ethical Considerations</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Regulatory Compliance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                70%</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">75%</td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Predictive Analytics Governance Tab Content ends -->

                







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