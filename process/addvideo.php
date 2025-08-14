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
</head>
	
<style>
	<?php include('../lib/cssheader.php'); ?>
</style>
	<body>
			<?php
				
				$theory_ID=$_GET['id'];

			?>	
					<form method="POST" action="/Norm/theory.php" enctype='multipart/form-data' role="form">
						<div>
							<div class="modal-content">
								<div class="modal-header">
									<center >
									<h2>Upload video</h2>
									</center>
									
								</div>
								<div class="row"> 
									<div>
										<br>
									</div>
									
									
									<section class="col col-12">
										<div>						
											<label>
												<input type="file" name="file" required>
												<input type="hidden" class="form-control" id="theory_ID" name="theory_ID" value="<?php echo $theory_ID; ?>">
											</label>
										</div>
									</section>		
								</div>
							</div> 
							
								<button type="submit" name="uploadvideo" class="uploadvideo">Upload</button>
									<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal"><font color="black">Close</font></button>
									</div>
						</div>
					</form>
			

	</body>
</html>