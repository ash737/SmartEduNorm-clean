<?php
include('./process/practiceAnswersFunctions.php'); 
?>
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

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
	<meta charset="utf-8" />
</head>

<style>
	<?php include('./csspractice.php'); ?>
</style>

<header>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- This is how you add your image below --> 
  	<link rel = "icon" type = "image/png" href = "images/notice.png" sizes="20x20">
	
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
	
</header>

<!-- body -->
<body>


<div style=" border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px;  ">	
	<!-- One "tab" for each step in the form: -->
	<div>
		<div style="background-color: white; color: black; border-radius: 0px 0px 0px 0px; width: 75%; margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 80px; ">
			<div id="wrap"><br />
				<div class="container">
					<div class="row" style="width: 90%; margin:0 auto;">
					
					   <?php
					   
						if(isset($_POST["submitBtn"]) || !empty($_GET['id'])) {
				
							$countpk= $_POST['countpk'];
							$target=$_POST['target'];
							
							$correctanswerlist = array();
							if(!empty($_POST['correctanswer'])) {
								foreach($_POST['correctanswer'] as $correctanswer){
									$newLine = str_getcsv($correctanswer);
									if(isset($newLine[0]) && !empty($newLine[0])){
										$correctanswerlist []= $correctanswer;
										
									}
								}
							}
							if($countpk == 0 ){
								$correctanswerlist []= 'None of the above'; // if there are no PK
							}
							
							
							if(!empty($_POST['question1'])) {
								foreach($_POST['question1'] as $answer){ // get user answers
									$newLine = str_getcsv($answer);
									if(isset($newLine[0]) && !empty($newLine[0])){
										$answerlist []= $answer;
									}
								}
								
								if(!empty($_POST['columnName'])) {
									$answercolumnName = array();
									foreach($_POST['columnName'] as $columnName){ 
										$newLine = str_getcsv($columnName);
										if(isset($newLine[0]) && !empty($newLine[0])){
											$answercolumnName []= $columnName;
										}
									}
								}
								
								$counts = array_count_values($answerlist); //catch all answers
								$uniqevalue= count(array_unique($answerlist)); //catch correct answers
							}
							
								get_all_records($target, $correctanswerlist); // print table
								answersform($target,$correctanswerlist); 	// print the correct answer
								
								
							//display results
							?>
							<div style="width: 690px; background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px; ">
								<table class="table table-lg table-hover" id="myTable">
										<tr>
											<?php
											if(empty($answerlist)){
												$answerlist= "No answer!";
											}
												if($answerlist == $correctanswerlist ){ //correct answers
												?>
													<tr align="center" ><br/><br/><h1><font color="green">Well Done! <br/> You have correct answer </font></h1></tr>
												<?php
												
												
												}
												
											else{
												?>
												<th scope="col" >System answer</th>
												<th scope="col" >Your answer</th>
										</tr>
									
									<tbody>
											<?php
											echo "<br />"."<td>";
											foreach ($correctanswerlist as $value){ // Loop over the data using $i as index pointer\
												print_r($value);
												
												echo "<br />";
											}
											echo "</td>";
											
											echo "<br />"."<td>";
											if($answerlist != "No answer!"){
												foreach ($answerlist as $answer){ // Loop over the data using $i as index pointer\
													print_r($answer);
													
													echo "<br />";
												}
											}
											else{
												echo $answerlist;
											}
											echo "</td>";
										
										}
										?>
										<div style="width: 750px; color: black; border-radius: 0px 0px 0px 0px; margin:10 auto; ">
											<table>
												<tbody> 
													<th>
														<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
														<td valign="center" >
															
															<h6><font color="white" class="bg-secondary"></n> Notice that primary key must contain unique values which uniquely identifies each row in the table.</font></h6>
															<?php 
																if( $answerlist !== $correctanswerlist){
																	if($answerlist != "No answer!" && !in_array("None of the above", $answerlist) ){
																		?><h6><font color="white"></n> " The others attribute has redundant value! " </font></h6> <?php
																	}
																}
															?>
															
														</td>
													</th>
													
												
											
													
												</tbody>
											</table><br />
											
											
											<form id="selectform" name="myform" method="POST" action="NormalForm1.php">
												<table class="table table-lg table-hover" id="myTable" >
													<label><h4> Select the suitable PK</h4></label>
													<th  valign="center" class="bg-success" valign="top"></th>
													<td>
													
													<?php
													$primary = array();
													foreach ($correctanswerlist as $value){ // Loop over the data using $i as index pointer\
														if($value != "None of the above"){
															?>
															<input type="radio" name="primary" id="primary" value="<?php echo $value; ?>" required />
															<?php
															print_r($value);
															echo "<br />";
														}
													}
											
													$skip = array();
													for($i=0; $i<count(findcompositePK($target)); $i++){
														if((findcompositePK($target))[$i] != (findcompositePK($target))[$i+1]){
															$com1= (findcompositePK($target))[$i] . (findcompositePK($target))[$i+1];
															$com2= (findcompositePK($target))[$i+1] . (findcompositePK($target))[$i];
															if(!in_array($com2,$skip) && !in_array($com1,$skip) ){
																$skip[] = $com1;
																
																$primary[] = (findcompositePK($target))[$i];
																array_push($primary, (findcompositePK($target))[$i+1]);
																?>
																<input type="radio" name="primary" id="primary" value="<?php echo (findcompositePK($target))[$i].",".(findcompositePK($target))[$i+1];?>" required />
																	
																	<?php 
																		print_r((findcompositePK($target))[$i]);
																		echo " & ";
																		print_r((findcompositePK($target))[$i+1]);
																		$i++;
																		echo "</br>";
																	?> 
																<?php
																unset($primary);
															}
															else{
																$i++;
															}
														}
														else {
															$i++;
														}
													}
													?>
													
													<!--	<?php
													//	if(!in_array("None of the above", $correctanswerlist)){
															?>
															<td><input type="radio" id="keyType" name="keyType" value="SinglePK" oninput="this.className = ''"></n>Single PK  </td>
															<?php
													//	}
														?>
														
														<td><input type="radio"  id="keyType" name="keyType" value="CompositePK" oninput="this.className = ''"></n>Composite PK </td>
													-->
													
													</td>
												</table>
												<center>
													<input type="hidden" name="target" id="target" value="<?php echo $target; ?>" />
													<button type="submit" name="submit" class="submit">Submit</button>
												</center>
											</form>
										</div>
									</tbody>
								</table>
							</div>
							<?php
						}
					   ?>
					   
					</div>
					
				</div>	
			</div>
		</div>	
	</div>
				
									
	

</body>

<footer>
	<div class="copyright">
            <div class="container">
                <p>© 2021 All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>

</html>