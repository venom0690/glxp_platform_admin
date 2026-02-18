<?php 
include_once '../config.php';


$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['profile_form_submitted'])) {

  echo "fjdaflkdfjkldd";
  
  
    // General Profile data
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];
    $instituteCode = $_POST['instituteCode'];
    $instituteName = $_POST['instituteName'];
    $universityAffiliated = $_POST['universityAffiliated'];
    $aictUgcApproved = $_POST['aictUgcApproved'];
    $naacRanking = $_POST['naacRanking'];
    $address = $_POST['address'];
    $contactNumber = $_POST['contactNumber'];
    $email = $_POST['email'];
    $websiteURL = $_POST['websiteURL'];
	 $aboutUs = $_POST['desc'];

    // Social Profile data
    $linkedinProfile = $_POST['linkedinProfile'];
    $twitterProfile = $_POST['twitterProfile'];
    $facebookProfile = $_POST['facebookProfile'];
    $instagramProfile = $_POST['instagramProfile'];
	
	// user_name HIDDEN as login 
	$login = $_POST['user_name'];

    // Acceptance data
    $acceptTerms = isset($_POST['acceptTerms']) ? 1 : 0;

    // Upload Logo
    $targetDirectory = "uploads/";
    $targetFile = $targetDirectory . basename($_FILES["profilePhoto"]["name"]);

    move_uploaded_file($_FILES["profilePhoto"]["tmp_name"], $targetFile);

    // Insert data into the database (customize the SQL query based on your database structure)
    $sql = "INSERT INTO institute_profile_table (login, old_password, aboutUs, new_password, confirm_password, institute_code, institute_name, university_affiliated, aict_ugc_approved, naac_ranking, address, contact_number, email, website_url, linkedin_profile, twitter_profile, facebook_profile, instagram_profile, accept_terms, logo_path)
            VALUES ('$login', '$oldPassword', '$aboutUs', '$newPassword', '$confirmPassword', '$instituteCode', '$instituteName', '$universityAffiliated', '$aictUgcApproved', '$naacRanking', '$address', '$contactNumber', '$email', '$websiteURL', '$linkedinProfile', '$twitterProfile', '$facebookProfile', '$instagramProfile', '$acceptTerms', '$targetFile')";

    if ($coni->query($sql) === TRUE) {
        //echo "Data inserted successfully";
		header('Location: institute_dashboard');
		exit();
    } else {
        echo "Error: " . $sql . "<br>" . $coni->error;
    }

    // Close the database connection
    $coni->close();
}







///////////////////////////////// USER ROLE & PERMISSIONS //////////////////////////////
// Check if the userRole Permissions form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['userRole_form_submitted'])) {

    // Function to sanitize input data
    function sanitize_input($data)
    {
        if (is_array($data)) {
            return implode(', ', array_map('sanitize_input', $data));
        } else {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
    }


    // Array to store user roles and permissions
    $userRoles = array(
        'coordinator' => $_POST['coordinatorPermissions'],
        'faculty' => $_POST['facultyPermissions'],
        'student' => $_POST['studentPermissions'],
        'staff' => $_POST['staffPermissions'],
        'resource_person' => $_POST['resourcePersonPermissions']
    );

    // Iterate through each user role
    foreach ($userRoles as $role => $permissions) {
        if (!empty($permissions)) {
            // Sanitize input data
            $role = sanitize_input($role);

            // Insert data into user_roles_table
            $sqlUserRole = "INSERT INTO user_roles_table (role_name) VALUES ('$role')";

            if ($coni->query($sqlUserRole) === TRUE) {
                //echo "Data for $role inserted successfully into user_roles_table.<br>";
                $userRoleId = $coni->insert_id; // Get the last inserted ID for user_role

                // Sanitize permissions data
                $permissions = sanitize_input($permissions);

                // Insert data into permissions_table
                $sqlPermissions = "INSERT INTO permissions_table (user_role, permissions) VALUES ('$userRoleId', '$permissions')";

                if ($coni->query($sqlPermissions) === TRUE) {
                   // echo "Data for $role inserted successfully into permissions_table.<br>";
                } else {
                    echo "Error inserting data for $role in permissions_table: " . $coni->error . "<br>";
                }
            } else {
                echo "Error inserting data for $role in user_roles_table: " . $coni->error . "<br>";
            }
        }
    }
	header('Location: admin_dashboard');
	exit();

    // Close connection
    $coni->close();
}


// /////////////////////////////////  NOTIFICATIONS  Capture & Process ////////////////////////
// if (!empty($_POST['notificationActions'])) {
//     // Prepare and execute the SQL query
//     $stmt = $coni->prepare("INSERT INTO geeqnotifications (event, action) VALUES (?, ?)");

//     foreach ($_POST['notificationActions'] as $action) {
//         // Extract event from checkbox value
//         $event = substr($action, 0, strpos($action, '_notification'));

//         // Bind parameters and execute the query
//         $stmt->bind_param("ss", $event, $action);
//         if (!$stmt->execute()) {
//             // Display an error message if the execution fails
//             echo "Error: " . $stmt->error;
//             // Set the flag to false if any execution fails
//             $success = false;
//         } else {
//             // Set the flag to true if execution passes
//             $success = true;
//         }
//     }

//     // Close the statement
//     $stmt->close();

//     // Redirect after the foreach loop
//     if ($success) {
//         header('Location: notificationSettings');
//         exit();
//     }
// }




///////////////////////////////////////   SYSTEM PREFERENCES ////////////////////////////


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['systemPref_form_submitted'])) {

    // Function to sanitize user input
    function sanitizeInput($input)
    {
        return htmlspecialchars(strip_tags(trim($input)));
    }

    // Platform Defaults section
    $language = sanitizeInput($_POST['language']);
    $timezone = sanitizeInput($_POST['timezone']);
    $dateTimeFormat = sanitizeInput($_POST['dateTimeFormat']);
    $defaultCurrency = sanitizeInput($_POST['defaultCurrency']);

    // Notification Preferences section
    $notificationSounds = sanitizeInput($_POST['notificationSounds']);
    $notificationTypes = sanitizeInput($_POST['notificationTypes']);
    $frequencyNotifications = sanitizeInput($_POST['frequencyNotifications']);
    $notificationTiming = sanitizeInput($_POST['notificationTiming']);

    // Security Preferences section
    $passwordRequirements = sanitizeInput($_POST['passwordRequirements']);
    $twoFactorAuthentication = sanitizeInput($_POST['twoFactorAuthentication']);
    $privacySettings = sanitizeInput($_POST['privacySettings']);
    $accountActivityMonitoring = sanitizeInput($_POST['accountActivityMonitoring']);

    // Email Preferences section
    $emailNotifications = sanitizeInput($_POST['emailNotifications']);
    $emailSignature = sanitizeInput($_POST['emailSignature']);
    $defaultEmailClient = sanitizeInput($_POST['defaultEmailClient']);
    $emailFilteringRules = sanitizeInput($_POST['emailFilteringRules']);

    // Data and Storage Preferences section
    $fileStorageLocation = sanitizeInput($_POST['fileStorageLocation']);
    $autoSaveOptions = sanitizeInput($_POST['autoSaveOptions']);
    $cacheSettings = sanitizeInput($_POST['cacheSettings']);
    $versioningControl = sanitizeInput($_POST['versioningControl']);

    // Customization & Integration Settings section
    $accessibilityFeatures = sanitizeInput($_POST['accessibilityFeatures']);
    $keyboardShortcuts = sanitizeInput($_POST['keyboardShortcuts']);

    $communicationSettings = sanitizeInput($_POST['communicationSettings']);
    $collaborationTools = sanitizeInput($_POST['collaborationTools']);

    $automaticUpdates = sanitizeInput($_POST['automaticUpdates']);
    $maintenanceWindowPreferences = sanitizeInput($_POST['maintenanceWindowPreferences']);

    $apiSettings = sanitizeInput($_POST['apiSettings']);
    $thirdPartyIntegrations = sanitizeInput($_POST['thirdPartyIntegrations']);

    $themes = sanitizeInput($_POST['themes']);
    $layoutOptionsAndFonts = sanitizeInput($_POST['layoutOptionsAndFonts']);


    // Insert data into the database table
    $sql = "INSERT INTO platform_settings (language, timezone, dateTimeFormat, defaultCurrency, 
    notificationSounds, notificationTypes, frequencyNotifications, notificationTiming, 
    passwordRequirements, twoFactorAuthentication, privacySettings, accountActivityMonitoring, 
    emailNotifications, emailSignature, defaultEmailClient, emailFilteringRules, 
    fileStorageLocation, autoSaveOptions, cacheSettings, versioningControl, 
    accessibilityFeatures, keyboardShortcuts, 
    communicationSettings, collaborationTools, 
    automaticUpdates, maintenanceWindowPreferences, 
    apiSettings, thirdPartyIntegrations, 
    themes, layoutOptionsAndFonts)
    VALUES ('$language', '$timezone', '$dateTimeFormat', '$defaultCurrency', 
    '$notificationSounds', '$notificationTypes', '$frequencyNotifications', '$notificationTiming', 
    '$passwordRequirements', '$twoFactorAuthentication', '$privacySettings', '$accountActivityMonitoring', 
    '$emailNotifications', '$emailSignature', '$defaultEmailClient', '$emailFilteringRules', 
    '$fileStorageLocation', '$autoSaveOptions', '$cacheSettings', '$versioningControl', 
    '$accessibilityFeatures', '$keyboardShortcuts', 
    '$communicationSettings', '$collaborationTools', 
    '$automaticUpdates', '$maintenanceWindowPreferences', 
    '$apiSettings', '$thirdPartyIntegrations', 
    '$themes', '$layoutOptionsAndFonts')";

    if ($coni->query($sql) === TRUE) {
        echo "Record inserted successfully";
        
        // Redirect to institute_dashboard
        header('Location: institute_dashboard');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $coni->error;
    }

    // Close the database connection
    $coni->close();
}



///////////////////////////////  CUSTOMIZATION OPTIONS /////////////////////////////////////////////

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['customization_form_submitted'])) {

    // Function to sanitize input
    // function sanitizeInput($input) {
    //     return htmlspecialchars(strip_tags(trim($input)));
    // }

    // Check if the 'colorSchemes' field is set in the form data
    if (isset($_POST["colorSchemes"])) {
        $colorSchemes = implode(",", $_POST["colorSchemes"]);
    } else {
        $colorSchemes = "";
    }

    // Check if the 'themes' field is set in the form data
    if (isset($_POST["themes"])) {
        $themes = implode(",", $_POST["themes"]);
    } else {
        $themes = "";
    }

    // Check if the 'icons' field is set in the form data
    if (isset($_POST["icons"])) {
        $icons = implode(",", $_POST["icons"]);
    } else {
        $icons = "";
    }

    // Check if the 'labels' field is set in the form data
    if (isset($_POST["labels"])) {
        $labels = implode(",", $_POST["labels"]);
    } else {
        $labels = "";
    }

    // Sanitize the input
    $colorSchemes = sanitizeInput($colorSchemes);
    $themes = sanitizeInput($themes);
    $icons = sanitizeInput($icons);
    $labels = sanitizeInput($labels);

    // Prepare and execute the SQL query
    $stmt = $coni->prepare("INSERT INTO customization_settings (colorSchemes, themes, icons, labels) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $colorSchemes, $themes, $icons, $labels);

    if ($stmt->execute()) {
        // On successful insertion, redirect to institute_dashboard
        header('Location: institute_dashboard');
        exit();
    } else {
        // Error handling
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
	
// Close the connection
$coni->close();



}

///////////////////////////////////////  USERS CREATED BY INSTITUTE / CORPORATE  ////////////////////////////////


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_creation_submitted'])) {
    // Assuming you have sanitized your inputs, if not, please do so
    $userType = $_POST["userType"];
    $clientRole = $_POST["clientRole"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $username = $_POST["username"];
    $generatedUsername = $_POST["generated-username"];
    $password = $_POST["password"];
    $createdBy = $_POST["user_name"];

    // Fetch institute_code from institute_profile_table based on createdBy
    $fetchCodeStmt = $coni->prepare("SELECT institute_code FROM institute_profile_table WHERE login = ?");
    $fetchCodeStmt->bind_param("s", $createdBy);
    $fetchCodeStmt->execute();
    $fetchCodeResult = $fetchCodeStmt->get_result();

    if ($fetchCodeResult->num_rows > 0) {
        $row = $fetchCodeResult->fetch_assoc();
        $instituteCode = $row['institute_code'];

        // Use prepared statements to prevent SQL injection
        $stmt = $coni->prepare("INSERT INTO geequsers (userType, clientRole, fname, lname, email, mobile, username, generatedUsername, password, created_by, belongs_to) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $userType, $clientRole, $fname, $lname, $email, $mobile, $username, $generatedUsername, $password, $createdBy, $instituteCode);

        if ($stmt->execute()) {
            header('Location: institute_dashboard');
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        // Handle the case where institute_code is not found
        echo "Institute code not found for createdBy: " . $createdBy;
    }

    $fetchCodeStmt->close();
    
    // Close the connection
    $coni->close();
}



////////////////////////////////  PROGRAM CREATION & META DATA 
//////////////////////////
// Check if the PROGRAM form is submitted

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['program_creation'])) {
 
	//Institute ID 
	$insID = $_POST['insID'];
    // Retrieve form data
    $programName = $_POST['programName'];
    $programCode = $_POST['programCode'];
    $creditHours = $_POST['creditHours'];
    $degreeType = $_POST['degreeType'];
    $accrStat = $_POST['accreditation'];
    $programClassification = $_POST['programClassification'];
    $programDomain = $_POST['programDomain']; // Added programDomain
    $programDescription = $_POST['programDescription'];
    $programCoordinator = $_POST['programCoordinator'];

    // Additional fields
    $createdBy = $_POST['user_name']; // Assuming user_name is the session username
    $dateOfCreation = date('Y-m-d H:i:s'); // Current date and time
    $publishedStatus = 'pending'; // You can set the default status as needed
    $approval = 'pending'; // Assuming a default value for approval

    // SQL query to insert data into the table
    $sql = "INSERT INTO program_data (institute_id, programName, programCode, creditHours, degreeType, accrStat, programClassification, programDomain, programDescription, programCoordinator, created_by, date_of_creation, published_status, approval)
            VALUES ('$insID', '$programName', '$programCode', '$creditHours', '$degreeType', '$accrStat', '$programClassification', '$programDomain', '$programDescription', '$programCoordinator', '$createdBy', '$dateOfCreation', '$publishedStatus', '$approval')";

    // Execute the query
    if ($coni->query($sql) === TRUE) {
        //echo "Form data has been successfully submitted and stored in the database.";
		 header('Location: academicPrograms');
         exit();
    } else {
        echo "Error: " . $sql . "<br>" . $coni->error;
    }

    // Close the database connection
    $coni->close();
}







/////////////////////////////////////////////////////////////////////// platform Admin ----> Institute Creation 
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["instituteCreate"])) {
    
    // $created_by = isset($_POST['user_name']) ? $_POST['user_name'] : "Undefined";

    // Get form data
    $instituteName = isset($_POST['instituteName']) ? $_POST['instituteName'] : null;
    $instituteCode = isset($_POST['instituteCode']) ? $_POST['instituteCode'] : null;
    $instituteType = isset($_POST['instituteType']) ? $_POST['instituteType'] : null;
    $spocName = isset($_POST['spocName']) ? $_POST['spocName'] : null;
    $spocMobile = isset($_POST['spocMobile']) ? $_POST['spocMobile'] : null;
    $spocEmail = isset($_POST['spocEmail']) ? $_POST['spocEmail'] : '';
    $programClassification = isset($_POST['programClassification']) ? $_POST['programClassification'] : null;
    $instituteDescription = isset($_POST['instituteDescription']) ? $_POST['instituteDescription'] : null;
    $generatedUsername = isset($_POST['generated-username']) ? $_POST['generated-username'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    
    // Insert data into the ins_institute table
    $sqlInstitute = "INSERT INTO ins_institute (institute_id, institute_name, institute_code, institute_type, spoc_name, spoc_mobile, spoc_email, program_classification, institute_description, generated_username, password, created_at, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

    $stmtInstitute = $coni->prepare($sqlInstitute);
    $stmtInstitute->bind_param("ssssssssssss", $instituteCode, $instituteName, $instituteCode, $instituteType, $spocName, $spocMobile, $spocEmail, $programClassification, $instituteDescription, $generatedUsername, $password, $user_name);

        if ($stmtInstitute->execute()) {
            // Insert into ins_institute table successful
            
            // Insert data into geequsers table
            $userType = "InstituteAdmin";
            $clientRole = "Institute";
            
            $sqlGeeqUsers = "INSERT INTO geequsers (userType, clientRole, fname, email, mobile, generatedUsername, password, created_at, created_by, belongs_to) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";
            
            $stmtGeeqUsers = $coni->prepare($sqlGeeqUsers);
            $stmtGeeqUsers->bind_param("sssssssss", $userType, $clientRole, $spocName, $spocEmail, $spocMobile, $generatedUsername, $password, $user_name, $instituteCode);
            
            if ($stmtGeeqUsers->execute()) {
                // Insert into geequsers table successful
                //  header('Location: institute_dashboard');
                $insertion=true;
            } else {
                // Insert into geequsers table failed
                echo "Error creating user in geequsers: " . $stmtGeeqUsers->error;
            }
    
            // Close the prepared statement for geequsers
            $stmtGeeqUsers->close();
        } else {
            // Insert into ins_institute table failed
            echo "Error creating institute: " . $stmtInstitute->error;
         }
    
        // Close the prepared statements and database connection
        $stmtInstitute->close();
        // $coni->close();
    
// hjshk
    // Prepare and execute the SQL query
// Use the ternary operator to check if $_POST['instituteCode'] is set; if not, default to null
$instituteCode = isset($_POST['instituteCode']) ? $_POST['instituteCode'] : null;

$stmt = $coni->prepare("INSERT INTO geeqnotifications (event, action, insCode) VALUES (?, ?, ?)");

$success = false; // Initialize success flag as false

if (isset($_POST['notificationActions']) && is_array($_POST['notificationActions'])) {
    foreach ($_POST['notificationActions'] as $action) {
        // Extract event from checkbox value
        $event = substr($action, 0, strpos($action, '_notification'));

        // Bind parameters and execute the query
        $stmt->bind_param("sss", $event, $action, $instituteCode);
        if (!$stmt->execute()) {
            // Display an error message if the execution fails
            echo "Error: " . $stmt->error;
            // Break out of the loop if any execution fails
            $success = false;
            break; // Stop executing further if there's an error
        } else {
            // Set the flag to true if execution passes
            $success = true;
        }
    }
}

// Close the statement
// $stmt->close();

// Redirect after the foreach loop
if ($success) {
    // If redirection or further actions are needed, they can go here
    $notification = true;
    // Example redirection:
    // header('Location: institute_dashboard');
    // exit();
}

function sanitizeInput($key, $default = null) {
    // Check if the key exists in the $_POST array and sanitize the input if it does; otherwise, return $default
    return isset($_POST[$key]) ? htmlspecialchars(strip_tags(trim($_POST[$key]))) : $default;
}

    // Platform Defaults section
    $language = sanitizeInput($_POST['language']);
    $timezone = sanitizeInput($_POST['timezone']);
    $dateTimeFormat = sanitizeInput($_POST['dateTimeFormat']);
    $defaultCurrency = sanitizeInput($_POST['defaultCurrency']);

    // Notification Preferences section
    $notificationSounds = sanitizeInput($_POST['notificationSounds']);
    $notificationTypes = sanitizeInput($_POST['notificationTypes']);
    $frequencyNotifications = sanitizeInput($_POST['frequencyNotifications']);
    $notificationTiming = sanitizeInput($_POST['notificationTiming']);

    // Security Preferences section
    $passwordRequirements = sanitizeInput($_POST['passwordRequirements']);
    $twoFactorAuthentication = sanitizeInput($_POST['twoFactorAuthentication']);
    $privacySettings = sanitizeInput($_POST['privacySettings']);
    $accountActivityMonitoring = sanitizeInput($_POST['accountActivityMonitoring']);

    // Email Preferences section
    $emailNotifications = sanitizeInput($_POST['emailNotifications']);
    $emailSignature = sanitizeInput($_POST['emailSignature']);
    $defaultEmailClient = sanitizeInput($_POST['defaultEmailClient']);
    $emailFilteringRules = sanitizeInput($_POST['emailFilteringRules']);

    // Data and Storage Preferences section
    $fileStorageLocation = sanitizeInput($_POST['fileStorageLocation']);
    $autoSaveOptions = sanitizeInput($_POST['autoSaveOptions']);
    $cacheSettings = sanitizeInput($_POST['cacheSettings']);
    $versioningControl = sanitizeInput($_POST['versioningControl']);

 
    // Insert data into the database table
    $sql = "INSERT INTO platform_settings (language, timezone, dateTimeFormat, defaultCurrency, 
    notificationSounds, notificationTypes, frequencyNotifications, notificationTiming, 
    passwordRequirements, twoFactorAuthentication, privacySettings, accountActivityMonitoring, 
    emailNotifications, emailSignature, defaultEmailClient, emailFilteringRules, 
    fileStorageLocation, autoSaveOptions, cacheSettings, versioningControl, insCode)
    VALUES ('$language', '$timezone', '$dateTimeFormat', '$defaultCurrency', 
    '$notificationSounds', '$notificationTypes', '$frequencyNotifications', '$notificationTiming', 
    '$passwordRequirements', '$twoFactorAuthentication', '$privacySettings', '$accountActivityMonitoring', 
    '$emailNotifications', '$emailSignature', '$defaultEmailClient', '$emailFilteringRules', 
    '$fileStorageLocation', '$autoSaveOptions', '$cacheSettings', '$versioningControl', '$instituteCode')";

    if ($coni->query($sql) === TRUE) {
        // echo "Record inserted successfully";
        
        // Redirect to institute_dashboard
        // header('Location: institute_dashboard');
       $platform=true;
        // exit();
    } else {
        echo "Error: " . $sql . "<br>" . $coni->error;
    }

    // Close the database connection
    // $coni->close();


//custom settings
    // Check if the 'colorSchemes' field is set in the form data
    if (isset($_POST["colorSchemes"])) {
        $colorSchemes = implode(",", $_POST["colorSchemes"]);
    } else {
        $colorSchemes = "";
    }

    // Check if the 'themes' field is set in the form data
    if (isset($_POST["themes"])) {
        $themes = implode(",", $_POST["themes"]);
    } else {
        $themes = "";
    }

    // Check if the 'icons' field is set in the form data
    if (isset($_POST["icons"])) {
        $icons = implode(",", $_POST["icons"]);
    } else {
        $icons = "";
    }

    // Check if the 'labels' field is set in the form data
    if (isset($_POST["labels"])) {
        $labels = implode(",", $_POST["labels"]);
    } else {
        $labels = "";
    }
   
    // Custom settings with ternary operator and null handling
    $colorSchemes = isset($_POST["colorSchemes"]) ? sanitizeInput(implode(",", $_POST["colorSchemes"])) : null;
    $themes = isset($_POST["themes"]) ? sanitizeInput(implode(",", $_POST["themes"])) : null;
    $icons = isset($_POST["icons"]) ? sanitizeInput(implode(",", $_POST["icons"])) : null;
    $labels = isset($_POST["labels"]) ? sanitizeInput(implode(",", $_POST["labels"])) : null;
    

    // // Sanitize the input
    // $colorSchemes = sanitizeInput($colorSchemes);
    // $themes = sanitizeInput($themes);
    // $icons = sanitizeInput($icons);
    // $labels = sanitizeInput($labels);

    // Prepare and execute the SQL query
    $stmt = $coni->prepare("INSERT INTO customization_settings (colorSchemes, themes, icons, labels, insCode) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $colorSchemes, $themes, $icons, $labels, $instituteCode);
    if (($stmt->execute())) {
        // On successful insertion, redirect to institute_dashboard
        // header('Location: institute_dashboard');
    $custom=true;
        // exit();
    } else {
        // Error handling
        echo "Error: " . $stmt->error;
    }

    if(($insertion=true) && ($notification=true) && ($platform=true) && ($custom =true) ){
        header('Location: onboardedClients');
        exit();
    }else{

       header('Location:admin__dashboard?error=' . urlencode(base64_encode("Profile Form Is Incomplete.! Redo Please.")));
       
    }
    $coni->close();

}



/////////////////////////////// CORPORATE ACCOUNT 
///////  


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["corporateCreate"])) {
    
    // $created_by = $_POST['user_name'];
    // Get form data
    $instituteName = isset($_POST['instituteName']) ? $_POST['instituteName'] : null;
    $instituteCode = isset($_POST['instituteCode']) ? $_POST['instituteCode'] : null;
    $instituteType = isset($_POST['instituteType']) ? $_POST['instituteType'] : null;
    $spocName = isset($_POST['spocName']) ? $_POST['spocName'] : null;
    $spocMobile = isset($_POST['spocMobile']) ? $_POST['spocMobile'] : null;
    $spocEmail = isset($_POST['spocEmail']) ? $_POST['spocEmail'] : null;
    $programClassification = isset($_POST['programClassification']) ? $_POST['programClassification'] : null;
    $instituteDescription = isset($_POST['instituteDescription']) ? $_POST['instituteDescription'] : null;
    $generatedUsername = isset($_POST['generated-username']) ? $_POST['generated-username'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    

    // Insert data into the ins_corporate table
    $sqlCorporate = "INSERT INTO ins_corporate (corporate_id, corporate_name, corporate_code, corporate_type, spoc_name, spoc_mobile, spoc_email, program_classification, corporate_description, generated_username, password, created_at, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

    $stmtCorporate = $coni->prepare($sqlCorporate);
    $stmtCorporate->bind_param("ssssssssssss", $instituteCode, $instituteName, $instituteCode, $instituteType, $spocName, $spocMobile, $spocEmail, $programClassification, $instituteDescription, $generatedUsername, $password, $user_name);

    if ($stmtCorporate->execute()) {
        // Insert into ins_corporate table successful
        
        // Insert data into geequsers table
        $userType = "CorporateAdmin";
        $clientRole = "Corporate";
        
        $sqlGeeqUsers = "INSERT INTO geequsers (userType, clientRole, fname, email, mobile, generatedUsername, password, created_at, created_by, belongs_to) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";
        
        $stmtGeeqUsers = $coni->prepare($sqlGeeqUsers);
        $stmtGeeqUsers->bind_param("sssssssss", $userType, $clientRole, $spocName, $spocEmail, $spocMobile, $generatedUsername, $password, $user_name, $instituteCode);
        
        if ($stmtGeeqUsers->execute()) {
            // Insert into geequsers table successful
            // header('Location: corporateInstitution');
            // exit();
           $corinsertion= true;
        } else {
            // Insert into geequsers table failed
            echo "Error creating user in geequsers: " . $stmtGeeqUsers->error;
        }

        // Close the prepared statement for geequsers
        $stmtGeeqUsers->close();
    } else {
        // Insert into ins_corporate table failed
        echo "Error creating corporate: " . $stmtCorporate->error;
    }

    // Close the prepared statements and database connection
    $stmtCorporate->close();
   
// hjshk
    // Prepare and execute the SQL query
// Use the ternary operator to check if $_POST['instituteCode'] is set; if not, default to null
$instituteCode = isset($_POST['instituteCode']) ? $_POST['instituteCode'] : null;

$stmt = $coni->prepare("INSERT INTO geeqnotifications (event, action, insCode) VALUES (?, ?, ?)");

$success = false; // Initialize success flag as false

if (isset($_POST['notificationActions']) && is_array($_POST['notificationActions'])) {
    foreach ($_POST['notificationActions'] as $action) {
        // Extract event from checkbox value
        $event = substr($action, 0, strpos($action, '_notification'));

        // Bind parameters and execute the query
        $stmt->bind_param("sss", $event, $action, $instituteCode);
        if (!$stmt->execute()) {
            // Display an error message if the execution fails
            echo "Error: " . $stmt->error;
            // Break out of the loop if any execution fails
            $success = false;
            break; // Stop executing further if there's an error
        } else {
            // Set the flag to true if execution passes
            $success = true;
        }
    }
}
    // Close the statement
    $stmt->close();

    // Redirect after the foreach loop
    if ($success) {
        // header('Location: institute_dashboard');
    $notification=true;
        // exit();
    }



    function sanitizeInput($key, $default = null) {
        // Check if the key exists in the $_POST array and sanitize the input if it does; otherwise, return $default
        return isset($_POST[$key]) ? htmlspecialchars(strip_tags(trim($_POST[$key]))) : $default;
    }
    // Platform Defaults section
    $language = sanitizeInput($_POST['language']);
    $timezone = sanitizeInput($_POST['timezone']);
    $dateTimeFormat = sanitizeInput($_POST['dateTimeFormat']);
    $defaultCurrency = sanitizeInput($_POST['defaultCurrency']);

    // Notification Preferences section
    $notificationSounds = sanitizeInput($_POST['notificationSounds']);
    $notificationTypes = sanitizeInput($_POST['notificationTypes']);
    $frequencyNotifications = sanitizeInput($_POST['frequencyNotifications']);
    $notificationTiming = sanitizeInput($_POST['notificationTiming']);

    // Security Preferences section
    $passwordRequirements = sanitizeInput($_POST['passwordRequirements']);
    $twoFactorAuthentication = sanitizeInput($_POST['twoFactorAuthentication']);
    $privacySettings = sanitizeInput($_POST['privacySettings']);
    $accountActivityMonitoring = sanitizeInput($_POST['accountActivityMonitoring']);

    // Email Preferences section
    $emailNotifications = sanitizeInput($_POST['emailNotifications']);
    $emailSignature = sanitizeInput($_POST['emailSignature']);
    $defaultEmailClient = sanitizeInput($_POST['defaultEmailClient']);
    $emailFilteringRules = sanitizeInput($_POST['emailFilteringRules']);

    // Data and Storage Preferences section
    $fileStorageLocation = sanitizeInput($_POST['fileStorageLocation']);
    $autoSaveOptions = sanitizeInput($_POST['autoSaveOptions']);
    $cacheSettings = sanitizeInput($_POST['cacheSettings']);
    $versioningControl = sanitizeInput($_POST['versioningControl']);

 
    // Insert data into the database table
    $sql = "INSERT INTO platform_settings (language, timezone, dateTimeFormat, defaultCurrency, 
    notificationSounds, notificationTypes, frequencyNotifications, notificationTiming, 
    passwordRequirements, twoFactorAuthentication, privacySettings, accountActivityMonitoring, 
    emailNotifications, emailSignature, defaultEmailClient, emailFilteringRules, 
    fileStorageLocation, autoSaveOptions, cacheSettings, versioningControl, insCode)
    VALUES ('$language', '$timezone', '$dateTimeFormat', '$defaultCurrency', 
    '$notificationSounds', '$notificationTypes', '$frequencyNotifications', '$notificationTiming', 
    '$passwordRequirements', '$twoFactorAuthentication', '$privacySettings', '$accountActivityMonitoring', 
    '$emailNotifications', '$emailSignature', '$defaultEmailClient', '$emailFilteringRules', 
    '$fileStorageLocation', '$autoSaveOptions', '$cacheSettings', '$versioningControl', '$instituteCode')";

    if ($coni->query($sql) === TRUE) {
        // echo "Record inserted successfully";
        
        // Redirect to institute_dashboard
        // header('Location: institute_dashboard');
       $platform=true;
        // exit();
    } else {
        echo "Error: " . $sql . "<br>" . $coni->error;
    }

    // Close the database connection
    // $coni->close();


//custom settings
    // Check if the 'colorSchemes' field is set in the form data
    if (isset($_POST["colorSchemes"])) {
        $colorSchemes = implode(",", $_POST["colorSchemes"]);
    } else {
        $colorSchemes = "";
    }

    // Check if the 'themes' field is set in the form data
    if (isset($_POST["themes"])) {
        $themes = implode(",", $_POST["themes"]);
    } else {
        $themes = "";
    }

    // Check if the 'icons' field is set in the form data
    if (isset($_POST["icons"])) {
        $icons = implode(",", $_POST["icons"]);
    } else {
        $icons = "";
    }

    // Check if the 'labels' field is set in the form data
    if (isset($_POST["labels"])) {
        $labels = implode(",", $_POST["labels"]);
    } else {
        $labels = "";
    }

    // Custom settings with ternary operator and null handling
    $colorSchemes = isset($_POST["colorSchemes"]) ? sanitizeInput(implode(",", $_POST["colorSchemes"])) : null;
    $themes = isset($_POST["themes"]) ? sanitizeInput(implode(",", $_POST["themes"])) : null;
    $icons = isset($_POST["icons"]) ? sanitizeInput(implode(",", $_POST["icons"])) : null;
    $labels = isset($_POST["labels"]) ? sanitizeInput(implode(",", $_POST["labels"])) : null;
    

    // Prepare and execute the SQL query
    $stmt = $coni->prepare("INSERT INTO customization_settings (colorSchemes, themes, icons, labels, insCode) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $colorSchemes, $themes, $icons, $labels, $instituteCode);
    if (($stmt->execute())) {
        // On successful insertion, redirect to institute_dashboard
        // header('Location: institute_dashboard');
    $custom=true;
        // exit();
    } else {
        // Error handling
        echo "Error: " . $stmt->error;
    }

    if(($corinsertion=true) && ($notification=true) && ($platform=true) && ($custom =true) ){
        header('Location: onboardedClients');
        exit();
    }else{

       header('Location:admin_dashboard?error=' . urlencode(base64_encode("Profile Form Is Incomplete.! Redo Please.")));
       
    }
    $coni->close();

}








?>


