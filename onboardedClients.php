   

<?php 
include_once '../config.php';

$page = "professor";

$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name

include_once('platformAdminnav.php');

// Query to extract data from ins_institute
$sql = "SELECT * FROM ins_institute where generated_username In(select generatedUsername from geequsers where created_by=? and RetiredStatus='NO')";
// Prepare the SQL statement
$stmt = $coni->prepare($sql);
// Bind the parameter
$stmt->bind_param("s", $user_name);
// Execute the query
$stmt->execute();
// Get the result set
$result = $stmt->get_result();

// Query to extract data from ins_corporate (Modified)
$sql1 = "SELECT * FROM ins_corporate WHERE generated_username In(select generatedUsername from geequsers where created_by=? and RetiredStatus='NO')";// Prepare the SQL statement
$stmt1 = $coni->prepare($sql1);
// Bind the parameter (Modified)
$stmt1->bind_param("s", $user_name);
// Execute the query
$stmt1->execute();
// Get the result set
$result1 = $stmt1->get_result();
?>

<!-- Remaining HTML code -->

<!-- Page wrapper -->
<div class="page-wrapper">
    <!-- Bread crumb and right sidebar toggle -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title"><img src="../images/administration.png" alt="" width="32px;" height="32px;"/>
                <span style="margin-left: 5px;" > List of Clients Onboarded</span></h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                    Client Onboarding 
                    </li>
                            <li class="breadcrumb-item active" aria-current="page">Clients onboarded</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div><br></div>
    <!-- COURSE CONCERN section with Accordion -->
    <section id="course-concern" class="course-concern">
        <div class="container">
            <div class="col-md-12">
			
			<div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-0">
                    <img src="../images/crowd.png" alt="" width="24px;" height="24px;"/> Platform Clients
                    </h4>
                    <p>&nbsp;</p>
                    <!-- Tabs Part -->
                    <ul class="nav nav-tabs" id="myTabs">
                        <!-- Add 'border-bottom' class to remove default border from the tabs -->
                        <li class="nav-item border-bottom">
                            <a class="nav-link active" id="target-tab" data-toggle="tab" href="#target-content">
                                <i class="mdi mdi-library fs-4" aria-hidden="true"></i> Institutes on Platform
                            </a>
                        </li>
                        <li class="nav-item border-bottom">
                            <a class="nav-link" id="courseDescription-tab" data-toggle="tab" href="#courseDescription-content">
                                <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Corporates on Platform
                            </a>
                        </li>
						
                        
                    </ul> 
                    <div class="tab-content">
                        <!-- Institute TAB -->
                        <div class="tab-pane fade show active" id="target-content">
						<p><br></p>
											<?php
														if ($result->num_rows > 0) {
															echo '<h5 class="mb-3"> <i class="mdi mdi-library fs-4" aria-hidden="true"></i> The List of Institutes on Platform</h5>';
															echo '<p><br></p>';
															echo ' <div class="table-responsive">  ';
															echo '<table class="table" id="insedit" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
															<thead style= "background-color: #f2f2f2;">
																		<tr>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Institute Name</th>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Institute Code</th>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Institute Type</th>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> SPOC Name</th>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Programs Offered</th>
																			<th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Ins.Admin Login</th>

																		  
																		</tr>
																	</thead>
																	<tbody>';
															$index = 0; // Initialize index variable
															while ($row = $result->fetch_assoc()) {
																$index++; // Increment index for each row
																echo '<tr>
																		<td style="border: 1px solid #dee2e6;">' . $row['institute_name'] . '</td>
																		<td style="border: 1px solid #dee2e6;">' . $row['institute_code'] . '</td>
																		<td style="border: 1px solid #dee2e6;">' . getInstituteTypeLabel($row['institute_type']) . '</td>
																		<td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
																		<td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>
																		<td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>
																		<td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>

																   </tr>';
															}
															echo '</tbody></table>';
															echo '</div>';
														} else {
                                                             echo '<h4> No Institute Onboarded yet.</h4>';
														}

														function getInstituteTypeLabel($instituteType)
														{
															// Function to map institute types to labels
															switch ($instituteType) {
																case 'autonomous':
																case 'univAffiliated':
																	return 'Academic';
																case 'trainingCentre':
																	return 'Training Centre';
																case 'coachingCentre':
																	return 'Coaching Centre';
																default:
																	return $instituteType;
															}
														}

														function getProgramTypeLabel($programType)
														{
															// Function to map program types to labels
															switch ($programType) {
																case 'activeLearning':
																	return 'Academic';
																case 'curatedPaths':
																	return 'Add-On Academic';
																case 'skillsBooster':
																	return 'Skills Development';
																case 'levelUpLearning':
																	return 'Learning Paths';
																case 'crowdFavorites':
																	return 'Trending Courses';
																default:
																	return $programType;
															}
														}

														?>

                        </div><!-- Institute TAB END -->

                        <!-- Corporate  TAB  -->
                        <div class="tab-pane fade" id="courseDescription-content">
                            <p><br></p>
										 <!-- Corporate Onboarded table -->
                                <?php

                                // Check if there are corporate onboarded
                                if ($result1->num_rows > 0)  {
                                    echo '<h5 class="mb-3"> <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> The List of Corporates on Platform</h5>';
									echo '<p><br></p>';
                                    echo ' <div class="table-responsive">  ';
                                    echo '<table class="table" id="coredit" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
                                    <thead style= "background-color: #f2f2f2;">
                                            <tr>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Business Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Business Code</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Business Type</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> SPOC Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Programs Interested</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Ins.Admin Login</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>';
                                        $index = 0; 
                                    while ($row = $result1->fetch_assoc()) {
                                        $index++; // Increment index for each row
                                        echo '<tr>
                                                <td style="border: 1px solid #dee2e6;">' . $row['corporate_name'] . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . $row['corporate_code'] . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . getcorporateTypeLabel($row['corporate_type']) . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>

                                                <td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>

                                                <td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>
                                                            </tr>';
                                                                }
                            
                                    echo '</tbody></table>';
                                    echo '</div>';
                                } else {
                                    echo '<h4> No Corporate Onboarded yet.</h4>';
                                }
                                function getcorporateTypeLabel($corporateType) {
                                    switch ($corporateType) {
                                        case 'corporateHQ':
                                        case 'regionalOffice':
                                            return 'Corporate';
                                        case 'serviceProvider':
                                            return 'Corp. Services';
                                        case 'manufacturing':
                                            return 'Corp. Manufacturing';
                                        default:
                                            return $corporateType;
                                    }
                                }

                                function getProgramType1Label($programType1) {
                                    switch ($programType1) {
                                        case 'activeLearning':
                                            return 'Academic';
                                        case 'curatedPaths':
                                            return 'Add-On Academic';
                                        case 'skillsBooster':
                                            return 'Skills Development';
                                        case 'levelUpLearning':
                                            return 'Learning Paths';
                                        case 'crowdFavorites':
                                            return 'Trending Courses';
                                        default:
                                            return $programType1;
                                    }
                                }
                                ?>
							
							
							
							
							
                        </div><!-- Corporate  TAB  ENDS-->

                       
                        
                    </div>
                </div>
            </div>
			<div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
			<!---- ========================****************************************************************************************8
			***********************************************************************************************************************888  
			
			
			
			
			
			
			
                <div class="accordion" id="accordionCreateProgram">
                    <div class="card mb-0 border-top">
                        <div class="card-header" id="target">
                            <h5 class="mb-0">
                                <a class="collapsed d-flex align-items-center" data-toggle="collapse" data-target="#collapseCreateProgram" aria-expanded="false" aria-controls="collapseCreateProgram">
                                <img src="../images/negotiation.png" alt="" width="24px;" height="24px;"/>

                                    <span style="margin-left: 5px;" >Institutes Onboarded</span>
                                    <div class="ms-auto">
                                        <i class="me-1 mdi mdi-arrow-down-drop-circle-outline fs-4" aria-hidden="true"></i>
                                    </div>
                                </a>
                            </h5>
                        </div>
                        <div id="collapseCreateProgram" class="collapse" aria-labelledby="target" data-parent="#accordionCreateProgram">
                            <div class="card-body">
                            <?php
/*
if ($result->num_rows > 0) {
    echo '<h5 class="mb-3"> List of Institutes on Platform</h5>';
    echo ' <div class="table-responsive">  ';
    echo '<table class="table" id="insedit" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
    <thead style= "background-color: #f2f2f2;">
                <tr>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Institute Name</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Institute Code</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Institute Type</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> SPOC Name</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Programs Offered</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Ins.Admin Login</th>

                  
                </tr>
            </thead>
            <tbody>';
    $index = 0; // Initialize index variable
    while ($row = $result->fetch_assoc()) {
        $index++; // Increment index for each row
        echo '<tr>
                <td style="border: 1px solid #dee2e6;">' . $row['institute_name'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row['institute_code'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . getInstituteTypeLabel($row['institute_type']) . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>

           </tr>';
    }
    echo '</tbody></table>';
    echo '</div>';
} else {
    echo '<h3> Institutes are yet to be onboarded.</h3>';
}

function getInstituteTypeLabel($instituteType)
{
    // Function to map institute types to labels
    switch ($instituteType) {
        case 'autonomous':
        case 'univAffiliated':
            return 'Academic';
        case 'trainingCentre':
            return 'Training Centre';
        case 'coachingCentre':
            return 'Coaching Centre';
        default:
            return $instituteType;
    }
}

function getProgramTypeLabel($programType)
{
    // Function to map program types to labels
    switch ($programType) {
        case 'activeLearning':
            return 'Academic';
        case 'curatedPaths':
            return 'Add-On Academic';
        case 'skillsBooster':
            return 'Skills Development';
        case 'levelUpLearning':
            return 'Learning Paths';
        case 'crowdFavorites':
            return 'Trending Courses';
        default:
            return $programType;
    }
}
*/
?>  


                            </div>
                        </div>
                    </div>
                    <br>
                    <!-- Dropdown trigger for Corporate Onboarded -->
                    <!-- Dropdown trigger for Corporate Onboarded 
                    <div class="card mb-0 border-top">
                        <div class="card-header" id="targetCorp">
                            <h5 class="mb-0">
                                <a class="collapsed d-flex align-items-center" data-toggle="collapse" data-target="#collapseCorp" aria-expanded="false" aria-controls="collapseCorp">
                                <img src="../images/negotiation.png" alt="" width="24px;" height="24px;"/>
                                    <span style="margin-left: 5px;" >Corporate Onboarded</span>
                                    <div class="ms-auto">
                                        <i class="me-1 mdi mdi-arrow-down-drop-circle-outline fs-4" aria-hidden="true"></i>
                                    </div>
                                </a>
                            </h5>
                        </div>
                        <div id="collapseCorp" class="collapse" aria-labelledby="targetCorp" data-parent="#accordionCreateProgram">
                            <div class="card-body">

                            
                                <!-- Corporate Onboarded table -->
                                <?php
								/*
                                // Check if there are corporate onboarded
                                if ($result1->num_rows > 0)  {
                                    echo '<h5 class="mb-3"> List of Corporate Onboarded</h5>';
                                    echo ' <div class="table-responsive">  ';
                                    echo '<table class="table" id="coredit" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
                                    <thead style= "background-color: #f2f2f2;">
                                            <tr>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Business Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Business Code</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Business Type</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> SPOC Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Programs Interested</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Ins.Admin Login</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>';
                                        $index = 0; 
                                    while ($row = $result1->fetch_assoc()) {
                                        $index++; // Increment index for each row
                                        echo '<tr>
                                                <td style="border: 1px solid #dee2e6;">' . $row['corporate_name'] . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . $row['corporate_code'] . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . getcorporateTypeLabel($row['corporate_type']) . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
                                                <td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>

                                                <td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>

                                                <td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>
                                                            </tr>';
                                                                }
                            
                                    echo '</tbody></table>';
                                    echo '</div>';
                                } else {
                                    echo '<h3> No Corporate Onboarded yet.</h3>';
                                }
                                function getcorporateTypeLabel($corporateType) {
                                    switch ($corporateType) {
                                        case 'corporateHQ':
                                        case 'regionalOffice':
                                            return 'Corporate';
                                        case 'serviceProvider':
                                            return 'Corp. Services';
                                        case 'manufacturing':
                                            return 'Corp. Manufacturing';
                                        default:
                                            return $corporateType;
                                    }
                                }

                                function getProgramType1Label($programType1) {
                                    switch ($programType1) {
                                        case 'activeLearning':
                                            return 'Academic';
                                        case 'curatedPaths':
                                            return 'Add-On Academic';
                                        case 'skillsBooster':
                                            return 'Skills Development';
                                        case 'levelUpLearning':
                                            return 'Learning Paths';
                                        case 'crowdFavorites':
                                            return 'Trending Courses';
                                        default:
                                            return $programType1;
                                    }
                                }
                                */ ?>
                            </div>
                        </div>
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

    <script>
  $(document).ready(function () {
    $('#insedit').DataTable();
    $('#coredit').DataTable();
   

  });
</script>


</body>
</html>
