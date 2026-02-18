<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';



$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once('platformAdminnav.php');



// SQL query
$sql = "SELECT COUNT(DISTINCT gu.id) AS distinct_users,
               COUNT(DISTINCT gu.userType) AS distinct_user_types
        FROM geequsers gu
        WHERE gu.created_by = '$user_name' AND RetiredStatus='NO'";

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
              <h4 class="page-title"><img src="../images/dashboard_001.png" alt="" width="24px;" height="24px;"/>
              <span style="margin-left: 5px;" >Platform Administrators'  Dashboard</span></h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    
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
    color: #2255a4  !important;
    
}

.h6, h6 {
    font-size: 1.1rem;
}
b{
    text-align: center !important;
    font-weight: bold;
    color: black;
}

    .box{
      cursor:pointer;
    }
    </style>
    <!-- COURSE CONCERN -->
    <section id="course-concern" class="course-concern">
        <div class="container">
   
			  
			  
			  
	<!-- Analytics Cards  -->
          <!-- ============================================================== -->
          <div class="row">
         
            <div class="col-md-6 col-lg-2 col-xlg-3">
            <a href="userClients">
              <div class="card card-hover">
                <div class="box bg-cyan text-center">
                  <h1 class="font-light text-white">
                  <img src="../images/atz.png" alt="" width="33px;" height="33px;"/>
                  </h1>
                  <h6 class="text-white">Users</h6>
				 <p class=" text-center"><b>Total: <?php echo (isset($row['distinct_users']) ? $row['distinct_users'] : 0); ?></b></p></a>
				
                </div>
              </div>
            </div>
			
			<!-- Column -->
            <div class="col-md-6 col-lg-2 col-xlg-3">
            <a href="userRoles">
              <div class="card card-hover">
                <div class="box bg-warning text-center">
                  <h1 class="font-light text-white">
                  <img src="../images/background.png"/>
                  </h1>
                  <h6 class="text-white">User Roles</h6>
				 <p  class="text-center"><b>Total: <?php echo (isset($row['distinct_user_types']) ? $row['distinct_user_types'] : 0) ; ?></b></p></a>
     
                </div>
              </div>
            </div>
			
			<!-- Column
            <div class="col-md-6 col-lg-2 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-danger text-center">
                  <h1 class="font-light text-white">
                    <i class="mdi mdi-border-outside"></i>
                  </h1>
                  <h6 class="text-white">Custom Options</h6>
				  <p>Configured: 0</p>
     
                </div>
              </div>
            </div>
			
			
            <div class="col-md-6 col-lg-2 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-success text-center">
                  <h1 class="font-light text-white">
                    <i class="mdi mdi-calendar-check"></i>
                  </h1>
                  <h6 class="text-white">Notifications</h6>
				  <p>Checked Levels: 0</p>
      
                </div>
              </div>
            </div>
			
            <div class="col-md-6 col-lg-4 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-danger text-center">
                  <h1 class="font-light text-white">
                    <i class="mdi mdi-receipt"></i>
                  </h1>
                  <h6 class="text-white">System Preferences</h6>
				  <p>Settings: 0</p>
     
                </div>
              </div>
            </div>
			
         
            <div class="col-md-6 col-lg-4 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-success text-center">
                  <h1 class="font-light text-white">
                    <i class="mdi mdi-book-open-page-variant"></i>
                  </h1>
                  <h6 class="text-white">Courses </h6>
				  <p>Published: 0</p>
     
                </div>
              </div>
            </div>
            
            
           
         
            <div class="col-md-6 col-lg-4 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-cyan text-center">
                  <h1 class="font-light text-white">
                    <i class="mdi mdi-pencil"></i>
                  </h1>
                  <h6 class="text-white">Audit Trails</h6> 
				  <p>Setup : 0%</p>
      
                </div>
              </div>
            </div>
           
         
            <div class="col-md-6 col-lg-4 col-xlg-3">
              <div class="card card-hover">
                <div class="box bg-warning text-center">
                  <h1 class="font-light text-white">
                    <i class="mdi mdi-alert"></i>
                  </h1>
                  <h6 class="text-white">Security Settings</h6>
				  
				  <p> Passwords & Logs: 30%</p>
                </div>
              </div>
            </div>
         
          </div> -->
		  
			 
   		
		
	
		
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