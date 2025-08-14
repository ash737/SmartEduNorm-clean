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

	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- This is how you add your image below --> 
  	<link rel = "icon" type = "image/png" href = "images/notice.png" sizes="20x20">
	
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Test Yourself</title>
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
	<meta name='viewport' content='width=device-width, initial-scale=1'>
	<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
	<link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
</head>

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	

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
	
	<!-- Start update Paper Modal -->
	<div class="modal fade text-center" id="updatepaperModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End update Paper Modal -->
	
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
	
	<!-- Start Add Option Modal -->
	<div class="modal fade text-center" id="addoptionModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End Add Option Modal -->
	
	<!-- Start Update Option Modal -->
	<div class="modal fade text-center"  id="upateoptionModal">
	  <div class="modal-dialog" >
		<div class="modal-content" >
		</div>
	  </div>
	</div>
	<!-- End Update Option Modal -->
	
	<!-- Start delete Question Modal -->
	<div class="modal fade text-center" id="deletequestionModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End delete Question Modal -->
	
	<!-- update question Modal -->
	<div class="modal fade" id="updatequestionModal" tabindex="-1" role="dialog" aria-labelledby="memberModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header bg-info">
					<h4 class="modal-title" style="color: white;" id="memberModalLabel">update question</h4>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
				   
				</div>
				<div class="dash">

				</div>

			</div>
		</div>
	</div>
	<!-- End update question Modal -->

	<!-- Start delete Option Modal -->
	<div class="modal fade text-center" id="deleteoptionModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- End delete Option Modal -->
	
	<!-- Start update Question Modal 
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
							if(!empty($_SESSION['position'])){
								if($_SESSION['position']=="Admin"){
									$sqltable = mysqli_query($conn, "select * from exam_paper ");
									while($row= mysqli_fetch_assoc($sqltable)){
										?>
										<table><tr>
										<td valign="top" style="mergin 10;">
										<?php
											if($row['status'] == "open"){
												
												?>
												<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?idstatue=<?php echo $row['examPaperID']; ?>&status=<?php echo "close"; ?>">
													<i class="fa fa-eye" style="font-size:24px"></i>
												</a>
												<?php
											}
											else{
												?>
												<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?idstatue=<?php echo $row['examPaperID']; ?>&status=<?php echo "open"; ?>">
													<i class="fa fa-eye-slash" style="font-size:24px"></i>
												</a>
												<?php
											}
											?>
										</td>
										
										<td>
										<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=<?php echo $row['examPaperID']; ?>">
											<font><?php echo "<h4>".$row['examTitle']."</h4>"."<br />" ?></font>
										</a>
										</td>
										</tr></table>
										<?php
									}
								}
								else{
									$sqltable = mysqli_query($conn, "select * from exam_paper where status = 'open' ");
									while($row= mysqli_fetch_assoc($sqltable)){
										?>
										<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=<?php echo $row['examPaperID']; ?>">
											<font><?php echo "<h4>".$row['examTitle']."</h4>"."<br />" ?></font>
										</a>
										<?php
									}
								}
							}
							?>
						</div>	
						</br></br></br>
						
						<?php
							if(!empty($_SESSION['position'])){
								if($_SESSION['position']=="Admin"){
									?>		
									<table>
										<tr>
											<td style="margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 10px;">
												<li >
													<label for="Name" class="col col-10"><b>
														<a  href="./process/addExamPaper.php"   type="button" class="fa fa-plus-square-o" style="font-size:24px" data-toggle="modal" data-target="#addpaperModal" >
														
														</a>
													</label>
												</li>
											</td>
											
											<td style="margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 10px;">
												<li >
													<label for="Name" class="col col-10"><b>
														<a  href="./process/updateExamPaper.php?id=<?php 	if(!empty($_GET['id'])){
																											echo $_GET['id'];
																										}?>"   type="button" class="far fa-edit" style="font-size:22px" data-toggle="modal" data-target="#updatepaperModal" >
														
														</a>
													</label>
												</li>
											</td>
											
											<td style="margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 10px;">
												<li>
													<label for="Name" class="col col-10"><b>	
														<a  href="./process/deletepaper.php?id=<?php 	if(!empty($_GET['id'])){
																											echo $_GET['id'];
																										}?>" alt="delete the question"  type="button" class="fas fa-trash-alt" style="font-size:22px;color:red" data-toggle="modal" data-target="#deletepaperModal" >
														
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
					</td>
					</br></br></br>
					
					<td valign="top" style=" color: black; border-radius: 0px 0px 0px 0px; width: 500%; height: 50px; margin:20 auto; margin-top: 20px; border-style: non; margin-bottom: 20px; " >
						<div class="row">
							<form id="regForm" action="testYourself.php" method="post">
								<?php
								
									if(!empty($_GET['id'])){
										$id = $_GET['id'];
										
										if(empty($_GET['status'])){
											
											
											$fetchtarget = mysqli_query($conn, "select * from exam_paper where examPaperID= '".$_GET['id']."' ");
											$row= mysqli_fetch_assoc($fetchtarget);
																		
											echo "<center>"."<h4>"."<b>".$row["examTitle"]."</b>"."</h4>"."</center>"."<br>"."<br>";
											
											$fetchquestion = mysqli_query($conn, "select * from question where examPaperID= '".$_GET['id']."' ORDER BY questionID ");
											$i = 0;
											while($row1= mysqli_fetch_assoc($fetchquestion)){
												$A = 65;
												$i++;
												
												?>
													<!-- One "tab" for each step in the form: -->
												<div class="tab">
													<label>
														<b>Question <?php echo $i; ?> :
													</label>
													</br></br>
													
													<?php echo $row1["question_statment"]; ?> </b><br>
													<section>
													</br>
													
													
														<?php
															$fetchchoices = mysqli_query($conn, "select * from choice where questionID= '".$row1["questionID"]."' ORDER BY choiceID ");
															$options=array();
															while($row2= mysqli_fetch_assoc($fetchchoices)){
																$options[] = $row2["choiceID"];
																
																?>	
																<table>
																	<tr>
																		<input type="radio" name="options[<?php echo $row1["questionID"]; ?>]" id="options[<?php echo $row1["questionID"]; ?>]" value="<?php echo $row2["choiceStatment"]; ?>" oninput="this.className = ''" />
																	</tr>
																	
																	<td>
																			<?php 
																			echo chr($A) . PHP_EOL . ")"."  ";
																			echo " ".$row2["choiceStatment"]; 
																			if(!empty($_SESSION['position'])){
																				if($_SESSION['position']=="Admin"){
																					?>
																					<a class="upateoptionModal" href="#upateoptionModal" data-toggle="modal" data-target="#upateoptionModal"  data-id="<?php echo $row2["choiceID"];?>"> 
																						<i class="fas fa-pencil-alt"></i>
																					</a>
																					
																					<a class="deleteoptionModal" href="#deleteoptionModal" data-toggle="modal" data-target="#deleteoptionModal"  data-id="<?php echo $row2["choiceID"];?>"> 
																						<i class="fas fa-trash" style="color:red"></i>
																					</a>
																					<?php
																				}
																			}
																			?>
																	</td>
																</table>
																<?php
																$A++;
															}
															
														?>
													
													
													</br>
													</section>
													<input type="hidden" name="questionID[]" value="<?php echo $row1["questionID"];?>" >
													<?php
												
													if(!empty($_SESSION['position'])){
														if($_SESSION['position']=="Admin"){
															?>	
															<table>
																<tr>
																
																	<td>
																		<li>
																			<label for="Name" class="col col-10"><b>
																				<a class="addoptionModal" href="#addoptionModal" data-toggle="modal" data-target="#addoptionModal"  data-id="<?php echo $row1["questionID"];?>"> 
																					<i class="fa fa-plus"></i>
																				</a>
																			</label>
																		</li>
																	</td>
																	
																	<td>
																		<li>
																			<label class="col col-10"><b>
																			<?php
																		/*	echo '<a id="getUser" class="modalLink"
																							href="#updatequestionModal"
																							  data-toggle="modal"
																							  
																							  data-target="#updatequestionModal" 
																							  data-id="'.$row1["questionID"].'" >Receipt
																			</a>';*/
																			?>
																				<a id="getUser" class="modalLink" href="#updatequestionModal" data-toggle="modal" data-target="#updatequestionModal"  data-id="<?php echo $row1["questionID"];?>"> 
																					<i class='far fa-edit' style='font-size:20px;color:green'></i>
																				</a>
																			</label>
																		</li>
																	</td>
																	
																	<td>
																		<li>
																			<label class="col col-10"><b>
																				<a class="deletequestionModal" href="#deletequestionModal" data-toggle="modal" data-target="#deletequestionModal"  data-id="<?php echo $row1["questionID"];?>"> 
																					<i class="fas fa-trash-alt" style="color:red"></i>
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
																	<label for="Name" class="col col-12"><b>
																		<a  href="./process/addQuestion2Choices.php?id=<?php echo $id; ?>" type="button" class="fa fa-plus-square-o" style="font-size:24px;color:green" data-toggle="modal" data-target="#addquestionModal1" >
																			
																		</a>
																		<font>2 options</font>
																	</label>
																</li>
															</td>
															
															<td>
															<li>
																<label for="Name" class="col col-12"><b>
																	<a  href="./process/addQuestion4Choices.php?id=<?php echo $id; ?>"  type="button"  class="fa fa-plus-square-o" style="font-size:24px;color:green" data-toggle="modal" data-target="#addquestionModal2" >
																		
																	</a>
																	<font>4 options</font>
																</label>
															</li>
															</td>
														</tr>
													</table>
														<?php
												}
											}
											
											?>
											<input type="hidden" name="examPaperID" value="<?php echo $_GET['id'];?>" >
											
											<?php
										}
									}
									else{
										if(isset($_POST)){
											if(!empty($_POST['examPaperID']) && !empty($_POST['options'])){
												if(isset($_POST['options'])){
													$answer[] = $_POST['options'];
												}
												date_default_timezone_set("Asia/Kuala_Lumpur");
												$examPaperID = $_POST['examPaperID'];
												$score = 0;
												$percentage;
												$date = date('Y-m-d');
												$time = date('H:i:s');
												
												$fetchtarget = mysqli_query($conn, "select * from exam_paper where examPaperID= '$examPaperID' ");
												$row= mysqli_fetch_assoc($fetchtarget);
												$eachQuestionMark = $row['examMark']/$row['totalQuestion'];
												
												$fetchquestion = mysqli_query($conn, "select * from question where examPaperID= '$examPaperID' ORDER BY questionID ");
												while($row1= mysqli_fetch_assoc($fetchquestion)){
													
													if(!empty($answer)){
														if(!empty($answer[0][$row1['questionID']])){
															if($answer[0][$row1['questionID']] == $row1['correctAnswer']){
																$score= $score + $eachQuestionMark;
															}
														}
													}
												}
												
												$percentage = ($score/$row['examMark'])*100;
												
												$procedure = "CREATE PROCEDURE insert_results (IN time VARCHAR(10),IN date VARCHAR(10), IN totalMark float(5,2), IN percentage VARCHAR(10),
																								IN user_name VARCHAR(20), IN examPaperID INT(5) )
																INSERT INTO results(time, date,totalMark, percentage, user_name, examPaperID) VALUES(time, date, totalMark, percentage, user_name, examPaperID)";
												if(mysqli_query($conn, "DROP PROCEDURE IF EXISTS insert_results"))
												{
													if(mysqli_query($conn,$procedure))
													{
														$query = "CALL insert_results('$time' , '$date' , '$score' , '$percentage' , '".$_SESSION['user_name']."' , '$examPaperID')";
														if(mysqli_query($conn,$query)){
															?>
															<div style=" background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px; ">
																<table class="table table-lg table-hover" id="myTable">
																	<tr>
																		<th align="center" ><h1><font color="green">Score </font></h1></th> 
																		<th align="center" ><h1><font color="green">Percentage</font></h1></th> 
																	</tr>
																	
																	<td align="center"><h2> <?php echo $score." of ".$row['examMark']; ?> </h2></td>
																	<td align="center"><h2> <?php echo $percentage." %"; ?> </h2></td>
																</table>
																
																<?php
																$fetchquestion = mysqli_query($conn, "select * from question where examPaperID= '$examPaperID' ORDER BY questionID ");
																$i=0;
											
																while($row1= mysqli_fetch_assoc($fetchquestion)){
																	$i++;
																	$A=65;
																	?>
																	<div style=" background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px; ">
																		<b>Question <?php echo $i; ?> :  
																		<?php echo $row1["question_statment"]; ?></b> <br>
																		
																		<section>
																		</br>
																		
																			<?php
																				$fetchchoices = mysqli_query($conn, "select * from choice where questionID= '".$row1["questionID"]."' ORDER BY choiceID ");
																				while($row2= mysqli_fetch_assoc($fetchchoices)){
																					?>	
																					<table>
																						<tr>
																						<?php
																						if(!empty($answer)){
																							if($row2["choiceStatment"] == $row1["correctAnswer"]){
																								?>
																								<td>
																									<span style='font-size:20px;color:green'>&#10004;</span>
																								</td>
																								
																								<td>
																									<?php
																									echo chr($A) . PHP_EOL . ")  ";
																									echo "<font color='green'>".$row2["choiceStatment"]."</font>"; ?>
																								</td>
																								<?php
																							}
																							else if(!empty ($answer[0][$row1["questionID"]])){
																								if($row2["choiceStatment"] == $answer[0][$row1["questionID"]]){
																									?>
																									<td>
																										<span style='font-size:20px;color:red'>&#10008;</span>
																									</td>
																									
																									<td>
																										<?php 
																										echo chr($A) . PHP_EOL . ")  ";
																										echo $row2["choiceStatment"]; ?>
																									</td>
																									<?php
																								}
																								else{
																									?>
																									<td>
																										<span style='font-size:20px;'>&#10061;</span>
																									</td>
																									
																									<td>
																										<?php 
																										echo chr($A) . PHP_EOL . ")  ";
																										echo $row2["choiceStatment"]; ?>
																									</td>
																									<?php
																									
																								}
																							}
																							else{
																								?>
																								<td>
																									<span style='font-size:20px;'>&#10061;</span>
																								</td>
																								
																								<td>
																									<?php
																									echo chr($A) . PHP_EOL . ")  ";
																									echo $row2["choiceStatment"]; ?>
																								</td>
																								<?php
																								
																							}
																						}
																						else{
																							if($row2["choiceStatment"] == $row1["correctAnswer"]){
																								?>
																								<td>
																									<span style='font-size:20px;color:green'>&#10004;</span>
																								</td>
																								
																								<td>
																									<?php 
																									echo chr($A) . PHP_EOL . ")  ";
																									echo "<font color='green'>".$row2["choiceStatment"]."</font>"; ?>
																								</td>
																								<?php
																							}
																							else{
																								?>
																								<td>
																									<span style='font-size:20px;'>&#10061;</span>
																								</td>
																								
																								<td>
																									<?php 
																									echo chr($A) . PHP_EOL . ")  ";
																									echo $row2["choiceStatment"]; ?>
																								</td>
																								<?php
																								
																							}
																							
																							
																						}
																						?>
																						</tr>
																					</table>
																					<?php
																					$A++;
																				}
																			?>
																		</section>
																	</div>
																	<?php																	
																}
																?>


															</div>
															<?php
															
														}
													}
												}
											
											}
										}
											
									}
									if(empty($_GET['id'])){
										?>
										<table>
											<tbody> 
												<th>
													<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
													<td valign="center" >
														<h2><font color="Green"></n><br/> Please Select Exam Paper to Start </font></h2>
														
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
<?php
	if(!empty($_GET['idstatue'])){
		$id = $_GET['idstatue'];
		
		if(!empty($_GET['status'])){
			$status = $_GET['status'];
			
			$sql = "UPDATE exam_paper SET status= '$status' where examPaperID='$id' ";	
			
			if(mysqli_query($conn,$sql)){
				echo("<meta http-equiv='refresh' content='0;url=testYourself.php' ");
			}			

		}	

	}

?>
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
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


	<script>
	$(document).ready(function() {
        $(".remove-attr").click(function(){            
            $("a").removeAttr("href");
        });
    });
	</script>

	<script>
		var currentTab = 0; // Current tab is set to be the first tab (0)
		showTab(currentTab); // Display the current tab

		function showTab(n) {
		  // This function will display the specified tab of the form ...
		  var x = document.getElementsByClassName("tab");
		  x[n].style.display = "block";
		  // ... and fix the Previous/Next buttons:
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
		  // ... and run a function that displays the correct step indicator:
		  fixStepIndicator(n)
		}

		function nextPrev(n) {
		  // This function will figure out which tab to display
		  var x = document.getElementsByClassName("tab");
		  // Exit the function if any field in the current tab is invalid:
		  if (n == 1 && !validateForm()) return false;
		  // Hide the current tab:
		  x[currentTab].style.display = "none";
		  // Increase or decrease the current tab by 1:
		  currentTab = currentTab + n;
		  // if you have reached the end of the form... :
		  if (currentTab >= x.length) {
			//...the form gets submitted:
			document.getElementById("regForm").submit();
			return false;
		  }
		  // Otherwise, display the correct tab:
		  showTab(currentTab);
		}

		function validateForm() {
		  // This function deals with validation of the form fields
		  var x, y, i, valid = true;
		  x = document.getElementsByClassName("tab");
		  y = x[currentTab].getElementsByTagName("input");
		  // A loop that checks every input field in the current tab:
		  for (i = 0; i < y.length; i++) {
			// If a field is empty...
			if (y[i].value == "") {
			  // add an "invalid" class to the field:
			  y[i].className += " invalid";
			  // and set the current valid status to false:
			  valid = false;
			}
		  }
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
		  //... and adds the "active" class to the current step:
		  x[n].className += " active";
		}
	</script>


<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Latest compiled and minified JavaScript --> 
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Latest compiled and minified JavaScript --> 
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
<script src="./js/jquery-3.3.1.min.js "></script>
<script src="./js/bootstrap.min.js "></script>

<!-- Trigger the update modal box -->
<script>
    $('.modalLink').click(function(){
        var ordem=$(this).data('id');

        $.ajax({
                type:'POST',
                url:'./process/updatequestion.php',
                data: { questionID : ordem },
                success:function(data){
                  $(".modal-content").html(data);
                }
            });
    });

</script>

<script>
    $('.upateoptionModal').click(function(){
        var ordem=$(this).data('id');

        $.ajax({
                type:'POST',
                url:'./process/updatechoice.php',
                data: { choiceID : ordem },
                success:function(data){
                  $(".modal-content").html(data);
                }
            });
    });

</script>

<script>
    $('.addoptionModal').click(function(){
        var ordem=$(this).data('id');

        $.ajax({
                type:'POST',
                url:'./process/addoption.php',
                data: { questionID : ordem },
                success:function(data){
                  $(".modal-content").html(data);
                }
            });
    });

</script>

<script>
    $('.deletequestionModal').click(function(){
        var ordem=$(this).data('id');

        $.ajax({
                type:'POST',
                url:'./process/deletequestion.php',
                data: { questionID : ordem },
                success:function(data){
                  $(".modal-content").html(data);
                }
            });
    });

</script>

<script>
    $('.deleteoptionModal').click(function(){
        var ordem=$(this).data('id');

        $.ajax({
                type:'POST',
                url:'./process/deletechoice.php',
                data: { choiceID : ordem },
                success:function(data){
                  $(".modal-content").html(data);
                }
            });
    });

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
		$status="close";
		
		// Insert record
		$query = "INSERT INTO exam_paper(examTitle,examMark,user_name,status) VALUES('$examTitle','$examMark','".$_SESSION['user_name']."','$status')";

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
	/*   $procedurequestion = "CREATE PROCEDURE insert_question(IN question_statment longtext,IN correctAnswer VARCHAR(200), IN examPaperID int(10))
								INSERT INTO	question(question_statment,correctAnswer,examPaperID) VALUES 
										(question_statment,correctAnswer,examPaperID)";
		if(mysqli_query($conn, "DROP PROCEDURE IF EXISTS insert_question"))
		{
			if(mysqli_query($conn,$procedurequestion))
			{
				$query = "CALL insert_question('$question_statment','$correctAnswer','$examPaperID')";
			
			}
		}*/
		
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
		
	/*	 $procedurequestion = "CREATE PROCEDURE insert_question(IN question_statment longtext,IN correctAnswer VARCHAR(200), IN examPaperID int(10))
								INSERT INTO	question(question_statment,correctAnswer,examPaperID) VALUES 
										(question_statment,correctAnswer,examPaperID)";
		if(mysqli_query($conn, "DROP PROCEDURE IF EXISTS insert_question"))
		{
			if(mysqli_query($conn,$procedurequestion))
			{
				$query = "CALL insert_question('$question_statment','$correctAnswer','$examPaperID')";
		
			}
		}*/
		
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
	
	
	if(isset($_POST['addoption'])){
		
		$choiceStatment =$_POST['choiceStatment'];
		$questionID= $_POST['questionID'];
		
	
		$query = "INSERT INTO choice(choiceStatment ,questionID) VALUES('$choiceStatment','$questionID')";
		
		
			if(mysqli_query($conn,$query)){
				print '<script>alert("New option added successfully.");</script>';
				echo("<meta http-equiv='refresh' content='0'>");
			}
		
			else{
				print '<script>alert("Error: Failed to add the option. You cannot enter commas in fields");</script>';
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
			echo("<meta http-equiv='refresh' content='0'>");
			print '<script>alert("Deleted successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to delete.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
	}
	
	
	if(isset($_POST['deleteoption'])){
				
		$choiceID= $_POST['choiceID'];
		
		$fetchtarget = mysqli_query($conn, "select * from choice where choiceID= '$choiceID' ");
		$row= mysqli_fetch_assoc($fetchtarget);
		
		$fetchqu = mysqli_query($conn, "select * from question where questionID= '".$row['questionID']."' ");
		$rowqu= mysqli_fetch_assoc($fetchqu);
		
		if($rowqu['correctAnswer'] == $row['choiceStatment']){
			print '<script>alert("Please set the correct answer before delete.");</script>';
		}
		
		else{
			$sql3= "delete FROM choice WHERE choiceID = '$choiceID' ";
			if(mysqli_query($conn,$sql3)){
				print '<script>alert("Deleted successfully.");</script>';
				echo("<meta http-equiv='refresh' content='0'>");
			}
			
			else{
				print '<script>alert("Failed to delete.");</script>';
				echo("<meta http-equiv='refresh' content='0'>");
		}
		}
		
	}
	
	
	if(isset($_POST['updatePaper'])){
				
		$examPaperID= $_POST['examPaperID'];
		$examMark = $_POST['examMark'];
		$examTitle= $_POST['examTitle'];
		
		$sql = "UPDATE exam_paper SET examMark= '$examMark', examTitle='$examTitle' where examPaperID='$examPaperID' ";	
		
		if(mysqli_query($conn,$sql)){
			print '<script>alert("Updated successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to update.");</script>';
		}
		
	}
	
	
	if(isset($_POST['updateoption'])){
				
		$choiceID= $_POST['choiceID'];
		$choiceStatment = $_POST['choiceStatment'];
		
		$fetchtarget = mysqli_query($conn, "select * from choice where choiceID= '$choiceID' ");
		$row= mysqli_fetch_assoc($fetchtarget);
		
		$fetchqu = mysqli_query($conn, "select * from question where questionID= '".$row['questionID']."' ");
		$rowqu= mysqli_fetch_assoc($fetchqu);
		
		if($rowqu['correctAnswer'] == $row['choiceStatment']){
			$sq2 = "UPDATE question SET correctAnswer= '$choiceStatment' where questionID='".$row['questionID']."' ";	
			mysqli_query($conn,$sq2);
		}
		
		$sql = "UPDATE choice SET choiceStatment= '$choiceStatment' where choiceID='$choiceID' ";	
		
		if(mysqli_query($conn,$sql)){
			print '<script>alert("Updated successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to update.");</script>';
		}
		
	}
	

?>


</body>


<footer>
	<div class="copyright">
            <div class="container">
                <p>© 2021 All Rights Reserved.</a></p>
			</div>
    </div>
</footer>

</html>