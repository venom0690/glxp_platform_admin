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
                    Reporting & Analytics 
                </h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin_dashboard">Dashboard</a></li>
                             <li class="breadcrumb-item active" aria-current="page">Reporting and analytics  </li>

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
.bg-green {
    background-color: #503ccfbf !important;
}
.text-white {
    color: black !important;
   
}

.h6, h6 {
    font-size: 1.1rem;
}
.text-center {
    text-align: center !important;
    color: black;
}
.text-normal{
    text-align: center !important;
    color:black;
    font-weight:normal;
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




            <!-- User Engagement Card  -->
            <!-- ============================================================== -->
            <div class="row1" id="row1">
                <!-- User Engagement Metrics -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_UserEngagements">
                        <div class="card card-hover">
                            <div class="box bg-cyan text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/atz.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">User Engagement </h6>

                            </div>
                        </div>
                    </a>
                </div>

                <!-- Content Analytics -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_ContentAnalytics">
                        <div class="card card-hover">
                            <div class="box bg-warning text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/content_22.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">Content Analytics</h6>

                            </div>
                        </div>
                    </a>
                </div>

                <!-- Assessment and Quiz Results Analytics Parameters -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_Assesment">
                        <div class="card card-hover">
                            <div class="box bg-danger text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/quiz_20.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">Assessment and Quiz </h6>

                            </div>
                        </div>
                    </a>
                </div>

                <!-- Progress Tracking Analytics Parameters -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_ProgressTracking">
                        <div class="card card-hover">
                            <div class="box bg-success text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/analytics_55.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">Progress Tracking </h6>

                            </div>
                        </div>
                    </a>
                </div>

                <!-- Completion Rate Analytics Parameters -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_CompletionRateAnalytics">
                        <div class="card card-hover">
                            <div class="box bg-danger text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/bar-chart.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">Completion Rate </h6>

                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="row2" id="row2">
                <!-- Compliance Tracking Analytics Parameters -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_ComplianceTrackingAnalytics">
                        <div class="card card-hover">
                            <div class="box bg-success text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/tracking_51.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">Compliance Tracking </h6>

                            </div>
                        </div>
                    </a>
                </div>



                <!-- Learning Path Analytics Parameters -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_LearningPath">
                        <div class="card card-hover">
                            <div class="box bg-danger text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/motivate_12.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">Learning Path </h6>

                            </div>
                        </div>
                    </a>
                </div>

                <!-- User Segmentation Analytics Parameters -->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_UserSegmentation">
                        <div class="card card-hover">
                            <div class="box bg-warning text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/demographic_96.png" alt="" width="33px;" height="33px;"/>
                                </h1>
                                <h6 class="text-normal">User Segmentation </h6>

                            </div>
                        </div>
                    </a>
                </div>

                <!--  Predictive Analytics Parameters-->
                <div class="col-md-6 col-lg-2 col-xlg-3">
                    <a href="reporting_PredictiveAnalytics">
                        <div class="card card-hover">
                            <div class="box bg-cyan text-center">
                                <h1 class="font-light text-white">
                                <img src="../images/id-card14.png" alt="" width="35px;" height="35px;"/>
                                </h1>
                                <h6 class="text-normal">Predictive Analytics </h6>

                            </div>
                        </div>
                </div> </a>
            </div>

				 <div class="row" id="row" >
				<!-- User Engagement Metrics -->
                <div class="col-md-12 col-lg-12 col-xlg-3" >
                    <a href="reporting_Custom">
                        <div class="card card-hover" >
                     
                            <div class="box bg-cyan text-center" >
                                <h1 class="font-light text-white">
                                <img src="../images/user012.png" alt="" width="35px;" height="35px;"/>
                                </h1>
                                <h6 class="text-white">Build Your Custom Reports </h6>

                            </div>
                        </div>
                    </a>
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