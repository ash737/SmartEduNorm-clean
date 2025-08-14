<?php

include('./process/connection.php');
 
  //check for valid user
session_start();

if($_SESSION['user_name']){
	
}else{
	echo'Error: You can\'t access this page directly.';
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>ArithmeticNorm </title>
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

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
	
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


.container input {
  width: 20%;
  clear: both;
}



	<?php include('./lib/cssheader.php'); ?>

</style>

<header>
	 <?php 
		 if($_SESSION['position']=="normal_user"){
			include('./lib/navNormalUser.php'); 
		}
		else if($_SESSION['position']=="Admin"){
			include('./lib/navAdmin.php'); 
		}
	 ?>
</header>

<!-- body -->
<body>

	<!-- Start Add Paper Modal -->
	<div class="modal fade text-center" id="addpaperModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End Add Paper Modal -->
	
	<!-- Start Add Question 2choice Modal -->
	<div class="modal fade text-center" id="addquestionModal1">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End Add Question 2choice Modal -->
	
	<!-- Start Add Question 4choice Modal -->
	<div class="modal fade text-center" id="addquestionModal2">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End Add Question 4choice Modal -->
	
	<!-- Start delete Question Modal -->
	<div class="modal fade text-center" id="deletequestionModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End delete Question Modal -->
	
	<!-- Start update Question Modal -->
	<div class="modal fade text-center"  id="updatequestionModal">
	  <div class="modal-dialog" >
		<div class="modal-content" >
		</div>
	  </div>
	</div>
	<!-- End update Question Modal -->
	
	<!-- Start delete paper Modal -->
	<div class="modal fade text-center"  id="deletepaperModal">
	  <div class="modal-dialog" >
		<div class="modal-content" >
		</div>
	  </div>
	</div>
	<!-- End Delete Paper Modal -->
	
<div style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 40px; border-style: non; margin-bottom: 10px; ">
    <div id="wrap">
		<div class="container">		
			<table>
				<tr>
					
					<td valign="top" style=" width: %; ">
						<label class="col-md-15 control-label" for="filebutton"><h3>Exam Papers</h3></label>
						<div class="col-md-15">
							<?php
								$sqltable = mysqli_query($conn, "select * from exam_paper");
								while($row= mysqli_fetch_assoc($sqltable)){
									?>
									<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=<?php echo $row['examPaperID']; ?>">
										<font><?php echo "<h4>".$row['examTitle']."</h4>"."<br />" ?></font>
									</a>
									<?php
								}
							?>
						</div>	
						<?php
							if(!empty($_SESSION['position'])){
								if($_SESSION['position']=="Admin"){
									?>		
									<table>
										<tr>
											<td>
											<li style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 10px;">
												<a  href="./process/addExamPaper.php"   type="button" class="btn btn-default" data-toggle="modal" data-target="#addpaperModal" >
													<font>Add Paper</font>
												</a>
											</li>
											</td>
											
											<td>
											<li style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 10px;">
												<a  href="./process/deletepaper.php?id=<?php 	if(!empty($_GET['id'])){
																									echo $_GET['id'];
																								}?>" alt="delete the question"  type="button" class="btn btn-default" data-toggle="modal" data-target="#deletepaperModal" >
													<font color="red">x</font>
												</a>
											</li>
											</td>
										</tr>
									</table>
									<?php
								}
							}
						?>
					</td>
					
					<td valign="top" style=" color: black; border-radius: 0px 0px 0px 0px; width: 500%; height: 50px; margin:20 auto; margin-top: 20px; border-style: non; margin-bottom: 20px; " >
						<div class="row">
							<form id="regForm" novalidate action="results.php" onsubmit="myFunction(e)">
								<?php
								
									if(!empty($_GET['id'])){
										$id = $_GET['id'];
										$fetchtarget = mysqli_query($conn, "select * from exam_paper where examPaperID= '".$_GET['id']."' ");
										$row= mysqli_fetch_assoc($fetchtarget);
																	
										echo "<center>"."<h4>"."<b>".$row["examTitle"]."</b>"."</h4>"."</center>"."<br>"."<br>";
										
										$fetchquestion = mysqli_query($conn, "select * from question where examPaperID= '".$_GET['id']."' ORDER BY questionID ");
										
										while($row1= mysqli_fetch_assoc($fetchquestion)){
											?>
												<!-- One "tab" for each step in the form: -->
											<div class="tab"><?php echo $row1["question_statment"]; ?> <br>
												<section>
													<?php
														$fetchchoices = mysqli_query($conn, "select * from choice where questionID= '".$row1["questionID"]."' ORDER BY choiceID ");
														
														while($row2= mysqli_fetch_assoc($fetchchoices)){
															?>		
															<div class="radio-container">
																<input type="radio" name="options" id="options" value="<?php echo $row2["choiceStatment"]; ?>" oninput="this.className = ''" required>
																<label>
																	<?php echo $row2["choiceStatment"]; ?>
																</label>
															</div>	
															<?php
														}
													?>
												</section>
											
												<?php
											
												if(!empty($_SESSION['position'])){
													if($_SESSION['position']=="Admin"){
														?>	
														<table>
															<tr>
																<td>
																<li>
																	<label for="Name" class="col col-10"><b>
																		<a  href="./process/updatequestion.php?id=<?php echo $row1['questionID']; ?>" alt="update the question" ype="button" class="btn btn-default" data-toggle="modal" data-target="#updatequestionModal" >
																			<font>update</font>
																		</a>
																	</label>
																</li>
																</td>
																
																<td>
																<li>
																	<label for="Name" class="col col-10"><b>
																		<a  href="./process/deletequestion.php?id=<?php echo $row1['questionID']; ?>" alt="delete the question"  type="button" class="btn btn-default" data-toggle="modal" data-target="#deletequestionModal" >
																			<font color="red">x</font>
																		</a>
																	</label>
																</li>
																</td>
															</tr>
														</table>
														<?php
													}
												}
											?>
											
											</div>
											
											
											<?php
											
										}
										?>
										
										<div style="overflow:auto;">
											  <div style="float:right;">
												<button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
												<button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
											  </div>
											</div>


										<!-- Circles which indicates the steps of the form: -->
										<div style="text-align:center;margin-top:40px;">
										<?php
											
											$sqltotalquestion=  mysqli_query($conn, "select * from exam_paper where examPaperID ='".$_GET['id']."' ");
											$rowtotal= mysqli_fetch_assoc($sqltotalquestion);
											for($i=0; $i<$rowtotal['totalQuestion']; $i++){
												?>
											  <span class="step"></span>
											  <?php
											}
										?>
										</div>
										
										
										<?php
										
										if(!empty($_SESSION['position'])){
											if($_SESSION['position']=="Admin"){
												?>	
												<table>
													<tr>
														<td>
															<li>
																<label for="Name" class="col col-10"><b>
																	<a  href="./process/addQuestion2Choices.php?id=<?php echo $id; ?>" type="button" class="btn btn-default" data-toggle="modal" data-target="#addquestionModal1" >
																		<font>Add Question with 2 options</font>
																	</a>
																</label>
															</li>
														</td>
														
														<td>
														<li>
															<label for="Name" class="col col-10"><b>
																<a  href="./process/addQuestion4Choices.php?id=<?php echo $id; ?>"  type="button" class="btn btn-default" data-toggle="modal" data-target="#addquestionModal2" >
																	<font>Add Question with 4 options</font>
																</a>
															</label>
														</li>
														</td>
													</tr>
												</table>
													<?php
											}
										}
										
										?>
										
										
										<?php
									}
									
									else{
										?>
										
										<table>
											<tbody> 
												<th>
													<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
													<td valign="center" >
														<h2><font color="Green"></n><br/> Please Select Exam Paper To Start </font></h2>
													</td>
												</th>
											</tbody>
										</table><br />
										<?php
										
									}
								?>
							</form>
						</div>
					</td>
				</tr>
			</table>
		</div>
    </div>	
</div>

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
	
	
	<script>
		var currentTab = 0; // Current tab is set to be the first tab (0)
		showTab(currentTab); // Display the current tab

		function showTab(n) {
		  // This function will display the specified tab of the form...
		  var x = document.getElementsByClassName("tab");

		  x[n].style.display = "block";
		  //... and fix the Previous/Next buttons:
		  if (n == 0) {
			document.getElementById("prevBtn").style.display = "none";
		  } else {
			document.getElementById("prevBtn").style.display = "inline";
		  }
		  if (n == (x.length - 1)) {
			document.getElementById("nextBtn").innerHTML = "Submit";
		  } else {
			document.getElementById("nextBtn").innerHTML = "Next";
		  }
		  //... and run a function that will display the correct step indicator:
		  fixStepIndicator(n)
		}

		function nextPrev(n) {
		  // This function will figure out which tab to display
		  var x = document.getElementsByClassName("tab");

		  // Exit the function if any field in the current tab is invalid:
		  if (n == 1 && !validateForm(currentTab)) return false;
		  // Hide the current tab:
		  x[currentTab].style.display = "none";
		  // Increase or decrease the current tab by 1:
		  currentTab = currentTab + n;
		  // if you have reached the end of the form...
		  if (currentTab >= x.length) {
			// ... the form gets submitted:
			document.getElementById("regForm").submit();
			return false;
		  }
		  // Otherwise, display the correct tab:
		  showTab(currentTab);
		}

		function validateForm(currentTab) {
		  // This function deals with validation of the form fields
		  var x, y, i, valid = true;
		  x = document.getElementsByClassName("tab");
		  y = x[currentTab].getElementsByTagName("input");
		 switch(currentTab){
				case 0:
				if(x[currentTab].querySelectorAll('input[name="options"]:checked').length < 1)
				{
					 alert("Must check some thing!");
					 return false
				}else{
						document.getElementsByClassName("step")[currentTab].className += " finish";

				}
				return true;
				break;
				case 1:
				if(x[currentTab].querySelectorAll('input[name="options"]:checked').length < 1)
				{
					 alert("Must check some thing!");
					 return false
				}
				else{

						document.getElementsByClassName("step")[currentTab].className += " finish";

				}
				return true;
				break;
				case 3:
				if(x[currentTab].querySelectorAll('input[name="options"]:checked').length < 1)
				{
					 alert("Must check some thing!");
					 return false
				}
				else{

						document.getElementsByClassName("step")[currentTab].className += " finish";
					}
				return true;
				break;
				default:
					for (i = 0; i < y.length; i++) {
				// If a field is empty...
				if (y[i].value == "") {
				  // add an "invalid" class to the field:
				  y[i].className += " invalid";
				  // and set the current valid status to false:
				  valid = false;
				}
			  }


		 }

		  // A loop that checks every input field in the current tab:

		  // If the valid status is true, mark the step as finished and valid:

		if (valid) {

			document.getElementsByClassName("step")[currentTab].className += " finish";
		}
		  return valid; // return the valid status
		}

		function fixStepIndicator(n) {
		  // This function removes the "active" class of all steps...
		  var i, x = document.getElementsByClassName("step");
		  for (i = 0; i < x.length; i++) {
			x[i].className = x[i].className.replace(" active", "");
		  }
		  //... and adds the "active" class on the current step:
		  x[n].className += " active";
		}
	</script>

<script>
$('#updatequestionModal').on('hidden.bs.modal', function () {
 location.reload();
})
</script>

<script>
function myFunction(e) {
  e.preventDefault();
  var inputValues = $(this).serialize();

  $.ajax({
    url: "results.php",
    type: "POST",
    data: inputValues
  }).done(function(data) {
    alert(data);
  });
});
</script>
<?php

	if(isset($_POST['submit'])){
		$examTitle=$_POST['examTitle'];
		$examMark=$_POST['examMark'];
		
		// Insert record
		$query = "INSERT INTO exam_paper(examTitle,examMark,user_name) VALUES('$examTitle','$examMark','".$_SESSION['user_name']."')";

		if(mysqli_query($conn,$query)){;
			print '<script>alert("New paper added successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		else{
			print '<script>alert("Error: Failed to Add new paper.");</script>';
		}
		
	}
	

	
	if(isset($_POST['addQuestion2Choices'])){
		
		$question_statment =$_POST['question_statment'];
		$choiceA= $_POST['choiceA'];
		$choiceB= $_POST['choiceB'];
		$correctAnswer= $_POST['correctAnswer'];
		$examPaperID = $_POST['examPaperID'];
		
		if($correctAnswer == "choiceA"){
			$correctAnswer = $_POST['choiceA'];
		}
		else{
			$correctAnswer = $_POST['choiceB'];
		}
		// Insert record
		$query = "INSERT INTO question(question_statment,correctAnswer,examPaperID) VALUES('$question_statment','$correctAnswer','$examPaperID')";
		
		
		if(mysqli_query($conn,$query)){
			$questionID = $conn->insert_id;
			$query1 = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceA','$questionID')";
			$query2 = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceB','$questionID')";
			
			if(mysqli_query($conn,$query1) && mysqli_query($conn,$query2)){
				print '<script>alert("New question added successfully.");</script>';
				echo("<meta http-equiv='refresh' content='0'>");
			}
		
			else{
				print '<script>alert("Error: Failed to add the question. You cannot enter commas in fields");</script>';
			}
		}
		else{
			print '<script>alert("Error: You cannot enter commas in the fields.");</script>';
		}
	}
	
	if(isset($_POST['addQuestion4Choices'])){
		
		$question_statment =$_POST['question_statment'];
		$choiceA= $_POST['choiceA'];
		$choiceB= $_POST['choiceB'];
		$choiceC= $_POST['choiceC'];
		$choiceD= $_POST['choiceD'];
		$correctAnswer= $_POST['correctAnswer'];
		$examPaperID = $_POST['examPaperID'];
		
		
		if($correctAnswer == "choiceA"){
			$correctAnswer = $_POST['choiceA'];
		}
		elseif($correctAnswer == "choiceB"){
			$correctAnswer = $_POST['choiceB'];
		}
		elseif($correctAnswer == "choiceC"){
			$correctAnswer = $_POST['choiceC'];
		}
		else{
			$correctAnswer = $_POST['choiceD'];
		}
		
		
		// Insert record
		$query = "INSERT INTO question(question_statment,correctAnswer,examPaperID) VALUES('$question_statment','$correctAnswer','$examPaperID')";
		
		if(mysqli_query($conn,$query)){
			$questionID = $conn->insert_id;
			$query1 = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceA','$questionID')";
			$query2 = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceB','$questionID')";
			$query3 = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceC','$questionID')";
			$query4 = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceD','$questionID')";
			
			if(mysqli_query($conn,$query1) && mysqli_query($conn,$query2) && mysqli_query($conn,$query3) && mysqli_query($conn,$query4)){
				
					print '<script>alert("New question added successfully.");</script>';
					echo("<meta http-equiv='refresh' content='0'>");
				
			}
		
			else{
				print '<script>alert("Error: Failed to add the question. You cannot enter commas in fields");</script>';
			}
		}
		else{
			print '<script>alert("Error: You cannot enter commas in fields.");</script>';
		}
		
	}
	
	
	if(isset($_POST['updatequestion'])){
		$questionID= $_POST['questionID'];
		$question_statment =$_POST['question_statment'];
		$correctAnswer= $_POST['correctAnswer'];
		
		$sql = "UPDATE question SET question_statment= '$question_statment', correctAnswer='$correctAnswer' where questionID='$questionID' ";	
		
		if(mysqli_query($conn,$sql)){
			print '<script>alert("Updated successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to update.");</script>';
		}
	}
	
	
	if(isset($_POST['deletequestion'])){
		
		$questionID= $_POST['questionID'];
		
		$sql1= "delete FROM choice WHERE questionID = '$questionID' ";
		$sql2= "delete FROM question WHERE questionID = '$questionID' ";
		
		if(mysqli_query($conn,$sql1)){
			if(mysqli_query($conn,$sql2)){
				print '<script>alert("Deleted successfully.");</script>';
				echo("<meta http-equiv='refresh' content='0'>");
			}
			
			else{
				print '<script>alert("Failed to delete.");</script>';
			}
		}
		
		else{
				print '<script>alert("Failed to delete.");</script>';
			}
	}
	
	
	if(isset($_POST['deletepaper'])){
				
		$examPaperID= $_POST['examPaperID'];
		
		$fetchquestion = mysqli_query($conn, "select * from question where examPaperID= '$examPaperID' ORDER BY questionID ");
		
		while($row1= mysqli_fetch_assoc($fetchquestion)){
			$questionID= $row1['questionID'];
			$sql1= "delete FROM choice WHERE questionID = '$questionID' ";
			$sql2= "delete FROM question WHERE questionID = '$questionID' ";
			mysqli_query($conn,$sql1);
			mysqli_query($conn,$sql2);
		}
		
		$sql3= "delete FROM exam_paper WHERE examPaperID = '$examPaperID' ";
		if(mysqli_query($conn,$sql3)){
			print '<script>alert("Deleted successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to delete.");</script>';
		}
		
	}
		
	
	
	

?>



<footer>
	<div class="copyright">
            <div class="container">
                <p>©  <?php echo date('Y'); ?> All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>
</body>
</html>