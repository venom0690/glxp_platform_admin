<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';

$page="professor";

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
                    <h4 class="page-title"><img src="../images/establishment.png" alt="" />&nbsp;  <span style="margin-left: 5px;" >Establish Platform Users - Institutes</snap></h4>
                    <div class="ms-auto text-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="admin_dashboard.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Institutes Settings
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <!-- COURSE CONCERN -->
        <section id="course-concern" class="course-concern">
            <div class="container">
                <!-- Accordion Part -->
                <div class="col-md-12">
                    <div class="accordion" id="accordionCreateProgram">
                        <div class="card mb-0 border-top">
                            <div class="card-header" id="target">
                                <h5 class="mb-0">
                            <a class="collapsed d-flex align-items-center" data-toggle="collapse"
                                data-target="#collapseCreateProgram" aria-expanded="false" aria-controls="collapseCreateProgram">
                                <img src="../images/create-institute.png." alt="" />&nbsp;
                                <span>Create Institutes</span>
										<div class="ms-auto">
										<i class="me-1 mdi mdi-arrow-down-drop-circle-outline fs-4" aria-hidden="true"></i>
										</div>
                            </a>
                        </h5>
                            </div>
                            <div id="collapseCreateProgram" class="collapse" aria-labelledby="target" data-parent="#accordionCreateProgram">
                                <div class="card-body">
                                    <!-- Your form goes here -->
                                    <div class="row">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title">
            <img src="../images/Institutes-Onboarded.png" alt="" />&nbsp; Onboard Institute
				
            </h5>
                                                <p>For the onboarding process, it's essential to gather the necessary information to ensure a smooth setup and customization of the LMS platform according to the institute's needs.</p>

                                                <form id="instituteOnboardingForm" action="platformForms" method="post" onsubmit="return validateInsForm()">
                                                    <input type="hidden" name="institute_creation" value="1">
                                                    <input type="hidden" name="user_name" value="<?php echo $user_name; ?>">

                                                    <div class="row">
                                                        <div class="col-md-4 mt-3">
                                                            <label for="instituteName">
                                                                <h6><img src="../images/institue_name.png" alt="" /> Institute Name *</h6></label>
                                                            <input id="instituteName" name="instituteName" placeholder="Descriptive name for the institute" type="text" class="form-control" required />
                                                        </div>

                                                        <div class="col-md-4 mt-3">
                                                            <label for="instituteCode">
                                                                <h6><img src="../images/institue_reg.png" alt="" /> Institute RegNo*</h6></label>
                                                            <input id="instituteCode" name="instituteCode" type="text" placeholder="A unique identifier for the institute" class="form-control" required pattern="[A-Za-z0-9]{1,10}" title="Alphanumeric, max 10 characters" />
                                                        </div>

                                                        <div class="col-md-4 mt-3">
                                                            <label for="instituteType">
                                                                <h6><img src="../images/institue_type.png" alt="" /> Institute Type *</h6></label>
                                                            <select style=" border:0.5px solid grey" class="select2 form-select shadow-none" id="instituteType" name="instituteType" style="width: 100%; height: 36px" required>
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
                                                            <label for="spocName">
                                                                <h6><img src="../images/spoc.png" alt="" /> SPOC Name</h6></label>
                                                            <input id="spocName" name="spocName" placeholder="Descriptive name for the SPOC" type="text" class="form-control" />
                                                        </div>

                                                        <div class="col-md-4 mt-3">
                                                            <label for="spocMobile">
                                                                <h6><img src="../images/mobile.png" alt="" /> SPOC Mobile</h6></label>
                                                            <input id="spocMobile" name="spocMobile" type="tel" placeholder="Mobile number for the SPOC" class="form-control" pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number" />
                                                        </div>

                                                        <div class="col-md-4 mt-3">
                                                            <label for="spocEmail">
                                                                <h6><img src="../images/email.png" alt="" /> SPOC Email</h6></label>
                                                            <input id="spocEmail" name="spocEmail" type="email" placeholder="Email for the SPOC" class="form-control" />
                                                        </div>
                                                    </div>

                                                    <div class="dropdown-divider"></div>

                                                    <div class="row">
                                                        <div class="col-md-12 mt-3">
                                                            <label for="programClassification">
                                                                <h6><img src="../images/institue_program.png" alt="" /> Institutes' Program Offerings Classification*</h6></label>
                                                            <select style=" border:0.5px solid grey" class="select2 form-select shadow-none" id="programClassification" name="programClassification" style="width: 100%; height: 36px" required>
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
                                                            <label for="instituteDescription">
                                                                <h6><img src="../images/institue_brif.png" alt="" /> Institute Brief Description *</h6></label>
                                                            <textarea id="instituteDescription" name="instituteDescription" placeholder="Enter institute description" class="form-control" required></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="dropdown-divider"></div>

                                                    <div class="row">

                                                        <div class="col-md-8">
                                                            <label class="col-md-9 mt-3">
                                                                <h6><img src="../images/institute_user.png" alt="" />  Institutes UserName(login credentials)</h6></label>
                                                            <select style=" border:0.5px solid grey" class="select2 form-select shadow-none" id="username" name="username" style="width: 100%; height: 36px" required>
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
                                                            <label class="col-md-3 mt-3">
                                                                <h6><img src="../images/institute_password.png" alt="" /> Password</h6></label>
                                                            <select style=" border:0.5px solid grey" class="select2 form-select shadow-none" id="password" name="password" style="width: 100%; height: 36px" required>
                                                                <option>Select</option>
                                                                <option value="geeQlxp@123">Default (geeQlxp@123)</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="dropdown-divider"></div>

                                                    <div class="border-top">
                                                        <div class="card-body">
                                                            <button type="submit" name="instituteCreate" class="btn btn-primary"> <img src="../images/submit.png" alt="" />Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>



                                    <script>
                                        // Validation function
                                        function validateForm() {
                                            // Get form input values
                                            var instituteName = document.getElementById('instituteName').value;
                                            var instituteCode = document.getElementById('instituteCode').value;
                                            var instituteType = document.getElementById('instituteType').value;
                                            var spocMobile = document.getElementById('spocMobile').value;
                                            var spocEmail = document.getElementById('spocEmail').value;
                                            var programClassification = document.getElementById('programClassification').value;
                                            var instituteDescription = document.getElementById('instituteDescription').value;
                                            var username = document.getElementById('username').value;
                                    
                                            // Check if Institute Name is not empty
                                            if (instituteName.trim() === '') {
                                                alert('Please enter Institute Name.');
                                                return false;
                                            }
                                    
                                            // Check if Institute Code follows the specified pattern
                                            var instituteCodePattern = /^[A-Za-z0-9]{1,10}$/;
                                            if (!instituteCodePattern.test(instituteCode)) {
                                                alert('Please enter a valid Institute Code (Alphanumeric, max 10 characters).');
                                                return false;
                                            }
                                    
                                            // Check if Institute Type is selected
                                            if (instituteType === 'Select category') {
                                                alert('Please select Institute Type.');
                                                return false;
                                            }
                                    
                                            // Check if SPOC Mobile follows the specified pattern
                                            var spocMobilePattern = /^[0-9]{10}$/;
                                            if (spocMobile.trim() !== '' && !spocMobilePattern.test(spocMobile)) {
                                                alert('Please enter a valid 10-digit SPOC Mobile number.');
                                                return false;
                                            }
                                    
                                            // Check if SPOC Email is a valid email address
                                            var spocEmailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                            if (spocEmail.trim() !== '' && !spocEmailPattern.test(spocEmail)) {
                                                alert('Please enter a valid SPOC Email address.');
                                                return false;
                                            }
                                    
                                            // Check if Program Classification is selected
                                            if (programClassification === 'Select Classification') {
                                                alert('Please select Program Classification.');
                                                return false;
                                            }
                                    
                                            // Check if Institute Description is not empty
                                            if (instituteDescription.trim() === '') {
                                                alert('Please enter Institute Description.');
                                                return false;
                                            }
                                    
                                            // Check if Username is selected
                                            if (username === 'Select') {
                                                alert('Please select Username.');
                                                return false;
                                            }
                                    
                                            // You can add more custom validations here...
                                    
                                            // If all validations pass, return true to submit the form
                                            return true;
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <br>
            <div class="container">
                <!-- Tabular Display -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="accordion" id="accordionInst">
                            <div class="card mb-0 border-top">
                                <div class="card-header" id="targetInst">
                                    <h5 class="mb-0">
                            <a class="d-flex align-items-center" data-toggle="collapse"
                                data-target="#collapseInst" aria-expanded="false" aria-controls="collapseInst">
                                <img src="../images/institute.png" alt="" />&nbsp;
                                <span>Institutes Onboarded</span>
                                <div class="ms-auto">
                                    <i class="me-1 mdi mdi-arrow-down-drop-circle-outline fs-4" aria-hidden="true"></i>
                                </div>
                            </a>
                        </h5>
                                </div>
                                <div id="collapseInst" class="collapse show" aria-labelledby="targetInst" data-parent="#accordionInst">
                                    <div class="card-body">
                                        <!-- Your program list table goes here -->

                                        <?php
                            if ($result->num_rows > 0) { echo '<h5 class="mb-3"> List of Institutes on Platform</h5>';
                                echo ' <div class="table-responsive"> ' ;
                                echo '<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
                                        <thead style= "background-color: #f2f2f2;">
                                            <tr >
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-home"></i> Institute Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Institute Code</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-domain"></i> Institute Type</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> SPOC Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone"></i> SPOC Mobile</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Programs Offered</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> Ins.Admin Login</th>

                                            </tr>
                                        </thead>
                                        <tbody>';

                                while ($row = $result->fetch_assoc()) {
                                    echo '<tr>
                                            <td style="border: 1px solid #dee2e6;">' . $row['institute_name'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['institute_code'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . getInstituteTypeLabel($row['institute_type']) . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>

                                            <td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>

                                            <td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>

                                        </tr>';
                                }

                                echo '</tbody></table>';
                                echo '</div>';
                            } else {
                                echo '<h3> Institutes are yet to be onboarded.</h3>';
                            }
                            function getInstituteTypeLabel($instituteType) {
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

                            function getProgramTypeLabel($programType) {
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
                <!-- END Tabular Display -->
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

