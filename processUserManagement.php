<?php 
include_once '../config.php';


$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name

if (isset($_FILES['profilePic']) && isset($_FILES['profilePic']['error']) && $_FILES['profilePic']['error'] === UPLOAD_ERR_OK) {

    $tmp_name = $_FILES['profilePic']['tmp_name'];
    $name = $_FILES['profilePic']['name'];
    $upload_dir = '../uploads_pp/'; // Directory to store uploaded profile pictures
    $profilePicSize = $_FILES["profilePic"]["size"];
    $profilePicError = $_FILES["profilePic"]["error"];
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    if (move_uploaded_file($tmp_name, $upload_dir . DIRECTORY_SEPARATOR . $name)) {
        // File uploaded successfully
        // Store the file path or name in the database and update the user's profile picture
       
        // Update the profile picture path in the database
        $profilePicPath = $upload_dir . DIRECTORY_SEPARATOR . $name;
        $query = "UPDATE `geequsers` SET `profilePic` ='$name' WHERE `generatedUsername` = '$user_name'";
        if (mysqli_query($coni, $query)) {
            echo "Profile picture uploaded successfully";
            echo '<script>window.location.href = window.location.href.split("#")[0];</script>'; // Remove the hash fragment and reload
        } else {
            echo "Error updating profile picture: " . mysqli_error($coni);
        }
        
        mysqli_close($coni);
    } else {
        // Error moving uploaded file
        echo "Error uploading profile picture";
    }
} elseif (isset($_FILES['profilePic']) && isset($_FILES['profilePic']['error'])) {
    // File upload error
    echo "Error: " . $_FILES['profilePic']['error'];
} else {
    // Handle the case where $_FILES['profilePic'] is not set
    echo "Error: No profile picture uploaded";
}


// Check if the form is submitted

// Check if the form is submitted and the institute_edit parameter exists
if (isset($_POST['institute_edit'])) {
    // Retrieve the edited institute's ID
    $id = $_POST['institute_edit'];
    
    // Retrieve the new login and password values from the form
    $newLogin = $_POST['login5'];
    $newPassword = $_POST['password5'];
    
    // Assuming $coni is your database connection
    // Update the ins_institute table
    $sql1 = "UPDATE ins_institute SET password = ? WHERE generated_username = ?";
    $stmt1 = $coni->prepare($sql1);
    $stmt1->bind_param("ss", $newPassword, $newLogin);
    
    // Execute the update query for ins_institute
    if ($stmt1->execute()) {
        // If update is successful for ins_institute, proceed to update geequsers
        $sql2 = "UPDATE geequsers SET password = ? WHERE generatedUsername = ?";
        $stmt2 = $coni->prepare($sql2);
        $stmt2->bind_param("ss", $newPassword, $newLogin);
        
        // Execute the update query for geequsers
        if ($stmt2->execute()) {
            // If update is successful for geequsers, redirect back to the page with a success message
            header("Location: editUsers.php?status=success");
            exit;
        } else {
            // If update fails for geequsers, redirect back to the page with an error message
            header("Location: editUsers.php?status=error");
            exit;
        }
    } else {
        // If update fails for ins_institute, redirect back to the page with an error message
        header("Location: editUsers.php?status=error");
        exit;
    }
}


/////CORPORATE///////////
// Check if the form is submitted and the corporate_edit parameter exists
if (isset($_POST['corporate_edit'])) {
    // Retrieve the edited corporate's login
    $login = $_POST['login6'];
    
    // Retrieve the new login and password values from the form
    $newPassword = $_POST['password6'];

    // Assuming $coni is your database connection
    // Update the ins_corporate table
    $sql1 = "UPDATE ins_corporate SET password = ? WHERE generated_username = ?";
    $stmt1 = $coni->prepare($sql1);
    $stmt1->bind_param("ss", $newPassword, $login);
    
    // Execute the update query for ins_corporate
    if ($stmt1->execute()) {
        // If update is successful for ins_corporate, proceed to update geequsers
        $sql2 = "UPDATE geequsers SET password = ? WHERE generated_username = ?";
        $stmt2 = $coni->prepare($sql2);
        $stmt2->bind_param("ss", $newPassword, $login);
        
        // Execute the update query for geequsers
        if ($stmt2->execute()) {
            // If update is successful for geequsers, redirect back to the page with a success message
            header("Location: editUsers.php?status=success");
            exit;
        } else {
            // If update fails for geequsers, redirect back to the page with an error message
            header("Location: editUsers.php?status=error");
            exit;
        }
    } else {
        // If update fails for ins_corporate, redirect back to the page with an error message
        header("Location: editUsers.php?status=error");
        exit;
    }
}








// RETIRE CORPORATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['corporate_codes'])) {
    // Sanitize the array of corporate codes
    $corporate_codes = array_map(function($code) use ($coni) {
        return mysqli_real_escape_string($coni, $code);
    }, $_POST['corporate_codes']);
    
    // Convert array of corporate codes into a comma-separated string for SQL query
    $corporate_codes_str = "'" . implode("','", $corporate_codes) . "'";
    
    // Update the retiredStatus to 'Yes' for the selected corporate codes in geequsers table
    $retire_query = "UPDATE geequsers SET RetiredStatus = 'Yes' , RetiredDate = CURDATE() WHERE belongs_to IN ($corporate_codes_str)";
    
    // Execute the update query
    $result = mysqli_query($coni, $retire_query);

    // Check if update was successful
    if ($result) {
        // Redirect back to the page where the form was submitted
        header("Location: retireUsers.php?status=success");
        exit();
    } else {
        // Error: Handle the error scenario
        header("Location: retireUsers.php?status=error");
    }
} else {
    // Error: No corporate codes provided, handle the error scenario
    echo "No corporate codes selected for retirement.";
}




/////////////////RETIRE INSTITUTE///////////////


// Check if form is submitted and institute codes are provided
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['institute_codes'])) {
    // Sanitize the array of institute codes
    $institute_codes = array_map(function($code) use ($coni) {
        return mysqli_real_escape_string($coni, $code);
    }, $_POST['institute_codes']);
    
    // Convert array of institute codes into a comma-separated string for SQL query
    $institute_codes_str = "'" . implode("','", $institute_codes) . "'";
    
    // Update the retiredStatus to 'Yes' for the selected institute codes in geequsers table
    $update_query = "UPDATE geequsers SET RetiredStatus = 'Yes', RetiredDate = CURDATE() WHERE belongs_to IN ($institute_codes_str)";
    
    // Execute the update query
    $result = mysqli_query($coni, $update_query);

    // Check if update was successful
    if ($result) {
        // Redirect back to the page where the form was submitted
        header("Location: retireUsers.php?status=success");
        exit();
    } else {
        // Error: Handle the error scenario
        header("Location: retireUsers.php?status=error");
    }
} else {
    // Error: No institute codes provided, handle the error scenario
    echo "No institute codes selected for retirement.";
}



/////////////////////RETRIEVING uSERS////

// Check if form is submitted and coordinator IDs are provided
// / Check if form is submitted and coordinator IDs are provided
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rID'])) {
    // Sanitize the array of user IDs
    $rID_ids = array_map('intval', $_POST['rID']);
    
    // Convert array of user IDs into a comma-separated string for SQL query
    $rID_ids_str = implode(', ', $rID_ids);
    
    // Update retired users in the database based on provided IDs
    $sqlRetireUsers = "UPDATE geequsers AS target
    JOIN (SELECT belongs_to
          FROM geequsers
          WHERE id IN ($rID_ids_str)) AS source
    ON target.belongs_to = source.belongs_to
    SET target.RetiredStatus = 'NO', 
        target.RetiredDate = CURDATE()
    ";
    $resultRetireUsers = mysqli_query($coni, $sqlRetireUsers);
    
    // Check if the query was successful
    if ($resultRetireUsers) {
        
        // Redirect back to the page where users were listed
         header("Location: retireUsers.php?status=success");
        exit();
    } else {
        echo "Error: Unable to retrieve retired users.";
    }
} else {
    echo "No user IDs selected for retirement.";
}

?>


