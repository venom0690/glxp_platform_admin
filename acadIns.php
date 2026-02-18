<!DOCTYPE html>
<html lang="en">

<?php
include_once '../config.php';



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


?>

<head>
<link
      href="../assets/libs/jquery-steps/jquery.steps.css"
      rel="stylesheet"
    />
    <link href="../assets/libs/jquery-steps/steps.css" rel="stylesheet" />
    <link href="../dist/css/style.min.css" rel="stylesheet" />
	 <link
      rel="stylesheet"
      type="text/css"
      href="../assets/libs/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css"
    />


<style>
   .card {
  
  border-radius: 29px;
}
.card-body {
 
  background-color:  #1f66d166;
  border-radius: 29px;
}
.wizard-content .wizard>.content {
background-color: #fff;
  border-radius: 25px;
}
.page-wrapper{
background-color:#fff;
}

.wizard-content .wizard>.steps>ul>li.current>a {
    background-color: #3843c9;
}

  .wizard-content .number {
      display: none; /* Hide the step numbers */
  }

  .actions ul {
      display: none; /* Hide the finish button */
  }

</style>


</head>
    
    <?php
// Check for success or informational message and display SweetAlert if exists
if (isset($_REQUEST['msg'])) {
    $successMessage = base64_decode(urldecode($_GET['msg']));
    echo '<script>
            document.addEventListener("DOMContentLoaded", function () {
                swal.fire("Successful!", "' . $successMessage . '", "success");
                // Remove the message from the URL without reloading the page
                var urlWithoutMsg = window.location.origin + window.location.pathname;
                history.replaceState({}, document.title, urlWithoutMsg);
            });
          </script>';
}

// Check for error message and display SweetAlert if exists
if (isset($_REQUEST['error'])) {
    $errorMessage = base64_decode(urldecode($_GET['error']));
    echo '<script>
            document.addEventListener("DOMContentLoaded", function () {
                swal.fire("Error!!", "' . $errorMessage . '", "error");
                // Remove the message from the URL without reloading the page
                var urlWithoutError = window.location.origin + window.location.pathname;
                history.replaceState({}, document.title, urlWithoutError);
            });
          </script>';
}
?>


      <!-- ============================================================== -->
      <!-- End Left Sidebar - style you can find in sidebar.scss  -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Page wrapper  -->
      <!-- ============================================================== -->
      <div class="page-wrapper">
         <div class="page-breadcrumb">
          <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
              <h4 class="page-title"><img src="../images/establishment.png" alt="" />&nbsp;  <span style="margin-left: 5px;" >Establish Platform Users - Institutes</snap></h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                    Client Onboarding 
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                Academic Institutes 
                    </li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div><br>
        <!-- ============================================================== -->
        <!-- End Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Container fluid  -->
        <!-- ============================================================== -->
        <div class="container-fluid">
          <!-- ============================================================== -->
          <!-- Start Page Content -->
          <!-- ============================================================== -->
          <div class="card">
            <div class="card-body wizard-content">
              
              <h6 class="card-subtitle"></h6>
              <form id="learner-profile-form" action="platformForms" method="post" class="mt-5" enctype="multipart/form-data">
			  <input type="hidden" name="instituteCreate" value="1">
			  <input type="hidden" name="uname" value="<?php echo $user_name; ?>">

                <div>
                  
				  <h3><img src="../images/faculty/assgn.png" alt=""> &nbsp;Onboard Institute</h3> 
<section>
   <div class="row">
        <div class="col-md-4 mt-3">
            <label for="instituteName"><h6><img src="../images/institue_name.png" alt="" /> Institute Name *</h6></label>
            <input id="instituteName" name="instituteName" placeholder="Descriptive name for the institute" type="text" class="form-control" required />
        </div>

        <div class="col-md-4 mt-3">
            <label for="instituteCode"><h6><img src="../images/institue_reg.png" alt="" /> Institute RegNo*</h6></label>
            <input id="instituteCode" name="instituteCode" type="text" placeholder="A unique identifier for the institute" class="form-control" required pattern="[A-Za-z0-9]{1,10}" title="Alphanumeric, max 10 characters" />
        </div>

        <div class="col-md-4 mt-3">
            <label for="instituteType"><h6><img src="../images/institue_type.png" alt="" /> Institute Type *</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="instituteType" name="instituteType" style="width: 100%; height: 36px" required>
                <option>Select category</option>
                <optgroup label="Academic">
                    <option value="univAffiliated">University Affiliated</option>
                    <option value="autonomous">Autonomous</option>
                </optgroup>
                <optgroup label="Training Institute">
                    <option value="trainingCentre">Training Centre</option>
                    <option value="coachingCentre">Coaching/Tuition Centre</option>
                </optgroup>
            </select>
        </div>
    </div>

 <div class="dropdown-divider"></div>

    <div class="row">
        <div class="col-md-4 mt-3">
            <label for="spocName"><h6><img src="../images/spoc.png" alt="" /> SPOC Name</h6></label>
            <input id="spocName" name="spocName" placeholder="Descriptive name for the SPOC" type="text" class="form-control" />
        </div>

        <div class="col-md-4 mt-3">
            <label for="spocMobile"><h6><img src="../images/mobile.png" alt="" /> SPOC Mobile</h6></label>
            <input id="spocMobile" name="spocMobile" type="tel" placeholder="Mobile number for the SPOC" class="form-control" pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number" />
        </div>

        <div class="col-md-4 mt-3">
            <label for="spocEmail"><h6><img src="../images/email.png" alt="" /> SPOC Email</h6></label>
            <input id="spocEmail" name="spocEmail" type="email" placeholder="Email for the SPOC" class="form-control" />
        </div>
    </div>

    <div class="dropdown-divider"></div>

    <div class="row">
        <div class="col-md-12 mt-3">
            <label for="programClassification"><h6><img src="../images/institue_program.png" alt="" /> Institutes' Program Offerings Classification*</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="programClassification" name="programClassification" style="width: 100%; height: 36px" required>
                <option>Select Classification</option>
                <option value="activeLearning">Active Learning (academic programs that involve direct participation and application of knowledge)</option>
                <option value="curatedPaths">Curated Paths (add-ons providing a guided and organized educational experience)</option>
                <option value="skillsBooster">Skills Booster (add-ons focused on enhancing specific skills and impactful skill development)</option>
                <option value="levelUpLearning">Level-Up Learning (add-ons gradual progression to advance and deepen their knowledge systematically)</option>
                <option value="crowdFavorites">Crowd Favorites (add-ons recommended by a community, reflecting popular and well-received educational choices)</option>
            </select>
        </div>
    </div>
	
	
    <div class="dropdown-divider"></div>

    <div class="row">
        <div class="col-md-12 mt-3">
            <label for="instituteDescription"><h6><img src="../images/institue_brif.png" alt="" /> Institute Brief Description *</h6></label>
            <textarea id="instituteDescription" name="instituteDescription" placeholder="Enter institute description" class="form-control" required></textarea>
        </div>
    </div>

    <div class="dropdown-divider"></div>
					   
				  <div class="row">
				  
 <div class="col-md-8">
            <label class="col-md-8 mt-3"><h6><img src="../images/institute_user.png" alt="" />  Institutes UserName(login credentials)</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="username" name="username" style="width: 90%; height: 36px" required>
                <option value="Select">Select</option>
                <optgroup label="Academic / Teaching / Training - Institute">
                    <option value="IA">Academic Institution</option>
                    <option value="TC">Training Centre</option>
                    <option value="CC">Coaching Centre</option>
                </optgroup>
            </select>
            <input type="hidden" id="generated-username" name="generated-username">
        </div>
		
						<script>
							document.getElementById('username').addEventListener('change', function () {
								var selectedOption = this.options[this.selectedIndex];
								var prefix = 'ins_';

								if (selectedOption.value !== 'Select') {
									// Generate a random number (for uniqueness)
									var randomNumber = Math.floor(Math.random() * 1000);
									var generatedUsername = prefix + selectedOption.value.replace(/\s+/g, '') + randomNumber;

									// Update the value of the hidden input to store the generated username
									document.getElementById('generated-username').value = generatedUsername;

									// Update the text content of the selected option to display the generated username
									selectedOption.textContent = selectedOption.value + ' (' + generatedUsername + ')';
								}
							});
						</script>

					 <div class="col-md-4">
            <label class="col-md-4 mt-3"><h6><img src="../images/institute_password.png" alt="" /> Password</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="password" name="password" style="width: 90%; height: 36px" required>
                <option>Select</option>
                <option value="geeQlxp@123">Default (amslxp@123)</option>
            </select>
        </div>
				</div>	

 
 
</section>
				  
				  
				  
<h3><img src="../images/alarm011.png" alt=""> &nbsp; Notification Settings</h3>
<section>
  <div class="row">
    	
  
    <p>A notification system involves identifying events or triggers within the platform that should result in notifications being sent to users. Configurable list of potential events and actions that could trigger notifications in a learning experience platform like GeeqLearn LXP:

    <!-- User Registration -->
    <div class="row">
        <div class="col-md-6">
            <label for="userRegistrationEvent">
                <h6><i class="mdi mdi-account-plus"></i> User Registration:   New user registration.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="userRegistrationAction" name="notificationActions[]" value="user_registration_notification" />
                <label class="form-check-label mb-0" for="userRegistrationAction">  Send a welcome notification to the new user.</label>
            </div>
        </div>
    </div>

    <!-- Course Enrollment -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="courseEnrollmentEvent">
                <h6><i class="mdi mdi-book-plus"></i> Course Enrollment:   User enrolls in a new course.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="courseEnrollmentAction" name="notificationActions[]" value="course_enrollment_notification" />
                <label class="form-check-label mb-0" for="courseEnrollmentAction">  Notify the user about successful enrollment and provide relevant course details.</label>
            </div>
        </div>
    </div>

    <!-- Assignment Submission -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="assignmentSubmissionEvent">
                <h6><i class="mdi mdi-file"></i> Assignment Submission:   User submits an assignment.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="assignmentSubmissionAction" name="notificationActions[]" value="assignment_submission_notification" />
                <label class="form-check-label mb-0" for="assignmentSubmissionAction">  Notify instructors for grading and provide acknowledgment to the user.</label>
            </div>
        </div>
    </div>

    <!-- Quiz Completion -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="quizCompletionEvent">
                <h6><i class="mdi mdi-file-check"></i> Quiz Completion:   User completes a quiz or assessment.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="quizCompletionAction" name="notificationActions[]" value="quiz_completion_notification" />
                <label class="form-check-label mb-0" for="quizCompletionAction">  Send quiz results and performance feedback to the user.</label>
            </div>
        </div>
    </div>

    <!-- New Content Availability -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="newContentAvailabilityEvent">
                <h6><i class="mdi mdi-library-plus"></i> New Content Availability:   New course content or learning resources added.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="newContentAvailabilityAction" name="notificationActions[]" value="new_content_availability_notification" />
                <label class="form-check-label mb-0" for="newContentAvailabilityAction">  Notify users about the availability of new content.</label>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="upcomingEventsEvent">
                <h6><i class="mdi mdi-alarm"></i> Upcoming Events:   Scheduled events or webinars.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="upcomingEventsAction" name="notificationActions[]" value="upcoming_events_notification" />
                <label class="form-check-label mb-0" for="upcomingEventsAction">  Send reminders to participants before the event starts.</label>
            </div>
        </div>
    </div>

    <!-- Announcements -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="announcementsEvent">
                <h6><i class="mdi mdi-phone"></i> Announcements:   Important announcements from instructors or administrators.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="announcementsAction" name="notificationActions[]" value="announcements_notification" />
                <label class="form-check-label mb-0" for="announcementsAction">  Notify relevant users about important updates.</label>
            </div>
        </div>
    </div>

    <!-- Discussion Forum Activity -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="discussionForumActivityEvent">
                <h6><i class="mdi mdi-comment"></i> Discussion Forum Activity:   New posts or replies in discussion forums.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="discussionForumActivityAction" name="notificationActions[]" value="discussion_forum_activity_notification" />
                <label class="form-check-label mb-0" for="discussionForumActivityAction">  Notify users about relevant discussions.</label>
            </div>
        </div>
    </div>

    <!-- Peer Interaction -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="peerInteractionEvent">
                <h6><i class="mdi mdi-account-multiple-plus"></i> Peer Inter    User receives a message or interacts with peers.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="peerInteractionAction" name="notificationActions[]" value="peer_interaction_notification" />
                <label class="form-check-label mb-0" for="peerInteractionAction">  Notify users about new messages or interactions within the platform.</label>
            </div>
        </div>
    </div>

    <!-- Instructor Feedback -->
    <div class="row mt-4">
        <div class="col-md-6">
            <label for="instructorFeedbackEvent">
                <h6><i class="mdi mdi-message-plus"></i> Instructor Feedback:   Instructors provide feedback on assignments or participation.</h6>
            </label>
        </div>
        <div class="col-md-6">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="instructorFeedbackAction" name="notificationActions[]" value="instructor_feedback_notification" />
                <label class="form-check-label mb-0" for="instructorFeedbackAction">  Notify users about instructor feedback.</label>
            </div>
        </div>
    </div>
  
  
 
 </div>
</section>

<h3><img src="../images/faculty/sub.png" alt=""> &nbsp; System Preference</h3>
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



<h3><img src="../images/customization_01.png" alt=""> &nbsp; Customization </h3>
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
            <label class="form-check-label mb-0" for="materialIcons"> Sneat Icons (Default).</label>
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




                  <h3><img src="../images/faculty/pub.png" alt=""> &nbsp;Establish Institute</h3>
                  <section>
                    <input
                      id="acceptTerms"
                      name="acceptTerms"
                      type="checkbox"
                      class="required"
                    />
                    <label for="acceptTerms"
                      >Institute User Provisioning - Enable & Establish.</label
                    >
                  </section>
                </div>
              </form>
            </div>
          </div>
							
							
							
							
							
                        </div>
                    </div>
                </div>
            </div><div><br><br><br></div>
        </section>
    </div>
    </div>
    <!-- ============================================================== -->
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/flot/0.8.3/jquery.flot.min.js"></script>

    <script src="../assets/libs/jquery-steps/build/jquery.steps.min.js"></script>
    <script src="../assets/libs/jquery-validation/dist/jquery.validate.min.js"></script>
	<script src="../assets/libs/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  


    <script>
    var form = $("#learner-profile-form");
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
            $("#learner-profile-form").submit();
        },
    });
</script>

<script>
$(document).ready(function() {
    // $('#validateOldPassword').click(function(e) {
      $('#oldPassword').blur(function() {
        var oldPassword = $('#oldPassword').val();
        if (!oldPassword) {
          $("#passwordValidationResult").html("");
          return;
        }
        var username = "<?php echo $stuuname; ?>"; // Use PHP to insert the username
        // Send the old password to the server for validation
        $.ajax({
            url: 'old_password_validate',
            type: 'POST',
            contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
            data: {
                password: oldPassword,
                username: username
            },
            success: function(response) {
                // Parse the response (assuming it's a boolean)
                var isValid = JSON.parse(response);
                if (isValid) {
                    $("#passwordValidationResult").html("Password is correct.").css("color", "green");
                } else {
                    $("#passwordValidationResult").html("Password is incorrect.").css("color", "red");
                }
            },
            error: function(xhr, status, error) {
                // Handle error
                $("#passwordValidationResult").html("Error validating password.").css("color", "red");
            }
        });
    });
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
	<script>
      

      /*colorpicker*/
      $(".demo").each(function () {
        
        $(this).minicolors({
          control: $(this).attr("data-control") || "hue",
          position: $(this).attr("data-position") || "bottom left",

          change: function (value, opacity) {
            if (!value) return;
            if (opacity) value += ", " + opacity;
            if (typeof console === "object") {
              console.log(value);
            }
          },
          theme: "bootstrap",
        });
      });
      /*datwpicker*/
      jQuery(".mydatepicker").datepicker();
      jQuery("#datepicker-autoclose").datepicker({
        autoclose: true,
        todayHighlight: true,
        todayHighlight: true,
      });
      var quill = new Quill("#editor", {
        theme: "snow",
      });
    </script>

  </body>
</html>
