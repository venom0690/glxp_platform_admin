<!DOCTYPE html>
<html lang="en">

<?php
include_once '../config.php';



$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once ('platformAdminnav.php');


// SQL query
$sql = "SELECT 
    (SELECT COUNT(*) FROM geequsers WHERE userType = 'InstituteAdmin' AND created_by = '$user_name') AS total_institutes,
    (SELECT COUNT(*) FROM geequsers WHERE userType = 'CorporateAdmin' AND created_by = '$user_name') AS total_corporates,
    (SELECT COUNT(*) FROM geequsers WHERE userType IN ('InstituteAdmin', 'CorporateAdmin') AND created_by = '$user_name') AS total_accounts,
    (SELECT COUNT(*) FROM geequsers WHERE userType = 'learner') AS total_learners,
    (SELECT COUNT(*) FROM geequsers WHERE userType = 'learner' AND WEEK(created_at) = WEEK(NOW()) AND created_by = '$user_name') AS learners_this_week,
    (SELECT SUM(CASE WHEN entity = 'system' THEN time ELSE 0 END) FROM user_times) / 3600 AS total_system,
    (SELECT SUM(CASE WHEN entity != 'system' THEN time ELSE 0 END) FROM user_times) / 3600 AS total_other,
    ((SELECT SUM(CASE WHEN entity = 'system' THEN time ELSE 0 END) FROM user_times) + 
     (SELECT SUM(CASE WHEN entity != 'system' THEN time ELSE 0 END) FROM user_times)) / 3600 AS total_hours,
    (SELECT COUNT(DISTINCT programName) FROM program_data) AS total_courses,
    (SELECT COUNT(*) FROM program_data WHERE programClassification = 'activeLearning') AS academic_courses,
    (SELECT COUNT(*) FROM program_data WHERE programClassification != 'activeLearning') AS addon_courses,
    (SELECT COUNT(DISTINCT id) FROM assignments) AS total_assignments,
    (SELECT COUNT(*) FROM assignment_submissions) AS total_submissions,
    (SELECT COUNT(*) FROM assignments_evaluation) AS total_evaluated,
    (SELECT COUNT(DISTINCT id) FROM tests) AS total_tests,
    (SELECT COUNT(*) FROM done_tests) AS completed_tests,
    (SELECT COUNT(*) FROM done_tests WHERE score IS NOT NULL) AS evaluated_tests,
	   (SELECT COUNT(DISTINCT LabID) FROM courselabs) AS total_labs,
    (SELECT COUNT(*) FROM labsubmissions) AS completed_labs,
    (SELECT COUNT(*) FROM labevaluations) AS evaluated_labs,
	(SELECT COUNT(DISTINCT id) FROM projects) AS total_projects,
    (SELECT COUNT(*) FROM projects_submission) AS completed_projects,
    (SELECT COUNT(*) FROM projects_evaluation) AS evaluated_projects";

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
                <h4 class="page-title"><img src="../images/Dashboard01.png" alt="" width="32px;" height="32px;" />
                     Basic Reports
                </h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="admin_dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Basic Reports </li>

                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div><br>

    <style>
      .bg-danger {
    background-color: #E7BCDE !important;
}

.bg-warning {
    background-color: #FFBE98 !important;
}
.bg-success {
    background-color: #A5DD9B !important;
}
.bg-cyan {
    background-color: #9ba7cd !important;
}
.text-white  {
    color: black !important;
    
}
.text-white1  {
  color: #2255a4 !important;
    
}

.h6, h6 {
    font-size: 1.2rem;
   
}
b {
    text-align: center !important;
    font-weight: bold;
    color: black;
}

    .box{
      cursor:pointer;
    }
        #row1 {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        /* Apply flex properties to each column */
        #row1 .col-md-6,
        #row1 .col-lg-2,
        #row1 .col-xlg-3 {
            flex: 1 1 auto;
            /* Allow flex items to grow and shrink */
            max-width: calc(20% - 10px);
            /* Adjust max-width for proper spacing (assuming 5 items per row) */
            margin-bottom: 20px;
            /* Add margin below each column */
        }

        #row2 {
            display: flex;
            justify-content: center;
            /* Center the flex items horizontally */
            flex-wrap: wrap;
        }

        /* Apply flex properties to each column */
        #row2 .col-md-6,
        #row2 .col-lg-3,
        #row2 .col-xlg-3 {
            flex: 1 1 auto;
            /* Allow flex items to grow and shrink */
            max-width: calc(20% - 10px);
            /* Adjust max-width for proper spacing (assuming 4 items per row) */
            margin-bottom: 20px;
            /* Add margin below each column */
            margin-right: 10px;
            /* Add margin between each column */
        }

        /* Remove margin-right from the last column to prevent extra space */
        #row2 .col-xlg-3:last-child {
            margin-right: 0;
        }
    </style>


    <!-- COURSE CONCERN -->
    <section id="course-concern" class="course-concern">
        <div class="container">



		  
	<!-- Analytics Cards  -->
          <!-- ============================================================== -->
          <div class="row">
            <!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
            <a href="basicReports_accounts">
              <div class="card card-hover">
                <div class="box bg-cyan text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/accounts.png"/>
                  </h1>
                  <h6 class="text-white1">Accounts</h6>
				<p class="font-light text-white"><b>Total:  <?php echo $row['total_accounts']; ?></b></p>
				  <p class=" text-white">  Institutes: <?php echo $row['total_institutes']; ?> | Corporates: <?php echo $row['total_corporates']; ?> </p>
                </div>
              </div></a>
            </div>
            <!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
            <a href="basicReports_learners">
              <div class="card card-hover">
                <div class="box bg-success text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/student.png"/>
                  </h1>
                  
                  <h6 class="text-white1">Learners </h6>
				 <p class="font-light text-white"><b>Total:  <?php echo $row['total_learners']; ?></b></p>
				  <p class=" text-white">Active: <?php echo $row['total_learners']; ?> | Current Week: <?php echo $row['learners_this_week']; ?></p>
                </div>
              </div></a>
            </div>
			<!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <a href="basicReports_courses">
              <div class="card card-hover">
                <div class="box bg-danger text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/online-course.png"/>
                  </h1>
                  <h6 class="text-white1">Courses</h6>
				   <p class="font-light text-white"><b>Total:  <?php echo $row['total_courses']; ?></b></p>
				  <p class=" text-white">Academic: <?php echo $row['academic_courses']; ?>   | Add-Ons: <?php echo $row['addon_courses']; ?></p>
                </div>
              </div></a>
            </div>
			<!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <a href="basicReports_assignments">
              <div class="card card-hover">
                <div class="box bg-warning text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/qa.png"/>
                  </h1>
                  <h6 class="text-white1">Assignments</h6> 
				    <p class="font-light text-white"><b>Total:  <?php echo $row['total_assignments']; ?></b></p>
				  <p class=" text-white">Submissions: <?php echo $row['total_submissions']; ?>	| Evaluated: <?php echo $row['total_evaluated']; ?></p>
                </div>
              </div></a>
            </div>
            <!-- Column -->
			
			
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <a href="basicReports_assessments">
              <div class="card card-hover">
                <div class="box bg-success text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/badge.png" width="32px;" height="32px;">
                  </h1>
                  <h6 class="text-white1">Assessments</h6> 
				    <p class="font-light text-white"><b>Total:  <?php echo $row['total_tests']; ?></b></p>
					<p class="text-white">Avg. Score: <?php echo $row['completed_tests']; ?> |  Evaluated: <?php echo $row['evaluated_tests']; ?></p>
                </div>
              </div></a>
            </div>
			
			<!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <a href="basicReports_labs">
              <div class="card card-hover">
                <div class="box bg-warning text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/profile.png" width="32px;" height="32px;">
                  </h1>
                  <h6 class="text-white1">Programming Labs</h6>
				  <p class="font-light text-white"><b>Total:  <?php echo $row['total_labs']; ?></b></p>
					<p class="text-white">Completed: <?php echo $row['completed_labs']; ?> |  Evaluated: <?php echo $row['evaluated_labs']; ?></p>
                </div>
              </div></a>
            </div>
			
			 <!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
            <a href="basicReports_projects">
              <div class="card card-hover">
                <div class="box bg-cyan text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/intern.png" width="32px;" height="32px;">
                  </h1>
                  <h6 class="text-white1">Projects </h6> 
				   <p class="font-light text-white"><b>Total:  <?php echo $row['total_projects']; ?></b></p>
					<p class="text-white">Completed: <?php echo $row['completed_projects']; ?> |  Evaluated: <?php echo $row['evaluated_projects']; ?></p>
                </div>
              </div></a>
            </div>
			
			<!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
            <a href="#">
              <div class="card card-hover">
                <div class="box bg-danger text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/lead.png" width="32px;" height="32px;">
                  </h1>
                  <h6 class="text-white1">Skills Assessments</h6>
				 <p class="font-light text-white"><b>Total:  <?php echo $row['total_assignments']; ?></b></p>
					<p class="text-white">Domain: it |  Skills Area: programming</p>
                </div>
              </div></a>
            </div>
			
			
			<!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-danger text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/discuss.png" width="32px;" height="32px;">
                  </h1>
                  <h6 class="text-white1">Discussion Board</h6>
				 <p class="font-light text-white"><b>Total Threads:  <?php echo $row['total_assignments']; ?></b></p>
					<p class="text-white">Participation : 38.6% |  New Topics: 2</p>
                </div>
              </div>
            </div>
			
			
            <!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
           <a href="#">
              <div class="card card-hover">
                <div class="box bg-cyan text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/platform.png"/>
                  </h1>
                  <h6 class="text-white1">Platform Usage</h6> 
				   <p class="font-light text-white"><b>Total:  <?php echo round($row['total_hours']); ?> Hrs</b></p>
				  <p class=" text-white">By System: <?php echo round($row['total_system']); ?> By Users: <?php echo round($row['total_other']); ?></p>
                </div>
              </div></a>
            </div>
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <a href="#">
              <div class="card card-hover">
                <div class="box bg-warning text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/bandwidth.png"/>
                  </h1>
                  <h6 class="text-white1">Bandwidth</h6>
                  <p class="font-light text-white"><b>Total: <?php echo 32.5; ?> MB</b></p>
				<p>Downloads: <?php echo 28.4; ?>  Uploads: <?php echo 4.1; ?></p>

                </div>
              </div></a>
            </div>
            
            
            
            
           
            <!-- Column -->
            <div class="col-md-6 col-lg-3 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-success text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/trophy.png" width="32px;" height="32px;">
                  </h1>
                  <h6 class="text-white1">Server Stats</h6>
                  <p class="font-light text-white"><b>Last 24hrs Issues: <?php echo 'None'; ?> </b></p>
				<p>Resource Usage: <?php echo 8.4; ?>  CPU : <?php echo 0.1; ?></p>
				
                </div>
              </div>
            </div>
            
            <!-- Column -->
          
            <!-- Column -->
            <!-- <div class="col-md-6 col-lg-3 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-danger text-center">
                  <h1 class="font-light text-white">
                   <img src="../images/lead.png"/>
                  </h1>
                  <h6 class="text-white">Experiential Labs</h6><p>Submitted: <?php echo $query3['psub']; ?> </p>
      <p>Graded:<?php echo $query3['pev']; ?></p>
                </div>
              </div>
            </div> -->
              <!-- Column --> 
          </div>
		   <!-- Accordion Part 
			   <div class="page-breadcrumb">
          <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
              <h4 class="page-title"> <i
                          class="me-1 mdi mdi-airplane-takeoff  fs-4"
                          aria-hidden="true"
                        ></i> Upcoming Deadlines, Skills, Career & Real-World Experience Opportunities:</h4>
              
            </div>
          </div>
        </div><br>
   
<div class="row">
    <div class="col-md-6">
        <div class="accordion" id="accordionAssignments">
            <div class="card mb-0">
                <div class="card-header" id="assignments">
                    <h5 class="mb-0">
                        <a class="d-flex align-items-center" data-toggle="collapse" data-target="#collapseAssignments"
                           aria-expanded="true" aria-controls="collapseAssignments">
                            <i class="me-1 mdi mdi-directions-fork fs-4" aria-hidden="true"></i>
                            <span> Assignments </span>
                        </a>
                    </h5>
                </div>
                <div id="collapseAssignments" class="collapse show" aria-labelledby="assignments"
                     data-parent="#accordionAssignments">
                    <div class="card-body">
                        Assignments Table here
                    </div>
                </div>
            </div>

            <div class="card mb-0 border-top">
                <div class="card-header" id="assessments">
                    <h5 class="mb-0">
                        <a class="collapsed d-flex align-items-center" data-toggle="collapse"
                           data-target="#collapseAssessments" aria-expanded="false" aria-controls="collapseAssessments">
                            <i class="me-1 mdi mdi-chart-bar fs-4" aria-hidden="true"></i>
                            <span> Assessments</span>
                        </a>
                    </h5>
                </div>
                <div id="collapseAssessments" class="collapse" aria-labelledby="assessments"
                     data-parent="#accordionAssignments">
                    <div class="card-body">
                        Assessments Table here
                    </div>
                </div>
            </div>

            <div class="card mb-0 border-top">
                <div class="card-header" id="casestudy">
                    <h5 class="mb-0">
                        <a class="collapsed d-flex align-items-center" data-toggle="collapse"
                           data-target="#collapseCaseStudy" aria-expanded="false" aria-controls="collapseCaseStudy">
                            <i class="me-1 mdi mdi-checkbox-multiple-marked-outline fs-4" aria-hidden="true"></i>
                            <span> Case Study / Projects</span>
                        </a>
                    </h5>
                </div>
                <div id="collapseCaseStudy" class="collapse" aria-labelledby="casestudy"
                     data-parent="#accordionAssignments">
                    <div class="card-body">
                        Case study / projects table here
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="accordion" id="accordionOther">
            <div class="card mb-0">
                <div class="card-header" id="degree">
                    <h5 class="mb-0">
                        <a class="d-flex align-items-center" data-toggle="collapse" data-target="#collapseDegree"
                           aria-expanded="true" aria-controls="collapseDegree">
                            <i class="me-1 mdi mdi-puzzle fs-4" aria-hidden="true"></i>
                            <span>360-Degree Profiling Status</span>
                        </a>
                    </h5>
                </div>
                <div id="collapseDegree" class="collapse show" aria-labelledby="degree" data-parent="#accordionOther">
                    <div class="card-body">
                        360-degree profiling table
                    </div>
                </div>
            </div>

            <div class="card mb-0 border-top">
                <div class="card-header" id="work">
                    <h5 class="mb-0">
                        <a class="collapsed d-flex align-items-center" data-toggle="collapse" data-target="#collapseWork"
                           aria-expanded="false" aria-controls="collapseWork">
                            <i class="me-1 mdi mdi-briefcase-check fs-4" aria-hidden="true"></i>
                            <span>Work Experience Opportunities</span>
                        </a>
                    </h5>
                </div>
                <div id="collapseWork" class="collapse" aria-labelledby="work" data-parent="#accordionOther">
                    <div class="card-body">
                        Internships, etc.
                    </div>
                </div>
            </div>

            <div class="card mb-0 border-top">
                <div class="card-header" id="future">
                    <h5 class="mb-0">
                        <a class="collapsed d-flex align-items-center" data-toggle="collapse" data-target="#collapseFuture"
                           aria-expanded="false" aria-controls="collapseFuture">
                            <i class="me-1 mdi mdi-skip-forward fs-4" aria-hidden="true"></i>
                            <span>Future Connect</span>
                        </a>
                    </h5>
                </div>
                <div id="collapseFuture" class="collapse" aria-labelledby="future" data-parent="#accordionOther">
                    <div class="card-body">
                        Future Connect content here
                    </div>
                </div>
            </div>
 
        </div>
    </div>
</div>	<br>		
	
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title"> <i class="me-1 mdi mdi-wechat fs-4" aria-hidden="true"></i> Learners Engagements </h5>
                  <div class="bd-example">
                    <div class="btn-group">
                      <button
                        type="button"
                        class="btn btn-primary dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                      >
                        Attendance and Punctuality
                      </button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Log-in History</a>
                        <a class="dropdown-item" href="#">Attendance Record</a>
                      </div>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    
                    <div class="btn-group">
                      <button
                        type="button"
                        class="btn btn-success dropdown-toggle text-white"
                        data-bs-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                      >
                        Trends and Insights
                      </button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Learning Trends</a>
                        <a class="dropdown-item" href="#">Strengths and Weaknesses</a>
                        
                      </div>
                    </div>
                   
                 
                   
                    <!-- /btn-group -->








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