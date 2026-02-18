<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';

$page="professor";
//include_once('stu_head_header.php');


$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once('platformAdminnav.php');
?> <head>
    
 <link
      href="../assets/libs/jquery-steps/jquery.steps.css"
      rel="stylesheet"
    />
    <link href="../assets/libs/jquery-steps/steps.css" rel="stylesheet" />
    <link href="../dist/css/style.min.css" rel="stylesheet" />
	 <link       rel="stylesheet"       type="text/css"       href="../assets/libs/select2/dist/css/select2.min.css"     />
</head>
<body>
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
              <h4 class="page-title"><img src="../images/background.png" alt="" width="32px;" height="32px;"/>
                Settings for Platform Customization.</h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                     System Customization
                    </li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div><br>
   <br>
   

    <!-- COURSE CONCERN -->
    <section id="course-concern" class="course-concern">
        <div class="container">
   
			  
			  
			  
	<!-- Analytics Cards  -->
          <!-- ============================================================== -->
          
		<div class="card">
    <div class="card-body wizard-content">
	
        <h6 class="card-subtitle"></h6>
        <form id="customization-profile-form" action="platformForms" method="post" class="mt-5">
            <input type="hidden" name="customization_form_submitted" value="1">

            <div>


<!-- For Coordinator's Section -->
<h3>Set Customization Options</h3>
<section>


    <p>This provides users with the flexibility to mix and match these elements to create a personalized experience. 
	Allows them to choose primary and accent colors, switch between light and dark modes, and select their preferred icon style and label appearance.
	The chosen themes and color schemes align with the overall branding and usability of the platform.
	
	 <!-- Color Schemes -->
<br><div class="dropdown-divider"></div><br>
<div class="row">
    <div class="col-md-6">
        <label for="colorSchemes">
            <h6><i class="mdi mdi-account-plus"></i> Color Schemes: Enable for Customization</h6>
        </label>
    </div>
    <div class="col-md-6">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="defaultColorScheme" name="colorSchemes[]" value="default" />
            <label class="form-check-label mb-0" for="defaultColorScheme"> Default (Blue).</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="lightColorScheme" name="colorSchemes[]" value="light" />
            <label class="form-check-label mb-0" for="lightColorScheme"> Light Mode.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="darkColorScheme" name="colorSchemes[]" value="dark" />
            <label class="form-check-label mb-0" for="darkColorScheme"> Dark Mode.</label>
        </div>
    </div>
</div>

<!-- Themes -->
<br><div class="dropdown-divider"></div><br>
<div class="row">
    <div class="col-md-6">
        <label for="themes">
            <h6><i class="mdi mdi-account-plus"></i> Themes: Enable for Customization</h6>
        </label>
    </div>
    <div class="col-md-6">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="minimalisticTheme" name="themes[]" value="minimalistic" />
            <label class="form-check-label mb-0" for="minimalisticTheme"> Minimalistic.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="materialDesignTheme" name="themes[]" value="materialDesign" />
            <label class="form-check-label mb-0" for="materialDesignTheme"> Material Design.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="flatDesignTheme" name="themes[]" value="flatDesign" />
            <label class="form-check-label mb-0" for="flatDesignTheme"> Flat Design.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="retroVintageTheme" name="themes[]" value="retroVintage" />
            <label class="form-check-label mb-0" for="retroVintageTheme"> Retro / Vintage.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="techInspiredTheme" name="themes[]" value="techInspired" />
            <label class="form-check-label mb-0" for="techInspiredTheme"> Tech-Inspired.</label>
        </div>
    </div>
</div>

<!-- Icons -->
<br><div class="dropdown-divider"></div><br>
<div class="row">
    <div class="col-md-6">
        <label for="icons">
            <h6><i class="mdi mdi-account-plus"></i> Icons: Enable for Customization</h6>
        </label>
    </div>
    <div class="col-md-6">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="materialIcons" name="icons[]" value="materialIcons" />
            <label class="form-check-label mb-0" for="materialIcons"> Material Icons (Default).</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="fontAwesomeIcons" name="icons[]" value="fontAwesomeIcons" />
            <label class="form-check-label mb-0" for="fontAwesomeIcons"> Font Awesome Icons.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="brandSpecificIcons" name="icons[]" value="brandSpecificIcons" />
            <label class="form-check-label mb-0" for="brandSpecificIcons"> Brand-specific Icons.</label>
        </div>
    </div>
</div>

<!-- Labels -->
<br><div class="dropdown-divider"></div><br>
<div class="row">
    <div class="col-md-6">
        <label for="labels">
            <h6><i class="mdi mdi-account-plus"></i> Labels: Enable for Customization</h6>
        </label>
    </div>
    <div class="col-md-6">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="classicLabels" name="labels[]" value="classicLabels" />
            <label class="form-check-label mb-0" for="classicLabels"> Classic.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="modernLabels" name="labels[]" value="modernLabels" />
            <label class="form-check-label mb-0" for="modernLabels"> Modern.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="professionalLabels" name="labels[]" value="professionalLabels" />
            <label class="form-check-label mb-0" for="professionalLabels"> Professional.</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="boldSubtleLabels" name="labels[]" value="boldSubtleLabels" />
            <label class="form-check-label mb-0" for="boldSubtleLabels"> Bold / Subtle.</label>
        </div>
    </div>
</div>

    
		
</section>





                <h3>Enable for Configure</h3>
                <section>
                    <input
                        id="acceptTerms"
                        name="acceptTerms"
                        type="checkbox"
                        class="required"
                        required />
                    <label for="acceptTerms"
                        > All the Customization Settings are Validated and Approved.</label
                    >
                </section>
            </div>
        </form>
    </div>
</div>

          <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
       
		
	
			
			  <div><p>
			  <br><br><br><br><br><br><br><br>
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
   
   <!-- All Jquery -->
    <!-- ============================================================== -->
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
    <script src="../assets/libs/jquery-steps/build/jquery.steps.min.js"></script>
    <script src="../assets/libs/jquery-validation/dist/jquery.validate.min.js"></script>
 
<script>

	 
	  
    var form = $("#customization-profile-form");
    form.validate({
        errorPlacement: function errorPlacement(error, element) {
            element.before(error);
        },
        rules: {
            confirmPassword: {
                equalTo: "#newPassword",
            },
            graduationYear2: {
                greaterThanGraduationYear1: "#graduationYear1",
            },
        },
        messages: {
            graduationYear2: {
                greaterThanGraduationYear1: "College graduation year must be greater than school graduation year.",
            },
        },
    });

    $.validator.addMethod("greaterThanGraduationYear1", function (value, element, params) {
        var graduationYear1 = $(params).val();
        return parseInt(value, 10) > parseInt(graduationYear1, 10);
    }, "College graduation year must be greater than school graduation year.");

    form.children("div").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        onStepChanging: function (event, currentIndex, newIndex) {
            form.validate().settings.ignore = ":disabled,:hidden";
            return form.valid();
        },
        onFinishing: function (event, currentIndex) {
            form.validate().settings.ignore = ":disabled";
            return form.valid();
        },
        onFinished: function (event, currentIndex) {
            // Manually submit the form to the specified action URL
            $("#customization-profile-form").submit();
        },
    });
	
	
</script>

</body>
</html>