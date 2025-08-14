<?php

include('./connection.php');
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
	<link href="./css/style.css" rel="stylesheet" >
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
		$theory_ID=$_GET['id'];
		
		$fetchtarget = mysqli_query($conn, "select * from theory where theory_ID= '$theory_ID' ");
		$row= mysqli_fetch_assoc($fetchtarget);
	?>
	
<form method="POST" action="./theory.php" enctype='multipart/form-data'>
	<div>
		<div class="modal-content">
			<div class="modal-header">
				<center >
				<h2>Update Topic</h2> 
				</center>
				
			</div>
			<div class="row"> 
				<div>
					<br>
				</div>
				
				<section class="col col-15">
					<div>
						<label for="Name" class="col col-10"><b> Topic Name </b></label>
						<section class="col col-12">
							<input type="text" name="theoryName" value="<?php echo $row['theoryName']; ?>" required> 
							<input type="hidden" name="theory_ID" value="<?php echo $row['theory_ID']; ?>" > 
						</section>
					</div>
				</section>
				
				<section class="col col-12"> </br></br>
					<div>
						<label for="Name" class="col col-6"><b>Topic Description</b></label>		
						<label>
							<textarea id='description' name='description' ><?php echo $row['theoryDescription']; ?></textarea><br>
						</label>
					</div></br>
				</section>

				
			</div>
		</div> 
			<button type="submit" name="updatetheory" class="submit">Submit</button>
				<div class="modal-footer">
					<button type="button" class="btn btn-default"  onclick="location.reload();"  data-dismiss="modal"><font color="black">Close</font></button>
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