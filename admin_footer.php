<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
.footer {
position: sticky;
  bottom: 0;
  width: 100%;
  height: 60px; /* Set the height of your footer */
  background-color: #fff; /* Set the background color of your footer */
}
[data-title]:hover:after { 
        opacity: 1; 
        transition: all 0.2s ease 0.6s; 
        visibility: visible; 
    } 
    [data-title]:after { 
        content: attr(data-title); 
        position: absolute;
        bottom: -2px;  /* Adjust this value to change the distance from the bottom */
        left: 80%;
        transform: translateX(-50%);
        padding: 4px 8px 4px 8px; 
        color: #fff;  /* Text color */
        border-radius: 5px;   
        box-shadow: 0px 0px 15px #2255a4;  /* Box shadow color */
        background-color: #2255a4;;  /* Background color */
        opacity: 0;  /* Initially hidden */
        visibility: hidden;
    } 

  </style>
</head>
<body>
<footer class="footer text-center ">
          &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp;All Rights Reserved. |  @ Copyright  | PRGeeQ Global Solutions Pvt. Ltd. |  Designed and Developed by
          <a href="https://www.prgeeq.com">PRGeeQ.</a>
        </footer>
</body>
<!-- Remove the existing jQuery and Bootstrap script tags -->
<script type="text/javascript" src="../js/library/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="../js/library/bootstrap.min.js"></script>
<!-- ... (Other script tags) ... -->

<!-- Include jQuery (Full version) before Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS and dependencies (Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Include other scripts after jQuery and Bootstrap -->
<script type="text/javascript" src="../js/library/jquery.owl.carousel.js"></script>
<script type="text/javascript" src="../js/library/jquery.appear.min.js"></script>
<script type="text/javascript" src="../js/library/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="../js/library/jquery.easing.min.js"></script>
<script type="text/javascript" src="../js/scripts.js"></script>
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
<script src="../assets/extra-libs/sparkline/sparkline.js"></script>
<script src="../assets/libs/flot/excanvas.js"></script>
<script src="../assets/libs/flot/jquery.flot.js"></script>
<script src="../assets/libs/flot/jquery.flot.pie.js"></script>
<script src="../assets/libs/flot/jquery.flot.time.js"></script>
<script src="../assets/libs/flot/jquery.flot.stack.js"></script>
<script src="../assets/libs/flot/jquery.flot.crosshair.js"></script>
<script src="../assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<!-- jQuery CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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
    


</html>
     
    


<!-- Load jQuery -->
