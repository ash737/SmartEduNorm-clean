<?php

include('./process/connection.php');

 
  //check for valid user
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- This is how you add your image below --> 
  	<link rel = "icon" type = "image/png" href = "images/notice.png" sizes="20x20">
	
	<link rel="icon" href="imgages/notice.png" type="png/gif" sizes="16x16">
    <link href="https://afeld.github.io/emoji-css/emoji.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	
	
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Theory</title>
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
	<link rel="icon" href="img/logo.jpg" type="image/gif" sizes="16x16">
    <link href="https://afeld.github.io/emoji-css/emoji.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	
		
		<!-- CKEditor -->	
	<script src="ckeditor/ckeditor.js" ></script>

 
</head>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
	
	<meta name='viewport' content='width=device-width, initial-scale=1'>
	<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.css" rel="stylesheet" type="text/css"/>
  <!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script> -->
	
<style>

	upload_max_filesize = 1000M;
	post_max_size = 1000M;
	* {
	  box-sizing: border-box;
	}

	body {
	  background-color: #f1f1f1;
	}

	.modal-ku {
	  width: 2;
	  margin: auto;
	}

	.dropdown-item {
		color: white;
		cursor: pointer;
		float: right;
		line-height: 1.5;
		}
		
	.dropdown-item:hover {
		background-color: #1C321A;
		color: #22A617;
	}
				
				

	#regForm {
	  background-color: #ffffff;
	  margin: 100px auto;
	  font-family: Raleway;
	  padding: 40px;
	  width: 70%;
	  min-width: 300px;
	}

	h1 {
	  text-align: center;  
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
		background-color: #1C321A;
		color: #22A617;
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

 
	   .stuck {
    position: fixed;
    top: 0px;
    left: 0px;
    max-height: 300%;
    width: 800px;
    background-color: #eee;
    overflow-y: scroll;
	align: center;
	}
	.stuck p {
		margin: 10px;
		text-align: center;
	}
	.not-stuck {
		margin-left: 200px;

	}
	
	.danger{
		background-color: #B22222;
		color: white;
		padding: 1px 5px;
		border: none;
		border-radius: 1px;
		cursor: pointer;
		float: left;
		
	}
	
	
	
	<?php include('./lib/cssindex.php'); ?>

</style>

<header>
	<?php
		if(!empty($_SESSION['position'])){
			if($_SESSION['position']=="normal_user"){
				include('./lib/navNormalUser.php'); 
			}
			else if($_SESSION['position']=="Admin"){
				include('./lib/navAdmin.php'); 
			}
		}
		else{
			include('./lib/navheader.php');
	}
	?>
</header>

<!-- body -->
<body>


	<!-- Add Theory Modal -->
	<div class="modal fade text-center" id="addtheoryModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- Add Theory Modal -->
	
	<!-- Update Theory Modal -->
	<div class="modal fade text-center" id="updatetheoryModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- Update Theory Modal -->
	
	<!-- delete Theory Modal -->
	<div class="modal fade text-center" id="deletetheoryModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- delete Theory Modal -->
	
	
	<!-- delete video Modal -->
	<div class="modal fade text-center" id="deletevideoModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- delete video Modal -->
	
	
	<!-- Add video Modal -->
	<div class="modal fade" id="addvideoModal" tabindex="-1" role="dialog" aria-labelledby="memberModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
			</div>
		</div>
	</div>
	<!-- Add video Modal -->
	
	<!-- sign in Modal -->
	<div class="modal fade text-center" id="signInModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- sign in Modal -->
	
	<!-- register Modal -->
	<div class="modal fade text-center" id="registerModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	
<div style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 50px; height: auto%; border-style: non; margin-bottom: 20px; ">
    <div id="wrap">	
		<table>
			<tr>
			
				<td valign="top">
					<label class="col-md-10 control-label" for="filebutton"><h3>Articles</h3></label>
					<div class="col-md-20">
						<input type="text" id="myInput" onkeyup="myFunctiona()" placeholder="Search for article..." title="Type in a name">
						<table class="table table-lg table-hover" style="width: 150%; margin: 0 auto;" id="myTable"><tbody>
							<?php
								$sqltable = mysqli_query($conn, "select * from theory order by theory_ID");
								while($row= mysqli_fetch_assoc($sqltable)){
									?>
									
									<tr>
										<td>
										<?php
										if(!empty($_SESSION['position'])){
											if($_SESSION['position']=="Admin"){
												?>
												<li>
													<label for="Name" class="col col-10"><b>
														<a  href="./process/deletetheory.php?id=<?php echo $row["theory_ID"]; ?>" alt="delete Theory"  type="button" class="fas fa-trash-alt" style="font-size:10px;color:red" data-toggle="modal" data-target="#deletetheoryModal" >
														
														</a>
													</label>	
												</li>
												
												<?php
											}
										}
										?>
										</td>
										
										<td>
										<div class="nav-tabs">
											<a  href="theory.php#<?php echo $row['theory_ID']; ?>" class="tablinks" onmouseover="openCity(event, <?php echo $row['theory_ID']; ?>)">
												<font ><?php echo "<h4>".$row['theoryName']."</h4>"; ?></font>
											</a>
										</div>
										</td>
									</tr>
									
									<?php
								}
							?>
						<tbody></table>
						
						<li class="col col-10">
						</br>
							<?php
								if(!empty($_SESSION['position'])){
									if($_SESSION['position']=="Admin"){
										?>
										<a  href="./process/addtheory.php?id=<?php echo $row["theory_ID"]; ?>"   type="button" class="fa fa-plus-square-o" style="font-size:24px;color:green" data-toggle="modal" data-target="#addtheoryModal" >
											<font size="3">Add Topic</font>
										</a>
										<?php
									}
								}
							?>
							
						</li>
						
					</div>
				</td>
			
				<td valign="top" style=" color: black; border-radius: 0px 0px 0px 0px; width: 90%; height: auto; margin:200 auto; margin-top: 80px; border-style: non; margin-bottom: 200px; " >
				
					<form id="regForm" action="testYourself.php">
	
						<!--	<center><h2>NORMALIZATION TOPICS</h2></center> -->

						<?php

							$sql1= "select * from theory";
							$res=$conn->query($sql1);
																							
							while($row=$res->fetch_assoc()){		
								?>
									
								<!-- One "tab" for each step in the form: -->
								<div class="tab" id="<?php echo $row["theory_ID"]; ?>"  valign="top">
									</br></br>
									<?php
											echo "<h4>"."<b>".$row["theoryName"]."</b>"."</h4>"."<h6>";
										?>
											<li>
												<font>by 	<?php
												
																$sql2="select FName, LName from user where user_name= '".$row['user_name']."' ";
																$res2=$conn->query($sql2);				
																while($row2=$res2->fetch_assoc()){
																	echo $row2['FName']." ".$row2['LName']."</h6>"; 
																}
															?>
												</font>
											</li>
											</br>
											
											<article>	
													
												<?php
												echo "<font align='top'>".$row["theoryDescription"]."</font>";
												if(!empty($_SESSION['position'])){
													if($_SESSION['position']=="Admin"){
														?>		
														<a  href="./process/updatetheory.php?id=<?php echo $row["theory_ID"]; ?>" alt="delete the question"  type="button" class="fas fa-pen" style="color:green" data-toggle="modal" data-target="#updatetheoryModal" >
															
														</a>
														<?php
													}
												}
												?>
											
												<?php
													$fetchVideos = mysqli_query($conn, "select * from videos where theory_ID='".$row["theory_ID"]."' ORDER BY video_ID DESC");
																													
													while($row2= mysqli_fetch_assoc($fetchVideos)){
														
															echo '<br>';
															$location = $row2['videoLocation'];
															$name = $row2['videoName'];
															$video_ID=$row2["video_ID"];
														  
															
															echo "<div style='float:'>
																  <video src='".$location."' controls width='830' height='auto' ></video>     
																  <br>
																</div>";
															   
															

																if(!empty($_SESSION['position'])){
																	if($_SESSION['position']=="Admin"){
																		?>		
																		<li>
																			<a  href="./process/deletevideo.php?id=<?php echo $video_ID; ?>" alt="delete the question"  type="button" class="fas fa-trash-alt" style="color:red" data-toggle="modal" data-target="#deletevideoModal" >
																				
																			</a>
																		</li>
																		<?php
																	}
																}
															echo '<br>';
													}
													
												
													?>	
											</article>
								</div>
								<?php
							}
								?>			
					</form>
				</td>
			</tr>
		</table>										
												
		<div style="overflow:auto;">
		  <div style="float:right;">
			<button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
			<button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
		  </div>
		</div>
		
	 </div>
</div>		

		
	
	<!-- Circles which indicates the steps of the form: -->
	<div style="text-align:center;margin-top:40px;">
		<?php								
		$sqltotaltheory=  mysqli_query($conn, "select * from theory ");
		while($rowtotal= mysqli_fetch_assoc($sqltotaltheory)){
			?>
		  <span class="step"></span>
		  <?php
		}

		?>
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
	function openCity(evt, cityName) {
	  var i, tab, tablinks;
	  tab = document.getElementsByClassName("tab");
	  for (i = 0; i < tab.length; i++) {
		tab[i].style.display = "none";
	  }
	  tablinks = document.getElementsByClassName("tablinks");
	  for (i = 0; i < tablinks.length; i++) {
		tablinks[i].className = tablinks[i].className.replace(" active", "");
	  }
	  document.getElementById(cityName).style.display = "block";
	  evt.currentTarget.className += " active";
	}
	</script>

	<!-- Script -->
	<script type="text/javascript">
	
		// Initialize CKEditor
		CKEDITOR.replace('description',{

			width: "470px",
        	height: "200px"
   
		}); 
	
    	
	</script>


<!-- Table search update -->
	<script>
            function myFunctiona() {
                var input, filter, table, tr, td, i, txtValue;
                input = document.getElementById("myInput");
                filter = input.value.toUpperCase();
                table = document.getElementById("myTable");
                tr = table.getElementsByTagName("tr");
                for (i = 0; i < tr.length; i++) {
                    td = tr[i].getElementsByTagName("td")[1];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                        } else {
                            tr[i].style.display = "none";
                        }
                    }
                }
            }
</script>
<!-- Table search update -->
<?php
	if(!empty($_SESSION['user_name'])){
	?>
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
				  document.getElementById("nextBtn").innerHTML = "Test Myself";
				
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
			/*  for (i = 0; i < y.length; i++) {
				// If a field is empty...
				if (y[i].value == "") {
				  // add an "invalid" class to the field:
				  y[i].className += " invalid";
				  // and set the current valid status to false:
				  valid = false;
				}
			  }*/
			  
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
		<?php
	}
	else{
		?>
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
				document.getElementById("nextBtn").style.display = "none";
				document.body.scrollTop = 0; // For Safari
				document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
			  } else {
				document.getElementById("nextBtn").innerHTML = "Next";
				document.getElementById("nextBtn").style.display = "inline";
				document.body.scrollTop = 0; // For Safari
				document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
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
			/*  for (i = 0; i < y.length; i++) {
				// If a field is empty...
				if (y[i].value == "") {
				  // add an "invalid" class to the field:
				  y[i].className += " invalid";
				  // and set the current valid status to false:
				  valid = false;
				}
			  }*/
			  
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
		<?php
	}
	?>	
<script>
            function myFunction() {
                var input, filter, table, tr, td, i, txtValue;
                input = document.getElementById("myInput");
                filter = input.value.toUpperCase();
                table = document.getElementById("myTable");
                tr = table.getElementsByTagName("tr");
                for (i = 0; i < tr.length; i++) {
                    td = tr[i].getElementsByTagName("td")[1];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                        } else {
                            tr[i].style.display = "none";
                        }
                    }
                }
            }
</script>

<script>

    $('#deleteModal').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var recipient = button.data('video_ID') // Extract info from data-* attributes
          var modal = $(this);
          var dataString ='video_ID=' + recipient;

            $.ajax({
                type: "post",
                url: "./process/deletevideo.php",
                data: dataString,
                cache: false,
                success: function (data) {
                    console.log(data);
                    modal.find('.dash').html(data);
                },
                error: function(err) {
                    console.log(err);
                }
            });
    })
</script>

<script>
$('#updatetheoryModal').on('hidden.bs.modal', function () {
 location.reload();
})
</script>

<script>
$('#addtheoryModal').on('hidden.bs.modal', function () {
 location.reload();
})
</script>



<?php

	if(isset($_POST['submit'])){
		$TheroyName=$_POST['TheoryName'];
		$description=$_POST['description'];
		$user_name=$_SESSION['user_name'];
		
		// Insert record
		$procedure = "CREATE PROCEDURE insert_theory (IN theoryName VARCHAR(250),IN theoryDescription longtext, IN user_name VARCHAR(20))
													INSERT INTO	theory (theoryName,theoryDescription,user_name) VALUES 
															(theoryName,theoryDescription,user_name)";
		if(mysqli_query($conn, "DROP PROCEDURE IF EXISTS insert_theory"))
		{
			if(mysqli_query($conn,$procedure))
			{
				$sql = "CALL insert_theory('$TheroyName','$description','".$_SESSION['user_name']."')";
				$result = mysqli_query($conn,$sql);
			}
		}
	//	$query = "INSERT INTO theory(theoryName,theoryDescription,user_name) VALUES('$TheroyName','$description','".$_SESSION['user_name']."')";

		if($result){
			print '<script>alert("Topic added successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		else{
			print '<script>alert("Error: Failed to Add Topic.");</script>';
		}
		
	}
		
	if(isset($_POST['uploadvideo'])){
		
		$theory_ID=$_POST['theory_ID'];
		$maxsize = 5242880 * 10; // 350MB
	
		if(isset($_FILES['file']['name']) && $_FILES['file']['name']){
		   $name = $_FILES['file']['name'];
		   $target_dir = "videos/";
		   $target_file = $target_dir . $_FILES["file"]["name"];

		   // Select file type
		   $extension = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

		   // Valid file extensions
		   $extensions_arr = array("mp4","avi","3gp","mov","mpeg");

		   // Check extension
		   if( in_array($extension,$extensions_arr) ){
		 
				  // Check file size
				if(($_FILES['file']['size'] >= $maxsize) || ($_FILES["file"]["size"] == 0)) {
					print '<script>alert("File too large. File must be less than 35MB.");</script>';
				}else
					{
						 // Upload
						if(move_uploaded_file($_FILES['file']['tmp_name'],$target_file)){
							
							
						   // Insert record
						   $procedureVideo = "CREATE PROCEDURE insert_video(IN videoName VARCHAR(250),IN videoLocation longtext, IN theory_ID int(10))
													INSERT INTO	videos(videoName,videoLocation,theory_ID) VALUES 
															(videoName,videoLocation,theory_ID)";
							if(mysqli_query($conn, "DROP PROCEDURE IF EXISTS insert_video"))
							{
								if(mysqli_query($conn,$procedureVideo))
								{
									$query = "CALL insert_video('".$name."','".$target_file."','$theory_ID')";
								//	$result = mysqli_query($conn,$sql);
								}
							}
							
						//   $query = "INSERT INTO videos(videoName,videoLocation,theory_ID) VALUES('".$name."','".$target_file."','$theory_ID')";
						
						   if(mysqli_query($conn,$query)){;
								print '<script>alert("Upload successfully.");</script>';
								echo("<meta http-equiv='refresh' content='0'>");
						   }
						}
					}

		    } else{
			   print '<script>alert("Invalid file extension.");</script>';
		   }
	    } else{
		   print '<script>alert("Please select a file.");</script>';
	   }
		echo("<meta http-equiv='refresh' content='0'>");
	}
	
	if(isset($_POST['deletevideo'])){
		
		$video_ID=$_POST['video_ID'];
		
		$sql3 = "SELECT * from videos where video_ID='$video_ID'";
		$result = mysqli_query($conn,$sql3);
		$row = mysqli_fetch_array($result);
		$fileloc = $row['videoLocation'];
		$query1 = "delete from videos where video_ID='$video_ID'";
			
						
	   if(mysqli_query($conn,$query1)){;
			unlink($fileloc);
			print '<script>alert("Deleted successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
			
	   }
	   else {
			print '<script>alert("Error: ");</script>';
	   }
	}
	
	
	
	if(isset($_POST['deletetheory'])){
		
		$theory_ID= $_POST['theory_ID'];
		
		$sql1= "delete FROM videos WHERE theory_ID = '$theory_ID' ";
		$sql2= "delete FROM theory WHERE theory_ID = '$theory_ID' ";
		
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
	
	
	if(isset($_POST['deletevideo'])){
		
		$video_ID= $_POST['video_ID'];
		
		$sql1= "delete FROM videos WHERE video_ID = '$video_ID' ";
		
		if(mysqli_query($conn,$sql1)){
			print '<script>alert("Deleted successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to delete.");</script>';
		}
	}


	if(isset($_POST['updatetheory'])){
				
		$theory_ID= $_POST['theory_ID'];
		$theoryName = $_POST['theoryName'];
		$description= $_POST['description'];
		
		$sql = "UPDATE theory SET theoryName= '$theoryName', theoryDescription='$description' where theory_ID='$theory_ID' ";	
		
		if(mysqli_query($conn,$sql)){
			print '<script>alert("Updated successfully.");</script>';
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
		else{
			print '<script>alert("Failed to update.");</script>';
		}
		
	}
?>
	
	<form>
	</form>	
	
	<footer>
		<div class="copyright">
				<div class="container">
					<p>© 2021 All Rights Reserved.</a></p>
			   
				</div>
		</div>
	</footer>
	
</body>


</html>