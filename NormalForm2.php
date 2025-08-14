<?php

include('./process/practiceAnswersFunctions.php'); 
?>
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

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
	<meta charset="utf-8" />
</head>
<?php
		include('./lib/navheader.php');
?>
	
<style>
	<?php include('./csspractice.php'); ?>
	
</style>

<header>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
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


<div style=" border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px;  ">	
	<div>
		<div style="background-color: white; color: black; border-radius: 0px 0px 0px 0px; width: 85%; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px; ">
			<div id="wrap"><br />
				<div class="container">
					<div class="row" style="width: 90%; margin:0 auto;">
						
						<!-- One "tab" for each step in the form: -->
						<div class="tab">
							<table>
								<tr>
									<td>
										<td>
											<i class='fas fa-key' style='font-size:30px;color:green; background: green;'></i><label style=" margin:10;">PK</label>
										</td>
									</td>
								
									<td>
										<td>
											<i class='fas fa-key' style='font-size:30px;color:blue; background: blue;'></i><label style=" margin:10;">FK</label>
										</td>
									</td>
									
									<td>
										<td>
											<i class='fas fa-key' style='font-size:30px;color:gray; background: gray;'></i><label style=" margin:10;">PK & FK</label>
										</td>
									</td>
								</tr>
							</table>
							<?php
						  
							if(isset($_POST['submit'])){
								
								  
								$target = $_POST['target'];
								$primary = explode(",", $_POST['primary']);
								$FDleft = $_POST['FDleft'];
								$FDright = $_POST['FDright'];
								
								$FDleftArray = Array();
								$FDrightArray = Array();
								$aleft = Array();
								$aright = Array();
								$newtable = Array();
								$newtable2 = Array();
								$allleft = Array();
								$allRows = $_POST['allRows'];
								
								
								foreach($FDleft as $a => $b){						//store left side and right side in two array
								//	echo "  $FDleft[$a]  -  $FDright[$a] <br />";
									array_push($FDleftArray, $FDleft[$a]);
									array_push($FDrightArray, $FDright[$a]);
								}
								
								
								
								
								$countFD = count($FDleftArray);
								
							//	print_r($FDleftArray);
							//	echo "</br>";
							//	print_r($FDrightArray);
								$FD = Array();
								$AllFD = Array();
								
								for ($c =0; $c <$countFD; $c++){			//find all two sides in one array that store each functional dependency in one array
									array_push($FD, $FDleftArray[$c]);
									array_push($FD, $FDrightArray[$c]);
									array_push($AllFD, $FD);
									
									$FD = Array();
								}
								
								
							//	print_r(count($AllFD));
								
								
								
								for ($c =0; $c <$countFD; $c++){
									if (!in_array($c, $allleft)){
										for ($a =0; $a <$countFD; $a++){
											if($FDleftArray[$c] == $FDleftArray[$a]){
												if (!in_array($FDleftArray[$c], $newtable)){
													array_push($newtable, $FDleftArray[$c]);
												}
												array_push($aleft, $c);
												array_push($aleft, $a);
												array_push($allleft, $c);
												array_push($allleft, $a);
											}
										}
										
										$aleftuniq= array_unique($aleft);
										$countnewtable = count(array_unique($aleft));
										
										for ($i =0; $i <$countFD; $i++){
											if (in_array($i, $aleftuniq)){
												array_push($newtable, $FDrightArray[$i]);
											}
											else{
												
											}
										}
										array_push($newtable2, $newtable);
										$aleft = Array();
										$newtable = Array();
									}
								}
								
								
								$temallcolumn = Array();								// find the columns that have been determined by user
								for ($c =0; $c < count($newtable2); $c++){
									for ($i =0; $i < count($newtable2[$c]); $i++){
										if(!in_array($newtable2[$c][$i], $temallcolumn)){
											array_push($temallcolumn, $newtable2[$c][$i]);
										}
									}
								}
								
								
								$missedcolumn = Array();									// find the columns that have not determined by user
								for ($c =0; $c < count($allRows); $c++){
									if(!in_array($allRows[$c], $temallcolumn)){
										array_push($missedcolumn, $allRows[$c]);
									}
								}
								
								
								
								if(count($primary) > 1){
									if(!empty($missedcolumn)){
										$p = Array();
										for ($c =0; $c <count($primary); $c++){
											array_push($p, $primary[$c]);
										}
										
										for ($c =0; $c <count($missedcolumn); $c++){
											array_push($p, $missedcolumn[$c]);
										}
										array_push($newtable2, $p);
									}
									
								}
								
								
								
								
								
								
								$newtable2NFtem = $newtable2;
								$FK = Array();
								$FK2NF = Array();
								
								$newtable2NFtem2 = $newtable2NFtem;							//reindex array newtable
								ksort($newtable2NFtem2, SORT_NUMERIC);
								$newtable2NFtem = array_values($newtable2NFtem2);
								
								$tr1;
								$tr2;
								
								for ($i =0; $i < count($newtable2NFtem); $i++){
									array_push($FK ,$newtable2NFtem[$i][0]);
								}
								
								$FK2NF = $FK;
								$PKFK = Array();
								
								for ($i =0; $i < $countFD; $i++){
									if(in_array($FDrightArray[$i], $FK)){
										$tr1 = $FDleftArray[$i];
										
										for ($c =0; $c < count($newtable2NFtem); $c++){
											if($newtable2NFtem[$c][0] == $FDrightArray[$i]){
												$tr2 = $newtable2NFtem[$c][1];
												unset($newtable2NFtem[$c]);
												
												for ($c =0; $c < count($FK2NF); $c++){
													if($FK2NF[$c] == $FDrightArray[$i]){
														
														if(in_array($FK2NF[$c], $primary)){
															if(!in_array($FK2NF[$c], $PKFK)){
																array_push($PKFK, $FK2NF[$c]);
															}
														}
														
														unset($FK2NF[$c]);
													}
												}
												
												$newtable2NFtem2 = $newtable2NFtem;
												ksort($newtable2NFtem2, SORT_NUMERIC);
												$newtable2NFtem = array_values($newtable2NFtem2);

	
												for ($c =0; $c < count($newtable2NFtem); $c++){
													if($newtable2NFtem[$c][0] == $tr1){
														if(!in_array($tr2, $newtable2NFtem[$c])){
															array_push($newtable2NFtem[$c], $tr2);
														}
													}
												}
											}
										}
									}
								}
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
								
								
								for ($c =0; $c < count($FK2NF); $c++){
									if(in_array($FK2NF[$c], $primary)){
										
										if(!in_array($FK2NF[$c], $PKFK)){
											array_push($PKFK, $FK2NF[$c]);
										}
													
										unset($FK2NF[$c]);
									}
								}
								
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
								
								for ($c =0; $c < count($FK2NF); $c++){
									if(in_array($FK2NF[$c], $primary)){
										
										if(!in_array($FK2NF[$c], $PKFK)){
											array_push($PKFK, $FK2NF[$c]);
										}
											
										unset($FK2NF[$c]);
									}
								}
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
								
								
								for ($c =0; $c < count($newtable2NFtem); $c++){		
									if(in_array($newtable2NFtem[$c][0], $primary)){
										for ($i =0; $i < count($FK2NF); $i++){
											array_push($newtable2NFtem[$c], $FK2NF[$i]);
											if(!empty($missedcolumn)){
												if(count($primary) == 1){									// add missed column
													for ($m =0; $m <count($missedcolumn); $m++){
														array_push($newtable2NFtem[$c], $missedcolumn[$m]);
													}
												}
											}
											
										}
									}
									
									else{
										if(count($primary) == 1){
											if(!empty($missedcolumn)){
												for ($c =0; $c < count($newtable2NFtem); $c++){		
													$tem = Array();
													for ($p =0; $p <count($primary); $p++){
														array_push($tem, $primary[$p]);
													}
													
													for ($m =0; $m <count($missedcolumn); $m++){
														if(!in_array($missedcolumn[$m], $tem)){
															array_push($tem, $missedcolumn[$m]);
														}
													}
													
													for ($i =0; $i < count($FK2NF); $i++){
														array_push($tem, $FK2NF[$i]);
													}
												}
												array_push($newtable2NFtem, $tem);
											}	
										}
									}
								}
								
								
								$newtable2NFtem2 = $newtable2NFtem;
								ksort($newtable2NFtem2, SORT_NUMERIC);
								$newtable2NFtem = array_values($newtable2NFtem2);
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
								
								
							
								
						/*		
								
								for ($i =0; $i < count($newtable2NFtem); $i++){
									if(in_array($FK[$i], $newtable2NFtem[$i]){
										array_push($tr, $i);
									}
								}*/
								
							//	print_r($newtable2NFtem);
							//	print_r($FK2NF);
								find2NF($target, $primary, $newtable2NFtem, $FK2NF, $PKFK);
								
							//	find1NF($target, $primary);
								
								
							}
							?>
						
						</div>
					
	
				
				
						<div class="tab">
							
						</div>		
						

						
									
						<div class="tab">
							
						</div>
								
						
								<!--	<center><img src="images/example3NF.jpg" width="900" height="900"  alt="#"></center>
									
									<div style="margin:20 auto; margin-top: 20px; margin-bottom: 20px; ">
										<b>Table above shows example of 2NF, the functional dependencies of this table are:</b>
										</br> 
										
										instructor number 
										<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
										instructor name
										</br> 
										
										instructor number
										<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
										 offic
										</br> 
										
										instructor number
										<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
										department code
										</br>
										
										department code
										<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
										building
										</br>
										
										Means that the attribute in the left hand determine the attribute in the right hand 
										and we say the FD from instructor number to building is transitive via department code.
										</br>
										
									</div>-->
									
								<!--	<div style="width: 750px; color: black; border-radius: 0px 0px 0px 0px; margin:10 auto; ">
										<table>
											<tbody> 
												<th>
													<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
													<td valign="center" class="bg-success" >
														<h6><font color="white"></n><br/> Notice that in 2NF one attribute determines another attribute which called functional dependency (FD).</font></h6>
													</td>
												</th>
											</tbody>
										</table><br />
									</div>
									-->
								
						
						
					</div>
				</div>	
			</div>
		</div>	
	</div>	
				
				
	<div style="overflow:auto; " >
	  <div style="float:right;  margin-bottom: 10px;">
		<button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
		<button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
	  </div>
	</div>

	<!-- Circles which indicates the steps of the form: -->
	
	<div style="text-align:center;margin-top:40px;">
	  <span class="step"></span>
	  <span class="step"></span>
	  <span class="step"></span>
	</div>   
	
</div>

<script>
function autoSubmit()
{
    var formObject = document.forms['regForm'];
    formObject.submit();
}
</script>

<script>
	var notSubmitted = true;
	$('regForm').on('submit', function() { notSubmitted = false; });

	$(window).on("beforeunload", function() { 
		return notSubmitted ? $('regForm').submit() : null; 
	})

	$("regForm").submit(function (e) {
		 e.preventDefault();
		 // ... ajax submission goes here ...
		 return false;
	});
</script>


<script type="text/javascript">
$(document).ready(function() {
    $("#frmCSVImport").on("submit", function () {

	    $("#response").attr("class", "");
        $("#response").html("");
        var fileType = ".csv";
        var regex = new RegExp("([a-zA-Z0-9\s_\\.\-:])+(" + fileType + ")$");
        if (!regex.test($("#file").val().toLowerCase())) {
        	    $("#response").addClass("error");
        	    $("#response").addClass("display-block");
            $("#response").html("Invalid File. Upload : <b>" + fileType + "</b> Files.");
            return false;
        }
        return true;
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
			document.getElementById("nextBtn").style.display = "none";
		  } else {
			document.getElementById("nextBtn").innerHTML = "Next";
			document.getElementById("nextBtn").style.display = "inline";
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
	

<script type="text/javascript">
function submitform()
{
  document.selectform.submit();
}
</script>

</body>

<footer>
	<div class="copyright">
            <div class="container">
                <p>©  <?php echo date('Y'); ?> All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>

</html>