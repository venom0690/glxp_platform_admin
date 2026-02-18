<!DOCTYPE html>
<html lang="en">

<head>
<?php 
include_once '../config.php';
$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name

$sql = "SELECT users.name, users.surname, news.title, news.data
FROM users
JOIN news ON users.LOGIN = news.users_LOGIN";
$result = $coni->query($sql);
if ($result) {
$row = $result->fetch_assoc();

		$t = $row['title'];
		$m = $row['data'];
		$by = $row['name'].' '.$row['surname'];


	
}

?>
   <!-- Load jQuery from CDN -->
   <script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>

<!-- Load Select2 from CDN -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
  <link
      href="../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css"
      rel="stylesheet"
    />
    <link href="../dist/css/style.min.css" rel="stylesheet" />
	<title>geeQLxp - Future Learning | Digital Education | Innovative Instruction | Personalized Learning | E-Learning Evolution | Tech-Enhanced Education |  AI-Powered Learning | Online Skill Development | 
Adaptive Teaching | 
Virtual Classrooms | 
Smart Learning Solutions | 
Continuous Education | 
Interactive Curriculum | 
Global Learning Network | 
Emerging Technologies | 
Remote Learning | 
Flexible Education | 
Next-Gen EdTech | 
Lifelong Learning | 
GeeqLearn Community</title>

    <link rel="icon" href="../images/GeeqLXP_favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="../images/GeeqLXP_favicon.png" type="image/x-icon">
</head>
<body>
<!-- Custom CSS -->

 
    <div
      id="main-wrapper"
      data-layout="vertical"
      data-navbarbg="skin5"
      data-sidebartype="full"
      data-sidebar-position="absolute"
      data-header-position="absolute"
      data-boxed-layout="full"
    >
      
      <header class="topbar" data-navbarbg="skin5">
        <nav class="navbar top-navbar navbar-expand-md navbar-dark">
          <div class="navbar-header" data-logobg="skin5">
            <!-- ============================================================== -->
            <!-- Logo -->
            <!-- ============================================================== -->
            <a class="navbar-brand" href="#">
              <!-- Logo icon -->
              <b class="logo-icon ps-2">
                <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                <!-- Dark Logo icon -->
                <img
                  src="../assets/images/logo-icon.png"
                  alt="homepage"
                  class="light-logo"
                  width="25"
                />
              </b>
              <!--End Logo icon -->
              <!-- Logo text -->
              <span class="logo-text ms-2">
                <!-- dark Logo text -->
                geeQLxp
              </span>
              <!-- Logo icon -->
              <!-- <b class="logo-icon"> -->
             
            </a>
            
            <a
              class="nav-toggler waves-effect waves-light d-block d-md-none"
              href="javascript:void(0)"
              ><i class="ti-menu ti-close"></i
            ></a>
          </div>
          <!-- ============================================================== -->
          <!-- End Logo -->
          <!-- ============================================================== -->
          <div
            class="navbar-collapse collapse"
            id="navbarSupportedContent"
            data-navbarbg="skin5"
          >
            <!-- ============================================================== -->
            <!-- toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav float-start me-auto">
              <li class="nav-item d-none d-lg-block">
                <a
                  class="nav-link sidebartoggler waves-effect waves-light"
                  href="javascript:void(0)"
                  data-sidebartype="mini-sidebar"
                  ><i class="mdi mdi-menu font-24"></i
                ></a>
              </li>
              
              <li class="nav-item search-box">
                <a
                  class="nav-link waves-effect waves-dark"
                  href="javascript:void(0)"
                  ><i class="mdi mdi-magnify fs-4"></i
                ></a>
                <form class="app-search position-absolute">
                  <input
                    type="text"
                    class="form-control"
                    placeholder="Search &amp; enter"
                  />
                  <a class="srh-btn"><i class="mdi mdi-window-close"></i></a>
                </form>
              </li>
            </ul>
            <!-- ============================================================== -->
            <!-- Right side toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav float-end">
              <!-- ============================================================== -->
              <!-- Comment -->
              <!-- ============================================================== -->
              <li class="nav-item dropdown">
                <a
                  class="nav-link dropdown-toggle"
                  href="#"
                  id="navbarDropdown"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  <i class="mdi mdi-bell font-24"></i>
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                  <li><a class="dropdown-item" href="#"><?php echo $t.'  '.$m.' by:'.$by; ?></a></li>
                 
                 
                </ul>
              </li>
             
              <li class="nav-item dropdown">
                <a
                  class="
                    nav-link
                    dropdown-toggle
                    text-muted
                    waves-effect waves-dark
                    pro-pic
                  "
                  href="#"
                  id="navbarDropdown"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                <?php
$pic = "SELECT profilePic FROM geequsers WHERE generatedUsername='$user_name'";
$query = mysqli_query($coni, $pic);
if ($query && mysqli_num_rows($query) > 0) {
    $row = $query->fetch_assoc();
    $pp = $row['profilePic'];
    $hi = "../uploads_pp/$pp";
    // Check if profile picture exists
    if (!empty($pp) && file_exists($hi)) {
        echo '<img src="' . $hi . '" alt="user" class="rounded-circle" width="40"/>';
    } else {
        // Display default image
        echo '<img src="../images/user01.png" alt="user" class="rounded-circle" width="40"/>';
    }
} else {
    // Display default image or error message
    echo '<img src="../images/user01.png" alt="user" class="rounded-circle" width="40"/>';
    // echo 'error';
}
?>

                </a>
                <ul
                  class="dropdown-menu dropdown-menu-end user-dd animated"
                  aria-labelledby="navbarDropdown"
                >
                  <!-- <a class="dropdown-item" href="#"
                    ><img src="../images/user.png" alt="" srcset="">&nbsp;&nbsp; Update My Profile</a
                  > -->
                  <div class="dropdown-divider"></div>
       
                  <a class="dropdown-item"  onclick="document.getElementById('profilePicInput').click()">
    <img src="../images/facilitator01.png" alt=""> &nbsp;&nbsp;Edit Profile Picture
</a>
<input type="file" id="profilePicInput" style="display: none;"  accept=".jpg, .jpeg, .png">

                   <!-- <div class="dropdown-divider"></div>
                   <a class="dropdown-item" href="javascript:void(0)"
                    ><img src="../images/inbox.png" alt="" srcset="">&nbsp;&nbsp; Inbox</a
                  >
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="javascript:void(0)"
                    ><img src="../images/personalization.png" alt="" srcset="">&nbsp;&nbsp; Personalize </a
                  > 
                  <div class="dropdown-divider"></div>   -->
				  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="../index"
                    ><img src="../images/logout.png" alt="" srcset="">&nbsp;&nbsp; Logout</a
                  >
                  <!--      <div class="ps-4 p-10">
                    <a
                      href="learners_profile"
                      class="btn btn-sm btn-success btn-rounded text-white"
                      >View Profile</a
                    >
                  </div>  -->
                </ul>
              </li>
              <!-- ============================================================== -->
              <!-- User profile and search -->
              <!-- ============================================================== -->
            </ul>
          </div>
        </nav>
      </header>
   
      <aside class="left-sidebar" data-sidebarbg="skin5">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="pt-4">
                <li id="dashboardItem" class="sidebar-item" title="Dashboard">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link" href='admin_dashboard' aria-expanded="false">
                    <img src="../images/dashboard011.png" alt="" width="24px;" height="24px;"/><span class="hide-menu"  style="margin-left: 5px;" >Dashboard</span>
                    </a>
                </li>

				
				 <li id="platformSettings" class="sidebar-item" title="Client Onboarding">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                    <img src="../images/lcd.png" alt="" width="24px;" height="24px;"/><span class="hide-menu"  style="margin-left: 5px;" >Client Onboarding</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
					
					
					<li class="sidebar-item" title="Academic Institutes">
                    <a href="acadIns" class="sidebar-link"
                      ><img src="../images/building.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;" >Academic Institutes </span></a
                    >
                  </li>  
				  
                   <li class="sidebar-item" title="Corporate Institutions">
                    <a href="corIns" class="sidebar-link"
                      ><img src="../images/corporate.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Corporate Institutions </span></a
                    >
                  </li>  
                  <li class="sidebar-item" title="Onboarded Clients">
                    <a href="onboardedClients" class="sidebar-link"
                      ><img src="../images/corporate.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Onboarded Clients </span></a
                    >
                  </li>  
				  
                </ul>
              </li>


				<!---  <li id="platformSettings" class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                    <img src="../images/cloud01.png" alt="" width="24px;" height="24px;"/><span class="hide-menu" style="margin-left: 5px;">Platform Settings</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
					
                        
				  
				  <li class="sidebar-item">
                    <a href="userRoleAndPermissions" class="sidebar-link"
                      ><img src="../images/management.png" alt="" width="16px;" height="16px;"/><span class="hide-menu"  style="margin-left: 5px;"> User Roles and Permissions </span></a
                    >
                  </li>
				  
				  
                  <li class="sidebar-item">
                    <a href="notificationSettings" class="sidebar-link"
                      ><img src="../images/bell.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Notification Settings </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="systemPreferences" class="sidebar-link"
                      ><img src="../images/coding.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">System Preferences </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a   href="customOptions"  class="sidebar-link"
                      ><img src="../images/background.png" alt="" width="16px;" height="16px;" /><span class="hide-menu" style="margin-left: 5px;">Customization Options </span></a
                    >
                  </li>
                </ul>
              </li>    ---->


				 <li id="userManagement" class="sidebar-item" title="User Management">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                    <img src="../images/skills.png" alt="" width="24px;" height="24px;"/><span class="hide-menu" style="margin-left: 5px;" >User Management</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
					
                   
				  
                  <li class="sidebar-item" title="Validate Users">
                    <a href="validateUsers" class="sidebar-link"
                      ><img src="../images/followers.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;"> Validate Users </span></a
                    >
                  </li>
                  <li class="sidebar-item" title="Edit Users">
                    <a href="editUsers" class="sidebar-link"
                      ><img src="../images/edituser.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Edit Users </span></a
                    >
                  </li>
                  <li class="sidebar-item" title="Retire Users">
                    <a href="retireUsers" class="sidebar-link"
                      ><img src="../images/ban-user.png" alt="" width="16px;" height="16px;"/><span class="hide-menu"style="margin-left: 5px;" v>Retire Users </span></a
                    >
                  </li>
                  <li class="sidebar-item" title="Manage  Permissions">
                    <a   href="#"  class="sidebar-link"
                      ><img src="../images/unauthorized-person.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Manage  Permissions </span></a
                    >
                  </li>
                </ul>
              </li>
                
				
				 <li id="basicReporting" class="sidebar-item" title="Basic Reports">
        <a class="sidebar-link waves-effect waves-dark" href="basicReports" >
          
          <img src="../images/basicreport.png" alt="" width="24px;" height="24px;"/><span class="hide-menu" style="margin-left: 5px;" >Basic Reports</span>
          </a>	 
           </li>       
			  
			  
			  <!-- New Reporting & Analytics section -->
         <li id="reportingAnalytics" class="sidebar-item" title="Reporting & Analytics">
        <a class="sidebar-link waves-effect waves-dark" href="reportingAndAnalytics" >
          <!-- <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"> -->
          <img src="../images/analysis.png" alt="" width="24px;" height="24px;"/><span class="hide-menu" style="margin-left: 5px;" >Reporting & Analytics</span>
          </a>
          <!-- <ul aria-expanded="false" class="collapse first-level">
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/on-the-way.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">User Engagement Metrics</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/creative-writing.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Content Analytics</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="reporting_Assessment and quiz" class="sidebar-link">
              <img src="../images/recovery.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;"> Assessment and Quiz Results</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/success.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Progress Tracking</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/check.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Completion Rates</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/chat.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">User Feedback and Surveys</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/location-pin.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;"> Skill and Competency Tracking</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/customization.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Custom Reporting</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/external-link.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Integration External Systems</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/tracking01.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Compliance Tracking</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="reporting_Learning Path Analytics" class="sidebar-link">
              <img src="../images/presentation.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Learning Path Analytics</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/profile012.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">User Segmentation</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/real-time.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;">Real-time Analytics</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/predictive-chart.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;" >Predictive Analytics</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a href="#" class="sidebar-link">
              <img src="../images/data-analysis.png" alt="" width="16px;" height="16px;"/><span class="hide-menu" style="margin-left: 5px;" >Mobile Analytics</span>
              </a>
            </li>
          </ul> -->
        </li>
</a>
              
            </ul>
          </nav>
          <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
      </aside>
      <!-- ============================================================== -->
      <!-- End Left Sidebar - style you can find in sidebar.scss  -->
      <!-- ============================================================== -->
	


     <style>
        .tab-content {
            margin-top: 0px;
            border: 1px solid #ddd; /* Add a border to the tab content */
            padding: 5px;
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
            color: #007bff; /* Active tab text color */
            background-color: #fff; /* Active tab background color */
            border-radius: 5px 5px 0 0; /* Keep rounded corners for the top of the active tab */
        }

        .tab-content .tab-pane.active {
            border: 0px solid transparent; /* Set border to transparent for the active tab content */
            border-top: 0; /* Remove top border for alignment with tabs */
        }

        .mdi {
            margin-right: 0.5rem;
        }
    </style>
	  
	  
	  
      
<?php 
include_once '../config.php';
$sql = "SELECT users.name, users.surname, news.title, news.data
FROM users
JOIN news ON users.LOGIN = news.users_LOGIN";
$result = $coni->query($sql);
if ($result) {
$row = $result->fetch_assoc();

		$t = $row['title'];
		$m = $row['data'];
		$by = $row['name'].' '.$row['surname'];


	
}
?>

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
    
    <script>
    document.getElementById('profilePicInput').addEventListener('change', function() {
    var file = this.files[0];
    if (file) {
        var formData = new FormData();
        formData.append('profilePic', file);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'processUserManagement', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                // Handle successful upload
                alert('uploaded successfully');
                location.reload();
            } else {
                // Handle upload error
                alert('Error uploading profile picture');
            }
        };
        xhr.send(formData);
    }
});
</script>
    </body>
</html>