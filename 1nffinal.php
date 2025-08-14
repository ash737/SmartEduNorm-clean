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
    <title>1NF </title>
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
							</br></br>
						
							<?php
						  
							if(isset($_POST['submit'])){
								  
								$target = $_POST['target'];
								$primary = explode(",", $_POST['primary']);
								
								?>
								<table class="table table-lg table-hover" id="myTable">
									<tr align="center" ><br/><br/><h1><font color="green">1NF</font></h1></tr>
								</table>	
								<?php
								find1NF($target, $primary);
								
								
							}
							 ?>
							<div style="width: 690px;  background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px; ">
								<table class="table table-lg table-hover" id="myTable">
										<tr>
											
										</tr>
									<tbody>
										<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
											<table>
												<tbody> 
													<th>
														<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
														<td>
															To get 1NF you have to ensure that there are no repeating groups of data and there is a primary key as well.
														</td>
													</th>
												</tbody>
											</table><br/>
										</div>
									</tbody>
								</table>
							</div>
						</div>
					
	
				
				
						<div class="tab">
							<?php
								
							//	get_all_records($target, $correctanswerlist); // print table
							
							?>
							<div>
								<table class="table table-lg table-hover" id="myTable">
									<tr align="center" ><br/><br/><h1><font color="green">2NF</font></h1></tr>
								</table>			
										
								<?php
							//	find1NF($target, $primary);
								?> 
							<!--	<center><img src="images/arrow.png" width="80" height="80"  alt="#"></center> -->
								<?php
							//	find2NF($target, $primary); // print partial table
								
								?>
								
								<div style="width: 690px;  background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px; ">
									<table class="table table-lg table-hover" id="myTable">
											<tr>
												
											</tr>
										<tbody>
											<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
												<table>
													<tbody> 
														<th>
															<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
															<td>
																In 2NF, you have to determine the partial dependencies which is one attribute determines another attribute.
															</td>
														</th>
													</tbody>
												</table><br />
											</div>
										</tbody>
									</table>
								</div>
								
								<center><img src="images/example2NF.jpg" width="600" height="600"  alt="#"></center>
								
								<div style="width: 900; background-color: white; color: black; border-radius: 10px 10px 10px 10px; margin:20 auto; margin-top: 0px; margin-bottom: 20px; ">
									<b>Table above shows example of 1NF. The combination of ID and Course Title is unique for each record, together these two fields serve as a composite primary key.
									</br>
									The partial dependencies of this table are:</b>
									</br> 
									
									ID 
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									First Name
									</br> 
									
									ID
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									Last Name
									</br> 
									
									ID
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									Marital status
									</br>
									
									Course Title
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									Fee
									</br>
									
									Course Title
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									Qualification
									</br>
									
									ID
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									Grade
									</br>
									
									Course Title
									<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
									Grade
									</br>
									
									Means that the attribute in the left hand determine the attribute in the right hand. </br>
									The fee and qualification attributes are both about the same things as a course title attribute so that they are functionally dependent on the course title attribute. 
									</br>Whenever we have a physics course title,  we have 1800£ fee and advanced level qualification and so on.
									</br>
								</div>
							</div>	
						</div>		
						
						<div class="tab">
							<div>
								<table class="table table-lg table-hover" id="myTable">
									<tr align="center" ><br/><br/><h1><font color="green">3NF</font></h1></tr>
								</table>
								
								<div style="width: 690px;  background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px; ">
									<table class="table table-lg table-hover" id="myTable">
											<tr>
												
											</tr>
										<tbody>
											<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
												<table>
													<tbody> 
														<th>
															<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
															<td>
																In 3NF, you have to determine the transitive dependency which is an indirect relationship between values.
															</td>
														</th>
													</tbody>
												</table><br />
											</div>
										</tbody>
									</table>
								</div>
								
								<center><img src="images/example3NF.jpg" width="900" height="900"  alt="#"></center>
								
								<div style="width: 900; background-color: white; color: black; border-radius: 10px 10px 10px 10px; margin:20 auto; margin-top: 0px; margin-bottom: 20px; ">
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
								
								</div>
							</div>
						
						</div>
						
									
						<div class="tab">
							<div id="wrap"><br />
								<div class="container">
									<div class="row" style="margin:0 auto;">
										<?php
										find1NF($target, $primary);
										?>					

																
										<div style="width: 690px;  background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px; ">
											<table class="table table-lg table-hover" id="myTable">
													<tr>
														
													</tr>
												<tbody>
													<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
														<table>
															<tbody> 
																<th>
																	<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
																	<td>
																		From the previous explanation of 2NF, please determine the partial dependency and transitive dependency of your table.
																	</td>
																</th>
															</tbody>
														</table><br />
													</div>
												</tbody>
											</table>
										</div>
								
								
										<div id="mainContentFunctionalDependency">
											<h2 style="width:400px; border-bottom: dotted 1px;" data-toggle="tooltip" data-placement="right" title="Enter the functional dependencies that are present in your table.">Functional Dependencies</h2>
											<br/>
											<?php
											$handle = fopen($target, "r");
											if(($getData = fgetcsv($handle)) !== FALSE){
												$i=1;
												
												//number of columns
												$num = count($getData);
												$row=0;
												
												//start count rows
												$csv = Array();
												$rowcount = 1;
												$max_line_length = defined('MAX_LINE_LENGTH') ? constant('MAX_LINE_LENGTH') : 10000;
												$header = fgetcsv($handle, $max_line_length);
												$header_colcount = count($header);
												
												while (($row = fgetcsv($handle, $max_line_length)) !== FALSE) {
													$row_colcount = count($row);
													if ($row_colcount == $header_colcount) {
														$entry = array_combine($header, $row);
														$csv[] = $entry;
														
													}
													else {
														error_log("csvreader: Invalid number of columns at line " . ($rowcount + 2) . " (row " . ($rowcount + 1) . "). Expected=$header_colcount Got=$row_colcount");
														return null;
													}
													$rowcount++;
												}// end count rows
												
												$findsimilarRows= Array();
												$newRow = Array();
												if (($handle = fopen($target, "r")) !== FALSE) {
													while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
														for ($i = 0; $i < $num; $i++) { 			// get all rows values from csv file in one array
															array_push($findsimilarRows, $getData[$i]);
														}
													}
													
													
													$allRows = Array();
													$c =0;
													$a =0;
													for ($i =0; $i < $rowcount + 1; $i++){
														for ($c =$a; $c <$a + $num; $c++){
															array_push($newRow, $findsimilarRows[$c]);
														}
														$a = $a + $num;
														
														array_push($allRows, $newRow);
														$newRow = Array();
													}
													
													
												}
								
											}
											
											?>
											<form method="POST" action="./NormalForm2NF3NF.php">
												<br/>
												<TABLE id="dataTable">
													<TR>
														<TD><INPUT type="checkbox" name="chk[]"/></TD>
														<TD>
															<SELECT name="FDleft[]" class="col-76" required />
																<OPTION value=""> </OPTION>
																<?php
																for ($c =0; $c <$num; $c++){
																	?>
																	<OPTION value="<?php print_r($allRows[0][$c]);?>"> <?php print_r($allRows[0][$c]); ?> </OPTION>
																	<?php
																}
																?>
															</SELECT>
														</TD>
														
														<td>
															<img src="images/icon_arrow_right.png" width="50" height="50" style="border-bottom: dotted 1px;" data-toggle="tooltip">
														</td>
														
														<TD>
															<SELECT name="FDright[]" class="col-76" required />
																<OPTION value=""> </OPTION>
																<?php
																for ($c =0; $c <$num; $c++){
																	?>
																	<OPTION value="<?php print_r($allRows[0][$c]); ?>"> <?php print_r($allRows[0][$c]); ?> </OPTION>
																	<?php
																}
																?>
															</SELECT>
														</TD>

														
														<div style="border-radius: 0px 0px 0px 0px; margin:10 auto; " >
															<table>
																<tbody> 
																	<th>
																		<tr>
																			<font class="text-warning" >Please take a note that in the left hand we write the 
																			</br>identification key which is the determinate 
																			 and in the
																			</br>right hand, we write the dependent.</font>
																		</tr>
																		
																		<tr>
																			</br></br>
																			For example, if we write <font class="bg-secondary" color="white"> </n>ID 
																			<img src="images/icon_arrow_right.png" width="30" height="30" style="border-bottom: dotted 1px;" data-toggle="tooltip">

																			name </n> </font>, means that</br> name is functionally dependent on the ID which is </br> the PK in the relation. In another word, the ID </br> attribute is uniquely determinacy of the name-value. 
																		</tr>
																	</th>
																</tbody>
															</table><br />
														</div>
													</TR>
												</TABLE>
												</br></br>
												
												<INPUT type="button" class="btn btn-primary" value="Add Another Dependency" onclick="addRow('dataTable')" />
												<INPUT type="button" class="btn btn-warning" value="Delete Dependency" onclick="deleteRow('dataTable')" />
												
												<?php
												for ($c =0; $c <$num; $c++){
													?>
													<input type="hidden" name="allRows[]" id="allRows" value="<?php print_r($allRows[0][$c]); ?>" />
													<?php
												}
												?>
												<input type="hidden" name="target" id="target" value="<?php echo $target; ?>" />
												<input type="hidden" name="primary" id="primary" value="<?php echo $_POST['primary']; ?>" />
												</br></br></br><button type="submit" name="submit" class="FD">Submit</button>
											</form>	
										</div>										
									</div>
								</div>
							</div>
						</div>
								
						
						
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


<SCRIPT language="javascript">
		function addRow(tableID) {

			var table = document.getElementById(tableID);

			var rowCount = table.rows.length;
			var row = table.insertRow(rowCount);

			var colCount = table.rows[0].cells.length;

			for(var i=0; i<colCount; i++) {

				var newcell	= row.insertCell(i);

				newcell.innerHTML = table.rows[0].cells[i].innerHTML;
				//alert(newcell.childNodes);
				switch(newcell.childNodes[0].type) {
					case "text":
							newcell.childNodes[0].value = "";
							break;
					case "checkbox":
							newcell.childNodes[0].checked = false;
							break;
					case "select-one":
							newcell.childNodes[0].selectedIndex = 0;
							break;
				}
			}
		}

		function deleteRow(tableID) {
			try {
			var table = document.getElementById(tableID);
			var rowCount = table.rows.length;

			for(var i=0; i<rowCount; i++) {
				var row = table.rows[i];
				var chkbox = row.cells[0].childNodes[0];
				if(null != chkbox && true == chkbox.checked) {
					if(rowCount <= 1) {
						alert("Cannot delete all the rows.");
						break;
					}
					table.deleteRow(i);
					rowCount--;
					i--;
				}


			}
			}catch(e) {
				alert(e);
			}
		}

	</SCRIPT>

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
                <p>© <?php echo date('Y'); ?> All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>

</html>