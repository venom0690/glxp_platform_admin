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
                    <li class="breadcrumb-item"><a href="institute_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                     Reporting Content Analytics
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
            border: 1px solid #ddd; /* Add a border to the tab content */
            padding: 5px;
        }
        .nav-tabs {
                                    background-color: #edebeb;
                                }
        .nav-tabs .nav-item {
            margin-bottom: 0;
        }

        .nav-tabs .nav-link {
            border: 1px solid #ddd; /* Add a border to the tabs */
            border-radius: 5px 5px 0 0; /* Rounded corners for the top of the tabs */
            color: #333; /* Tab text color */
            background-color: #f8f9fa; /* Tab background color */
            padding: 5px 10px;
        }

        .nav-tabs .nav-link.active {
            border-bottom-color: transparent !important; /* Remove border from active tab */
            color: white; /* Active tab text color */
            background-color: #636deb; /* Active tab background color */
            border-radius: 5px 5px 0 0; /* Keep rounded corners for the top of the active tab */
        }

        .tab-content .tab-pane.active {
            border: 0px solid transparent; /* Set border to transparent for the active tab content */
            border-top: 0; /* Remove top border for alignment with tabs */
        }

        .mdi {
            margin-right: 0.5rem;
        }

        .row {
                justify-content: space-evenly;
            }
    </style>


<section id="course-concern" class="course-concern">
    <div class="container">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-0">
                        <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Completion Rate Analytics
                    </h4>
                    <p>&nbsp;</p>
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
                                <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> User Engagement Metrics
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="goal" onclick="showTab('goal')">
                            <a class="nav-link" id="goal-tab" data-toggle="tab" href="#goal-content">
                                <i class="mdi mdi-play-protected-content fs-4" aria-hidden="true"></i> Course/Program-Level Analysis
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="completion" onclick="showTab('completion')">
                            <a class="nav-link" id="completion-tab" data-toggle="tab" href="#completion-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i> Module/Unit-Level Analysis
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="engagement" onclick="showTab('engagement')">
                            <a class="nav-link border-bottom" id="engagement-tab" data-toggle="tab" href="#engagement-content">
                                <i class="mdi mdi-account-star-variant fs-4" aria-hidden="true"></i> Assessment/Quiz-Level Analysis
                            </a>
                        </li>
						 <li class="nav-item" id="progress" onclick="showTab('progress')">
                            <a class="nav-link" id="progress-tab" data-toggle="tab" href="#progress-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Skill-Based Completion
                            </a>
                        </li>
                        <li class="nav-item" id="learning" onclick="showTab('learning')">
                            <a class="nav-link" id="learning-tab" data-toggle="tab" href="#learning-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Progression Tracking
                            </a>
                        </li>
                        <li class="nav-item" id="assessment" onclick="showTab('assessment')">
                            <a class="nav-link" id="assessment-tab" data-toggle="tab" href="#assessment-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Engagement Analysis 
                            </a>
                        </li>
                        <li class="nav-item" id="skill" onclick="showTab('skill')">
                            <a class="nav-link" id="skill-tab" data-toggle="tab" href="#skill-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Feedback and Review
                            </a>
                        </li>
                        <li class="nav-item" id="retention" onclick="showTab('retention')">
                            <a class="nav-link" id="retention-tab" data-toggle="tab" href="#retention-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Retention and Dropout Analysis
                            </a>
                        </li>
                        
                        
                    </ul>
                    <div class="tab-content">
                        <!-- User  Metrics -->
                        <div class="tab-pane fade show active" id="basic-content">
                        <div class="card-body">
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye    "></i> Overall Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Module/Unit Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Assessment Completion Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">80%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">2 units</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">70%</a></td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>

                        <!-- Engagement Metrics -->
                        <div class="tab-pane fade" id="performance-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-multiple-outline"></i> Activity Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-outline"></i>Interaction Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i>Progress Milestone Completion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">2 times per week</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>

                        <!-- Progress Tracking -->
                        <div class="tab-pane fade" id="goal-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-mouse"></i> Course Completion Time</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i>Course Dropout Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-link"></i> Course Retention Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">3 hrs</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">56%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">72%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        </div>

                        <!-- Performance Metrics: -->
                        <div class="tab-pane fade" id="completion-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i>Module Completion Time</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Module Dropout Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Module Retention Rate</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">40 min</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">30%</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>

                        <!-- Content Utilization Analysis -->
                        <div class="tab-pane fade" id="engagement-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-walk"></i>Assessment Completion Time</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-arrow-down-drop-circle"></i> Assessment Dropout Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-arrow-down-drop-circle"></i> Assessment Retake Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50 min</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">58%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                    
                                </tbody>
                            </table>
                            </div>

                        </div>
						<!-- User Progression -->
                        <div class="tab-pane fade" id="progress-content">
                        <div class="card-body">  
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-variant"></i> Skill Mastery Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-descending"></i>Skill Set Completion</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-descending"></i>Skill Development Path Completion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">62%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">55%</td>
                                        
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <!-- Feedback and Review: -->
                        <div class="tab-pane fade" id="learning-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i>Progression Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i>Curriculum Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i>Learning Path Completion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">50%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">65%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">87%</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <!-- Assessment -->
                        <div class="tab-pane fade" id="assessment-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i>Engagement Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i>Active Learning Participation</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i>Interaction Completion</th>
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
                        </div>
                        <!-- Retention and Dropout -->
                        <div class="tab-pane fade" id="skill-content">
                        <div class="card-body">    
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i>Feedback Completion Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Review Participation Rate</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Actionable Feedback Implementation</th>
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
                        </div>
                        <!-- Continous Improvement  -->
                        <div class="tab-pane fade" id="retention-content">
                        <div class="card-body">
                        <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i>Early Warning Indicators</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i>Dropout Intervention Effectiveness</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i>Retention Strategies Evaluation</th>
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
                </div>
                <br/><br/>

                <div id="tabContent">

                  <!--Completion  Metrics -->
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
                            <div class="card-body">    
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
                                                <i class="mdi mdi-account"></i>Overall completion rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>unit completion Rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> assessment completion Rate</th>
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
                                                10 hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                2 times per week</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </div>

                            <div id="facultiesBasicTable" style="display: none;">
                            <div class="card-body">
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
                                                <i class="mdi mdi-account"></i>Overall completion rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> unit completion Rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>assessment completion Rate</th>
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
                                                10 hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                2 times per week</td>
                                </tbody>
                            </table>
                            </div>
                            </div>

                            <div id="learnersBasicTable" style="display: none;">
                            <div class="card-body">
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
                                                <i class="mdi mdi-account"></i>Overall completion rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> unit completion Rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Assessment completion Rate</th>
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
                    
                </div>
                  <!-- Basic Tab Content ends -->
                  <!-- Engagement  Tab Content Begins -->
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
                            <div class="card-body">    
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
                                                <i class="mdi mdi-account"></i>Activity completion Rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Interaction completion rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Progress Milestone Completion</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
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
                            </div>

                            <div id="facultiesPerformanceTable" style="display: none;">
                            <div class="card-body">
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
                                                <i class="mdi mdi-account"></i>Activity completion Rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Interaction completion rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Progress Milestone Completion</th>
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
                                                15 minutes</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                2 times per week</td>
                                </tbody>
                            </table>
                            </div>
                            </div>
                            
                            <div id="learnersPerformanceTable" style="display: none;">
                            <div class="card-body">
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
                                                <i class="mdi mdi-account"></i>Activity completion Rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Interaction completion rate</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Progress Milestone Completion</th>   
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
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
                        </div>
                    </div>
                    
                </div>
                  <!-- Engagement Tab Content ends -->

                <!-- Progress Tab Content Begins -->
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
                            <div class="card-body">    
                            <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Coordinators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Course Retention Rate</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10hrs</td>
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

                            <div id="facultiesGoalTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Course Retention Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                </tbody>
                            </table>
                            </div>
                            </div>

                            <div id="learnersGoalTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Course Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Course Retention Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10 hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <!-- Progress Tab Content ends -->

                <!-- Performance Tab Content Begins -->
                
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
                            <div class="card-body">    
                            <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Coordinators </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Module Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Module Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Module Retention Rate</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10hrs</td>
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

                            <div id="facultiesCompletionTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Module Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Module Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Module Retention Rate </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10hrs</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                50%</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                80%</td>
                                </tbody>
                            </table>
                            </div>
                            </div>

                            <div id="learnersCompletionTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Module Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Module Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Module Retention Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                10hrs</td>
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
                    
                </div>
                <!-- Performance Tab Content ends -->

                <!-- Content Utilization Analysis Tab Content Begins -->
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
                            <div class="card-body">    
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
                                                <i class="mdi mdi-account"></i> Assessment Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Retake Rate</th>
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
                            </div>

                            <div id="facultiesEngagementTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Assessment Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Retake Rate</th>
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
                            </div>

                            <div id="learnersEngagementTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Assessment Completion Time</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Dropout Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Assessment Retake Rate</th>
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
                    
                </div>
                <!-- Engagement Tab Content ends -->

                <!-- User Progression Tab Content Begins -->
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
                            <div class="card-body">    
                            <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators1
                                            </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Skill Mastery Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Skill Set Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Skill Development Path Completion</th>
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
                            </div>

                            <div id="facultiesProgressTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Skill Mastery Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Skill Set Completion</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Skill Development Path Completion</th>                         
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
                            </div>

                            <div id="learnersProgressTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Skill Mastery Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Skill Set Completion</th> 
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Skill Development Path Completion</th>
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
                    
                </div>
                <!-- User Progression Tab Content ends -->

                 <!-- Feedback and Review Tab Content Begins -->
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
                            <div class="card-body">   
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
                                                <i class="mdi mdi-account"></i>Progression Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Curriculum Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Learning Path Completion </th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                Coordinator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                enjoyed</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                good</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> Questionary</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </div>

                            <div id="facultiesLearningTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Progression Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Curriculum Completion Rate </th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Learning Path Completion </th>                         
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Facilitator 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                enjoyed</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                good</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;">Questionary</td>
                                </tbody>
                            </table>
                            </div>
                            </div>

                            <div id="learnersLearningTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Progression Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Curriculum Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Learning Path Completion </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            Learner 1</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                enjoyed</td>
                                            <td
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                good</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> </td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <!-- feedback and review Tab Content ends -->

                 <!--Outcome Assessment Tab Content Begins -->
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
                            <div class="card-body">    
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
                                                <i class="mdi mdi-account"></i>Engagement Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Active Learning Participation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Interaction Completion </th>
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
                            </div>

                            <div id="facultiesAssessmentTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Engagement Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Active Learning Participation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Interaction Completion</th>                     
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
                            </div>

                            <div id="learnersAssessmentTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Engagement Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Active Learning Participation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Interaction Completion</th>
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
                    
                </div>
                <!-- Outcome Assessment Tab Content ends -->

                 <!-- Retention and Dropout Tab Content Begins -->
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
                            <div class="card-body">    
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
                                                <i class="mdi mdi-account"></i>Feedback Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Review Participation Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Actionable Feedback Implementation</th>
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
                            </div>

                            <div id="facultiesSkillTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Feedback Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Review Participation Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Actionable Feedback Implementation</th>                    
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
                            </div>

                            <div id="learnersSkillTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Feedback Completion Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Review Participation Rate</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Actionable Feedback Implementation</th>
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
                    
                </div>
                <!-- Skill Development Tab Content ends -->

                 <!-- Continous Improvement Tab Content Begins -->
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
                            <div class="card-body">   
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
                                                <i class="mdi mdi-account"></i>Early Warning Indicators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Dropout Intervention Effectiveness</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Retention Strategies Evaluation</th>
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
                            </div>

                            <div id="facultiesRetentionTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Early Warning Indicators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Dropout Intervention Effectiveness</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Retention Strategies Evaluation</th>                    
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
                            </div>

                            <div id="learnersRetentionTable" style="display: none;">
                            <div class="card-body">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Early Warning Indicators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Dropout Intervention Effectiveness</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Retention Strategies Evaluation</th>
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
        <?php include_once('Admin_footer.php'); ?>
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