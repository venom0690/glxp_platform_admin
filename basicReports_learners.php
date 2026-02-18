   

<?php 
include_once '../config.php';

$page = "professor";

$user_type = $_SESSION['user_type']; // Retrieve user type
$user_name = $_SESSION['user_name']; // Retrieve user name

function fetchData($user_name, $coni) {
    $sql = "SELECT * FROM geequsers WHERE userType = 'learner'";
    $result = $coni->query($sql);
   return $result;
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

     // Get the current page number
     $pageNumber = $pdf->getPage();

     // Get the total number of pages
     $totalPages = $pdf->getNumPages();
     // Add current date and time to the header
     $currentDateTime = date('Y-m-d H:i:s');
     $pdf->SetY(2); // Move to 15 units from bottom
     $pdf->Cell(0, 10, 'Downloaded on: ' . $currentDateTime, 0, 1, 'R'); // Align text to the right

    // Define the HTML for the table
    $html = '<h1>List of Learners on Platform</h1>';
    $html .= '<table border="1" cellpadding="5">';
    $html .= '<thead><tr>
                  <th><b>User Type</b></th>
                  <th><b>User Name</b></th>
                  <th><b>Email</b></th>
                  <th><b>Mobile</b></th>
                  <th><b>Active From</b></th>
              </tr></thead><tbody>';

    // Iterate over each row of data and add to the HTML table
    foreach ($data as $row) {
        $html .= '<tr>
                      <td>' . htmlspecialchars($row['userType']) . '</td>
                      <td>' . htmlspecialchars($row['fname']) . '</td>
                      <td>' . htmlspecialchars($row['email']) . '</td>
                      <td>' . htmlspecialchars($row['mobile']) . '</td>
                      <td>' . htmlspecialchars(date('Y-m-d', strtotime($row['created_at']))) . '</td>
                  </tr>';
    }
    $html .= '</tbody></table>';

    // Output the HTML content into the PDF
    $pdf->writeHTML($html, true, false, true, false, '');

     // Set footer
     $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
     $pdf->SetY(-31); // Move to 15 units from bottom
     // Draw line at the bottom of the current page
     $pdf->Line(10, $pdf->GetY(), $pdf->getPageWidth() - 10, $pdf->GetY());
 
 
     $pdf->SetFont('helvetica', 'I', 8);
     $pdf->Cell(0, 10, 'Page ' . $pageNumber . ' of ' . $totalPages, 0, false, 'R', 0, '', 0, false, 'T', 'M');

    ob_end_clean();
    $pdf->Output('basicReports_learners.pdf', 'D');
    exit;

}

// Function to generate and download report in XLS format

function downloadXLS($data)
{
    
        // Check if any rows are returned
        if($data->num_rows > 0) {

         // Initialize XLS content with header
         $csvData = "Downloaded on: " . date('Y-m-d H:i:s') . "\n";

    // Retrieve registration data from the database
 
            $csvData .= "User Type, User Name, Email, Mobile, Active From\n";
    
            // Fetch data and append to CSV string
            while ($row = $data->fetch_assoc()) {
                // Append row data to CSV string
                $rowData =array($row['userType'], $row['fname'], $row['email'],  $row['mobile'], date('Y-m-d', strtotime($row['created_at'])));

                // Append cleaned row data to CSV string
                $csvData .= implode(",", $rowData) . "\n";
            }
    
            // Output CSV file headers
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="basicReports_learners.csv"');
    
            // Output CSV data
            echo $csvData;
        } else {
            // No data found
            echo "No data found.";
        }
    
        exit;
    
}

// Function to generate and download report in LRS format
include_once('platformAdminnav.php');

// SQL query
$sql = "SELECT * FROM geequsers WHERE userType = 'learner'";
$result = $coni->query($sql);
?>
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

<!-- Remaining HTML code -->

<!-- Page wrapper -->
<div class="page-wrapper">
    <!-- Bread crumb and right sidebar toggle -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <!-- <h4 class="page-title"><img src="../images/administration.png" alt="" width="32px;" height="32px;"/> -->
                <h4 class="page-title"><img src="../images/learning.png" alt="" width="32px;" height="32px;"/>
                <span style="margin-left: 5px;" >Learners </span></h4>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin_dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="basicReports">Basic Reports</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Learners </li>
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
if ($result->num_rows > 0) {
    echo '<div class="row">';
    echo '<div class="col-6">';
    echo '<h5 class="mb-3"><i class="mdi mdi-account-multiple"> </i> List of Learners on Platform</h5>';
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
    echo '<table class="table" id="learnersTable" style="border: 1px solid #dee2e6; border-collapse: collapse;">           
    <thead style= "background-color: #f2f2f2;">
                <tr>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account-box"></i> User Type</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-account"></i> User Name</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-email"></i> Email</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-cellphone-iphone"></i> Mobile</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i class="mdi mdi-calendar"></i> Active From</th>
                    <th style="border: 1px solid #dee2e6; text-align: center;"><i ></i> Action</th>
                   

                  
                </tr>
            </thead>
            <tbody>';
    $index = 0; // Initialize index variable
    while ($row = $result->fetch_assoc()) {
        $index++; // Increment index for each row  ?>
        <tr>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['userType']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['fname'] . ' ' . $row['lname']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['email']; ?></td>
    <td style="border: 1px solid #dee2e6;"><?php echo $row['mobile']; ?></td>
	<td style="border: 1px solid #dee2e6;"><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
   <td style="border: 1px solid #dee2e6;"><a href="#" class="btn btn-secondary btn-sm">View</a></td>
</tr>
<?php
    }
    echo '</tbody></table>'; 
    echo '</div>';
} else {
    echo '<h4>Learners are yet to be onboarded.</h4>';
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
//   $(document).ready(function () {
//     $('#insedit').DataTable();
//     $('#coredit').DataTable();
   

//   });
  $(document).ready(function() {
        $('#learnersTable').DataTable();
    });
</script>


</body>
</html>
