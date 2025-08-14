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
    <title>Results </title>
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
	
	
		<!-- Load plotly.js into the DOM -->
	<script src='https://cdn.plot.ly/plotly-2.3.1.min.js'></script>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/d3/3.5.17/d3.min.js'></script>
</head>

<style>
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
		else{
			include('./lib/navheader.php');
		}
	?>
</header>

<!-- body -->
<body>
	
<div style="color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 40px; border-style: non; margin-bottom: 10px; ">
    <div id="wrap">
		<div class="container">		
			<table>
				<tr>
					
					<td valign="top" style=" width: %; ">
						<label class="col-md-15 control-label" for="filebutton"><h3>RESULTS</h3></label>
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
							</br></br></br></br></br></br></br>
						</div>	
					</td>
					
					<script>
						var data = [];
					</script>
					
					<td valign="top" style=" color: black; border-radius: 0px 0px 0px 0px; width: 500%; height: 50px; margin:20 auto; margin-top: 20px; border-style: non; margin-bottom: 20px; " >
						<div class="row">
							<?php
							if(empty($_GET['id'])){
									$dataPoints = array();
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
																	ON results.examPaperID = exam_paper.examPaperID where results.user_name= '".$_SESSION['user_name']."' AND exam_paper.examPaperID= '".$examPaperID[$i]."'");
										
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
										array_push($dataPoints,
											array("label" => $examPapertitle[$i], "y" => array(implode($result,'","')))
											
										);
										
										$result = Array();
									} 
									
									
									
 
								?>
								<div>
									<div id="myDiv" ></div>
								</div>
								<?php
								
							}
							else{
								$id = $_GET['id'];
								$sqlexampaper = mysqli_query($conn, "select * from exam_paper where examPaperID = '$id'");
								$row1= mysqli_fetch_assoc($sqlexampaper);
								echo "<center>"."<h4>".$row1['examTitle']."</h4>"."</canter>";
										
								?>
								<div style="width: 690px; background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px; ">
									<table class="table table-lg table-hover" id="myTable">
										<tr>
											<th align="center" ><h1><font color="green">Date</font></h1></th> 
											<th align="center" ><h1><font color="green">Time</font></h1></th> 
											<th align="center" ><h1><font color="green">Score </font></h1></th> 
											<th align="center" ><h1><font color="green">Percentage</font></h1></th> 
										</tr>
										<?php
										
										$sqlresults = mysqli_query($conn, "select * from results where user_name = '".$_SESSION['user_name']."' AND examPaperID = '$id' order by date ");
										while($row2= mysqli_fetch_assoc($sqlresults)){
											?>
											<tr align="center">
												<td> <?php  echo $row2['date'];  ?> </td>
												<td> <?php  echo $row2['time'];  ?> </td>
												<td>  <?php echo $row2['totalMark']." of ".$row1['examMark']; ?> </td>
												<td> <?php  echo $row2['percentage'] ." %"; ?> </td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
								<?php
							}
							?>
						</div>
					</td>
				</tr>
			</table>
		</div>
    </div>	
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>


<script>
var xValues = ["<?php echo implode($examPapertitle,'","') ?>"];
var yValues = ["<?php echo implode($avgcountresult,'","') ?>"];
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

<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
	<script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContainer", {
	theme: "light2",
	title: {
		text: "Energy Consumption",
		fontColor: "#3C4D2D"
	},
	axisY: {
		title: "Energy Consumption (in kWh)"
	},
	data: [{
		type: "boxAndWhisker",
		color: "#3C4D2D",
		boxpoints: 'all',
		upperBoxColor: "#AEF35A",
		lowerBoxColor: "#B8B2FB",
		yValueFormatString: "#,##0 kWh",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
}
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
        b: 80,
        t: 100
    },
    paper_bgcolor: 'rgb(243, 243, 243)',
    plot_bgcolor: 'rgb(243, 243, 243)',
    showlegend: true
	};

	Plotly.newPlot('myDiv', data, layout);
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