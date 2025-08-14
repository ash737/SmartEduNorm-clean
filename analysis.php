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
    <title>Dashboard </title>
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
	
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/Chart.min.js"></script>
	
	<link href="https://afeld.github.io/emoji-css/emoji.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	
			<!-- Load plotly.js into the DOM -->
	<script src='https://cdn.plot.ly/plotly-2.3.1.min.js'></script>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/d3/3.5.17/d3.min.js'></script>
</head>

<style>
	<?php include('./lib/cssheader.php'); ?>
	BODY {
		width: 550PX;
	}

	#chart-container {
		width: 100%;
		height: auto;
	}
</style>

<header>
	  <?php 
		 if($_SESSION['position']=="normal_user"){
			include('./lib/navNormalUser.php'); 
		}
		else if($_SESSION['position']=="Admin"){
			include('./lib/navAdmin.php'); 
		}
		else{
			include('./lib/navheader.php');
		}
	?>
</header>

<!-- body -->
<body>
	<?php
	
	$sqlcountF= "SELECT COUNT(user_name) AS totalF FROM user Group BY gender HAVING gender = 'Female' ";
	$reF = mysqli_query($conn,$sqlcountF);
	$valuesF= mysqli_fetch_assoc($reF);
	$num_rowsF=$valuesF['totalF'];


	$sqlcountM= "SELECT COUNT(user_name) AS totalM FROM user Group BY gender HAVING gender = 'Male' ";
	$reM = mysqli_query($conn,$sqlcountM);
	$valuesM= mysqli_fetch_assoc($reM);
	$num_rowsM=$valuesM['totalM'];




	$user_name=array();
	$totalMark= array();
	$examPapertitle=array();
	$avgcountresult= array();
	$countrylist=array();
	$countcountry= array();

	$fetchtarget = mysqli_query($conn, "SELECT * FROM results ORDER BY user_name");
	while($rowdata= mysqli_fetch_assoc($fetchtarget)){
		$user_name[] = $rowdata['user_name'];
		$totalMark[] = $rowdata['totalMark'];
	}

	$fetchresult = mysqli_query($conn, "SELECT AVG(results.percentage), exam_paper.examTitle FROM results INNER JOIN exam_paper ON results.examPaperID = exam_paper.examPaperID GROUP by results.examPaperID ORDER by results.examPaperID");
	while($rowresult= mysqli_fetch_assoc($fetchresult)){
		$examPapertitle[] = $rowresult['examTitle'];
		$avgcountresult[] = $rowresult['AVG(results.percentage)'];
	}

	
	$fetchcountry = mysqli_query($conn,"SELECT count(country),country from user group by country");
	while($rowcountryresult= mysqli_fetch_assoc($fetchcountry)){
		$countrylist[] = $rowcountryresult['country'];
		$countcountry[] = $rowcountryresult['count(country)'];
	}
	
	
	$fetchtables = mysqli_query($conn,"SELECT user_name,tableCount from user order by user_name");
	while($rowfetchtables= mysqli_fetch_assoc($fetchtables)){
		$tableCount[] = $rowfetchtables['tableCount'];
		$user_nametable[] = $rowfetchtables['user_name'];
	}
	
	
	$fetchimages = mysqli_query($conn,"SELECT count(image) from images where name!='img_avatar.jpg' ");
	while($rowfetchimages= mysqli_fetch_assoc($fetchimages)){
		$countmediadata[] = $rowfetchimages['count(image)'];
	}
	
	
	$fetchvideo = mysqli_query($conn,"SELECT count(video_ID) from videos");
	while($rowfetchvideo= mysqli_fetch_assoc($fetchvideo)){
		$countmediadata[] = $rowfetchvideo['count(video_ID)'];
	}
	
	
	$fetchaudio = mysqli_query($conn,"SELECT count(audio_ID) from audio");
	while($rowfetchaudio= mysqli_fetch_assoc($fetchaudio)){
		$countmediadata[] = $rowfetchaudio['count(audio_ID)'];
	}
	
	
	$fetchtable = mysqli_query($conn,"SELECT count(tableCount) from user");
	while($rowfetchtable= mysqli_fetch_assoc($fetchtable)){
		$countmediadata[] = $rowfetchtable['count(tableCount)'];
	}

	
	?>
<div style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 40px; border-style: non; margin-bottom: 10px; ">
    <div id="wrap">
		<table>
			<tr>
				
				<td valign="top" style=" width: %; ">
					<label class="col-md-10 control-label" for="filebutton"><h3>Dashboard</h3></label>
					<div class="col-md-10">
						<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=users">
							<font ><?php echo "<h4>";?> <i class="fas fa-users" style="font-size:35px"></i><?php echo " USERS"."</h4>"."</br>"; ?></font>
						</a>
						
						<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=tables">
							<font><?php echo "<h4>";?> <i class="fa fa-file-excel-o" style="font-size:35px"></i> <?php echo " TABLES"."</h4>"."<br />"; ?></font>
						</a>
						
						<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=results">
							<font><?php echo "<h4>";?> <i class="fas fa-poll" style="font-size:35px"></i> <?php echo " RESULTS"."</h4>"."<br />"; ?></font>
						</a>
						
						<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=exampapers">
							<font><?php echo "<h4>";?> <i class="fas fa-chalkboard-teacher" style="font-size:35px"></i> <?php echo " EXAM PAPERS"."</h4>"."<br />"; ?></font>
						</a>
						
						<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=mediadata">
							<font><?php echo "<h4>";?> <i class="fas fa-folder-open" style="font-size:35px"></i> <?php echo " MEDIA DATA"."</h4>"."<br />"; ?></font>
						</a>
						</br></br></br>
					</div>	
				</td>
				
				<div class="container">	
					<td valign="top" style=" color: black; border-radius: 0px 0px 0px 0px; width: 300%; height: 50px; margin:10 auto; margin-top: 10px; border-style: non; margin-bottom: 10px; " >
						<div class="row">
							<?php
							if(empty($_GET['id'])){
								?>
								<div class="row">
								<div style="width: 300; background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px; ">
									<?php
									
										?>
										<table>
											<tr>
												<td>
													<div id="piechart"></div>
												</td>
												
												<td>
													<canvas id="countryChart" style="width:200%;max-width:400px"></canvas>
												</td>
											</tr>
										</table>
										<?php
							}
							else if(!empty($_GET['id'])){
								
									if($_GET['id'] == 'users'){
										?>
										 <div style="color: white; width: 85%; margin:0 auto; margin-top: 30px;  margin-bottom: 30px; ">
											<input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for User Name..." title="Type in a name">
												<div>
													<table class="table table-lg table-hover table-dark" style="width: 100%; margin: 0 auto;" id="myTable">
														<thead>
															<tr class="bg-secondary">
																<th scope="col" style="//width: 120px;" >Avatar</th>
																<th scope="col" style="//width: 120px;" >User Name</th>
																<th scope="col" style="//width: 380px;">Name</th>
																<th scope="col" style="//width: 380px;">Phone No</th>
																<th scope="col" style="//width: 380px;">Email</th>
																<th scope="col" style="//width: 380px;">Gender</th>
																<th scope="col" style="//width: 380px;">Country</th>
																<th scope="col" style="//width: 380px;">Date of Birth</th>
																<th scope="col" style="//width: 380px;">Position</th>
															</tr>
														</thead>
														<tbody>

														   <?php
																	$result = $conn->query("SELECT * FROM user order by user_name");

																	while($mem = mysqli_fetch_array($result)):
																	
																		$sql = mysqli_query($conn, "select image from images where user_name = '".$mem['user_name']."'");
																		$row1= mysqli_fetch_assoc($sql);
																		
																		echo '<tr>';
																		echo '<td>'; 
																			?> <img src="<?php echo $row1['image']; ?>" id="profileDisplay" alt="Avatar" class="avatar"><?php
																		echo '</td>';
																		echo '<td>'.$mem['user_name'].'</td>';
																		echo '<td>'.$mem['FName']." ".$mem['LName'].'</td>';
																		echo '<td>'.$mem['phoneNo'].'</td>';
																		echo '<td>'.$mem['email'].'</td>';
																		echo '<td>'.$mem['gender'].'</td>';
																		echo '<td>'.$mem['country'].'</td>';
																		echo '<td>'.$mem['DoB'].'</td>';
																		echo '<td>'.$mem['position']."  ";
																										if($mem['position'] == "Admin"){
												
																											?>
																											<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=users&username=<?php echo $mem['user_name']; ?>&position=<?php echo "normal_user"; ?>">
																												<i class="fa fa-toggle-on" style="font-size:24px"></i>
																											</a>
																											<?php
																										}
																										else{
																											?>
																											<a  href="<?php echo $_SERVER['PHP_SELF'] ?>?id=users&username=<?php echo $mem['user_name']; ?>&position=<?php echo "Admin"; ?>">
																												<i class="fa fa-toggle-off" style="font-size:24px"></i>
																											</a>
																											<?php
																										}
																		
																		echo '</td>';
																	endwhile;
															   ?>
														</tbody>
													</table>
												</div>
										</div>
										
										
										<?php
									}
									
									else if($_GET['id'] == 'tables'){
										?>
										 <div style="width:90%;hieght:100%;text-align:center">
											<h2 class="page-header" >Totale Tables of Each User</h2>
											<canvas  id="chartjs_bar"></canvas> 
										</div>
										<?php
									}
									
									else if($_GET['id'] == 'results'){
										?>
										<script>
											var data = [];
										</script>
										<?php
										
										$examPaperID = array();
										$avgcountresult = array();
										$examPapertitle = array();
										$fetchpaper = mysqli_query($conn, "SELECT * from exam_paper");
										
										while($rowpaper= mysqli_fetch_assoc($fetchpaper)){
											$examPaperID[] = $rowpaper['examPaperID'];
											$examPapertitle[] = $rowpaper['examTitle'];
										}
										
										$totalpaper= count($examPaperID);
										for($i=0; $i < $totalpaper; $i++){
											$fetchresult = mysqli_query($conn, "SELECT results.percentage, exam_paper.examTitle, results.user_name FROM results INNER JOIN exam_paper 
																		ON results.examPaperID = exam_paper.examPaperID where exam_paper.examPaperID= '".$examPaperID[$i]."'");
											
											while($rowresult= mysqli_fetch_assoc($fetchresult)){
												$result[] = $rowresult['percentage'];
											}
											
											?>
											<script>
												var trace1 = {
												  y: ["<?php echo implode($result,'","') ?>"],
												  type: 'box',
												  name: '<?php echo $examPapertitle[$i]; ?>',
												  
												  jitter: 0.3,
												  pointpos: -1.8,
												  boxpoints: 'all'
												};
												data.push(trace1);
											</script>
											
											<?php
											
											$result = Array();
										}
										
										?>
										<div>
											<div id="myDiv" style="width:900%;hieght:500%; "></div>
										</div>
										
										<div style="color: white; width: 85%; margin:0 auto; margin-top: 30px;  margin-bottom: 30px; ">
											<input type="text" id="resultInput" onkeyup="resultFunction()" placeholder="Search for Exam Date..." title="Type in a name">
												<div>
													<table class="table table-lg table-hover table-dark" style="width: 100%; margin: 0 auto;" id="resultTable">
														<thead>
															<tr class="bg-secondary">
																<th scope="col" style="//width: 120px;" >User Name</th>
																<th scope="col" style="//width: 380px;">Date</th>
																<th scope="col" style="//width: 380px;">Time</th>
																<th scope="col" style="//width: 380px;">Total Mark</th>
																<th scope="col" style="//width: 380px;">Percentage</th>
																<th scope="col" style="//width: 380px;">Exam Paper</th>
															</tr>
														</thead>
														<tbody>

														   <?php
																	$result = $conn->query("SELECT r.user_name,r.date, r.time, r.totalMark, r.percentage, p.examTitle, p.examMark FROM results r JOIN exam_paper p where r.examPaperID = p.examPaperID order by r.user_name");

																	while($mem = mysqli_fetch_array($result)):
																	
																	   echo '<tr>';
																		echo '<td>'.$mem['user_name'].'</td>';
																		echo '<td>'.$mem['date'].'</td>';
																		echo '<td>'.$mem['time'].'</td>';
																		echo '<td>'.$mem['totalMark']." of ".$mem['examMark'].'</td>';
																		echo '<td>'.$mem['percentage']." %".'</td>';
																		echo '<td>'.$mem['examTitle'].'</td>';
																	endwhile;
															   ?>
														</tbody>
													</table>
												</div>
										</div>
										<?php
										
									}
									
									
									
									else if($_GET['id'] == 'exampapers'){
										?>
										<div>
										<form name="selectform" id ="myform" method="post">
											<select id="examPaperID" name="examPaperID"  onchange="this.form.submit();">
												<option value="-1">Select Exam Paper</option>
												<?php
												$fetchpaper = mysqli_query($conn, "select * from exam_paper");
												while($row2= mysqli_fetch_assoc($fetchpaper)){
													?>
													<option value="<?php echo $row2['examPaperID']; ?>"><?php echo $row2['examTitle']; ?></option>                 
													<?php
												}
												?>
											</select>
										</form>
										</div>
										
										<div>
										<?php
										if(isset($_POST)){
											if(!empty($_POST['examPaperID'])){
												$examPaperID= $_POST['examPaperID'];
												$avgmark= array();
												$usernamelist= array();
												
												$sqlexam= mysqli_query($conn, "select * from exam_paper where examPaperID = '$examPaperID'");
												while($row3= mysqli_fetch_assoc($sqlexam)){
													$examTitle= $row3['examTitle'];
												}
												
												$sqlmaxresults= mysqli_query($conn,"select AVG(percentage),user_name from results where examPaperID = '$examPaperID' GROUP BY user_name");
												while($rowmax= mysqli_fetch_assoc($sqlmaxresults)){
													$avgmark[] = $rowmax['AVG(percentage)'];
													$usernamelist[] = $rowmax['user_name'];
												}
												
												?>
												<canvas id="examChart" style="width:800%;max-width:900px"></canvas>
												<?php
											}
										}
									}
									
									else if($_GET['id'] == 'mediadata'){
										?>
										<div id="mediadata" style="width:100%;max-width:700px"></div>
										<?php
									}
									?>
								</div></div>
								<?php
							}
							
							?>
						</div>
					</td>
				</div>
			</tr>
		</table>
    </div>	
</div>

<?php
	if(!empty($_GET['id'])){
		if(!empty($_GET['position'])){
			$username = $_GET['username'];
			$position = $_GET['position'];
			
			$sql = "UPDATE user SET position= '$position' where user_name='$username' ";	
			
			if(mysqli_query($conn,$sql)){
				echo("<meta http-equiv='refresh' content='0;url=analysis.php?id=users' ");
			}			

		}	

	}

?>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script src="https://cdn.plot.ly/plotly-latest.min.js"></script>

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Latest compiled and minified JavaScript --> 
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
<script src="./js/jquery-3.3.1.min.js "></script>
<script src="./js/bootstrap.min.js "></script>

 <script src="//code.jquery.com/jquery-1.9.1.js"></script>
 <script src="//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.4.0/Chart.min.js"></script>

<script type="text/javascript">
      var ctx = document.getElementById("chartjs_bar").getContext('2d');
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels:<?php echo json_encode($user_nametable); ?>,
                        datasets: [{
                            backgroundColor:"#e8c3b9",
                            data:<?php echo json_encode($tableCount); ?>,
                        }]
                    },
                    options: {
                           legend: {
                        display: false,
                        position: 'bottom',
 
                        labels: {
                            fontColor: '#71748d',
                            fontFamily: 'Circular Std Book',
                            fontSize: 10,
                        }
                    },
 
 
                }
                });
    </script>
	

<script>

	var layout = {
	  title: 'Results Range',
	  
	  xaxis: {
		showgrid: false,
		zeroline: false,
		tickangle: 60,
		showticklabels: false
	  },
	  yaxis: {
		zeroline: false,
		gridcolor: 'white', 
		autorange: true,
        showgrid: true,
        zeroline: true,
        gridcolor: 'rgb(255, 255, 255)',
        gridwidth: 1,
        zerolinecolor: 'rgb(255, 255, 255)',
        zerolinewidth: 2
	  },
    margin: {
        l: 40,
        r: 30,
        b: 20,
        t: 100
    },
    paper_bgcolor: 'rgb(243, 243, 243)',
    plot_bgcolor: 'rgb(243, 243, 243)',
    showlegend: true
	};

	Plotly.newPlot('myDiv', data, layout);
</script>	

<!-- Table search update -->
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
<!-- Table search update -->

<!-- Table search update -->
<script>
            function resultFunction() {
                var input, filter, table, tr, td, i, txtValue;
                input = document.getElementById("resultInput");
                filter = input.value.toUpperCase();
                table = document.getElementById("resultTable");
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

<script type="text/javascript">
// Load google charts
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawChart);

// Draw the chart and set the chart values
function drawChart() {
  var data = google.visualization.arrayToDataTable([
  ['gender', 'number of user'],
  ['Female', <?php echo $num_rowsF; ?>],
  ['Male', <?php echo $num_rowsM; ?>]
]);

  // Optional; add a title and set the width and height of the chart
  var options = {'title':'System usage statistics by gender', 'width':550, 'height':400};

  // Display the chart inside the <div> element with id="piechart"
  var chart = new google.visualization.PieChart(document.getElementById('piechart'));
  chart.draw(data, options);
}
</script>

	
<script>
	var xValues =["<?php echo implode($examPapertitle,'","') ?>"];
						
	var yValues =["<?php echo implode($avgcountresult,'","') ?>"];
	var barColors = ["red", "green","blue","orange","brown"];

	new Chart("myChart", {
	  type: "bar",
	  data: {
		labels: xValues,
		datasets: [{
		  backgroundColor: barColors,
		  data: yValues
		}]
	  },
	  options: {
		legend: {display: false},
		title: {
		  display: true,
		  text: "Average Results for Each Exam Paper"
		}
	  }
	});
</script>


<script>
	var xValues =["<?php echo implode($usernamelist,'","') ?>"];
						
	var yValues =["<?php echo implode($avgmark,'","') ?>"];
//	var barColors = ["red", "green","blue","orange","brown"];

	new Chart("examChart", {
	  type: "bar",
	  data: {
		labels: xValues,
		datasets: [{
	//	  backgroundColor: barColors,
		  data: yValues
		}]
	  },
	  options: {
		legend: {display: false},
		title: {
		  display: true,
		  text: "Average Marks for Each Student in <?php echo $examTitle ?> Paper "
		}
	  }
	});
</script>


<script>
var xValues = ["<?php echo implode($countrylist,'","') ?>"];
var yValues = ["<?php echo implode($countcountry,'","') ?>"];
var barColors = [
  "#b91d47",
  "#00aba9",
  "#2b5797",
  "#e8c3b9",
  "#1e7145"
];

new Chart("countryChart", {
  type: "doughnut",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    title: {
      display: true,
      text: "System usage statistics by country"
    }
  }
});
</script>


<script>
var xArray = ["<?php echo implode($countmediadata,'","') ?>"];
var yArray = ["Image ", "Video ", "Audio ", "Excel "];

var data = [{
  x:xArray,
  y:yArray,
  type:"bar",
  orientation:"h",
  marker: {color:"rgba(255,0,0,0.6)"}
}];

var layout = {title:"Total Media Data"};

Plotly.newPlot("mediadata", data, layout);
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
                <p>© 2021 All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>

</html>