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

$userSess=1000;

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
                      Content Analytics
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
                        <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Content Analytics
                    </h4>
                    <p>&nbsp;</p>
                    <!-- Tabs Part -->
                    <div row>
                    <ul class="nav nav-tabs" id="myTabs">
                        <!-- Add 'border-bottom' class to remove default border from the tabs -->
                        <li class="nav-item border-bottom" id="overview" onclick="showTab('overview')">
                            <a class="nav-link active" id="target-tab" data-toggle="tab" href="#target-content">
                                <i class="mdi mdi-library fs-4" aria-hidden="true"></i> Overview 
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="module" onclick="showTab('module')">
                            <a class="nav-link" id="courseDescription-tab" data-toggle="tab" href="#courseDescription-content">
                                <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Lesson/Module
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="interaction" onclick="showTab('interaction')">
                            <a class="nav-link" id="learningObjectives-tab" data-toggle="tab" href="#learningObjectives-content">
                                <i class="mdi mdi-play-protected-content fs-4" aria-hidden="true"></i> Interaction
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="performance" onclick="showTab('performance')">
                            <a class="nav-link" id="learningOutcomes-tab" data-toggle="tab" href="#learningOutcomes-content">
                                <i class="mdi mdi-chart-line fs-4" aria-hidden="true"></i>  Performance
                            </a>
                        </li>
                        <li class="nav-item border-bottom" id="behavior" onclick="showTab('behavior')">
                            <a class="nav-link border-bottom" id="keyskills-tab" data-toggle="tab" href="#keyskills-content">
                                <i class="mdi mdi-account-star-variant fs-4" aria-hidden="true"></i> Behavior
                            </a>
                        </li>
						 <li class="nav-item" id="distributions" onclick="showTab('distributions')">
                            <a class="nav-link" id="addon-tab" data-toggle="tab" href="#addon-content">
                                <i class="mdi mdi-sitemap fs-4" aria-hidden="true"></i> Distributions
                            </a>
                        </li>
                        
                    </ul>
                    <div class="tab-content">
                        <!-- Course Overview Metrics -->
                        <div class="tab-pane fade show active" id="target-content">
                        <!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Course Overview Metrics</h4> -->
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye    "></i> Total Views</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-eye-outline"></i> Unique Views</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Time on Course Overview</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-trending-up"></i> Bounce Rate on Overview</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-exit-to-app"></i> Exit on Overview</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">Total: <?php echo $userSess; ?></a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">800</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">15 minutes</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">30%</a></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"><a href="#">20%</a></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        <!-- Lesson/Module Metrics -->
                        <div class="tab-pane fade" id="courseDescription-content">
                           <!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Lesson/Module Metrics</h4> -->
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-multiple-outline"></i> Lesson/Module Views</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric-9-plus-box-outline"></i> Unique Lesson/Module Views</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Time Spent on Each Lesson/Module</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-trending-up"></i> Bounce Rate on Lesson/Module</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-exit-to-app"></i> Exit Rate on Lesson/Module</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">800</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">20 minutes</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">30%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">20%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Content Interaction Metrics -->
                        <div class="tab-pane fade" id="learningObjectives-content">
                        <!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Interaction Metrics</h4> -->
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-mouse"></i> Click-through Rate (CTR) on Course Links</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Conversion Rate on Course Goals/Actions</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-link"></i> Engagement Rate on Course Content</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-network-download"></i> User Interaction with Course Materials</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">90%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">90%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">70%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Content Performance Metrics -->
                        <div class="tab-pane fade" id="learningOutcomes-content">
                        <!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Performance Metrics</h4> -->
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-open"></i> Top Pages/Lessons/Modules</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-book-plus"></i> Popular Course Content</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-chart-areaspline"></i> Content Performance Evaluation</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-view-headline"></i> Content Type Distribution</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-ascending"></i> Content Format Distribution</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-tag-multiple"></i> Content Tags/Keywords Analysis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">lesson</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">lesson</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"></td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- User Behavior Metrics -->
                        <div class="tab-pane fade" id="keyskills-content">
                        <!-- <h4><i class="mdi mdi-book-open-page-variant"></i> User Behavior Metrics</h4> -->
                            <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-walk"></i> Content Engagement Funnel</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-arrow-down-drop-circle"></i> Scroll Depth on Course Pages</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;">60%</td>
                                    
                                </tbody>
                            </table>

                        </div>
						<!-- Content Distribution Metrics -->
                        <div class="tab-pane fade" id="addon-content">
                        <!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Distribution Metrics</h4> -->
                    <table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
                        <thead style="background-color: #f2f2f2;">
                            <tr>
                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-variant"></i> Course Content Distribution Channels</th>
                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-sort-descending"></i> Distribution Reach and Engagement</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="border: 1px solid #dee2e6; text-align: center;"></td>
                                <td style="border: 1px solid #dee2e6; text-align: center;"></td>
                                
                            </tr>
                        </tbody>
                    </table>
                        </div>
                        
                    </div>
                </div>
                <br/><br/>
                <div id="tabContent">

                  <!-- Overview Tab Content Begins -->
                    <div id="overviewTab" >
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsOverview"
                                onclick="showTable('coordinatorsOverview')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesOverview"
                                onclick="showTable('facultiesOverview')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersOverview"
                                onclick="showTable('learnersOverview')">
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
                            <div id="coordinatorsOverviewTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;" style="display: none;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i
                                                    class="mdi mdi-account"></i>Coordinators
                                            </th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Unique Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Time on Course Overview</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Bounce Rate on Overview</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Exit on Overview</th>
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

                            <div id="facultiesOverviewTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Unique Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Time on Course Overview</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Bounce Rate on Overview</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Exit on Overview</th>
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
                            <div id="learnersOverviewTable" style="display: none;">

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
                                                <i class="mdi mdi-account"></i>Unique Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Time on Course Overview</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Bounce Rate on Overview</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Exit on Overview</th>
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
                  <!-- Overview Tab Content ends -->
                  <!-- Module Tab Content Begins -->
                <div id="moduleTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsModule"
                                onclick="showTable('coordinatorsModule')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesModule"
                                onclick="showTable('facultiesModule')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersModule"
                                onclick="showTable('learnersModule')">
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
                            <div id="coordinatorsModuleTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Lesson/Module Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Unique Lesson/Module Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Time Spent on Each Lesson/Module</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Bounce Rate on Lesson/Module</th>
                                             <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Exit Rate on Lesson/Module</th>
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
                                            <td style="border: 1px solid #dee2e6; text-align: center;">5</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div id="facultiesModuleTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Lesson/Module Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Unique Lesson/Module Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Time Spent on Each Lesson/Module</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Bounce Rate on Lesson/Module</th>
                                             <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Exit Rate on Lesson/Module</th>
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
                                        <td
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            5</td>
                                </tbody>
                            </table>
                            </div>
                            
                            <div id="learnersModuleTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Lesson/Module Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Unique Lesson/Module Views</th>
                                            <th
                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Time Spent on Each Lesson/Module</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Bounce Rate on Lesson/Module</th>
                                             <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Exit Rate on Lesson/Module</th>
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
                                        <td style="border: 1px solid #dee2e6; text-align: center;">5</td>
                                        
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                  <!-- Module Tab Content ends -->

                <!-- Interaction Tab Content Begins -->
                <div id="interactionTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsInteraction"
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesInteraction"
                                onclick="showTable('facultiesInteraction')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersInteraction"
                                onclick="showTable('learnersInteraction')">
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
                            <div id="coordinatorsInteractionTable" style="display: none;">
                                <table class="table"
                                    style="border: 1px solid #dee2e6; border-collapse: collapse; ">
                                    <thead style="background-color: #f2f2f2;">
                                        <tr style="background-color: #f2f2f2;">
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Coordinators</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Click-through Rate (CTR) on Course Links</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Conversion Rate on Course Goals/Actions</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Engagement Rate on Course Content</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> User Interaction with Course Materials</th>
                                           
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

                            <div id="facultiesInteractionTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Click-through Rate (CTR) on Course Links</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Conversion Rate on Course Goals/Actions</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Engagement Rate on Course Content</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> User Interaction with Course Materials</th>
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
                            <div id="learnersInteractionTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Click-through Rate (CTR) on Course Links</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i> Conversion Rate on Course Goals/Actions</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Engagement Rate on Course Content</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> User Interaction with Course Materials</th>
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
                <!-- Interaction Tab Content ends -->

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
                                                <i class="mdi mdi-account"></i>Top Pages/Lessons/Modules</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Popular Course Content</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Content Performance Evaluation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Content Type Distribution</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Content Format Distribution</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Content Tags/Keywords Analysis</th>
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
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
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
                                                <i class="mdi mdi-account"></i>Top Pages/Lessons/Modules</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Popular Course Content</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Content Performance Evaluation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Content Type Distribution</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Content Format Distribution</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Content Tags/Keywords Analysis</th>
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
                                        <td style="border: 1px solid #dee2e6; text-align: center;">
                                            5</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
                                        <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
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
                                                <i class="mdi mdi-account"></i>Top Pages/Lessons/Modules</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Popular Course Content</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Content Performance Evaluation</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Content Type Distribution</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i>Content Format Distribution</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-autorenew"></i> Content Tags/Keywords Analysis</th>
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
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
                                            <td style="border: 1px solid #dee2e6; text-align: center;"> 5</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
                <!-- Performance Tab Content ends -->

                <!-- Behavior Tab Content Begins -->
                <div id="behaviorTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsBehavior"
                                onclick="showTable('coordinatorsBehavior')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesBehavior"
                                onclick="showTable('facultiesBehavior')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersBehavior"
                                onclick="showTable('learnersBehavior')">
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
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Content Engagement Funnel</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Scroll Depth on Course Pages</th>
                                            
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

                            <div id="facultiesBehaviorTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Content Engagement Funnel</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Scroll Depth on Course Pages</th>
                                            
                                            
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
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersBehaviorTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Content Engagement Funnel</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i>Scroll Depth on Course Pages</th>
                                            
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
                <!-- Behavior Tab Content ends -->

                <!-- Distributions Tab Content Begins -->
                <div id="distributionsTab" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinatorsDistributions"
                                onclick="showTable('coordinatorsDistributions')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facultiesDistributions"
                                onclick="showTable('facultiesDistributions')">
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
                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learnersDistributions"
                                onclick="showTable('learnersDistributions')">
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
                            <div id="coordinatorsDistributionsTable" style="display: none;">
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
                                                <i class="mdi mdi-account"></i>Course Content Distribution Channels</th>
                                            <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Distribution Reach and Engagement</th>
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

                            <div id="facultiesDistributionsTable" style="display: none;">
                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Facilitators
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Content Distribution Channels</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Distribution Reach and Engagement</th>                                          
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
                                </tbody>
                            </table>
                            </div>
                            <div id="learnersDistributionsTable" style="display: none;">

                            <table class="table"
                                style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                <thead style="background-color: #f2f2f2;">
                                    <tr style="background-color: #f2f2f2;">
                                        <th
                                            style="border: 1px solid #dee2e6; text-align: center;">
                                            <i class="mdi mdi-account"></i>Learners
                                        </th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-account"></i>Course Content Distribution Channels</th>
                                        <th style="border: 1px solid #dee2e6; text-align: center;">
                                                <i class="mdi mdi-timer-sand"></i> Distribution Reach and Engagement</th>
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
                <!-- Distributions Tab Content ends -->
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



            </div>
        </div>
    </div>
</section>

			<!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Analytics: Course Overview Metrics</h4>
<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Total Views</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-multiple"></i> Unique Views</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Time on Course Overview</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Bounce Rate on Overview</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-exit-to-app"></i> Exit on Overview</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">800</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">15 minutes</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">30%</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">20%</td>
        </tr>
    </tbody>
</table> -->

<!-- <br> -->

<!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Analytics: Lesson/Module Metrics</h4>
<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Lesson/Module Views</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-multiple"></i> Unique Lesson/Module Views</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Time Spent on Each Lesson/Module</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Bounce Rate on Lesson/Module</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-exit-to-app"></i> Exit Rate on Lesson/Module</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #dee2e6; text-align: center;">1000</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">800</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">20 minutes</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">30%</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">20%</td>
        </tr>
    </tbody>
</table> -->

<!-- <br> -->

<!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Analytics: Content Interaction Metrics:</h4>
<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Click-through Rate (CTR) on Course Links</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-multiple"></i> Conversion Rate on Course Goals/Actions</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Engagement Rate on Course Content</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> User Interaction with Course Materials</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #dee2e6; text-align: center;">90%</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">90%</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">70%</td>
        </tr>
    </tbody>
</table> -->

<!-- <br> -->

<!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Analytics: Content Performance Metrics</h4>
<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Top Pages/Lessons/Modules</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-multiple"></i> Popular Course Content</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-timer-sand"></i> Content Performance Evaluation</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-autorenew"></i> Content Type Distribution</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-exit-to-app"></i> Content Format Distribution</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-exit-to-app"></i> Content Tags/Keywords Analysis</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #dee2e6; text-align: center;">lesson</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">lesson</td>
            <td style="border: 1px solid #dee2e6; text-align: center;"></td>
            <td style="border: 1px solid #dee2e6; text-align: center;"></td>
            <td style="border: 1px solid #dee2e6; text-align: center;"></td>
            <td style="border: 1px solid #dee2e6; text-align: center;"></td>
        </tr>
    </tbody>
</table> -->

<!-- <br> -->

<!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Analytics: User Behavior Metrics</h4>
<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Content Engagement Funnel</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-multiple"></i> Scroll Depth on Course Pages</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #dee2e6; text-align: center;">80%</td>
            <td style="border: 1px solid #dee2e6; text-align: center;">60%</td>
           
    </tbody>
</table> -->

<!-- <br> -->

<!-- <h4><i class="mdi mdi-book-open-page-variant"></i> Content Analytics: Content Distribution Metrics</h4>
<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Course Content Distribution Channels</th>
            <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-multiple"></i> Distribution Reach and Engagement</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #dee2e6; text-align: center;"></td>
            <td style="border: 1px solid #dee2e6; text-align: center;"></td>
            
        </tr>
    </tbody>
</table> -->
	
   		
		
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