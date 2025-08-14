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
			
			$id = $_GET['id'];
	?>
	
<form method="POST" action="./testYourself.php" enctype='multipart/form-data'>
	<div>
		<div class="modal-content">
			<div class="modal-header">
				<center >
				<h2>Add New Question</h2>
				</center>
				
			</div>
			<div class="row"> 
				<div>
					<br>
				</div>
				
				<section class="col col-15">
					<div>
						<label for="Name" class="col col-10"><b> Question </b></label>
						<section class="col col-12"> <input placeholder="Enter the question without using a comma " type="text" name="question_statment" required> </section>
					</div>
				</section>
				
				<section class="col col-10"> </br></br>
					<div>
						<label for="Name" class="col col-10"><b> Choices </b></label>		
							
						<label>
							<table>
								<tr> 
								<td>
										<label for="Name" class="col col-10"><b> A </b></label>
										<section class="col col-12"> <input type="text" name="choiceA"  required> </section>
										<label for="Name" class="col col-10"><b> C </b></label>
										<section class="col col-12"> <input type="text" name="choiceC"  required> </section>
									</td>
									
									<td>
										<label for="Name" class="col col-10"><b> B </b></label>
										<section class="col col-12"> <input type="text" name="choiceB"  required> </section>
										<label for="Name" class="col col-10"><b> D </b></label>
										<section class="col col-12"> <input type="text" name="choiceD"  required> </section>
									</td>
								</tr>
							</table>
						</label>
					</div>
				</section>
				
				<section>
					<div>
						<label for="Name" class="col col-4"><b>Correct Answer </b></label>
							<select name="correctAnswer" required>
							   <option value="">Please Select the correct Option</option>
							   <option value="choiceA">option A</option>
							   <option value="choiceB">option B</option>
							   <option value="choiceC">option C</option>
							   <option value="choiceD">option D</option>
							</select>
					</div>
				</section>
				
				<input type="hidden" name="examPaperID" value="<?php echo $id ?>" >
				
							
			</div>
		</div> 
			<button type="submit" name="addQuestion4Choices" class="submit">Submit</button>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><font color="black">Close</font></button>
				</div>
	</div>
</form>


</body>
</html>