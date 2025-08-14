<?php
    //connection to the database
include('./connection.php');
	  
		//Include database connection
		
						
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
	<?php include('../cssheader.php'); ?>
</style>

<body>
	<?php 
	if(isset($_POST)){
		$examPaperID = $_POST['examPaperID'];
		$score = 0;
		$percentage;
		
		$fetchtarget = mysqli_query($conn, "select * from exam_paper where examPaperID= '$examPaperID' ");
		$row= mysqli_fetch_assoc($fetchtarget);
		$eachQuestionMark = $row['examMark']/$row['totalQuestion'];
		
		$fetchquestion = mysqli_query($conn, "select * from question where examPaperID= '$examPaperID' ORDER BY questionID ");
		while($row1= mysqli_fetch_assoc($fetchquestion)){
		//	echo $row1['correctAnswer']."<br>";
			if($_POST['options'][$row1['questionID']] == $row1['correctAnswer']){
				echo "correct";
				$score= $score + $eachQuestionMark;
			}
		}
		
		echo $score."<br>";
		$percentage = ($score/$row['examMark'])*100;
		echo $percentage."%";
		?>
		
		<form method="POST" action="./testYourself.php" role="form">
	        <div class="modal-body">
				<div class="form-group">
					<h4 for="confirm">Please select paper to delete</h4> 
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
		?>
		<form method="POST" action="./testYourself.php" role="form">
			<div class="modal-body">
				<div class="form-group">
					<h4 for="confirm">Are you sure want to delete this paper ?</h4>
				</div>
				<div class="form-group">
					<input type="hidden" class="form-control" id="examPaperID" name="examPaperID" value="<?php echo $examPaperID;?>" />  
				</div>

			</div>
			<div class="modal-footer">
				<input type="submit"  class="btn btn-danger" name="deletepaper" style="width:70px; height:40px;" value="Yes" />
				<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
			</div>
		</form>
		<?php
	
?>
</body>
</html>
