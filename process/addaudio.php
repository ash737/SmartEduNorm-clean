<?php

  //check for valid user
session_start();

if($_SESSION['user_name']){
	
}else{
	echo'Error: You can\'t access this page directly.';
	exit();
}
?>
 <!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
		
	<link rel="stylesheet" href="css/demo.css">
	<link rel="stylesheet" href="css/sky-forms.css">
		
</head>
<style>
	<?php include('../cssheader.php'); ?>
</style>

<body>   
	<?php

			 $conn = new mysqli("localhost", "root", "", "arithnorm");
			 
			 /* check connection */
			 if ($conn->connect_errno) {
				printf("Connect failed: %s\n", $conn->connect_error);
				exit();
			}
	?>
	
<form method="POST" action="./index.php" enctype='multipart/form-data'>
	<div>
		<div class="modal-content">
			<div class="modal-header">
				<center >
				<h2>Upload Audio File</h2>
				</center>
				
			</div>
			<div class="row"> 
				<div>
					<br>
				</div>
				
				<section class="col col-10">
				
							<div>
									<label for="Name"><b> </b></label>							
										<label>
											<input type="file" name="file" required>
										</label>
							</div>
				</section>
				
							
			</div>
		</div> 
			<button type="submit" name="uploadaudio" class="uploadaudio">Upload</button>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><font color="black">Close</font></button>
				</div>
	</div>
</form>

</body>
</html>