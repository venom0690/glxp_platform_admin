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
$sql1 = "SELECT * FROM ins_corporate WHERE generated_username In(select generatedUsername from geequsers where created_by=? and RetiredStatus='NO')";
// Prepare the SQL statement
$stmt1 = $coni->prepare($sql1);
// Bind the parameter (Modified)
$stmt1->bind_param("s", $user_name);
// Execute the query
$stmt1->execute();
// Get the result set
$result1 = $stmt1->get_result();
?>

<!-- Page wrapper -->
<div class="page-wrapper">
    <!-- Bread crumb and right sidebar toggle -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title"><img src="../images/building.png" alt="" width="32px;" height="32px;"/>
                <span style="margin-left: 5px;" >Retire Platform Users </snap></h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                    User Management
                    </li>
                            <li class="breadcrumb-item active" aria-current="page">Retire Users</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div><br></div>
    <!-- COURSE CONCERN section -->
    <section id="course-concern" class="course-concern">
        <div class="container">
        <br>
<div class="container">
    <!-- Tabular Display -->
    <div class="row">
        <div class="col-md-12">
			  <div class="card">
    <div class="card-body">
        <p>&nbsp;</p>
        <!-- Tabs Part -->
        <ul class="nav nav-tabs" id="myTabs">
            <!-- Add 'border-bottom' class to remove default border from the tabs -->
            <li class="nav-item border-bottom">
                <a class="nav-link active" id="target-tab" data-toggle="tab" href="#target-content">
                    <i class="mdi mdi-library fs-4" aria-hidden="true"></i> Institutes Onboarded
                </a>
            </li>
            <li class="nav-item border-bottom">
                <a class="nav-link" id="courseDescription-tab" data-toggle="tab" href="#courseDescription-content">
                    <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Corporate Onboarded
                </a>
            </li>
            <li class="nav-item border-bottom">
                <a class="nav-link" id="retrieve-tab" data-toggle="tab" href="#retrieve-content">
                    <i class="mdi mdi-dialpad fs-4" aria-hidden="true"></i> Retrieve Users
                </a>
            </li>
        </ul>
        <div class="tab-content">
            <!-- Institute User Stats -->
            <div class="tab-pane fade show active" id="target-content">
            <?php
                            if ($result->num_rows > 0) {
                                echo '<form method="post" action="processUserManagement">';
                                echo '<input type="hidden" name="user_type" value="institute">'; 
echo ' <div class="table-responsive">  ';
                                echo '<table class="table"  id="ins_on" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
                                        <thead style= "background-color: #f2f2f2;">
                                            <tr style="background-color: #f2f2f2;">
                                                <th style="border: 1px solid #dee2e6; text-align: center;">Select</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Institute Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Institute Code</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Institute Type</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-box"></i> SPOC Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Ins.Admin Login</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-desktop-mac"></i> Programs Offered</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Password</th>
                                            </tr>
                                        </thead>
                                        <tbody>';
                                      
                                while ($row = $result->fetch_assoc())
                                 { 
                                    echo '<tr>
                                    <td style="border: 1px solid #dee2e6;"><input type="checkbox" name="institute_codes[]" value="' . $row['institute_code'] . '"></td>


                                            <td style="border: 1px solid #dee2e6;">' . $row['institute_name'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['institute_code'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . getInstituteTypeLabel($row['institute_type']) . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['password'] . '</td>
                                            
                                    </tr>';
                                                            }
                        
                                                    
                                                            echo '</tbody></table>';
                                                            echo'</div>';
                                                            echo  '<button type="submit" class="btn btn-primary" name="retire_users" onclick="confirmRetire()" data-title="Retire Institutes">Retire Institutes</button>
                                                            ';
                                                            echo '</form>';
                            } else {
                                echo '
                                <h4>Institutes are yet to be onboarded</h4>';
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
                                }}
                            
                            ?>

            </div>

            <!-- Corporate User Stats -->
            <div class="tab-pane fade" id="courseDescription-content">
            <?php

// Check if there are corporate onboarded
if ($result1->num_rows > 0)  {
    echo '<form method="post" action="processUserManagement">';
    echo  '<input type="hidden" name="user_type" value="corporate">';
    echo' <div class="table-responsive">  ';
echo '<table class="table" id="cor_on" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
        <thead style= "background-color: #f2f2f2;">
            <tr style="background-color: #f2f2f2;">
                 <th style="border: 1px solid #dee2e6; text-align: center;">Select</th>

                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Business Name</th>
                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Business Code</th>
                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Business Type</th>
                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-box"></i> SPOC Name</th>
                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>

                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-desktop-mac"></i> Programs Interested</th>

                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Ins.Admin Login</th>
                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Password</th>
                
            </tr>
        </thead>
        <tbody>';
     
    while ($row1 = $result1->fetch_assoc()) {
         // Increment index for each row
        echo '<tr>
        <td style="border: 1px solid #dee2e6;"><input type="checkbox" name="corporate_codes[]" value="' . $row1['corporate_code'] . '"></td>

                <td style="border: 1px solid #dee2e6;">' . $row1['corporate_name'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row1['corporate_code'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . getInstituteTypeLabel($row1['corporate_type']) . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row1['spoc_name'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row1['spoc_mobile'] . '</td>

                <td style="border: 1px solid #dee2e6;">' . getcorporateTypeLabel($row1['program_classification']) . '</td>

                <td style="border: 1px solid #dee2e6;">' . $row1['generated_username'] . '</td>
                <td style="border: 1px solid #dee2e6;">' . $row1['password'] . '</td>
               
                
            
        </tr>';
                                }

                                echo '</tbody></table>';
                                echo'</div>';
                                echo '<button type="submit" class="btn btn-primary" name="retire_users"data-title="Retire Corporates">Retire Corporates</button>';
                                echo '</form>';
} else {
    echo '
    <h4> No Corporate Onboarded yet</h4>';
}
function getcorporateTypeLabel($corporateType) {
    switch ($corporateType) {
        case 'autonomous':
        case 'univAffiliated':
            return 'Academic';
        case 'trainingCentre':
            return 'Training Centre';
        case 'coachingCentre':
            return 'Coaching Centre';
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
            </div>
      

            <div class="tab-pane fade" id="retrieve-content">
         <?php
// Query to retrieve retired users
$sqlRetired = "SELECT * 
FROM geequsers 
WHERE RetiredStatus = 'Yes' 
AND (userType = 'InstituteAdmin' OR userType = 'CorporateAdmin');
";
$resultRetired = $coni->query($sqlRetired);

// Check if there are retired users
if ($resultRetired->num_rows > 0) {
    echo '<form method="post" action="processUserManagement">';
    echo '<input type="hidden" name="user_type" value="retireuser">';
    echo ' <div class="table-responsive">  ';
    echo '<table class="table" id="retire" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
            <thead style= "background-color: #f2f2f2;">
                <tr style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #dee2e6; text-align: center;">Select</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;">User Type</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;">User Code</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;">User Name</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;">Email</th>
                </tr>
            </thead>
            <tbody>';

    while ($rowRetired = $resultRetired->fetch_assoc()) {
        echo '<tr>';
        echo '<td style="border: 1px solid #dee2e6;"><input type="checkbox" name="rID[]" value="' . $rowRetired['id'] . '"></td>';
        echo '<td style="border: 1px solid #dee2e6;">' . $rowRetired['userType'] . '</td>';
        echo '<td style="border: 1px solid #dee2e6;">' . $rowRetired['belongs_to'] . '</td>';
        echo '<td style="border: 1px solid #dee2e6;">' . $rowRetired['generatedUsername'] . '</td>';
        echo '<td style="border: 1px solid #dee2e6;">' . $rowRetired['email'] . '</td>';
        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
    
    // Add the "Retrieve" button
    echo '<button type="submit" class="btn btn-primary" name="retrieve_users">Retrieve Users</button>';
    
    echo '</form>';
} else {
    echo '<h4>No retired users found.</h4>';
    
}
?> 
</div> <!-- Closing tag for the Retrieve Users tab content -->

</div> <!-- Closing tag for the tab-content -->

</div> <!-- Closing tag for the row -->
</div> <!-- Closing tag for the container -->
         


        </div>
    </div>
</div>

                </div>
            </div>
        </div>

    
    </div>
</section>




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
    <!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function () {
    $('#ins_on').DataTable();
    $('#cor_on').DataTable();
    $('#retire').DataTable();

  });
</script>
<script>
    function confirmRetire() {
        // Retrieve selected institute names or codes
        var selectedInstitutes = [];
        var checkboxes = document.getElementsByName('institute_codes[]');
        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                selectedInstitutes.push(checkboxes[i].value);
            }
        }

        // Display confirmation message
        var confirmationMessage = "Are you sure you want to retire the selected institute(s):\n" + selectedInstitutes.join(', ') + "?";
        var confirmed = confirm(confirmationMessage);

        // If user confirms, proceed with form submission
        if (confirmed) {
            return true; // Allow form submission
        } else {
            return false; // Cancel form submission
        }
    }
</script>


<head>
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
        left: 20%;  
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
</head>


</body>
</html>
