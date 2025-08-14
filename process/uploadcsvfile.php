<?php
 $conn = new mysqli("localhost", "root", "", "arithnorm");
				 /* check connection */
				 if ($conn->connect_errno) {
					printf("Connect failed: %s\n", $conn->connect_error);
					exit();
					}
  //check for valid user
session_start();

if($_SESSION['user_name']){
	
}else{
	echo'Error: You can\'t access this page directly.';
	exit();
}
?>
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

input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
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
</style>
<html>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" /><link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" crossorigin="anonymous">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
</head>

	<!-- body -->
	<body>

		<div id="wrap">
			<div class="container">
				<div class="row">
					<form class="form-horizontal" action="" method="post" name="upload_excel" enctype="multipart/form-data">
						<fieldset>
							<!-- Form Name -->
								<legend><br><br>Uploade your CSV file data</legend>
								<!-- File Button -->
								<div class="form-group">
									<label class="col-md-4 control-label" for="filebutton">Select File</label>
									<div class="col-md-8">
										<input type="file" name="file" id="file" class="input-large">
									</div>
								</div>
								
							<!-- Button -->
							<div class="form-group">
								<label class="col-md-4 control-label" for="singlebutton">Import data</label>
								<div class="col-md-4">
									<button type="submit" id="submit" name="Import" class="btn btn-primary button-loading" data-loading-text="Loading...">Upload</button>
								</div>
							</div>
						</fieldset>
					</form>
				</div>
				
			</div>
		</div>	
			
			  <?php
				 if(isset($_POST["Import"])){
					
					$filetype= basename($_FILES['file']['name']);
					$filename=$_FILES["file"]["tmp_name"];    
					 if($_FILES["file"]["size"] > 0)
					 {
						$file = fopen($filename, "r");
						if(substr($filetype, -3) == 'csv'){
								while (($getData = fgetcsv($file, 10000, ",")) !== FALSE){
								  
									$sql = "INSERT into CSVFile (attribute1,attribute2,attribute3,attribute4,attribute5) 
									   values ('".$getData[0]."','".$getData[1]."','".$getData[2]."','".$getData[3]."','".$getData[4]."')";
									   $result = mysqli_query($conn, $sql);
								
										
									if(!isset($result))
									{
									  echo "<script type=\"text/javascript\">
										  alert(\"Invalid File:Please Upload CSV File.\");
										  window.location = \"practice.php\"
										  </script>";    
									}
									else { 
										echo "<script type=\"text/javascript\">
										alert(\"CSV File has been successfully Imported.\");
										window.location = \"practice.php\"
									  </script>";
									}
								}
						} else{
							echo "<script type=\"text/javascript\">
										  alert(\"Invalid File:Please Upload CSV File.\");
										  window.location = \"practice.php\"
										  </script>";  
							
						}
						
					  
						   fclose($file);  
					 }
				  }   
				  

	?>
	</body>

</html>