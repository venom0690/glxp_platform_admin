<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';

$page="professor";

$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once('platformAdminnav.php');



// Fetch data for existing programs
$programQuery = "SELECT
    COUNT(DISTINCT CASE WHEN gu.userType = 'InstituteAdmin' AND gu.clientRole = 'Institute' AND gu.created_by = '$user_name' AND gu.RetiredStatus='NO' THEN gu.generatedUsername END) AS InstituteAdmin_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'CorporateAdmin' AND gu.clientRole = 'Corporate' AND gu.created_by = '$user_name' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS CorporateAdmin_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'Coordinator' AND gu.clientRole = 'Institute' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS Coordinator_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'learner' AND gu.clientRole = 'Institute' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS learner_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'faculty' AND gu.clientRole = 'Institute' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS faculty_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'InstituteStaff' AND gu.clientRole = 'Institute' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS staff_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'Instructor' AND gu.clientRole = 'Corporate' AND gu.RetiredStatus='NO' THEN gu.generatedUsername END) AS CorporateInstructor_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'Employee' AND gu.clientRole = 'Corporate' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS Employee_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'DepartmentAdmin' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS DepartmentAdmin_count,
    COUNT(DISTINCT CASE WHEN gu.userType = 'HRAdmin' AND gu.RetiredStatus='NO'  THEN gu.generatedUsername END) AS HRAdmin_count
FROM
    geequsers gu
LEFT JOIN
    ins_institute ON gu.belongs_to = ins_institute.institute_code
LEFT JOIN
    ins_corporate ON gu.belongs_to = ins_corporate.corporate_code
WHERE
    (gu.belongs_to = ins_institute.institute_code OR gu.belongs_to = ins_corporate.corporate_code)
    AND (gu.clientRole = 'Institute' OR gu.clientRole = 'Corporate');
 ";

// Execute the query
$programResult = $coni->query($programQuery);

// Execute the query
$programResult2 = $coni->query($programQuery);

?> 
<style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
    </style>
	<style>
    [data-title]:hover:after { 
        opacity: 1; 
        transition: all 0.2s ease 0.6s; 
        visibility: visible; 
    } 
    [data-title]:after { 
        content: attr(data-title); 
        position: absolute;
        bottom: -2px;  /* Adjust this value to change the distance from the bottom */
        left: 80%;
        transform: translateX(-50%);
        padding: 4px 8px 4px 8px; 
        color: #fff;  /* Text color */
        border-radius: 5px;   
        box-shadow: 0px 0px 15px #2255a4;  /* Box shadow color */
        background-color: #2255a4;;  /* Background color */
        opacity: 0;  /* Initially hidden */
        visibility: hidden;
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
              <h4 class="page-title"><img src="../images/group01.png" alt="" width="32px;" height="32px;"/>
              <span style="margin-left: 5px;" >Validate & Check Platform Users</snap> </h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                    User Management
                    </li>
                    
					<li class="breadcrumb-item active" aria-current="page">
                  Validate Users 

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
       
</div>
        
<br>
<div class="container">
    <!-- Tabular Display -->
    <div class="row">
        <div class="col-md-12">
			  <div class="card">
    <div class="card-body">
        <h4 class="card-title mb-0">
            <img src="../images/chart.png" alt="" width="24px;" height="24px;"/>  Onboarded Users Status on Platform
        </h4>
        <p>&nbsp;</p>
        <!-- Tabs Part -->
        <ul class="nav nav-tabs" id="myTabs">
            <!-- Add 'border-bottom' class to remove default border from the tabs -->
            <li class="nav-item border-bottom">
                <a class="nav-link active" id="target-tab" data-toggle="tab" href="#target-content">
                    <i class="mdi mdi-library fs-4" aria-hidden="true"></i> Institute User Stats
                </a>
            </li>
            <li class="nav-item border-bottom">
                <a class="nav-link" id="courseDescription-tab" data-toggle="tab" href="#courseDescription-content">
                    <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Corporate User Stats
                </a>
            </li>
        </ul>
        <div class="tab-content">
            <!-- Institute User Stats -->
            <div class="tab-pane fade show active" id="target-content">
                <?php
                if ($programResult->num_rows > 0) {
					echo '<p><br></p>';
                    echo '<h5 class="mb-3"> <img src="../images/mortarboard.png" alt="" width="24px;" height="24px;"/>
                        <span style="margin-left: 5px;" >Institutes Users @ A glance:</snap></h5>';
					echo '<p><br></p>';
                    echo '<div class="table-responsive">
                            <table class="table">
                                <thead style= "background-color: #f2f2f2;">
                                    <tr>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-convert"></i> Institutes</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-switch"></i> Ins. Coordinators</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-key"></i> Ins. Staff</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-settings-variant"></i> Ins. Faculty</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-edit"></i> Ins. Learners</th>
                                    </tr>
                                </thead>
                                <tbody>';
                    $institutesData = [];
                    while ($row = $programResult->fetch_assoc()) {
                        $institutesData[] = $row;
                    }

                    // Display row for Institutes
                    foreach ($institutesData as $row) {
                        echo '<tr>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['InstituteAdmin_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['Coordinator_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['staff_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['faculty_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['learner_count'] . '</td>';
                        echo '</tr>';
                    }

                    echo '</tbody></table></div>';
                } else {
                    echo '<table border="1" style="margin: auto;">
                    <tr>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-convert"></i> Institutes</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-switch"></i> Ins. Coordinators</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-key"></i> Ins. Staff</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-settings-variant"></i> Ins. Faculty</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-edit"></i> Ins. Learners</th>
                                    </tr>
                    <tr>
                    <td>No Institute Users Onboarded.</td>
                    
                    </table>';
                }
                ?>
            </div>

            <!-- Corporate User Stats -->
            <div class="tab-pane fade" id="courseDescription-content">
                <?php
                if ($programResult->num_rows > 0) {
					echo '<p><br></p>';
                    echo '<h5 class="mb-3"> <img src="../images/corporation.png" alt="" width="24px;" height="24px;"/>
                        <span style="margin-left: 5px;" > Corporate Users @ A glance:</span></h5>';
					echo '<p><br></p>';
                    echo '<div class="table-responsive">
                            <table class="table">
                                <thead style= "background-color: #f2f2f2;">
                                    <tr>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-bell-ring"></i> Corporates</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-bell-plus"></i> Dept.Admin</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-key"></i> Office Staff</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-settings-variant"></i> Instructors</th>
                                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-edit"></i> Employees</th>
                                    </tr>
                                </thead>
                                <tbody>';
                    // Display row for Corporates
                    foreach ($institutesData as $row) {
                        echo '<tr>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['CorporateAdmin_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['DepartmentAdmin_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['HRAdmin_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['CorporateInstructor_count'] . '</td>';
                        echo '<td style="text-align: center; white-space: nowrap;">' . $row['Employee_count'] . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div>';
                } else {
                    echo '<table border="1" style="margin: auto;">
                    <tr>
                    <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-bell-ring"></i> Corporates</th>
                    <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-bell-plus"></i> Dept.Admin</th>
                    <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-key"></i> Office Staff</th>
                    <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-settings-variant"></i> Instructors</th>
                    <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-edit"></i> Employees</th>
                </tr>
                    <tr>
                    <td>No Corporate Users Onboarded.</td>
                    
                    </table>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

            </div>
		
				
		
		
		
		
		
		
   <!----          <div class="accordion" id="accordionInst">
                <div class="card mb-0 border-top">
                    <div class="card-header" id="targetInst">
                        <h5 class="mb-0">
                            <a class="d-flex align-items-center" data-toggle="collapse"
                                data-target="#" aria-expanded="false" aria-controls="">
                                <img src="../images/chart.png" alt="" width="24px;" height="24px;"/>
                                <span style="margin-left: 5px;" >Onboarded Users Status</span>
                                <div class="ms-auto">
                                    <!-- <i class="me-1 mdi mdi-arrow-down-drop-circle-outline fs-4" aria-hidden="true"></i> 
                                </div>
                            </a>
                        </h5>
                    </div>
                    <div id="" class="collapse show" aria-labelledby="targetInst" data-parent="#accordionInst">
                       			<div class="card-body"> 
								<?php
								/*
if ($programResult->num_rows > 0) { ?>
    <!-- Your program list table goes here -->
    <h5 class="mb-3"> <img src="../images/mortarboard.png" alt="" width="24px;" height="24px;"/>

    <span style="margin-left: 5px;" >Institutes Users @ A glance:</snap></h5>
    <?php
    echo '<div class="table-responsive">
            <table class="table">
                <thead style= "background-color: #f2f2f2;">
                    <tr>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-convert"></i> Institutes</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-switch"></i> Ins. Coordinators</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-key"></i> Ins. Staff</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-settings-variant"></i> Ins. Faculty</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-edit"></i> Ins. Learners</th>
                    </tr>
                </thead>
                <tbody>';
    $institutesData = [];
    while ($row = $programResult->fetch_assoc()) {
        $institutesData[] = $row;
    }

    // Display row for Institutes
    foreach ($institutesData as $row) {
        echo '<tr>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['InstituteAdmin_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['Coordinator_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['staff_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['faculty_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['learner_count'] . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table></div>';
    echo '<h5 class="mb-3"> <img src="../images/corporation.png" alt="" width="24px;" height="24px;"/>  <span style="margin-left: 5px;" > Corporate Users @ A glance:</span></h5>';
    echo '<div class="table-responsive">
            <table class="table">
                <thead style= "background-color: #f2f2f2;">
                    <tr>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-bell-ring"></i> Corporates</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-bell-plus"></i> Dept.Admin</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-key"></i> Office Staff</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-settings-variant"></i> Instructors</th>
                        <th style="text-align: center; white-space: nowrap;"><i class="mdi mdi-account-edit"></i> Employees</th>
                    </tr>
                </thead>
                <tbody>';
    // Display row for Corporates
    foreach ($institutesData as $row) {
        echo '<tr>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['CorporateAdmin_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['DepartmentAdmin_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['HRAdmin_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['CorporateInstructor_count'] . '</td>';
        echo '<td style="text-align: center; white-space: nowrap;">' . $row['Employee_count'] . '</td>';
        echo '</tr>';
    }
		 echo '</tbody></table></div>';

} else {
    echo 'No Institute Users Onboarded.';
}
*/
?>  ---->


                           
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END Tabular Display -->
</div>



		
				
				
				
				
				
                
            </div>
        </div>
    </div>
</section>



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


   
