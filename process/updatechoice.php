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
	<?php include('../lib/cssheader.php'); ?>

#correctAnswer{
 width:150px;   
}
#correctAnswer option{
  width:50px;   
}
</style>

<body>   
	<?php

			 $conn = new mysqli("localhost", "root", "", "arithnorm");
			 
			 /* check connection */
			 if ($conn->connect_errno) {
				printf("Connect failed: %s\n", $conn->connect_error);
				exit();
			}
			$choiceID= $_POST['choiceID'];
		//	$choiceID=isset($_POST['id']) ? $_POST['id'] : '';
			
			$fetchtarget = mysqli_query($conn, "select * from choice where choiceID= '$choiceID' ");
			$row= mysqli_fetch_assoc($fetchtarget);
	?>
	
<form method="POST" action="./testYourself.php" enctype='multipart/form-data'>
	<div>
		<div class="modal-content">
			<div class="modal-header">
				<center >
				<h2>Update The Option</h2>
				</center>
				
			</div>
			<div class="row"> 
				<div>
					<br>
				</div>
				
				<section class="col col-18">
							<div>
									<label for="Name"><b> Option Statement </b></label>							
										<label class="col col-18">
											<input type="text" name="choiceStatment" value="<?php echo $row['choiceStatment']; ?>" required>
											<input type="hidden" name="choiceID" value="<?php echo $row['choiceID']; ?>" > 
										</label>
							</div>
				</section>
				
				
							
			</div>
		</div> 
			<button type="submit" name="updateoption" class="submit">Submit</button>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><font color="black">Close</font></button>
				</div>
	</div>
</form>

</body>
</html>