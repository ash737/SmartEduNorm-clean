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
</style>

<body>   
	<?php

			 $conn = new mysqli("localhost", "root", "", "arithnorm");
			 
			 /* check connection */
			 if ($conn->connect_errno) {
				printf("Connect failed: %s\n", $conn->connect_error);
				exit();
			}
			
			$examPaperID=isset($_GET['id']) ? $_GET['id'] : '';
			
			$fetchtarget = mysqli_query($conn, "select * from exam_paper where examPaperID= '$examPaperID' ");
			$row= mysqli_fetch_assoc($fetchtarget);
			
		if(empty($_GET['id'])){
			?>
			<form method="POST" action="./testYourself.php" role="form">
				<div class="modal-body">
					<div class="form-group">
						<h4 for="confirm">Please select paper to update</h4> 
					</div>
					<div class="form-group">
						<input type="hidden" class="form-control" id="examPaperID" name="examPaperID" value="<?php echo $examPaperID;?>" />  
					</div>
				</div>
				
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</form>
			<?php
		}
		else{
			?>
			<form method="POST" action="./testYourself.php" enctype='multipart/form-data'>
				<div>
					<div class="modal-content">
						<div class="modal-header">
							<center >
							<h2>Update Exam Paper</h2>
							</center>
							
						</div>
						<div class="row"> 
							<div>
								<br>
							</div>
							
							<section class="col col-10">
										<div>
												<label for="Name"><b> Paper Title  </b></label>							
													<label>
														<input type="text" name="examTitle" value="<?php echo $row['examTitle']; ?>" required>
														<input type="hidden" name="examPaperID" value="<?php echo $row['examPaperID']; ?>" > 
													</label>
										</div>
							</section>
							
							<section class="col col-10">
										<div>
												<label for="Name"><b> Paper Total Mark  </b></label>							
													<label>
														<input type="number" pattern="^\d*(\.\d{0,2})?$" value="<?php echo $row['examMark']; ?>" name="examMark" required>
													</label>
										</div>
							</section>
							
										
						</div>
					</div> 
						<button type="submit" name="updatePaper" class="submit">Submit</button>
							<div class="modal-footer">
								<button type="button" class="btn btn-default" data-dismiss="modal"><font color="black">Close</font></button>
							</div>
				</div>
			</form>
			<?php
		}
?>

</body>
</html>