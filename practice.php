
<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- This is how you add your image below --> 
  	<link rel = "icon" type = "image/png" href = "images/notice.png" sizes="20x20">
	
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Practice </title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- bootstrap css -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- style css -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive-->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- fevicon -->
    <link rel="icon" href="images/fevicon.png" type="image/gif" />
    <!-- Scrollbar Custom CSS -->
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <!-- Tweaks for older IEs-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
	

</head>

<style>
* {
  box-sizing: border-box;
}

body {
  background-color: #f1f1f1;
}

#regForm {
  background-color: #ffffff;
  margin: 100px auto;
  font-family: Raleway;
  padding: 40px;
  width: 70%;
  min-width: 300px;
}

h1 {
  text-align: center;  
}

/*input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}*/

/* Full-width input fields */
input[type=text], input[type=password] , input[type=date]{
  width: 200%;
  padding: 15px;
  margin: 5px 0 2px 0;
  display: inline-block;
  border: none;
  background: #f1f1f1;
  font-family: Raleway;
}

input[type=text]:focus, input[type=password]:focus , input[type=date]:focus {
  background-color: #ddd;
  outline: none;
}

/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */
.tab {
  display: none;
}

button {
  background-color: #4CAF50;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Raleway;
  cursor: pointer;
}

button:hover {
  opacity: 0.8;
}

#prevBtn {
  background-color: #bbbbbb;
}

/* Make circles that indicate the steps of the form: */
.step {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbbbbb;
  border: none;  
  border-radius: 50%;
  display: inline-block;
  opacity: 0.5;
}

.step.active {
  opacity: 1;
}

/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #4CAF50;
}

table td, table td * {
    vertical-align: top;
}


</style>

<header>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
	 <?php 
		include('./lib/navheader.php'); 
	?>
	
</header>

<!-- body -->
<body>

<!-- delete Table Modal -->
	<div class="modal fade text-center" id="deletetableModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
<!-- delete Table Modal -->

<div style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 50px; ">
    <div id="wrap">
		<div class="container">		
			<table>
				<tr>
				
				
				<td valign="top" style=" color: black; border-radius: 0px 0px 0px 0px; width: 90%; height: auto; margin:200 auto; margin-top: 80px; border-style: non; margin-bottom: 200px; " >
						<div class="row">
							<form class="form-horizontal" action="" method="post" name="upload_excel" enctype="multipart/form-data">
								<fieldset>
									<!-- Form Name -->
										</n><legend><br>Uploade your CSV table</legend>
										<!-- File Button -->
										<div>
											<section class="col col-4">
												<label for="tableName"><b> </b></label>
											</section>
											<!--
											<section class="col col-10">
												<label class="input">
													<input type="text" placeholder="Table Name" name="entityName" id="entityName" required>
												</label>
											</section>-->
										</div>
										<div class="form-group">
											<label class="col-md-4 control-label" for="filebutton">Select File</label>
											<div class="col-md-8">
												<input type="file" name="file" id="file" class="input-large" required>
											</div>
										</div>
										
									<!-- Button -->
									<div class="form-group">
										<label class="col-md-4 control-label" for="singlebutton"> </label>
										<div class="col-md-4">
											<button type="submit" id="submit" name="Import" class="btn btn-primary button-loading" data-loading-text="Loading...">Upload</button>
										</div>
										
										<div class="col col-10"><br />
										</div>
									</div>
								</fieldset>
							</form>
						</div>
						<?php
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
											
											if (($handle = $file) !== FALSE) {
												while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
													for ($i = 0; $i < $num; $i++) {
														
													//	 $line = $target->fgets();
														foreach ($delimiters as $delimiter){
															$regExp = '/['.$delimiter.']/';
															$fields = preg_split($regExp, $getData[$i]);
															if(count($fields) > 1){
															/*	echo "<script type=\"text/javascript\">
																  alert(\"Table cannot hold multiple values.\");
																  window.location = \"practice.php\"
																</script>";  									  // Echo an error 
																return false;*/
																	?>
																	<div style="width: 900px; background-color: #1E2021; color: white; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 10px; border-style: solid; margin-bottom: 10px; ">
																		<div style="margin-bottom:10px; margin-top: 10px; "> 
																			<div style=" text-align:center; color: white; padding: 20px 0px 20px 0px; margin: 0 auto; border-radius: 15px 15px 15px 15px; margin-bottom: 20px; margin-top: 10px;">
																			<center>
																				<table><tr>
																					<td>
																						<i class='fas fa-exclamation-triangle' style='margin-right: 10px; font-size:65px;color:gold'></i>
																					</td>
																					
																					<td>
																						In 1NF rules, an attribute of a table should not hold multiple values. It must hold only single-valued attribute.
																						</br>
																						<p style = "font-family:ingrained;font-size:20px;font-style:bold;color:white;">
																							Please upload your table without repeating groups as shown in the figure bellow. 
																						</p>
																					</td>
																				</tr></table>
																			</center>
																			</div>
																		</div>
																	</div>
																	</br></br>
																	<center><img src="images/1NFpart1.jpg" width="700" height="400"  alt="#"></center>
																	<center><img src="images/arrow.png" width="50" height="50"  alt="#"></center>
																	<center><img src="images/1NFpart2.jpg" width="700" height="400"  alt="#"></center>
																	</br>
																	
																	<?php
																	exit;
															}
														}
																
															
													}
												}
											}
										}
									}
								}
								
							
							if (checkfile() != false){
								$csvName = time() .'_'.$_FILES['file']['name'];
								$target = 'csv/'.$csvName;
								get_all_records($target);
							}
						}
						
						?>
				</td>
				
				</tr>
			</table>
		</div>
    </div>	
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
										  alert(\"Please upload table without repeating groups.\");
										  window.location = \"practice.php\"
										</script>";  									  // Echo an error 
								 return false;
								 exit;
							}
							
						/*	else if (($handle = $file) !== FALSE) {
								while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
									for ($i = 0; $i < $num; $i++) {
										
									//	 $line = $target->fgets();
										foreach ($delimiters as $delimiter){
											$regExp = '/['.$delimiter.']/';
											$fields = preg_split($regExp, $getData[$i]);
											if(count($fields) > 1){
												echo "<script type=\"text/javascript\">
												  alert(\"Table cannot hold multiple values.\");
												  window.location = \"practice.php\"
												</script>";  									  // Echo an error 
												return false;
											}
										}
												
											
									}
								}
							}*/
						
							
							else if($countuniqecolumn != $num ){							// check for redundant columns
								echo "<script type=\"text/javascript\">
										  alert(\"Please upload table with unique columns name .\");
										  window.location = \"practice.php\"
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
												$max_line_length = defined('MAX_LINE_LENGTH') ? MAX_LINE_LENGTH : 10000;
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
									  window.location = \"practice.php\"
							</script>";  
					}
				}	
				
				else{
					echo "<script type=\"text/javascript\">
								  alert(\"Invalid File:Please Upload CSV File.\");
								  window.location = \"practice.php\"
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
			$max_line_length = defined('MAX_LINE_LENGTH') ? MAX_LINE_LENGTH : 10000;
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
			<form method="post" action="./practiceAnswers.php">
				 <label>What is the PK in this table?</label>
				<?php
			
				$countpk=0; 
				for ($i = 0; $i < $num; $i++) {
					$column= null; 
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
								<input type="checkbox" name="question1[]" id="question1[]" value="<?php echo array_values($getData)[$i]; ?>"/> <?php echo " </n>".array_values($getData)[$i]; ?>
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
						<input type="checkbox" name="question1[]" id="question1[]" value="None of the above"/> </n>None of the above <br />
						<span class="checkmark"></span>
					</label>
					<input type="hidden" name="countpk" id="countpk" value="<?php echo $countpk; ?>" />
					<input type="hidden" name="target" id="target" value="<?php echo $target; ?>" />
				<div>
					<button name="submitBtn">Submit</button>
				</div>
			</form>
		<?php		
											
	}
	
 ?>
 	 <!-- Javascript files-->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/plugin.js"></script>
    <!-- sidebar -->
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/custom.js"></script>
    <!-- javascript -->
    <script src="js/owl.carousel.js"></script>
    <script src="https:cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script>
	
	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<!-- Latest compiled and minified JavaScript --> 
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	<script src="./js/jquery-3.3.1.min.js "></script>
	<script src="./js/bootstrap.min.js "></script>
	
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

</body>

<footer>
	<div class="copyright">
            <div class="container">
                <p>© <?php echo date('Y'); ?> All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>

</html>