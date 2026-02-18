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
                               Compliance Tracking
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
                                                    <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Compliance
                                                    Tracking Analytics Parameters
                                                </h4>
                                                <p>&nbsp;</p>
                                                <!-- Tabs Part -->
                                                <div row>
                                                <ul class="nav nav-tabs" id="myTabs">
                                                    <!-- Add 'border-bottom' class to remove default border from the tabs -->

                                                    <li class="nav-item border-bottom col-2" id="policy" onclick="showTab('policy')">
                                                        <a class="nav-link active" id="policy-tab" data-toggle="tab"
                                                            href="#policy-content">
                                                            <i class="mdi mdi-check-circle fs-4" aria-hidden="true"></i>
                                                            Policy
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="training" onclick="showTab('training')">
                                                        <a class="nav-link" id="training-tab" data-toggle="tab"
                                                            href="#training-content">
                                                            <i class="mdi mdi-briefcase-check fs-4"
                                                                aria-hidden="true"></i>
                                                            Training
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="regulatory" onclick="showTab('regulatory')">
                                                        <a class="nav-link" id="regulatory-tab" data-toggle="tab"
                                                            href="#regulatory-content">
                                                            <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>
                                                            Regulatory
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom " id="documentation" onclick="showTab('documentation')">
                                                        <a class="nav-link" id="documentation-tab" data-toggle="tab"
                                                            href="#documentation-content">
                                                            <i class="mdi mdi-file-document-box fs-4"
                                                                aria-hidden="true"></i> Documentation and Record-Keeping
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="risk" onclick="showTab('risk')">
                                                        <a class="nav-link border-bottom" id="risk-tab"
                                                            data-toggle="tab" href="#risk-content">
                                                            <i class="mdi mdi-alert fs-4" aria-hidden="true"></i> Risk
                                                            Management and Mitigation
                                                        </a>
                                                    </li>

                                                    <li class="nav-item" id="incidentReporting" onclick="showTab('incidentReporting')">
                                                        <a class="nav-link" id="incidentReporting-tab" data-toggle="tab"
                                                            href="#incidentReporting-content">
                                                            <i class="mdi mdi-message-alert fs-4"
                                                                aria-hidden="true"></i> Incident Reporting and Response
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" id="employeeConduct" onclick="showTab('employeeConduct')">
                                                        <a class="nav-link" id="employeeConduct-tab" data-toggle="tab"
                                                            href="#employeeConduct-content">
                                                            <i class="mdi mdi-chart-timeline fs-4"
                                                                aria-hidden="true"></i> Employee Conduct
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" id="trainingEffect" onclick="showTab('trainingEffect')">
                                                        <a class="nav-link" id="trainingEffect-tab" data-toggle="tab"
                                                            href="#trainingEffect-content">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline fs-4"
                                                                aria-hidden="true"></i> Training Effectiveness
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" id="culture" onclick="showTab('culture')">
                                                        <a class="nav-link" id="culture-tab" data-toggle="tab"
                                                            href="#culture-content">
                                                            <i class="mdi mdi-comment-alert-outline fs-4"
                                                                aria-hidden="true"></i> Culture and Awareness
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" id="audit" onclick="showTab('audit')">
                                                        <a class="nav-link" id="audit-tab" data-toggle="tab"
                                                            href="#audit-content">
                                                            <i class="mdi mdi-file-document fs-4"
                                                                aria-hidden="true"></i> Audit Trail
                                                        </a>
                                                    </li>

                                                </ul>
                                                <div class="tab-content">
                                                    <!-- Target Audience & Prerequisites -->
                                                    <div class="tab-pane fade show active" id="policy-content">

                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple-plus"></i>
                                                                        Policy Adherence
                                                                        Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-block-helper"></i> Policy
                                                                        Violation Instances
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Audit Results</th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        30</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Course Description -->
                                                    <div class="tab-pane fade" id="training-content">
                                                        <!-- Training Compliance Analysis begin -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-bar"></i> Training
                                                                        Completion Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-line"></i> Training
                                                                        Progress Tracking
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-certificate"></i> Training
                                                                        Certification Status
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
                                                                        75%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Training Compliance Analysis ends -->

                                                    </div>

                                                    <!-- Learning Objectives -->
                                                    <div class="tab-pane fade" id="regulatory-content">

                                                        <!-- Regulatory Compliance Monitoring begin -->

                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Regulatory
                                                                        Requirement Adherence
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-factory"></i> Compliance with
                                                                        Industry Standards
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-file-find"></i> Compliance
                                                                        Audit Findings
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        100</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        80</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Regulatory Compliance Monitoring ends -->
                                                    </div>

                                                    <!-- Learning Outcomes -->
                                                    <div class="tab-pane fade" id="documentation-content">

                                                        <!-- Documentation and Record-Keeping begin -->


                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-file-document "></i>Document
                                                                        Compliance Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-file-chart"></i>Record-Keeping
                                                                        Accuracy
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-file-check"></i>Document
                                                                        Review and Approval Process
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        60%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        80%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Documentation and Record-Keeping ends -->
                                                    </div>

                                                    <!-- Key Skills Gained -->
                                                    <div class="tab-pane fade" id="risk-content">
                                                        <!-- Risk Management and Mitigation begin -->


                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-alert-octagon"></i>Compliance
                                                                        Risk Identification
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-histogram"></i>Risk
                                                                        Assessment Results
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-target"></i>Compliance Risk
                                                                        Mitigation Strategies
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        80</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        60</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        50</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Risk Management and Mitigation ends -->

                                                    </div>
                                                    <div class="tab-pane fade" id="incidentReporting-content">
                                                        <!-- Incident Reporting and Response begin -->


                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-clipboard-alert"></i>Incident
                                                                        Reporting Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-clock"></i>Incident Resolution
                                                                        Time
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-check-all"></i>Corrective and
                                                                        Preventive Actions
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        60</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        50</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Incident Reporting and Response ends -->
                                                    </div>

                                                    <!-- Additional Course Elements -->
                                                    <div class="tab-pane fade" id="employeeConduct-content">
                                                        <!-- Employee Conduct Monitoring begin -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-check"></i>Code of
                                                                        Conduct
                                                                        Adherence
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i
                                                                            class="mdi mdi-alert-circle-outline"></i>Employee
                                                                        Misconduct Instances
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i
                                                                            class="mdi mdi-check-circle-outline  "></i>Disciplinary
                                                                        Actions Taken
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        40</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        90</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Employee Conduct Monitoring ends -->
                                                    </div>

                                                    <!-- Additional Course Elements -->
                                                    <div class="tab-pane fade" id="trainingEffect-content">
                                                        <!-- Compliance Training Effectiveness begin -->
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-line"></i>Training
                                                                        Effectiveness Evaluation
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-memory"></i>Knowledge
                                                                        Retention
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-message-text"></i>Training
                                                                        Feedback and Improvement
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        50</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        40</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        60</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Compliance Training Effectiveness ends -->
                                                    </div>

                                                    <!-- Additional Course Elements -->
                                                    <div class="tab-pane fade" id="culture-content">
                                                        <!-- Compliance Culture and Awareness begin -->

                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-pencil-box"></i>Compliance
                                                                        Culture Assessment
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-bullhorn"></i>Awareness
                                                                        Campaign Impact
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-bar"></i>Employee
                                                                        Engagement in Compliance Initiatives
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        30</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                       60</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Compliance Culture and Awareness ends -->
                                                    </div>

                                                    <!-- Additional Course Elements -->
                                                    <div class="tab-pane fade" id="audit-content">
                                                        <!-- Audit Trail and Documentation begin -->


                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr style="background-color: #f2f2f2;">
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-clipboard-check"></i>Audit
                                                                        Trail
                                                                        Accuracy
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-file-check"></i>Documented
                                                                        Procedures Compliance
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i
                                                                            class="mdi mdi-comment-processing-outline"></i>Audit
                                                                        Trail
                                                                        Review and Analysis
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        50</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        80</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Audit Trail and Documentation ends -->
                                                    </div>

                                                </div>
                                                </div>
                                            <br/><br/>
                                            <div id="tabContent">
                                                 <!-- policy Tab Content Begins -->
                                                 <div id="policyTab" >
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsPolicy"
                                                            onclick="showTable('coordinatorsPolicy')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesPolicy"
                                                            onclick="showTable('facultiesPolicy')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersPolicy"
                                                            onclick="showTable('learnersPolicy')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsPolicyTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i> Policy
                                                                            Adherence Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Policy
                                                                            Violation Instances
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Audit
                                                                            Results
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
                                                                            70%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            30</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70%</td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesPolicyTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i> Policy
                                                                            Adherence Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Policy
                                                                            Violation Instances
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Audit
                                                                            Results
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
                                                                            70%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            30</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70%</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersPolicyTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i> Policy
                                                                            Adherence Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Policy
                                                                            Violation Instances
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Audit
                                                                            Results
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
                                                                            70%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            30</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70%</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Policy Tab Content ends -->
                                                <!-- training Tab Content Begins -->
                                                <div id="trainingTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsTraining"
                                                            onclick="showTable('coordinatorsTraining')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesTraining"
                                                            onclick="showTable('facultiesTraining')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersTraining"
                                                            onclick="showTable('learnersTraining')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsTrainingTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Training
                                                                            Completion Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Training
                                                                            Progress Tracking
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Training
                                                                            Certification Statuse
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
                                                                            80%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            75%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70%</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesTrainingTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Training
                                                                            Completion Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Training
                                                                            Progress Tracking
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Training
                                                                            Certification Statuse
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
                                                                            80%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            75%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70%</td>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="learnersTrainingTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Training
                                                                            Completion Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Training
                                                                            Progress Tracking
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Training
                                                                            Certification Statuse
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
                                                                            80%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            75%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70%</td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Training Tab Content ends -->

                                                <!-- Regulatory Tab Content Begins -->
                                                <div id="regulatoryTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsRegulatory"
                                                            onclick="showTable('coordinatorsRegulatory')">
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
                                                            id="facultiesRegulatory"
                                                            onclick="showTable('facultiesRegulatory')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersRegulatory"
                                                            onclick="showTable('learnersRegulatory')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsRegulatoryTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i> Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i> Regulatory
                                                                            Requirement Adherence
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i> Compliance
                                                                            with Industry Standards
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Compliance Audit Findings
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
                                                                            100</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesRegulatoryTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i> Regulatory
                                                                            Requirement Adherence
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i> Compliance
                                                                            with Industry Standards
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Compliance Audit Findings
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
                                                                            100</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersRegulatoryTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i> Regulatory
                                                                            Requirement Adherence
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i> Compliance
                                                                            with Industry Standards
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Compliance Audit Findings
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
                                                                            100</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Regulatory Tab Content ends -->

                                                <!-- Documentation Tab Content Begins -->

                                                <div id="documentationTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsDocumentation"
                                                            onclick="showTable('coordinatorsDocumentation')">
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
                                                            id="facultiesDocumentation"
                                                            onclick="showTable('facultiesDocumentation')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="learnersDocumentation"
                                                            onclick="showTable('learnersDocumentation')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsDocumentationTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Document
                                                                            Compliance Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i
                                                                                class="mdi mdi-timer-sand"></i>Record-Keeping
                                                                            Accuracy
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Document
                                                                            Review and Approval Process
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
                                                                            70%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80%</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesDocumentationTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Document
                                                                            Compliance Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i
                                                                                class="mdi mdi-timer-sand"></i>Record-Keeping
                                                                            Accuracy
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Document
                                                                            Review and Approval Process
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
                                                                            70%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80%</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersDocumentationTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Document
                                                                            Compliance Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i
                                                                                class="mdi mdi-timer-sand"></i>Record-Keeping
                                                                            Accuracy
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-autorenew"></i> Document
                                                                            Review and Approval Process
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
                                                                            70%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60%</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80%</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Documentation Tab Content ends -->

                                                <!-- Risk Tab Content Begins -->
                                                <div id="riskTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsRisk"
                                                            onclick="showTable('coordinatorsRisk')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesRisk"
                                                            onclick="showTable('facultiesRisk')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersRisk"
                                                            onclick="showTable('learnersRisk')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsRiskTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Compliance
                                                                            Risk Identification
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>Risk
                                                                            Assessment Results
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>Compliance
                                                                            Risk Mitigation Strategies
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
                                                                            80</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            50</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesRiskTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Compliance
                                                                            Risk Identification
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>Risk
                                                                            Assessment Results
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>Compliance
                                                                            Risk Mitigation Strategies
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
                                                                            80</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            50</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersRiskTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Compliance
                                                                            Risk Identification
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>Risk
                                                                            Assessment Results
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>Compliance
                                                                            Risk Mitigation Strategies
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
                                                                            80</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            50</td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Risk Tab Content ends -->

                                                <!-- IncidentReporting Tab Content Begins -->
                                                <div id="incidentReportingTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsIncidentReporting"
                                                            onclick="showTable('coordinatorsIncidentReporting')">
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
                                                            id="facultiesIncidentReporting"
                                                            onclick="showTable('facultiesIncidentReporting')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="learnersIncidentReporting"
                                                            onclick="showTable('learnersIncidentReporting')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsIncidentReportingTable"
                                                            style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Incident
                                                                            Reporting Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Incident
                                                                            Resolution Time
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Corrective and Preventive Actions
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
                                                                            60</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            50</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesIncidentReportingTable"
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
                                                                            <i class="mdi mdi-account"></i>Incident
                                                                            Reporting Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Incident
                                                                            Resolution Time
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Corrective and Preventive Actions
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
                                                                            60</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            50</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersIncidentReportingTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Incident
                                                                            Reporting Rate
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Incident
                                                                            Resolution Time
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Corrective and Preventive Actions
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
                                                                            60</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            50</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- IncidentReporting Tab Content ends -->

                                                <!-- EmployeeConduct Tab Content Begins -->
                                                <div id="employeeConductTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsEmployeeConduct"
                                                            onclick="showTable('coordinatorsEmployeeConduct')">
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
                                                            id="facultiesEmployeeConduct"
                                                            onclick="showTable('facultiesEmployeeConduct')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="learnersEmployeeConduct"
                                                            onclick="showTable('learnersEmployeeConduct')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsEmployeeConductTable"
                                                            style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Code of
                                                                            Conduct Adherence
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Employee
                                                                            Misconduct Instances
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Disciplinary Actions Taken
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
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            40</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            90</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesEmployeeConductTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Code of
                                                                            Conduct Adherence
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Employee
                                                                            Misconduct Instances
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Disciplinary Actions Taken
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
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            40</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            90</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersEmployeeConductTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Code of
                                                                            Conduct Adherence
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Employee
                                                                            Misconduct Instances
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Disciplinary Actions Taken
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
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            40</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            90</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- EmployeeConduct Tab Content ends -->

                                                <!-- TrainingEffect Tab Content Begins -->
                                                <div id="trainingEffectTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsTrainingEffect"
                                                            onclick="showTable('coordinatorsTrainingEffect')">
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
                                                            id="facultiesTrainingEffect"
                                                            onclick="showTable('facultiesTrainingEffect')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="learnersTrainingEffect"
                                                            onclick="showTable('learnersTrainingEffect')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsTrainingEffectTable"
                                                            style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Training
                                                                            Effectiveness Evaluation
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Knowledge
                                                                            Retention
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Training
                                                                            Feedback and Improvement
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
                                                                            50</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            40</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesTrainingEffectTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Training
                                                                            Effectiveness Evaluation
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Knowledge
                                                                            Retention
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Training
                                                                            Feedback and Improvement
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
                                                                            50</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            40</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersTrainingEffectTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Training
                                                                            Effectiveness Evaluation
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Knowledge
                                                                            Retention
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Training
                                                                            Feedback and Improvement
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
                                                                            50</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            40</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- TrainingEffect Tab Content ends -->

                                                <!-- Culture Tab Content Begins -->
                                                <div id="cultureTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3"
                                                            id="coordinatorsCulture"
                                                            onclick="showTable('coordinatorsCulture')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesCulture"
                                                            onclick="showTable('facultiesCulture')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersCulture"
                                                            onclick="showTable('learnersCulture')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsCultureTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Compliance
                                                                            Culture Assessment
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Awareness
                                                                            Campaign Impact
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Employee
                                                                            Engagement in Compliance Initiatives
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
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            30</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesCultureTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Compliance
                                                                            Culture Assessment
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Awareness
                                                                            Campaign Impact
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Employee
                                                                            Engagement in Compliance Initiatives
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
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            30</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersCultureTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Compliance
                                                                            Culture Assessment
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Awareness
                                                                            Campaign Impact
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Employee
                                                                            Engagement in Compliance Initiatives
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
                                                                            70</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            30</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            60</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Culture Tab Content ends -->

                                                <!-- audit Tab Content Begins -->
                                                <div id="auditTab" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsAudit"
                                                            onclick="showTable('coordinatorsAudit')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesAudit"
                                                            onclick="showTable('facultiesAudit')">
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
                                                        <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersAudit"
                                                            onclick="showTable('learnersAudit')">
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
                                                    <br />
                                                    <div id="tableContainer">
                                                        <div id="coordinatorsAuditTable" style="display: none;">
                                                            <table class="table"
                                                                style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                                                <thead style="background-color: #f2f2f2;">
                                                                    <tr style="background-color: #f2f2f2;">
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Coordinators
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-account"></i>Audit Trail
                                                                            Accuracy
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Documented Procedures Compliance
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Audit
                                                                            Trail Review and Analysis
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
                                                                            50</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div id="facultiesAuditTable" style="display: none;">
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
                                                                            <i class="mdi mdi-account"></i>Audit Trail
                                                                            Accuracy
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Documented Procedures Compliance
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Audit
                                                                            Trail Review and Analysis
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
                                                                            50</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="learnersAuditTable" style="display: none;">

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
                                                                            <i class="mdi mdi-account"></i>Audit Trail
                                                                            Accuracy
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i>
                                                                            Documented Procedures Compliance
                                                                        </th>
                                                                        <th
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            <i class="mdi mdi-timer-sand"></i> Audit
                                                                            Trail Review and Analysis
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
                                                                            50</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            80</td>
                                                                        <td
                                                                            style="border: 1px solid #dee2e6; text-align: center;">
                                                                            70</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Audit Tab Content ends -->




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