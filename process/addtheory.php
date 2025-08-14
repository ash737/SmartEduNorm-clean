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
	
		<!-- CKEditor -->	
	<script src="ckeditor/ckeditor.js" ></script>
	
</head>
<style>
	<?php include('../lib/cssheader.php'); ?>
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
	
<form method="POST" action="./theory.php" enctype='multipart/form-data'>
	<div>
		<div class="modal-content">
			<div class="modal-header">
				<center >
				<h2>Add Topic</h2>
				</center>
				
			</div>
			<div class="row"> 
				<div>
					<br>
				</div>
				
				<section class="col col-10">
					<div>
						<label for="Name"><b> Topic Name: </b></label>							
						<label>
							<input type="text" name="TheoryName" required>
						</label>
					</div>
				</section>
				
				
				<section class="col col-10">
					<div class="col col-6">							
						<label>
							<textarea name="description" id="description" rows="20" cols="50" required>Enter theory description here... </textarea> 
						</label>
					</div>
				</section>						
			</div>
		</div> 
			<button type="submit" name="submit" class="submit">Submit</button>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><font color="black">Close</font></button>
				</div>
	</div>
</form>

	<!-- Script -->
	<script type="text/javascript">
	
		// Initialize CKEditor
		CKEDITOR.replace('description',{

			width: "470px",
        	height: "200px"
   
		}); 
	
    	
	</script>

</body>
</html>
