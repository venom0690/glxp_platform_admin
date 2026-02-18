<!DOCTYPE html>
<html lang="en">

<?php 
include_once '../config.php';

$page="professor";

$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


include_once('platformAdminnav.php');


// Query to extract data from ins_institute
$sql = "SELECT * FROM ins_corporate WHERE generated_username In(select generatedUsername from geequsers where created_by=? and RetiredStatus='NO')";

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
              <h4 class="page-title"><img src="../images/government.png" alt="" />&nbsp;  <span style="margin-left: 5px;" >Establish Platform Users - Corporate Instution</span></h4>
              <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                   Corporate Settings
                    </li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div><br>
   
   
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
                                <img src="../images/Corporate_Account.png" alt="" />&nbsp;
                                <span>Create Corporate Account</span>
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
            <img src="../images/Platform-Users-Ins.png" alt="" width="24px;" height="24px;" />&nbsp; Onboard Corporate Client
            </h5>
            <p>For the onboarding process, it's essential to gather the necessary information to ensure a smooth setup and customization of the LMS platform according to the corporate's needs.</p>

           <form id="corporateOnboardingForm" action="platformForms" method="post" onsubmit="return validateForm()">
    <input type="hidden" name="corporate_creation" value="1">
    <input type="hidden" name="user_name" value="<?php echo $user_name; ?>">

    <div class="row">
        <div class="col-md-4 mt-3">
            <label for="instituteName"><h6><img src="../images/institue_name.png" alt="" /> Business Name *</h6></label>
            <input id="instituteName" name="instituteName" placeholder="Descriptive name of business" type="text" class="form-control" required />
        </div>

        <div class="col-md-4 mt-3">
            <label for="instituteCode"><h6><img src="../images/institue_reg.png" alt="" />  Business RegNo *</h6></label>
            <input id="instituteCode" name="instituteCode" type="text" placeholder="A unique identifier for the business" class="form-control" required />
        </div>

        <div class="col-md-4 mt-3">
            <label for="instituteType"><h6><img src="../images/institue_type.png" alt="" /> Business Type *</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="instituteType" name="instituteType" style="width: 100%; height: 36px" required>
                <option value="Select category">Select category</option>
                <optgroup label="Corporate">
                    <option value="corporateHQ">Corporate Headquarters</option>
                    <option value="regionalOffice">Regional Office</option>
                </optgroup>
                <optgroup label="Services">
                    <option value="serviceProvider">Service Provider</option>
                </optgroup>
                <optgroup label="Manufacturing">
                    <option value="manufacturing">Manufacturing</option>
                </optgroup>
                <!-- Add more specific options as needed -->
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
            <input id="spocMobile" name="spocMobile" type="tel" placeholder="Mobile number for the SPOC" class="form-control" pattern="[0-9]{10}" />
        </div>

        <div class="col-md-4 mt-3">
            <label for="spocEmail"><h6><img src="../images/email.png" alt="" />  SPOC Email</h6></label>
            <input id="spocEmail" name="spocEmail" type="email" placeholder="Email for the SPOC" class="form-control" />
        </div>
    </div>

    <div class="dropdown-divider"></div>

    <div class="row">
        <div class="col-md-12 mt-3">
            <label for="programClassification"><h6><img src="../images/institue_program.png" alt="" /> Programs of Interest *</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="programClassification" name="programClassification" style="width: 100%; height: 36px" required>
                <option value="Select Classification">Select Classification</option>
                <option value="curatedPaths">Curated Paths (add-ons providing a guided and organized educational experience)</option>
                <option value="skillsBooster">Skills Booster (add-ons focused on enhancing specific skills and impactful skill development)</option>
                <option value="levelUpLearning">Level-Up Learning (add-ons gradual progression to advance and deepen their knowledge systematically)</option>
            </select>
        </div>
    </div>

    <div class="dropdown-divider"></div>

    <div class="row">
        <div class="col-md-12 mt-3">
            <label for="instituteDescription"><h6><img src="../images/institue_brif.png" alt="" /> Business Brief Description *</h6></label>
            <textarea id="instituteDescription" name="instituteDescription" placeholder="Enter brief corporate description" class="form-control" required></textarea>
        </div>
    </div>

    <div class="dropdown-divider"></div>

    <div class="row">
        <div class="col-md-8">
            <label class="col-md-9 mt-3"><h6><img src="../images/institute_user.png" alt="" /> Business UserName (login credentials) *</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="username" name="username" style="width: 100%; height: 36px" required>
                <option value="Select">Select</option>
                <optgroup label="Corporate / Services / Manufacturing">
                    <option value="cor">Corporate</option>
                    <option value="ser">Services</option>
                    <option value="man">Manufacturing</option>
                </optgroup>
            </select>
            <input type="hidden" id="generated-username" name="generated-username">
        </div>

        <script>
            document.getElementById('username').addEventListener('change', function () {
                var selectedOption = this.options[this.selectedIndex];
                var prefix = 'bus_';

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
            <label class="col-md-3 mt-3"><h6><img src="../images/institute_password.png" alt="" /> Password</h6></label>
            <select style=" border:0.5px solid grey"class="select2 form-select shadow-none" id="password" name="password" style="width: 100%; height: 36px">
                <option>Select</option>
                <option value="geeQlxp@123">Default (geeQlxp@123)</option>
            </select>
        </div>
    </div>

    <div class="dropdown-divider"></div>

    <div class="border-top">
        <div class="card-body">
            <button type="submit" name="corporateCreate" class="btn btn-primary"><img src="../images/submit.png" alt="" /> Submit</button>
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
            alert('Please enter Business Name.');
            return false;
        }

        // Check if Institute Code follows the specified pattern
        var instituteCodePattern = /^[A-Za-z0-9]{1,10}$/;
        if (!instituteCodePattern.test(instituteCode)) {
            alert('Please enter a valid Business RegNo (Alphanumeric, max 10 characters).');
            return false;
        }

        // Check if Institute Type is selected
        if (instituteType === 'Select category') {
            alert('Please select Business Type.');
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
            alert('Please select Programs of Interest.');
            return false;
        }

        // Check if Institute Description is not empty
        if (instituteDescription.trim() === '') {
            alert('Please enter Business Brief Description.');
            return false;
        }

        // Check if Username is selected
        if (username === 'Select') {
            alert('Please select Business UserName.');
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
            <div class="accordion" id="accordionCorp">
                <div class="card mb-0 border-top">
                    <div class="card-header" id="targetCorp">
                        <h5 class="mb-0">
                            <a class="d-flex align-items-center" data-toggle="collapse"
                                data-target="#collapseCorp" aria-expanded="false" aria-controls="collapseCorp">
                                <img src="../images/corporate.png" alt="" />&nbsp;
                                <span>Corporates Onboarded</span>
                                <div class="ms-auto">
                                    <i class="me-1 mdi mdi-arrow-down-drop-circle-outline fs-4" aria-hidden="true"></i>
                                </div>
                            </a>
                        </h5>
                    </div>
                    <div id="collapseCorp" class="collapse show" aria-labelledby="targetCorp" data-parent="#accordionCorp">
                        <div class="card-body">
                            <!-- Your program list table goes here -->
                           
                            <?php
                            if ($result->num_rows > 0) { echo ' <h5 class="mb-3"> <img src="../images/list_co.png" alt="" /> List of Corporate Accounts on Platform</h5>';
                                echo ' <div class="table-responsive">  ';
                                echo '<table class="table" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
                                        <thead style= "background-color: #f2f2f2;">
                                            <tr>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/institue_name.png" alt="" />  Business Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/institue_reg.png" alt="" /> Business Code</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/institue_type.png" alt="" /> Business Type</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/spoc.png" alt="" /> SPOC Name</th>
                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/mobile.png" alt="" /> SPOC Mobile</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/institue_program.png" alt="" /> Programs Interested</th>

                                                <th style="border: 1px solid #dee2e6; text-align: center;"><img src="../images/institute_user.png" alt="" />Ins.Admin Login</th>

                                            </tr>
                                        </thead>
                                        <tbody>';

                                while ($row = $result->fetch_assoc()) {
                                    echo '<tr>
                                            <td style="border: 1px solid #dee2e6;">' . $row['corporate_name'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['corporate_code'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . getInstituteTypeLabel($row['corporate_type']) . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['spoc_name'] . '</td>
                                            <td style="border: 1px solid #dee2e6;">' . $row['spoc_mobile'] . '</td>

                                            <td style="border: 1px solid #dee2e6;">' . getProgramTypeLabel($row['program_classification']) . '</td>

                                            <td style="border: 1px solid #dee2e6;">' . $row['generated_username'] . '</td>

                                        </tr>';
                                }

                                echo '</tbody></table>';
                                echo '</div>';
                            } else {
                                echo '<h3> Corporates are yet to be onboarded.</h3>';
                            }
                            function getInstituteTypeLabel($corporateType) {
                                switch ($corporateType) {
                                    case 'autonomous':
                                    case 'univAffiliated':
                                        return 'Academic';
                                    case 'trainingCentre':
                                        return 'Training Centre';
                                    case 'coachingCentre':
                                        return 'Coaching Centre';
                                    default:
                                        return $corporateType;
                                }
                            }

                            function getProgramTypeLabel($programType1) {
                                switch ($programType1) {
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
                                        return $programType1;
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

