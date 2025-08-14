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
			
			$questionID = $_POST['questionID'];
		//	$questionID = isset($_POST['questionID']);
			
			$fetchtarget = mysqli_query($conn, "select * from question where questionID= '$questionID' ");
			$row= mysqli_fetch_assoc($fetchtarget);
			
			
			
	?>
	
<form method="POST" action="./testYourself.php" enctype='multipart/form-data'>
	<div>
		<div class="modal-content">
			<div class="modal-header">
				<center >
				<h2>Update Question</h2> 
				</center>
				
			</div>
			<div class="row"> 
				<div>
					<br>
				</div>
				
				<section class="col col-15">
					<div>
						<label for="Name" class="col col-10"><b> Question </b></label>
						<section class="col col-12">
							<input type="text" name="question_statment" value="<?php echo $row['question_statment']; ?>" required> 
							<input type="hidden" name="questionID" value="<?php echo $row['questionID']; ?>" > 
						</section>
					</div>
				</section>
				
				<section class="col col-12"> </br></br>
					<div>
						<label for="Name" class="col col-6"><b>Correct Answer </b></label>		
						<label>
							<table>
								<tr> 	
									<td>
										<section class="col col-12">
											<select class="col col-12" name="correctAnswer" id="correctAnswer">
												<option value="<?php echo $row['correctAnswer']; ?>"> <?php echo $row['correctAnswer']; ?></option>
												<?php
												$fetchchoices = mysqli_query($conn, "select * from choice where questionID= '$questionID' ORDER BY choiceID ");
												while($row2= mysqli_fetch_assoc($fetchchoices)){
													if($row2['choiceStatment'] !=  $row['correctAnswer']){
														?>
														<option value="<?php echo $row2['choiceStatment']; ?>"><?php echo $row2['choiceStatment']; ?></option>
														<?php
													}
												}
												?>
											</select>
										</section>
									</td>
								</tr>
							</table>
						</label>
					</div></br>
				</section>

				
			</div>
		</div> 
			<button type="submit" name="updatequestion" class="submit">Submit</button>
				<div class="modal-footer">
					<button type="button" class="btn btn-default"  data-dismiss="modal"><font color="black">Close</font></button>
				</div>
	</div>
</form>

</body>
</html>