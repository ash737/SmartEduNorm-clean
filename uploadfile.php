<!DOCTYPE html>
<?php
ini_set('upload_max_filesize', '10M');
ini_set('post_max_size', '10M');
ini_set('file_uploads', '1');
ini_set('upload_tmp_dir', '/tmp');?>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<title>Normalization Tool</title>

<!-- Fav Icon -->
<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Rouge+Script&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="assets/css/font-awesome-all.css" rel="stylesheet">
<link href="assets/css/flaticon.css" rel="stylesheet">
<link href="assets/css/owl.css" rel="stylesheet">
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
<link href="assets/css/animate.css" rel="stylesheet">
<link href="assets/css/nice-select.css" rel="stylesheet">
<link href="assets/css/jquery-ui.css" rel="stylesheet">
<link href="assets/css/color.css" rel="stylesheet">
<link href="assets/css/elpath.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

</head>


<!-- page wrapper -->
<body>

    <div class="boxed_wrapper">




        <!--Search Popup-->
        <div id="search-popup" class="search-popup">
            <div class="popup-inner">
                <div class="upper-box clearfix">
                    <figure class="logo-box pull-left"><a href="index.php"><img src="assets/images/logo.png" alt=""></a></figure>
                    <div class="close-search pull-right"><span class="far fa-times"></span></div>
                </div>
                <div class="overlay-layer"></div>
                <div class="auto-container">
                    <div class="search-form">
                        <form method="post" action="index.php">
                            <div class="form-group">
                                <fieldset>
                                    <input type="search" class="form-control" name="search-input" value="" placeholder="Type your keyword and hit" required >
                                    <button type="submit"><i class="far fa-search"></i></button>
                                </fieldset>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


       <!-- main header -->
       <header class="main-header">
            <!-- header-top -->
            <div class="header-top">
                <div class="auto-container">
                    <div class="top-inner">
                        <div class="left-column">
                           
                        </div>
                        <div class="right-column">
                            <div class="btn-box">
                                <a href="index.php">Normalization Tool</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="logo-box">
                            <figure class="logo"><a href="index.php"><img src="assets/images/logo.png" alt=""></a></figure>
                        </div>
                     
                        <ul class="nav-right">
                        </ul>
                    </div>
                </div>
            </div>
            
        </header>
        <!-- main-header end -->




     


        <!-- promotion-section -->
        <section class="promotion-section" style="padding: 5px 0px 120px 0px;">
          
            <?php
            function displayCsvAsTable($filename) {
                echo "<table border='1' cellpadding='5' cellspacing='0' class='table table-striped table-bordered'>";
                
                $firstRow = true;
                $file = fopen($filename, 'r');
                
                if ($file !== FALSE) {
                    while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
                        if ($firstRow) {
                            // Header row
                            echo "<tr style='background-color: #f2f2f2;'>";
                            foreach ($data as $header) {
                                echo "<th>" . htmlspecialchars($header) . "</th>";
                            }
                            echo "</tr>";
                            $firstRow = false;
                        } else {
                            // Data rows
                            echo "<tr>";
                            foreach ($data as $cell) {
                                echo "<td>" . htmlspecialchars($cell) . "</td>";
                            }
                            echo "</tr>";
                        }
                    }
                    fclose($file);
                } else {
                    echo "<tr><td colspan='4'>Error opening file</td></tr>";
                }
                
                echo "</table>";
            }

            if(isset($_POST["Import"])){
                
                    $delimiters = array(
                        ',',
                        '\t',
                        ';',
                        '|',
                        ':'
                    );
                            
                //	$entityName=$_POST['entityName'];
                    $filetype= basename($_FILES['file']['name']);
                    $filename=$_FILES["file"]["tmp_name"]; 
                    $mulitple = 0 ;
                    
                    if($_FILES["file"]["size"] > 0){
                        $file = fopen($filename, "r");
                        if(substr($filetype, -3) == 'csv'){
                            
                            $csvName = time() .'_'.$_FILES['file']['name'];
                            $target = 'csv/' . $csvName;
                            $handle = fopen($filename,"r");
                            $counter = 0;
                            
                            
                            while(($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
                                $counter++;  
                                $num = count($getData);
                                
                                if (($file) !== FALSE) {
                                    while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
                                        for ($i = 0; $i < $num; $i++) {
                                            
                                        //	 $line = $target->fgets();
                                            foreach ($delimiters as $delimiter){
                                                $regExp = '/['.$delimiter.']/';
                                                $fields = preg_split($regExp, $getData[$i]);
                                                if(count($fields) > 1){
                                                    $mulitple = 1;
                                                       
                                                }
                                            }
                                                    
                                                
                                        }
                                    }
                                }
                            }
                            ?>
                            
                    <div class="auto-container">
                        <div class="sec-title centred mb_45">
                            <span class="sub-title">1NF</span>
                            <h2>Define Primary Key <br /> & Check Single Value</h2>
                        </div>
                            <?php
                            if($mulitple == 1){
                                ?>
                                <div style="width: 900px; background-color: #1E2021; color: white; border-radius: 30px 30px 30px 30px; margin:0 auto; ">
                                         <div style="width: 900px; background-color: #1E2021; color: white; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 10px; border-style: solid; margin-bottom: 10px;">
                                            <div style="margin-bottom:10px; margin-top: 10px;"> 
                                                <div style="text-align:center; color: white; padding: 20px 0px 20px 0px; margin: 0 auto; border-radius: 15px 15px 15px 15px; margin-bottom: 20px; margin-top: 10px;">
                                                    <center>
                                                        <table>
                                                            <tr>
                                                                <td>
                                                                    <i class='fas fa-exclamation-triangle' style='margin-left: 15px; margin-right: 10px; font-size:65px;color:gold'></i>
                                                                </td>
                                                                <td>
                                                                    This table contain attributes with multiple values. 
                                                                    </br>
                                                                    In 1NF rules, an attribute of a table should not hold multiple values. It must hold only single-valued attribute.
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </center>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                                </br></br>
                                <?php
                                    // Display the original table content
                                    displayCsvAsTable($filename);
                                ?>
                                <center><img src="images/arrow.png" width="50" height="50"  alt="#"></center>
                                </br>
                                <?php
                            }else{
                                ?>
                                <div style="width: 900px; background-color: #1E2021; color: white; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 10px; border-style: solid; margin-bottom: 10px;">
                                    <div style="margin-bottom:10px; margin-top: 10px;"> 
                                        <div style="text-align:center; color: white; padding: 20px 0px 20px 0px; margin: 0 auto; border-radius: 15px 15px 15px 15px; margin-bottom: 20px; margin-top: 10px;">
                                            <center>
                                                <table>
                                                    <tr>
                                                        <td>
                                                            <i class='fas fa-check-circle' style='margin-left: 15px; margin-right: 10px; font-size:65px; color:lightgreen'></i>
                                                        </td>
                                                        <td>
                                                            This table does not contain attributes with multiple values. 
                                                            </br>
                                                            Each attribute holds atomic (single) values, so it satisfies the First Normal Form (1NF).
                                                        </td>
                                                    </tr>
                                                </table>
                                            </center>
                                        </div>
                                    </div>
                                </div>

                                <?php
                            }
                            
                            //////////////////////////////
                        if ($file !== FALSE) {
                            
                            
                            // Read and clean the header
                            $header = fgetcsv($file);
                            $header = array_map(function ($column) {
                                return preg_replace('/[^A-Za-z0-9_]/', '', $column); // Keep only letters, numbers, underscore
                            }, $header);
                            
                            // Read the rest of the rows
                            $csvData = [];
                            while (($row = fgetcsv($file)) !== FALSE) {
                                $csvData[] = $row;
                            }
                            
                            // Close the file
                            fclose($file);
                            
                            // Process rows with multiple values
                            $newCsvData = [];
                            foreach ($csvData as $row) {
                                // Check if courses and grades columns have multiple values
                                $coursesIndex = 2; // Index for courses_registered
                                $gradesIndex = 3; // Index for grades
                                
                                if (isset($row[$coursesIndex]) && isset($row[$gradesIndex])) {
                                    // Split the courses and grades
                                    $courses = array_map('trim', explode(',', $row[$coursesIndex]));
                                    $grades = array_map('trim', explode(',', $row[$gradesIndex]));
                                    
                                    // Create a new row for each course-grade pair
                                    for ($i = 0; $i < count($courses); $i++) {
                                        $newRow = $row; // Copy all original values
                                        $newRow[$coursesIndex] = $courses[$i]; // Set single course
                                        $newRow[$gradesIndex] = isset($grades[$i]) ? $grades[$i] : ''; // Set corresponding grade
                                        $newCsvData[] = $newRow;
                                    }
                                } else {
                                    // Keep the row as is if there are no multiple values
                                    $newCsvData[] = $row;
                                }
                            }
                            
                            // Overwrite the original file
                            $file = fopen($filename, 'w+');
                            if ($file !== FALSE) {
                                fputcsv($file, $header); // Write the cleaned header
                                foreach ($newCsvData as $row) {
                                    fputcsv($file, $row); // Write the processed data rows
                                }
                                fclose($file);
                            } else {
                                die("Error opening file for writing.");
                            }
                            
                            // Open the updated file to read the latest content
                            $file = fopen($filename, 'r');
                            if ($file !== FALSE) {
                                fclose($file);
                            } else {
                                die("Error opening updated file.");
                            }
                        } else {
                            die("Error opening file for reading.");
                        }
                        ////////////////////////
                            
                            
                        }
                    }
                    
                
               
            
						
		        ?>

                <div class="promotion-block-one">
                    <div class="inner-box">
                        <div class="shape" style="background-image: url(assets/images/shape/shape-2.png);"></div>
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12 image-column">
                                <div class="image-box  image">
                                    <?php
                                        if (checkfile() != false){
                                            $csvName = time() .'_'.$_FILES['file']['name'];
                                            $target = 'csv/'.$csvName;
                                            get_all_records($target);
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
             
            </div>
        </section>
        <!-- promotion-section end -->
        <?php } ?>
      


        <?php
			$date = date("Y");
		?>
        <!-- main-footer -->
        <footer class="main-footer bg-color-1">
			<div class="footer-bottom centred">
                <div class="auto-container">
                    <div class="copyright">
                        <p>Copyright <?php echo $date; ?> by <a href="index.php">University Malaya</a> All Right Reserved.</p>
                    </div>
                </div>
            </div>
        </footer>

        
    </div>

    <?php

function checkfile(){
    
    
    $delimiters = array(
      ',',
      '\t',
      ';',
      '|',
      ':'
    );
            
        //	$entityName=$_POST['entityName'];
            $filetype= basename($_FILES['file']['name']);
            $filename=$_FILES["file"]["tmp_name"];  
            
            if($_FILES["file"]["size"] > 0){
                $file = fopen($filename, "r");
                if(substr($filetype, -3) == 'csv'){
                    
                    $csvName = time() .'_'.$_FILES['file']['name'];
                    $target = 'csv/' . $csvName;
                    $handle = fopen($filename,"r");
                    $counter = 0;
                    
                    
                    while(($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        $counter++;  
                        $num = count($getData);
                        $unique= array_unique($getData);
                        $countuniqecolumn= count($unique);							//count unique columns
                    
                        
                        if (hasEmptyField($filename,$getData,$num) == true) { 		// check for null value
                            echo "<script type=\"text/javascript\">
                                      alert(\"Please upload table without null value.\");
                                      window.location = \"getstarted.php\"
                                    </script>";  									  // Echo an error 
                             return false;
                             exit;
                        }
                        
                        
                        else if($countuniqecolumn != $num ){							// check for redundant columns
                            echo "<script type=\"text/javascript\">
                                      alert(\"Please upload table with unique columns name .\");
                                      window.location = \"getstarted.php\"
                                    </script>";  								  // Echo an error 
                             return false;
                             exit;
                        }
                        
                        else{
                            
                                $moveResult = move_uploaded_file($_FILES['file']['tmp_name'], $target);
                                    
                                if ($moveResult != true) {
                                    print '<script>alert("ERROR: File upload failed, Try again!");</script>';
                                //	return false;
                                    exit;
                                }
                                
                                else {
                                    
                                    
                                        
                                    /*	$sql1 = "INSERT into csvfile (entityName,user_name,location)
                                                values ('$entityName','".$_SESSION['user_name']."','$target')";*/
                                        
                
                                    
                                        $fields = "";
                                        $fieldsInsert = "";
                                        
                                        $handle = fopen($target,'r');
                                        if(($getData = fgetcsv($handle)) !== FALSE){
                                            
                                            $i=1;
                                            
                                            //number of columns
                                            $num = count($getData);
                                            $row=0;
                                            
                                            //start count rows
                                            $csv = Array();
                                            $rowcount = 1;
                                            $max_line_length = defined('MAX_LINE_LENGTH') ? constant('MAX_LINE_LENGTH') : 10000;
                                            $header = fgetcsv($handle, $max_line_length);
                                            $header_colcount = count($header);
                                            while (($row = fgetcsv($handle, $max_line_length)) !== FALSE) {
                                                $row_colcount = count($row);
                                                if ($row_colcount == $header_colcount) {
                                                    $entry = array_combine($header, $row);
                                                    $csv[] = $entry;
                                                    
                                                }
                                                else {
                                                    error_log("csvreader: Invalid number of columns at line " . ($rowcount + 2) . " (row " . ($rowcount + 1) . "). Expected=$header_colcount Got=$row_colcount");
                                                    return null;
                                                }
                                                $rowcount++;
                                            }// end count rows
                                            
                                            echo "<p> $num fields in line 0 <br /></p>\n";
                                            echo "Totally $rowcount rows found\n";
                                            
                                        }
                                    return true;
                                }
                            
                        }
                        
                    }fclose($handle);
                                
                    
                }else{
                    echo "<script type=\"text/javascript\">
                                  alert(\"Invalid File:Please Upload CSV File.\");
                                  window.location = \"uploadfile.php\"
                        </script>";  
                }
            }	
            
            else{
                echo "<script type=\"text/javascript\">
                              alert(\"Invalid File:Please Upload CSV File.\");
                              window.location = \"uploadfile.php\"
                    </script>";  
            }
                
             
}

function hasEmptyField($filename,$getData, $num)
{
    $handle = fopen($filename,"r");
    while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
        for ($i = 0; $i < $num; $i++) {
            if (!isset($getData[$i]) || $getData[$i] === '' || $getData[$i] === NULL ) {		// Make sure that the key exists, isn't null or an empty string
                return true;
            }
        }
    }
    return false;
    
}


function checkPK($count, $rows){
    if($count != $rows){
        return false;
    }
    else{
        return true;
    }
}


function get_all_records($target){
    
    $handle = fopen($target,'r');
    
    if(($getData = fgetcsv($handle)) !== FALSE){
        $i=1;
        
        //number of columns
        $num = count($getData);
        $row=0;
        
        //start count rows
        $csv = Array();
        $rowcount = 1;
        $max_line_length = defined('MAX_LINE_LENGTH') ? constant('MAX_LINE_LENGTH') : 10000;
        $header = fgetcsv($handle, $max_line_length);
        $header_colcount = count($header);
        while (($row = fgetcsv($handle, $max_line_length)) !== FALSE) {
            $row_colcount = count($row);
            if ($row_colcount == $header_colcount) {
                $entry = array_combine($header, $row);
                $csv[] = $entry;
                
            }
            else {
                error_log("csvreader: Invalid number of columns at line " . ($rowcount + 2) . " (row " . ($rowcount + 1) . "). Expected=$header_colcount Got=$row_colcount");
                return null;
            }
            $rowcount++;
        }// end count rows
        
        // start table
        echo "<div class='table-responsive'><table id='myTable' class='table table-striped table-bordered'>
                    <thead></thead><tbody>";
                if (($handle = fopen($target, "r")) !== FALSE) {
                    while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        //print rows of csv file
                        echo "<tr>";
                        for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
                            echo "<td>".$getData[$i]."</td>";
                        }
                        echo "</tr>";
                    }
                }
        // end table
        echo "</table></div>";	
        
        questionsform($target,$num, $rowcount);
    }
}
    
    
    
function questionsform($target, $num, $rowcount){
    
   

    //skip first row	
    $csvData = file_get_contents($target);
    $lines = explode(PHP_EOL, $csvData);
    $array = array();
    $first_row = array_shift($lines);
    foreach ($lines as $line) {
        $newLine = str_getcsv($line);
        if(isset($newLine[0]) && !empty($newLine[0])){
            $array[] = str_getcsv($line);
        }
    }
    
    ?>
        <form method="post" action="./1nf.php">
             
            <?php
        
            $countpk=0; 
            for ($i = 0; $i < $num; $i++) {
                $column= array(); 
                foreach($array as $result){	// catch each columns
                    $column[] = $result[$i];
                //	print_r($result[$i]);
                }
                
                $countuniqe = 0;
                $countuniqe= count(array_unique($column));
                
                if(checkPK($countuniqe, $rowcount) == true){ // count pk
                    $countpk++;
                }	
                
                $handle = fopen($target,'r');
                if(($getData = fgetcsv($handle)) !== FALSE){
                    ?>
                        <label class="container">
                            <input type="hidden" name="question1[]" id="question1[]" value="<?php echo array_values($getData)[$i]; ?>"/> <?php  // echo " </n>".array_values($getData)[$i]; ?>
                            <span class="checkmark"></span>
                        </label>	
                        <?php
                            ?>
                            <input type="hidden" name="columnName[]" id="columnName[]" value="<?php echo array_values($getData)[$i]; ?>" checked= "true" />
                            <?php
                        
                        if(checkPK($countuniqe, $rowcount) == true){
                            ?>
                            <input type="hidden" name="correctanswer[]" id="correctanswer[]" value="<?php echo array_values($getData)[$i]; ?>"  />
                            <?php
                        }
                        
                }													
                
            }
            echo "<br />";
            ?>
                <label class="container">
                    <input type="hidden" name="question1[]" id="question1[]" value="None of the above"/> 
                    <span class="checkmark"></span>
                </label>
                <input type="hidden" name="countpk" id="countpk" value="<?php echo $countpk; ?>" />
                <input type="hidden" name="target" id="target" value="<?php echo $target; ?>" />
            <div style="text-align: right;">
                <button name="submitBtn" class="theme-btn-one">Next</button>
            </div>
        </form>
    <?php		
                                        
}

?>

<script type="text/javascript">
$(document).ready(function() {
$("#frmCSVImport").on("submit", function () {

    $("#response").attr("class", "");
    $("#response").html("");
    var fileType = ".csv";
    var regex = new RegExp("([a-zA-Z0-9\s_\\.\-:])+(" + fileType + ")$");
    if (!regex.test($("#file").val().toLowerCase())) {
            $("#response").addClass("error");
            $("#response").addClass("display-block");
        $("#response").html("Invalid File. Upload : <b>" + fileType + "</b> Files.");
        return false;
    }
    return true;
});
});
</script>

<script>
$('#deletetableModal').on('hidden.bs.modal', function () {
location.reload();
})
</script>
    <!-- jequery plugins -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/validation.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/scrollbar.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/parallax-scroll.js"></script>
    <script src="assets/js/text_animation.js"></script>
    <script src="assets/js/text_plugins.js"></script>
    <script src="assets/js/jquery-ui.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>

</body><!-- End of .page_wrapper -->
</html>