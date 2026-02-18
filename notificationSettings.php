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
              <h4 class="page-title"><img src="../images/notification-bell.png" alt="" width="32px;" height="32px;"/>

              <span style="margin-left: 5px;" >  Platform Notification Triggers &  Configuration.</snap></h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                     System Auto Notifications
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
        <form id="Notification-profile-form" action="platformForms" method="post" class="mt-5">
            <input type="hidden" name="Notification_form_submitted" value="1">

            <div>


<!-- For Coordinator's Section -->
<h3>Notification Events</h3>
<section>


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
                        > All the Notifications Settings are Validated and Approved.</label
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

	 
	  
    var form = $("#Notification-profile-form");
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
            $("#Notification-profile-form").submit();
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