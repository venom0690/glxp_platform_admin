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
                      Assessment and Quiz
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
                                                    <i class="mdi mdi-auto-fix fs-4" aria-hidden="true"></i> Assessment
                                                    and Quiz Results Analytics Parameters
                                                </h4>
                                                <p>&nbsp;</p>
                                                <!-- Tabs Part -->
                                                <ul class="nav nav-tabs" id="myTabs">
                                                    <!-- Add 'border-bottom' class to remove default border from the tabs -->
                                                    <li class="nav-item border-bottom" id="basic"
                                                        onclick="showTab('basic')">
                                                        <a class="nav-link active" id="target-tab" data-toggle="tab"
                                                            href="#target-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Basic Metrics
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="performance"
                                                        onclick="showTab('performance')">
                                                        <a class="nav-link" id="courseDescription-tab" data-toggle="tab"
                                                            href="#courseDescription-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Performance Metrics
                                                        </a>
                                                    </li>
                                                    <li class="nav-item border-bottom" id="questionLevel"
                                                        onclick="showTab('questionLevel')">
                                                        <a class="nav-link" id="learningObjectives-tab"
                                                            data-toggle="tab" href="#learningObjectives-content">
                                                            <i class="mdi mdi-account-switch fs-4"
                                                                aria-hidden="true"></i> Question-Level Analysis
                                                        </a>
                                                    </li>

                                                    <li class="nav-item border-bottom" id="timeBased"
                                                        onclick="showTab('timeBased')">
                                                        <a class="nav-link border-bottom" id="keyskills-tab"
                                                            data-toggle="tab" href="#keyskills-content">
                                                            <i class="mdi mdi-account-star-variant fs-4"
                                                                aria-hidden="true"></i> Time-Based Metrics
                                                        </a>
                                                    </li>


                                                    <!-- <li class="nav-item border-bottom" id="engagement"
                                                        onclick="showTab('engagement')">
                                                        <a class="nav-link border-bottom" id="keyskills-tab"
                                                            data-toggle="tab" href="#keyskills-content">
                                                            <i class="mdi mdi-account-star-variant fs-4"
                                                                aria-hidden="true"></i> Engagement Metrics
                                                        </a>
                                                    </li> -->



                                                    <!-- <li class="nav-item" id="comparative"
                                                        onclick="showTab('comparative')">
                                                        <a class="nav-link" id="addon-tab" data-toggle="tab"
                                                            href="#keyskills-content1">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Comparative analysis
                                                        </a>
                                                    </li> -->


                                                    <!-- <li class="nav-item" id="feedback" onclick="showTab('feedback')">
                                                        <a class="nav-link" id="addon-tab" data-toggle="tab"
                                                            href="#addon-content1">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Feedback and Review
                                                        </a>
                                                    </li> -->




                                                    <!-- <li class="nav-item" id="outcome" onclick="showTab('outcome')">
                                                        <a class="nav-link" id="addon-tab" data-toggle="tab"
                                                            href="#addon-content2">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Outcome Analysis
                                                        </a>
                                                    </li> -->


                                                    <!-- <li class="nav-item" id="usagePattern"
                                                        onclick="showTab('usagePattern')">
                                                        <a class="nav-link" id="addon-tab" data-toggle="tab"
                                                            href="#addon-content3">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Usage Pattern
                                                        </a>
                                                    </li> -->


                                                    <!-- <li class="nav-item" id="integrity" onclick="showTab('integrity')">
                                                        <a class="nav-link" id="addon-tab" data-toggle="tab"
                                                            href="#addon-content4">
                                                            <i class="mdi mdi-bookmark-check fs-4"
                                                                aria-hidden="true"></i> Integrity and Security

                                                        </a>
                                                    </li> -->

                                                </ul>

                                                <div class="tab-content">
                                                    <!-- Basic Metrics -->
                                                    <div class="tab-pane fade show active" id="target-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Number of
                                                                        Attempts
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Completion Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Average Score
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
                                                                        80%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Performance matrices -->
                                                    <div class="tab-pane fade" id="courseDescription-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-call-merge"></i> Top
                                                                        Performers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-call-received"></i> Bottom
                                                                        Performers
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-chart-pie"></i> Score
                                                                        Distribution
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        more than 80%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        60%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        70-80%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Question level analysis -->
                                                    <div class="tab-pane fade" id="learningObjectives-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Question
                                                                        Difficulty
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Most/least Attempted Questions
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Question
                                                                        Accuracy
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
                                                                        60%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        60%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Time Based matrics -->
                                                    <div class="tab-pane fade" id="learningOutcomes-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer"></i>Time Spent
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Time
                                                                        Distribution
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer-sand"></i> Completion
                                                                        Time
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        30 minutes</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        lesson</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        45 minutes</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Engagement Matrices -->
                                                    <!-- <div class="tab-pane fade" id="keyskills-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Attempt
                                                                        Frequency
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Interaction Rate
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i> Repeat
                                                                        Attempts
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        5 attempt</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        90%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        20%</td>

                                                            </tbody>
                                                        </table>
                                                    </div> -->
                                                    <!-- Comparative analysis -->
                                                    <!-- <div class="tab-pane fade" id="comparative-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Cohort
                                                                        Comparison
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-trending-up"></i> Historical
                                                                        Trends
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Benchmarking
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Grade A vs Grade B</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Increasing trends</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        90%</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> -->

                                                    <!-- feedback and review-->
                                                    <!-- <div class="tab-pane fade" id="feedback-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> User feedback
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-trending-up"></i> Review
                                                                        comment
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Improvement area
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        enjoyed aassessment</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        good</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        questionary</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>


                                                    </div> -->
                                                    <!-- Outcome analysis -->
                                                    <!-- <div class="tab-pane fade" id="outcome-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Learning Outcome
                                                                        Achievement
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i> Skill
                                                                        Proficiency
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>Impact
                                                                        Assesment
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
                                                                        Intermediate</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        improved understanding topic</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> -->

                                                    <!-- Usage Pattern-->
                                                    <!-- <div class="tab-pane fade" id="usage-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Device Usage
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-timer"></i> Time Access
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i>
                                                                        Geographic Distribution
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Desktop: 70%, Mobile: 30%</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Mondays, 9:00 AM - 11:00 AM</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        North America: 50%, Europe: 30%, Asia: 20%</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> -->

                                                    <!-- Integrity and Security-->
                                                    <!-- <div class="tab-pane fade" id="integrity-content">
                                                        <table class="table"
                                                            style="border: 1px solid #dee2e6; border-collapse: collapse;">
                                                            <thead style="background-color: #f2f2f2;">
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account"></i> Cheating
                                                                        Detection
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-security"></i> Security
                                                                        Breaches
                                                                    </th>
                                                                    <th
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        <i class="mdi mdi-account-multiple"></i> Data
                                                                        Privacy Compliance
                                                                    </th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        5 suspicious patterns detecte</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        No security breaches detected</td>
                                                                    <td
                                                                        style="border: 1px solid #dee2e6; text-align: center;">
                                                                        Compliant with GDPR regulation</td>

                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div> integrity ends -->

                                                </div> <!--tab-content ends-->
                                                <br><br>

                                                


                                                <!-- Basic Tab Content Begins -->

                                                <div id="tabContent">
                                                    <div id="basicTab" >
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3" id="coordinators"
                                                                onclick="showTable('coordinators')">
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
                                                            <div class="col-md-6 col-lg-3 col-xlg-3" id="facilitators"
                                                                onclick="showTable('facilitators')">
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
                                                            <div class="col-md-6 col-lg-3 col-xlg-3" id="learners"
                                                                onclick="showTable('learners')">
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
                                                            <div id="coordinatorsTable" style="display: none;">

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
                                                                                <i class="mdi mdi-account"></i>Number of Attempts
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>Completion Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Average Score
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
                                                                                80%</td>
                                                                            <td
                                                                                 style="border: 1px solid #dee2e6; text-align: center;">
                                                                                70%</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facilitatorsTable" style="display: none;">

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
                                                                                <i class="mdi mdi-account"></i>Number of Attempts
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>Completion Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Average Score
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
                                                                                80%</td>
                                                                            <td
                                                                                 style="border: 1px solid #dee2e6; text-align: center;">
                                                                                70%</td>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div id="learnersTable" style="display: none;">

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
                                                                                <i class="mdi mdi-account"></i>Number of Attempts
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>Completion Rate
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-autorenew"></i>Average Score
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
                                                                                80%</td>
                                                                            <td
                                                                                 style="border: 1px solid #dee2e6; text-align: center;">
                                                                                70%</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Engagement Tab Content ends -->

                                                    <!-- Performance Description Tab Content Begins -->
                                                    <div id="performanceTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsPerformance"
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
                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="facilitatorsPerformance"
                                                                onclick="showTable('facilitatorsPerformance')">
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
                                                                id="learnersPerformance"
                                                                onclick="showTable('learnersPerformance')">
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

                                                            <div id="coordinatorsPerformanceTable"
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
                                                                                <i class="mdi mdi-call-merge"></i> Top
                                                                                Performers
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-call-received"></i>
                                                                                Bottom
                                                                                Performers
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-chart-pie"></i> Score
                                                                                Distribution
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
                                                                                more than 80%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                60%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                70-80%</td>
                                                                        </tr>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div id="facilitatorsPerformanceTable" style="display: none;">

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
                                                                                <i class="mdi mdi-call-merge"></i> Top
                                                                                Performers
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-call-received"></i>
                                                                                Bottom
                                                                                Performers
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-chart-pie"></i> Score
                                                                                Distribution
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
                                                                                more than 80%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                60%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                70-80%</td>
                                                                        </tr>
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
                                                                                <i class="mdi mdi-account"></i>
                                                                                Learners
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-call-merge"></i> Top
                                                                                Performers
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-call-received"></i>
                                                                                Bottom
                                                                                Performers
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-chart-pie"></i> Score
                                                                                Distribution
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
                                                                                more than 80%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                60%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                70-80%</td>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Performance Description Tab Content ends -->

                                                    <!-- Question-Level Analytic Tab Content Begins -->

                                                    <div id="questionLevelTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsQuestionLevel"
                                                                onclick="showTable('coordinatorsQuestionLevel')">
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
                                                                id="facilitatorsQuestionLevel"
                                                                onclick="showTable('facilitatorsQuestionLevel')">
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
                                                                id="learnersQuestionLevel"
                                                                onclick="showTable('learnersQuestionLevel')">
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
                                                            <div id="coordinatorsQuestionLevelTable"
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
                                                                                <i class="mdi mdi-account"></i> Question
                                                                                Difficulty
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account-multiple"></i>
                                                                                Most/least Attempted Questions
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Question
                                                                                Accuracy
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
                                                                                60%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                60%</td>
                                                                        </tr>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facilitatorsQuestionLevelTable" style="display: none;">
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
                                                                                <i class="mdi mdi-account"></i> Question
                                                                                Difficulty
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account-multiple"></i>
                                                                                Most/least Attempted Questions
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Question
                                                                                Accuracy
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
                                                                                60%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                60%</td>
                                                                        </tr>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="learnersQuestionLevelTable" style="display: none;">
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
                                                                                <i class="mdi mdi-account"></i> Question
                                                                                Difficulty
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-account-multiple"></i>
                                                                                Most/least Attempted Questions
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Question
                                                                                Accuracy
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
                                                                                60%</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                60%</td>
                                                                        </tr>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Question Level AnalyticTab Content ends -->

                                                    <!-- Time-Based Metrics Tab Content Begins -->
                                                    <div id="timeBasedTab" style="display: none;">
                                                        <div class="row">

                                                            <div class="col-md-6 col-lg-3 col-xlg-3"
                                                                id="coordinatorsTimeBased"
                                                                onclick="showTable('coordinatorsTimeBased')">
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
                                                                id="facilitatorsTimeBased"
                                                                onclick="showTable('facilitatorsTimeBased')">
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
                                                                id="learnersTimeBased"
                                                                onclick="showTable('learnersTimeBased')">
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

                                                            <div id="coordinatorsTimeBasedTable" style="display: none;">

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
                                                                                <i class="mdi mdi-timer"></i>Time Spent
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i> Time
                                                                                Distribution
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Completion
                                                                                Time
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
                                                                                30 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                lesson</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                45 minutes</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="facilitatorsTimeBasedTable" style="display: none;">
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
                                                                                <i class="mdi mdi-timer"></i>Time Spent
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i> Time
                                                                                Distribution
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Completion
                                                                                Time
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
                                                                                30 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                lesson</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                45 minutes</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="learnersTimeBasedTable" style="display: none;">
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
                                                                                <i class="mdi mdi-timer"></i>Time Spent
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i> Time
                                                                                Distribution
                                                                            </th>
                                                                            <th
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                <i class="mdi mdi-timer-sand"></i>
                                                                                Completion
                                                                                Time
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
                                                                                30 minutes</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                lesson</td>
                                                                            <td
                                                                                style="border: 1px solid #dee2e6; text-align: center;">
                                                                                45 minutes</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Time-Based Tab Content ends -->

                                                    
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