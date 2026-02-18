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
              <h4 class="page-title"><img src="../images/id01.png" alt="" width="32px;" height="32px;"/>
              <span style="margin-left: 5px;" >   Identity & Access Management (User Roles & Permissions) Configuration.</span></h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                     Roles & Permissions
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
        <form id="userRole-profile-form" action="platformForms" method="post" class="mt-5" enctype="multipart/form-data">
            <input type="hidden" name="userRole_form_submitted" value="1">

            <div>

<!-- For Coordinator's Section -->
<h3>For Coordinator's</h3>
<section>
    <p>These permissions give coordinators/admins a comprehensive set of controls and access to manage both the courses and the overall functioning of the institute on the GeeqLearn LXP platform. It's essential to customize these permissions based on the specific features and requirements of the platform.
        <br><div class="dropdown-divider"></div><br>
        <div class="row">
            <div class="col-md-3">
                <label for="userManagementPermissions">
                    <h6><i class="mdi mdi-account-multiple"></i> User Management Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorCreateManageUsers" name="coordinatorPermissions[1][]" value="create_manage_users" />
                    <label class="form-check-label mb-0" for="coordinatorCreateManageUsers">Create and manage user accounts for instructors, students, and other coordinators/admins.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorEditUserDetails" name="coordinatorPermissions[1][]" value="edit_user_details" />
                    <label class="form-check-label mb-0" for="coordinatorEditUserDetails">Edit user details, including roles and permissions.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorDeleteUserAccounts" name="coordinatorPermissions[1][]" value="delete_user_accounts" />
                    <label class="form-check-label mb-0" for="coordinatorDeleteUserAccounts">Delete user accounts.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorResetPasswords" name="coordinatorPermissions[1][]" value="reset_passwords" />
                    <label class="form-check-label mb-0" for="coordinatorResetPasswords">Reset passwords and manage account access.</label>
                </div>
            </div>
        </div>

        <!-- Additional Permissions -->
        <br><div class="dropdown-divider"></div><br>

        <div class="row">
            <div class="col-md-3">
                <label for="courseManagementPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> Course Management Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorCreateManageCourses" name="coordinatorPermissions[1][]" value="create_manage_courses" />
                    <label class="form-check-label mb-0" for="coordinatorCreateManageCourses">Create and manage Courses accounts for active learning, curated learning, learning paths,....</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorEditCourseDetails" name="coordinatorPermissions[1][]" value="edit_course_details" />
                    <label class="form-check-label mb-0" for="coordinatorEditCourseDetails">Edit Course details, including content and learning artifacts.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorDeleteCourses" name="coordinatorPermissions[1][]" value="delete_courses" />
                    <label class="form-check-label mb-0" for="coordinatorDeleteCourses">Delete / Retire / Hide courses from the catalog.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorResetCourseAccess" name="coordinatorPermissions[1][]" value="reset_course_access" />
                    <label class="form-check-label mb-0" for="coordinatorResetCourseAccess">Reset course access, validity, subscription fees, ....</label>
                </div>
            </div>
        </div>

        <!-- Additional Permissions -->
        <br><div class="dropdown-divider"></div><br>

        <div class="row">
            <div class="col-md-3">
                <label for="overallPlatformPermissions">
                    <h6><i class="mdi mdi-laptop"></i> Overall Platform Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorEnrollStudents" name="coordinatorPermissions[1][]" value="enroll_students" />
                    <label class="form-check-label mb-0" for="coordinatorEnrollStudents">Enroll students in specific courses.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorAssignInstructors" name="coordinatorPermissions[1][]" value="assign_instructors" />
                    <label class="form-check-label mb-0" for="coordinatorAssignInstructors">Assign instructors to courses.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorCommunicateWithUsers" name="coordinatorPermissions[1][]" value="communicate_with_users" />
                    <label class="form-check-label mb-0" for="coordinatorCommunicateWithUsers">Communicate with users (students, instructors, and other coordinators/admins) within the platform.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorCreateQuizzes" name="coordinatorPermissions[1][]" value="create_quizzes" />
                    <label class="form-check-label mb-0" for="coordinatorCreateQuizzes">Create quizzes and assessments for courses and Review and grade assessments.</label>
                </div>

                <!-- Additional Permissions -->
                <br><div class="dropdown-divider"></div><br>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorTrackManageAttendance" name="coordinatorPermissions[1][]" value="track_manage_attendance" />
                    <label class="form-check-label mb-0" for="coordinatorTrackManageAttendance">Track and manage student attendance in courses.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorViewUploadResources" name="coordinatorPermissions[1][]" value="view_upload_resources" />
                    <label class="form-check-label mb-0" for="coordinatorViewUploadResources">View and upload learning resources for courses.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorCreateManageEvents" name="coordinatorPermissions[1][]" value="create_manage_events" />
                    <label class="form-check-label mb-0" for="coordinatorCreateManageEvents">Create and manage events related to courses and the institute.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorProvideSupport" name="coordinatorPermissions[1][]" value="provide_support" />
                    <label class="form-check-label mb-0" for="coordinatorProvideSupport">Provide support and resolve issues reported by users.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="coordinatorViewReports" name="coordinatorPermissions[1][]" value="view_reports" />
                    <label class="form-check-label mb-0" for="coordinatorViewReports">View reports on course performance, enrollment, and overall platform statistics.</label>
                </div>
            </div>
        </div>
</section>

	<!-- For Faculty's Section -->
<h3>For Faculty's</h3>
<section>
    <p>These functionalities enable faculty members to create an engaging and interactive learning experience for students on the GeeqLXP LXP platform. The specific features and permissions may vary based on the platform's subscription & engagement customization.
        <br><div class="dropdown-divider"></div><br>
        <div class="row">
            <div class="col-md-3">
                <label for="courseManagementPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> Course Management Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyCreateManageCourses" name="facultyPermissions[2][]" value="create_manage_courses" />
                    <label class="form-check-label mb-0" for="facultyCreateManageCourses">Create and manage Courses accounts for active learning, curated learning, learning paths,....</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyEditCourseDetails" name="facultyPermissions[2][]" value="edit_course_details" />
                    <label class="form-check-label mb-0" for="facultyEditCourseDetails">Edit Course details, including content and learning artifacts.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyDeleteCourses" name="facultyPermissions[2][]" value="delete_courses" />
                    <label class="form-check-label mb-0" for="facultyDeleteCourses">Delete / Retire / Hide assigned courses from the schedule.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyScheduleManageSessions" name="facultyPermissions[2][]" value="schedule_manage_sessions" />
                    <label class="form-check-label mb-0" for="facultyScheduleManageSessions">Schedule and manage course sessions & Edit course details, including descriptions and learning objectives.</label>
                </div>

                <!-- Additional Permissions -->
                <br><div class="dropdown-divider"></div><br>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyDevelopQuizzes" name="facultyPermissions[2][]" value="develop_quizzes" />
                    <label class="form-check-label mb-0" for="facultyDevelopQuizzes">Develop quizzes and assessments for courses & Set grading criteria.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyReviewGradeAssignments" name="facultyPermissions[2][]" value="review_grade_assignments" />
                    <label class="form-check-label mb-0" for="facultyReviewGradeAssignments">Review and grade assignments submitted by students & Provide feedback on assessment</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyViewUploadResources" name="facultyPermissions[2][]" value="view_upload_resources" />
                    <label class="form-check-label mb-0" for="facultyViewUploadResources">View and upload learning resources related to the courses.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyManageFinalGrades" name="facultyPermissions[2][]" value="manage_final_grades" />
                    <label class="form-check-label mb-0" for="facultyManageFinalGrades">Manage and submit final grades for students.</label>
                </div>

                <!-- Additional Permissions -->
                <br><div class="dropdown-divider"></div><br>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyCommunicateWithStudents" name="facultyPermissions[2][]" value="communicate_with_students" />
                    <label class="form-check-label mb-0" for="facultyCommunicateWithStudents">Communicate with students enrolled in courses. Respond to queries and provide support.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyCollaborateWithFaculty" name="facultyPermissions[2][]" value="collaborate_with_faculty" />
                    <label class="form-check-label mb-0" for="facultyCollaborateWithFaculty">Collaborate with other faculty members for course development. Participate in discussions and forums.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyCreateManageEvents" name="facultyPermissions[2][]" value="create_manage_events" />
                    <label class="form-check-label mb-0" for="facultyCreateManageEvents">Create and manage events related to courses. Provide support to students within assigned courses.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="facultyViewReports" name="facultyPermissions[2][]" value="view_reports" />
                    <label class="form-check-label mb-0" for="facultyViewReports">View reports on student performance and course analytics.</label>
                </div>
            </div>
        </div>

        <!-- Additional Permissions -->
        <br><div class="dropdown-divider"></div><br>

        <div class="row">
            <div class="col-md-12">
                <label for="gamificationPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> Gamification / Personalization / Learning Paths / Learning Augmentation / Content Curation / ..... Management Permissions: </h6>
                </label>
            </div>
        </div>
</section>


<!-- For Student's Section -->
<h3>For Student's</h3>
<section>
    <p>These functionalities empower students/learners to actively participate in the learning process, engage with course content, and track their progress on the GeeqLearn LXP platform. The actual permissions and features may vary based on the platform's subscription and engagements.
        <br><div class="dropdown-divider"></div><br>
        <div class="row">
            <div class="col-md-3">
                <label for="courseAccessPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> Course Access Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentAccessMaterials" name="studentPermissions[3][]" value="access_course_materials" />
                    <label class="form-check-label mb-0" for="studentAccessMaterials">Access course materials and resources.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentTrackProgress" name="studentPermissions[3][]" value="track_view_progress" />
                    <label class="form-check-label mb-0" for="studentTrackProgress">Track and view progress within enrolled courses. Access completion status and grades.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentSubmitAssignments" name="studentPermissions[3][]" value="submit_assignments" />
                    <label class="form-check-label mb-0" for="studentSubmitAssignments">Submit assignments and assessments. View feedback and grades for submitted work.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentViewMultimedia" name="studentPermissions[3][]" value="view_multimedia_content" />
                    <label class="form-check-label mb-0" for="studentViewMultimedia">View multimedia content, such as videos, presentations, and documents.</label>
                </div>

                <!-- Additional Permissions -->
                <br><div class="dropdown-divider"></div><br>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentParticipateQuizzes" name="studentPermissions[3][]" value="participate_in_quizzes" />
                    <label class="form-check-label mb-0" for="studentParticipateQuizzes">Participate in quizzes and exams. View quiz results and performance feedback.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentReceiveAnnouncements" name="studentPermissions[3][]" value="receive_announcements" />
                    <label class="form-check-label mb-0" for="studentReceiveAnnouncements">Receive and view announcements from instructors. Stay informed about important updates.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentProvideFeedback" name="studentPermissions[3][]" value="provide_feedback" />
                    <label class="form-check-label mb-0" for="studentProvideFeedback">Provide feedback on courses, instructors, and overall platform experience.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentViewGrades" name="studentPermissions[3][]" value="view_grades" />
                    <label class="form-check-label mb-0" for="studentViewGrades">View individual grades and overall course grades. Track academic performance.</label>
                </div>

                <!-- Additional Permissions -->
                <br><div class="dropdown-divider"></div><br>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentAttendVirtualClasses" name="studentPermissions[3][]" value="attend_virtual_classes" />
                    <label class="form-check-label mb-0" for="studentAttendVirtualClasses">Attend live virtual classes, webinars, or online tutorials. Interact with instructors and peers during virtual sessions.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentAccessLibraryResources" name="studentPermissions[3][]" value="access_library_resources" />
                    <label class="form-check-label mb-0" for="studentAccessLibraryResources">Access digital library resources relevant to coursework. Utilize external references and materials.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentAccessProfessionalDevelopment" name="studentPermissions[3][]" value="access_professional_development" />
                    <label class="form-check-label mb-0" for="studentAccessProfessionalDevelopment">Access optional professional development resources and courses. Explore additional learning opportunities.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="studentViewReports" name="studentPermissions[3][]" value="view_reports" />
                    <label class="form-check-label mb-0" for="studentViewReports">View reports on self-performance and course analytics.</label>
                </div>
            </div>
        </div>

        <!-- Additional Permissions -->
        <br><div class="dropdown-divider"></div><br>

        <div class="row">
            <div class="col-md-12">
                <label for="careerPathPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> CARRER PATHS / 360 Profiling / Gamification / Personalization / Learning Paths / Learning Augmentation / Content Curation / ..... Management Permissions: </h6>
                </label>
            </div>
        </div>
</section>


<!-- For Staff's Section -->
<h3>For Staff's</h3>
<section>
    <p>These functionalities empower administrative staff members to efficiently manage user accounts, institute information, and support services on the GeeqLearn LXP platform. The specific features and permissions may be adjusted based on the institute's needs subscription and the platform's customization.
        <br><div class="dropdown-divider"></div><br>
        <div class="row">
            <div class="col-md-3">
                <label for="staffPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> Institute & Support Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="staffUpdateInfo" name="staffPermissions[4][]" value="update_maintain_general_info" required/>
                    <label class="form-check-label mb-0" for="staffUpdateInfo">Update and maintain general institute information. Modify contact details, logos, and descriptions.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="staffUpdateSettings" name="staffPermissions[4][]" value="configure_update_settings" required/>
                    <label class="form-check-label mb-0" for="staffUpdateSettings">Configure and update general institute settings. Manage institutional information such as contact details.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="staffManageEvents" name="staffPermissions[4][]" value="create_manage_events" required/>
                    <label class="form-check-label mb-0" for="staffManageEvents">Create and manage events within the institute. Monitor event attendance.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="staffSupport" name="staffPermissions[4][]" value="provide_support" required/>
                    <label class="form-check-label mb-0" for="staffSupport">Provide support and resolve issues reported by users. Manage helpdesk queries.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="staffCommunicate" name="staffPermissions[4][]" value="communicate_with_users" required/>
                    <label class="form-check-label mb-0" for="staffCommunicate">Communicate with users, including students, faculty, and other staff members. Send announcements and important updates. </label>
                </div>
            </div>
        </div>
</section>

				
<!-- Resource Person Section -->
  <h3>Resource Person's</h3>
<section>
    <p>These functionalities empower resource persons to actively contribute to the learning community, share their expertise, and engage with learners on the GeeqLearn LXP platform. The specific features and permissions may be adjusted based on the platform's subscription and customization.
        <br><div class="dropdown-divider"></div><br>
        <div class="row">
            <div class="col-md-3">
                <label for="resourcePersonPermissions">
                    <h6><i class="mdi mdi-book-multiple"></i> Resource Persons' Permissions: </h6>
                </label>
            </div>

            <div class="col-md-9">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="resourcePersonContribute" name="resourcePersonPermissions[5][]" value="contribute_learning_resources" required/>
                    <label class="form-check-label mb-0" for="resourcePersonContribute">Contribute Learning Resources, Conduct Webinars and/or Guest Lectures.</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="resourcePersonModerate" name="resourcePersonPermissions[5][]" value="moderate_discussions" required/>
                    <label class="form-check-label mb-0" for="resourcePersonModerate">Moderate Discussions, Collaborate with Instructors, Provide Expert Feedback</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="resourcePersonGuide" name="resourcePersonPermissions[5][]" value="guide_learners" required/>
                    <label class="form-check-label mb-0" for="resourcePersonGuide">Guide learners during their learning journey as a mentor, on subscription.</label>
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
                        > We hereby confirm that the Identity & Access Management (User Role & Permissions) Settings are Validated and Approved .</label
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

	 
	  
    var form = $("#userRole-profile-form");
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
            $("#userRole-profile-form").submit();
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