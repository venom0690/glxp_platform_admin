<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';

$page="professor";
//include_once('stu_head_header.php');


$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once('platformAdminnav.php');
?> 
 <link
      href="../assets/libs/jquery-steps/jquery.steps.css"
      rel="stylesheet"
    />
    <link href="../assets/libs/jquery-steps/steps.css" rel="stylesheet" />
    <link href="../dist/css/style.min.css" rel="stylesheet" />
	 <link       rel="stylesheet"       type="text/css"       href="../assets/libs/select2/dist/css/select2.min.css"     />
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
              <h4 class="page-title"><img src="../images/computer_01.png" alt="" width="32px;" height="32px;"/>
              <span style="margin-left: 5px;" > System Preferences & Default Platform Configuration.</snap></h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                     Platform Defaults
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
        <form id="systemPref-profile-form" action="instituteForms" method="post" class="mt-5">
            <input type="hidden" name="systemPref_form_submitted" value="1">

            <div>

<!-- For Coordinator's Section -->
<h3> Platform Defaults'</h3>
<section>
    <p>These platform defaults aim to offer users a customizable and user-centric experience, allowing them to configure the platform to suit their individual needs and preferences in these key areas.


	
    <br><div class="dropdown-divider"></div><br>
    
    <div class="row">
        <div class="col-md-3">
            <label for="generalSettings">
                <h6><i class="mdi mdi-code-braces"></i> General Settings: </h6>
            </label>
        </div>

        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="language" name="language" style="width: 100%; height: 36px">
                <option>Select Language</option>
                <option value="English">English</option>
                <option value="Spanish">Spanish</option>
                <!-- Add more language options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="timezone" name="timezone" style="width: 100%; height: 36px">
                <option>Select Timezone</option>
                <option value="UTC">UTC</option>
                <option value="EST">EST</option>
                <!-- Add more timezone options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="dateTimeFormat" name="dateTimeFormat" style="width: 100%; height: 36px">
                <option>Select Date and Time Format</option>
                <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                <!-- Add more date and time format options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="defaultCurrency" name="defaultCurrency" style="width: 100%; height: 36px">
                <option>Select Default Currency</option>
				 <option value="INR">INR</option>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <!-- Add more currency options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>

    <div class="row">
        <div class="col-md-3">
            <label for="notificationPreferences">
                <h6><i class="mdi mdi-bell"></i> Notification Preferences: </h6>
            </label>
        </div>

        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="notificationSounds" name="notificationSounds" style="width: 100%; height: 36px">
                <option>Notification Sounds</option>
                <option value="Sound1">Sound1</option>
                <option value="Sound2">Sound2</option>
                <!-- Add more sound options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="notificationTypes" name="notificationTypes" style="width: 100%; height: 36px">
                <option>Notification Types</option>
                <option value="Email">Email</option>
                <option value="Push">Push</option>
                <!-- Add more notification type options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="frequencyNotifications" name="frequencyNotifications" style="width: 100%; height: 36px">
                <option>Frequency of Notifications</option>
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
                <!-- Add more frequency options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="notificationTiming" name="notificationTiming" style="width: 100%; height: 36px">
                <option>Notification Timing</option>
                <option value="Immediate">Immediate</option>
                <option value="Scheduled">Scheduled</option>
                <!-- Add more timing options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>

    <div class="row">
        <div class="col-md-3">
            <label for="securityPreferences">
                <h6><i class="mdi mdi-security"></i> Security Preferences: </h6>
            </label>
        </div>

        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="passwordRequirements" name="passwordRequirements" style="width: 100%; height: 36px">
                <option>Password Requirements</option>
                <option value="Strong">Strong</option>
                <option value="Moderate">Moderate</option>
                <!-- Add more password requirement options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="twoFactorAuthentication" name="twoFactorAuthentication" style="width: 100%; height: 36px">
                <option>Two-Factor Authentication</option>
                <option value="Enabled">Enabled</option>
                <option value="Disabled">Disabled</option>
                <!-- Add more options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="privacySettings" name="privacySettings" style="width: 100%; height: 36px">
                <option>Privacy Settings</option>
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
                <!-- Add more privacy setting options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="accountActivityMonitoring" name="accountActivityMonitoring" style="width: 100%; height: 36px">
                <option>Account Activity Monitoring</option>
                <option value="Enabled">Enabled</option>
                <option value="Disabled">Disabled</option>
                <!-- Add more options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>

    <div class="row">
        <div class="col-md-3">
            <label for="emailPreferences">
                <h6><i class="mdi mdi-email"></i> Email Preferences: </h6>
            </label>
        </div>

        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="emailNotifications" name="emailNotifications" style="width: 100%; height: 36px">
                <option>Email Notifications</option>
                <option value="Enabled">Enabled</option>
                <option value="Disabled">Disabled</option>
                <!-- Add more options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="emailSignature" name="emailSignature" style="width: 100%; height: 36px">
                <option>Email Signature</option>
                <option value="Formal">Formal</option>
                <option value="Informal">Informal</option>
                <!-- Add more email signature options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="defaultEmailClient" name="defaultEmailClient" style="width: 100%; height: 36px">
                <option>Default Email Client</option>
                <option value="Outlook">Outlook</option>
                <option value="Gmail">Gmail</option>
                <!-- Add more email client options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="emailFilteringRules" name="emailFilteringRules" style="width: 100%; height: 36px">
                <option>Email Filtering Rules</option>
                <option value="Strict">Strict</option>
                <option value="Moderate">Moderate</option>
                <!-- Add more email filtering rule options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>

    <div class="row">
        <div class="col-md-3">
            <label for="dataStoragePreferences">
                <h6><i class="mdi mdi-database"></i> Data and Storage Preferences: </h6>
            </label>
        </div>

        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="fileStorageLocation" name="fileStorageLocation" style="width: 100%; height: 36px">
                <option>Default File Storage Location</option>
                <option value="Local">Local</option>
                <option value="Cloud">Cloud</option>
                <!-- Add more file storage location options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="autoSaveOptions" name="autoSaveOptions" style="width: 100%; height: 36px">
                <option>Auto-Save Options</option>
                <option value="Frequent">Frequent</option>
                <option value="Occasional">Occasional</option>
                <!-- Add more auto-save options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="cacheSettings" name="cacheSettings" style="width: 100%; height: 36px">
                <option>Cache Settings</option>
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
                <!-- Add more cache setting options as needed -->
            </select>
        </div>
        
        <div class="col-md-2">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="versioningControl" name="versioningControl" style="width: 100%; height: 36px">
                <option>Versioning Control</option>
                <option value="Enabled">Enabled</option>
                <option value="Disabled">Disabled</option>
                <!-- Add more versioning control options as needed -->
            </select>
        </div>
    </div>
</section>

	

<!-- For Coordinator's Section -->
<h3> Customization & Integration Settings</h3>
<section>
 
    <p>These platform defaults aim to offer users a customizable and user-centric experience, allowing them to configure the platform to suit their individual needs and preferences in these key areas.</p>

    <br><div class="dropdown-divider"></div><br>

    <div class="row">
        <div class="col-md-4">
            <label for="accessibilityPreferences">
                <h6><i class="mdi mdi-wheelchair-accessibility"></i> Accessibility Preferences: </h6>
            </label>
        </div>

        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="accessibilityFeatures" name="accessibilityFeatures" style="width: 100%; height: 36px">
                <option>Select Accessibility Feature</option>
                <option value="screenReader">Screen Reader Support</option>
                <option value="highContrast">High Contrast Mode</option>
                <!-- Add more accessibility features as needed -->
            </select>
        </div>
        
        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="keyboardShortcuts" name="keyboardShortcuts" style="width: 100%; height: 36px">
                <option>Select Keyboard Shortcut Preference</option>
                <option value="enabled">Enabled</option>
                <option value="disabled">Disabled</option>
                <!-- Add more keyboard shortcut options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>
    
    <div class="row">
        <div class="col-md-4">
            <label for="collaborationPreferences">
                <h6><i class="mdi mdi-comment-account-outline"></i> Collaboration Preferences: </h6>
            </label>
        </div>

        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="communicationSettings" name="communicationSettings" style="width: 100%; height: 36px">
                <option>Select Communication Setting</option>
                <option value="chat">Chat</option>
                <option value="videoConferencing">Video Conferencing</option>
                <!-- Add more communication settings as needed -->
            </select>
        </div>
        
        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="collaborationTools" name="collaborationTools" style="width: 100%; height: 36px">
                <option>Select Collaboration Tool or Feature</option>
                <option value="tool1">Platform Chat</option>
                <option value="tool2">Platforms videoTool</option>
                <!-- Add more collaboration tool options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>
    
    <div class="row">
        <div class="col-md-4">
            <label for="updateAndMaintenancePreferences">
                <h6><i class="mdi mdi-update"></i> Update and Maintenance Preferences: </h6>
            </label>
        </div>

        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="automaticUpdates" name="automaticUpdates" style="width: 100%; height: 36px">
                <option>Select Update Preference</option>
                <option value="enableUpdates">Enable Automatic Updates</option>
                <option value="disableUpdates">Disable Automatic Updates</option>
                <!-- Add more update options as needed -->
            </select>
        </div>
        
        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="maintenanceWindowPreferences" name="maintenanceWindowPreferences" style="width: 100%; height: 36px">
                <option>Select Maintenance Window Preference</option>
                <option value="maintenanceWindow1">Daily at 00 Hrs</option>
                <option value="maintenanceWindow2">Weekly on Sunday at 00 Hrs</option>
                <!-- Add more maintenance window options as needed -->
            </select>
        </div>
    </div>

    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>
    
    <div class="row">
        <div class="col-md-4">
            <label for="integrationPreferences">
                <h6><i class="mdi mdi-arrange-bring-to-front"></i> Integration Preferences: </h6>
            </label>
        </div>

        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="apiSettings" name="apiSettings" style="width: 100%; height: 36px">
                <option>Select API Setting</option>
                <option value="Enable">Enable - Expose & Consume</option>
                <option value="Disable">Disbale</option>
                <!-- Add more API setting options as needed -->
            </select>
        </div>
        
        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="thirdPartyIntegrations" name="thirdPartyIntegrations" style="width: 100%; height: 36px">
                <option>Select Third-Party Integration</option>
                <option value="Enable">Enable</option>
                <option value="Disable">Disbale</option>
                <!-- Add more third-party integration options as needed -->
            </select>
        </div>
    </div>
    
    <!-- Additional Permissions -->
    <br><div class="dropdown-divider"></div><br>
    
    <div class="row">
        <div class="col-md-4">
            <label for="uiPreferences">
                <h6><i class="mdi mdi-vector-intersection"></i> User Interface Preferences: </h6>
            </label>
        </div>

        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="themes" name="themes" style="width: 100%; height: 36px">
                <option>Select Theme</option>
                 <option value="Enable">Enable</option>
                <option value="Disable">Disbale</option>
                <!-- Add more theme options as needed -->
            </select>
        </div>
        
        <div class="col-md-4">
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="layoutOptionsAndFonts" name="layoutOptionsAndFonts" style="width: 100%; height: 36px">
                <option>Select Layout Option or Font</option>
                <option value="Enable">Enable</option>
                <option value="Disable">Disbale</option>
                <!-- Add more layout option or font options as needed -->
            </select>
        </div>
    </div>

</section>




                <h3>Assign*Configure</h3>
                <section>
                    <input
                        id="acceptTerms"
                        name="acceptTerms"
                        type="checkbox"
                        class="required"
                        required />
                    <label for="acceptTerms"
                        > We hereby confirm that the System Preferences Settings are Validated and Approved .</label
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

	 
	  
    var form = $("#systemPref-profile-form");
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
            $("#systemPref-profile-form").submit();
        },
    });
	
	
</script>

<script>
function validateProfiles() {
  const linkedinProfile = document.getElementById('linkedinProfile').value;
  const instagramProfile = document.getElementById('instagramProfile').value;
  const facebookProfile = document.getElementById('facebookProfile').value;
  const twitterProfile = document.getElementById('twitterProfile').value;

  const linkedinRegex = /^https:\/\/www\.linkedin\.com\/in\/[a-zA-Z0-9-]+\/?$/;
  const instagramRegex = /^https:\/\/www\.instagram\.com\/[a-zA-Z0-9_]+\/?$/;
  const facebookRegex = /^https:\/\/www\.facebook\.com\/[a-zA-Z0-9.]+\/?$/;
  const twitterRegex = /^https:\/\/twitter\.com\/[a-zA-Z0-9_]+\/?$/;

  if (!linkedinRegex.test(linkedinProfile)) {
    alert('Please enter a valid LinkedIn URL');
    return false;
  }

  if (!instagramRegex.test(instagramProfile)) {
    alert('Please enter a valid Instagram URL');
    return false;
  }

  if (!facebookRegex.test(facebookProfile)) {
    alert('Please enter a valid Facebook URL');
    return false;
  }

  if (!twitterRegex.test(twitterProfile)) {
    alert('Please enter a valid Twitter URL');
    return false;
  }

  return true; 
}
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('learner-profile-form');
    form.addEventListener('submit', function (event) {
      // Validate the form before submitting
      if (!validateprofile()) {
        // Prevent the form from submitting if validation fails
        event.preventDefault();
      }
      // If the form is valid, it will submit as usual
    });
  });
    </script>
	
</body>
</html>