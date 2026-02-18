   

<?php 
include_once '../config.php';

$page = "professor";

$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name

include_once('platformAdminnav.php');

// SQL query
$sql = "(SELECT * FROM ins_institute 
        WHERE generated_username IN (
            SELECT generatedUsername 
            FROM geequsers 
            WHERE created_by=? AND RetiredStatus='NO')
    )
    UNION
    (SELECT * FROM ins_corporate 
        WHERE generated_username IN (
            SELECT generatedUsername 
            FROM geequsers 
            WHERE created_by=? AND RetiredStatus='NO')
    )";
// Prepare the SQL statement
$stmt = $coni->prepare($sql);

// Bind parameters
$stmt->bind_param("ss", $user_name, $user_name);	
	
// Execute the query
$stmt->execute();
// Get the result set
$result = $stmt->get_result();

?>

<!-- Remaining HTML code -->

<!-- Page wrapper -->
<div class="page-wrapper">
    <!-- Bread crumb and right sidebar toggle -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title"><img src="../images/administration.png" alt="" width="32px;" height="32px;"/>
                <span style="margin-left: 5px;" >Platform Users </span></h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Platform Users </li>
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
                            <?php
if ($result->num_rows > 0) {
    echo '<h5 class="mb-3"><i class="mdi mdi-account-multiple"> </i> List of Users on Platform</h5>';
    echo ' <div class="table-responsive">  ';
    echo '<table class="table" id="insedit" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
    <thead style= "background-color: #f2f2f2;">
                <tr>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Clients</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Client Name</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Client Code</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> Type</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> Active From</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Action</th>
                   

                  
                </tr>
            </thead>
            <tbody>';
    $index = 0; // Initialize index variable
    while ($row = $result->fetch_assoc()) {
        $index++; // Increment index for each row  ?>
        <tr>
    <td style="border: 1px solid #dee2e6;"><?php echo getInstituteTypeLabel($row['institute_type']); ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['institute_name']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['institute_code']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo in_array(getInstituteTypeLabel($row['institute_type']), ["Academic", "Training Centre", "Coaching Centre"]) ? "Institute" : "Corporate"; ?></td>
	<td style="border: 1px solid #dee2e6;"><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
   <td style="border: 1px solid #dee2e6;"><a href="#" class="btn btn-secondary btn-sm" title="View">View</a></td>
</tr>
<?php
    }
    echo '</tbody></table>'; 
    echo '</div>';
} else {
    echo '
    <h4>Institutes are yet to be onboarded.</h4>
';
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
		case 'corporateHQ':
                                        case 'regionalOffice':
                                            return 'Corporate';
                                        case 'serviceProvider':
                                            return 'Corp. Services';
                                        case 'manufacturing':
                                            return 'Corp. Manufacturing';
                                       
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
