   

<?php 
include_once '../config.php';

$page = "professor";

$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name


function fetchData($user_name, $coni) {
    // SQL query
$sql = "(SELECT courselabs.CourseID, COUNT(*) AS LabCount, geeqfaculty.name AS Creators, MAX(courselabs.DueDate) AS DueDate
FROM courselabs 
JOIN geeqfaculty ON courselabs.FacultyID = geeqfaculty.email
GROUP BY courselabs.CourseID, geeqfaculty.name
)";

// Prepare the SQL statement
$stmt = $coni->prepare($sql);

// Bind parameters
// $stmt->bind_param("ss", $user_name, $user_name);	
	
// Execute the query
$stmt->execute();
// Get the result set

return $stmt->get_result();
 // Returns the result set from the query

}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["format"])) {
    $format = $_POST["format"];
    $data=fetchData($user_name,$coni);
    switch ($format) {
        case 'xls':
            downloadXLS($data);
            break;
        case 'pdf':
            downloadPDF($data);
            break;
        case 'lrs':
            downloadLRS($data);
            break;
        default:
            // Invalid format
            break;
    }
}

// Function to generate and download report in PDF format
function downloadPDF($data)
 {

    require_once('../TCPDF-main/tcpdf.php');

    // $data = fetchData($user_name, $coni);

    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 10);

    //  Get the current page number
$pageNumber = $pdf->getPage();

// Get the total number of pages
$totalPages = $pdf->getNumPages();
    // Add current date and time to the header
    $currentDateTime = date('Y-m-d H:i:s');
    $pdf->SetY(2); // Move to 15 units from bottom
    $pdf->Cell(0, 10, 'Downloaded on: ' . $currentDateTime, 0, 1, 'R'); // Align text to the right


    // Define the HTML for the table
    $html = '<h1>List of Labs On Platform</h1>';
    $html .= '<table border="1" cellpadding="5">';
    $html .= '<thead><tr>
                  <th><b>CourseID</b></th>
                  <th><b>No. of Labs</b></th>
                  <th><b>Creators</b></th>
                  <th><b>DueDate</b></th>
              </tr></thead><tbody>';

    // Iterate over each row of data and add to the HTML table
    foreach ($data as $row) {
        $html .= '<tr>
                      <td>' . htmlspecialchars ($row['CourseID']) . '</td>
                      <td>' . htmlspecialchars($row['LabCount']) . '</td>
                      <td>' . htmlspecialchars($row['Creators']) . '</td>
                      <td>' . htmlspecialchars(date('Y-m-d', strtotime($row['DueDate']))) . '</td>
                  </tr>';
    }
    $html .= '</tbody></table>';

    // Output the HTML content into the PDF
    $pdf->writeHTML($html, true, false, true, false, '');

    // Set footer
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->SetY(-31); // Move to 15 units from bottom
// Draw line at the bottom of the current page
$pdf->Line(10, $pdf->GetY(), $pdf->getPageWidth() - 10, $pdf->GetY());


$pdf->SetFont('helvetica', 'I', 8);
$pdf->Cell(0, 10, 'Page ' . $pageNumber . ' of ' . $totalPages, 0, false, 'R', 0, '', 0, false, 'T', 'M');

    ob_end_clean();
    $pdf->Output('basicReports_labs.pdf', 'D');
    exit;

}

// Function to generate and download report in XLS format

function downloadXLS($data)
{
    
        // Check if any rows are returned
        if($data->num_rows > 0) {
            // Initialize CSV string with header
            // Initialize XLS content with header
    $csvData = "Downloaded on: " . date('Y-m-d H:i:s') . "\n";

           

 // Retrieve registration data from the database
 
            $csvData .= "CourseID, No. of Labs, Creators, DueDate\n";
    
            // Fetch data and append to CSV string
            while ($row = $data->fetch_assoc()) {
                // Append row data to CSV string
                $rowData =array($row['CourseID'], $row['LabCount'], $row['Creators'],date('Y-m-d', strtotime($row['DueDate'])) );

                // Append cleaned row data to CSV string
                $csvData .= implode(",", $rowData) . "\n";
            }
    
            // Output CSV file headers
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="basicReports_labs.csv"');
    
            // Output CSV data
            echo $csvData;
        } else {
            // No data found
            echo "No data found.";
        }
    
        exit;
    
}

// Function to generate and download report in LRS format
// function downloadLRS($data) {
//     // Code to generate LRS file
//     // This is just a placeholder, replace it with your actual LRS generation code

//     // Sample code to generate LRS file
//     $lrs_data = '';
//     foreach ($data as $row) {
//         $lrs_data .= implode("\t", $row) . "\n";
//     }
    

//     // Save LRS data to a file
//     file_put_contents('report.lrs', $lrs_data);

//     // Download the file
//     header('Content-Type: application/octet-stream');
//     header('Content-Disposition: attachment; filename=basicReports_accounts.csv"');
//     readfile('report.lrs');
// }



// Load the rest of the page, this section only executes when not downloading the PDF
include_once 'platformAdminnav.php';

// SQL query
$sql = "(SELECT courselabs.CourseID, COUNT(DISTINCT courselabs.LabID) AS LabCount, geeqfaculty.name AS Creators, MAX(courselabs.DueDate) AS DueDate
FROM courselabs 
JOIN geeqfaculty ON courselabs.FacultyID = geeqfaculty.email
GROUP BY courselabs.CourseID, geeqfaculty.name)";
// Prepare the SQL statement
$stmt = $coni->prepare($sql);

// Bind parameters
// $stmt->bind_param("ss", $user_name, $user_name);	
	
// Execute the query
$stmt->execute();

// Get the result set
$result = $stmt->get_result();

?>
<head>
<style>
        #load{
    background-color: #007bff;
    border-radius: 5px;
    width: 100px; 
    padding: 8px; 
    color: white; 
    border: none; 
    cursor: pointer;
    text-align: center;
    font-size: 14px;
    font-weight: bold;
}

#load{
    background-color: #0056b3;
}


    </style>

</head>



<!-- Remaining HTML code -->

<!-- Page wrapper -->
<div class="page-wrapper">
    <!-- Bread crumb and right sidebar toggle -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title"><img src="../images/learn.png" alt="" width="32px;" height="32px;"/>
                <span style="margin-left: 5px;" >Programming Labs </span></h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="admin_dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="basicReports">Basic Reports</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Labs </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div><br></div>
    <!-- COURSE CONCERN section with Accordion -->
    <section id="course-concern" class="course-concern">
        <div class="container">
            <div class="col-md-12">
                
				 <div class="card">  
							
				
				 <div class="card-body">



                 <?php


?>


                                                
                            <?php
if ($result->num_rows > 0) {
    echo '<div class="row">';
    echo '<div class="col-6">';
    echo '<h5 class="mb-3"><i class="mdi mdi-laptop"> </i> List of Labs on Platform</h5>';
    echo '</div>';
    echo '<div class="col-6">';

    echo '<div style="text-align: right;">
                                                    <h5>Download Report</h5>
                                                    <form method="post">
                                                        <label>Select Format:</label>
                                                        <select name="format">
                                                            <option value="xls"  name="xls">XLS</option>
                                                            <option value="pdf"  name="pdf">PDF</option>
                                                            <!-- <option value="lrs"  name="lrs">LRS</option> -->
                                                        </select>
                                                        <button type="submit" id="load">Download</button>
                                                        </form>
                                                        </div>';
                                                       echo'</div>';
                                                       echo'</div>';
    // echo ' <div class="table-responsive">  ';
    echo '<table class="table" id="insedit" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
    <thead style= "background-color: #f2f2f2;">
                <tr>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> CourseID</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-laptop"></i> No. of Labs</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> Creators</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-calendar"></i>DueDate</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Action</th>
                   

                  
                </tr>
            </thead>
            <tbody>';
    $index = 0; // Initialize index variable
    while ($row = $result->fetch_assoc()) {
        $index++; // Increment index for each row  ?>
        <tr>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['CourseID']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['LabCount']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['Creators']; ?></td>
	<td style="border: 1px solid #dee2e6;"><?php echo date('Y-m-d', strtotime($row['DueDate'])); ?></td>
   <td style="border: 1px solid #dee2e6;"><a href="#" class="btn btn-secondary btn-sm">View</a></td>
</tr>
<?php
    }
    echo '</tbody></table>'; 
    echo '</div>';
} else {
//     echo '<table border="1" style="margin: auto;">
//     <tr>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> LabID</th>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-laptop"></i> LabName</th>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-numeric"></i> CourseID</th>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-key"></i> FacultyID</th>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-calendar-range"></i> CreationDate</th>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-calendar"></i>DueDate</th>
//     <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-clipboard-list"></i> Action</th>
                   
   

  
// </tr>
//     <tr>
    echo '<h4>Labs are yet to be created.</h4>';

    
    // </table>';
}



?>

                            </div>
							
							</div>
							
                   
                </div>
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
  $(document).ready(function () {
    $('#insedit').DataTable();
    $('#coredit').DataTable();
   

  });
</script>


</body>
</html>
