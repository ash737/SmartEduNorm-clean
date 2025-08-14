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
    <title>2NF&3NF </title>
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
								
								
							//	echo $allleft;
								
							print_r($allleft);
								
								for ($c =0; $c <$countFD; $c++){
									
									if (!in_array($c, $allleft)){
										echo $c.",  ".print_r($allleft);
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
								
								for ($c =0; $c < count($FK); $c++){
									if(!in_array($FK[$c], $FDleftArray)){
										unset($FK[$c]);
									}
								}
								
								$FK2NF = $FK;
								$PKFK = Array();
								
								for ($i =0; $i < $countFD; $i++){
									if(in_array($FDrightArray[$i], $FK)){
										$tr1 = $FDleftArray[$i];
										
										for ($c =0; $c < count($newtable2NFtem); $c++){
											if($newtable2NFtem[$c][0] == $FDrightArray[$i]){		// remove transitive dependency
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
							
								if(count($newtable2NFtem)<= 1){
									?>
									
									<table class="table table-lg table-hover" id="myTable">
										<tr align="center" ><br/><br/><h1><font color="green" style='font-size:70px;'> <span style='font-size:70px;'>&#10004;</span>2NF</font></h1></tr>
									</table>
									
												
									<div style="width: 690px;  background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 0px; margin-bottom: 20px; ">
										
										<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
										
											<table>
												<tbody> 
													<th>
														<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
														<td>
															A table is in 2NF if it is in 1NF and it includes no partial dependencies.</br>
															Your table already meets 2NF rules.
														</td>
													</th>
												</tbody>
											</table><br />
										</div>
									</div>
									
									<?php
									finduniquedata($target, $primary);
								}
								
								else{
									?>
									<table class="table table-lg table-hover" id="myTable">
										<tr align="center" ><br/><br/><h1><font color="green" style='font-size:70px;'> <span style='font-size:100px; color:red;'>&#10008;</span> 2NF</font></h1></tr>
									</table>
									
									<div style="width: 690px;  background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 0px; margin-bottom: 20px; ">
										
										<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
											<table>
												<tbody> 
													<th>
														<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
														<td>
															A table is in 2NF if it is in 1NF and it includes no partial dependencies.</br>
															Based on the functional dependency that you have entered, the following is the 2NF of the relations.
														</td>
													</th>
												</tbody>
											</table><br />
										</div>
									</div>
									
									<?php
									finduniquedata($target, $primary);
									?>
									<center><img src="images/arrow.png" width="80" height="80"  alt="#"></center>
									</br>
									<?php
									find2NF($target, $primary, $newtable2NFtem, $FK2NF, $PKFK);
									
								//	find1NF($target, $primary);
									
									
								}
							}
							?>
						
						</div>
					
					
							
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
								
								
								$missedcolumn = Array();									// find the columns that haven't been determined by user
								for ($c =0; $c < count($allRows); $c++){
									if(!in_array($allRows[$c], $temallcolumn)){
										array_push($missedcolumn, $allRows[$c]);
									}
								}
								
								
								
							/*	if(count($primary) > 1){								// push missed columns in the newtable array 
								
									$p = Array();
									for ($x =0; $x <count($primary); $x++){
										array_push($p, $primary[$x]);
									}
									
									if(!empty($missedcolumn)){
										for ($m =0; $m <count($missedcolumn); $m++){
											if(!in_array($missedcolumn[$m], $primary)){
												array_push($p, $missedcolumn[$m]);
											}
										}
									}
									
									if(!in_array($p, $newtable2)){
										array_push($newtable2, $p);
									}
								}*/
							/*	if(count($primary) > 1){
										for ($c =0; $c < count($newtable2); $c++){
												if(in_array($primary, $newtable2[$c])){					// add missed column in the array that have both primary
													
													for ($x =0; $x <count($primary); $x++){
														array_push($newtable2[$c], $primary[$x]);
													}
													
													if(!empty($missedcolumn)){
														for ($m =0; $m <count($missedcolumn); $m++){
															if(!in_array($missedcolumn[$m], $primary)){
																array_push($newtable2[$c], $missedcolumn[$m]);
															}
														}
													}
												}
											
										}
											
										
										for ($c =0; $c < count($newtable2); $c++){
											if(!in_array($primary, $newtable2[$c])){						// add missed column in the array that have both primary
												
												$p = Array();
												for ($x =0; $x <count($primary); $x++){
													array_push($p, $primary[$x]);
												}
												
												if(!empty($missedcolumn)){
													for ($m =0; $m <count($missedcolumn); $m++){
														if(!in_array($missedcolumn[$m], $primary)){
															array_push($p, $missedcolumn[$m]);
														}
													}
												}
												
												if(!in_array($p, $newtable2)){
													array_push($newtable2, $p);
												}
											}
										
										}
								}*/
								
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
							
								
									
								
								for ($c =0; $c < count($FK); $c++){
									if(!in_array($FK[$c], $FDleftArray)){
										unset($FK[$c]);
									}
								}
								
								
								
								$FK2NF = $FK;
								$PKFK = Array();
								$PKFK3NF = Array();

								
								for ($i =0; $i < $countFD; $i++){
									if(in_array($FDrightArray[$i], $FK)){
										$tr1 = $FDleftArray[$i];
										
										for ($c =0; $c < count($newtable2NFtem); $c++){			//remove transitive dependency 
											if($newtable2NFtem[$c][0] == $FDrightArray[$i]){
												$tr2 = $newtable2NFtem[$c][1];
												unset($newtable2NFtem[$c]);
												
												
												for ($c =0; $c < count($FK2NF); $c++){
													if($FK2NF[$c] == $FDrightArray[$i]){
														
														if(in_array($FK2NF[$c], $primary)){
															if(!in_array($FK2NF[$c], $PKFK)){
													//			array_push($PKFK, $FK2NF[$c]);
															}
														}
														
														unset($FK2NF[$c]);						//remove FK of transitive dependency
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
							
								for ($i =0; $i < $countFD; $i++){
									if(in_array($FDrightArray[$i], $FK)){
										$tr1 = $FDrightArray[$i];
										$trtem = $FDleftArray[$i];
										
										
										for ($x =0; $x < $countFD; $x++){
											if($FDleftArray[$x] == $tr1){
												$targettr =  $FDrightArray[$x];
											}
										}
										
										for ($x =0; $x < count($newtable2); $x++){			//remove table of transitive dependency from its table
											if($newtable2[$x][0] == $trtem){
												for ($t =0; $t < count($newtable2[$x]); $t++){
													if($newtable2[$x][$t] == $targettr){
														unset($newtable2[$x][$t]);
													}
												}
												
											}
										}
										
										
									/*	for ($c =0; $c < count($newtable2); $c++){			//remove table of transitive dependency from its table
											if($newtable2[$c][0] == $FDrightArray[$i]){
												
												for ($a =0; $a < count($newtable2[$c]); $a++){
													$tr2 = $newtable2[$c][$a];
													
													for ($x =0; $x < count($newtable2); $x++){			
														if($newtable2[$x][0] == $trtem){
															for ($t =1; $t < count($newtable2[$x]) - 1; $t++){
																if($newtable2[$x][$t] == $tr2){
																	unset($newtable2[$x][$t]);
																}
															}
															
														}
													}
												}
												
											}
										}*/
									}
								}
								
								$FK2nftem = $FK2NF;
								ksort($FK2nftem, SORT_NUMERIC);
								$FK2NF = array_values($FK2nftem);
								
								if(count($primary) == 1){
									for ($c =0; $c < count($FK2NF); $c++){		//remove PK from FK set
										if(in_array($FK2NF[$c], $primary)){
											
											if(!in_array($FK2NF[$c], $PKFK)){
											//	array_push($PKFK, $FK2NF[$c]);
											}
												
											unset($FK2NF[$c]);
										}
									}
									
									$FKtem = $FK;
									ksort($FKtem, SORT_NUMERIC);
									$FK = array_values($FKtem);
									
									for ($c =0; $c < count($FK); $c++){			//remove PK from FK set
										if(in_array($FK[$c], $primary)){
											
											if(!in_array($FK[$c], $PKFK3NF)){
												// array_push($PKFK3NF, $FK[$c]);
											}
												
											unset($FK[$c]);
										}
									}
								}
	
								
								$newtable2tem2 = $newtable2;
								ksort($newtable2tem2, SORT_NUMERIC);			//reindex array newtable
								$newtable2 = array_values($newtable2tem2);
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);					//reindex array FK
								$FK2NF = array_values($FK2NFtem);
								
								$FKtem = $FK;
								ksort($FKtem, SORT_NUMERIC);
								$FK = array_values($FKtem);
								
								
								for ($c =0; $c < count($FK2NF); $c++){			// find PK&FK keys
									if(in_array($FK2NF[$c], $primary)){
										
										if(!in_array($FK2NF[$c], $PKFK)){
											array_push($PKFK, $FK2NF[$c]);
										}
													
										unset($FK2NF[$c]);
									}
								}
								
									for ($c =0; $c < count($FK); $c++){			// find PK&FK keys
									if(in_array($FK[$c], $primary)){
										
										if(!in_array($FK[$c], $PKFK3NF)){
											array_push($PKFK3NF, $FK[$c]);
										}
													
										unset($FK[$c]);
									}
								}
								
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
							
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
								
								$FKtem = $FK;
								ksort($FKtem, SORT_NUMERIC);
								$FK = array_values($FKtem);
								
								
														
								for ($c =0; $c < count($newtable2NFtem); $c++){	
									if(count($primary) > 1){
										if(in_array($primary[0], $newtable2NFtem[$c]) && in_array($primary[1], $newtable2NFtem[$c]) ){						// add FK to the primary  table
											for ($i =0; $i < count($FK2NF); $i++){
												
												if(!in_array($FK[$i], $newtable2NFtem[$c])){
													array_push($newtable2NFtem[$c], $FK2NF[$i]);
												}
											
												
												if(!empty($missedcolumn)){
													if(count($primary) == 1){									// add missed column
														for ($m =0; $m <count($missedcolumn); $m++){
															if(!in_array($newtable2NFtem[$c], $primary)){
																array_push($newtable2NFtem[$c], $missedcolumn[$m]);
															}
														}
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
								
								
								$transitive = Array();
								$transitive_table = Array();
								
								$newtable2tem2 = $newtable2;
								ksort($newtable2tem2, SORT_NUMERIC);			//reindex array newtable
								$newtable2 = array_values($newtable2tem2);
								
								
								for ($t =0; $t < $countFD; $t++){
									if(in_array($FDrightArray[$t], $FK)){
										$tr = $FDleftArray[$t];

										if(in_array($tr, $FK) || in_array($tr, $primary)){
											array_push($transitive, $FDrightArray[$t]);		 
										}
									}
								}
								
								
								if(count($primary) > 1){
									for ($t =0; $t < $countFD; $t++){
										if(in_array($FDrightArray[$t], $FK)){
											$tr = $FDleftArray[$t];
											if(!in_array($tr, $transitive_table)){
												array_push($transitive_table, $tr);		// find transitive table
											}
										}
									}
								}
									
								ELSE{
									for ($t =0; $t < $countFD; $t++){
										if(in_array($FDrightArray[$t], $FK)){
											$tr = $FDleftArray[$t];
											
											if(!in_array($tr, $primary)){
												if(!in_array($tr, $transitive_table)){
													array_push($transitive_table, $tr);		// find transitive table
												}
											}
										}
									}
								}
								
								
								for ($c =0; $c < count($newtable2); $c++){		
									if(in_array($newtable2[$c][0], $primary)){
										
									/*	if(count($primary) > 1){
											for ($p =0; $p < count($primary); $p++){
												if(in_array($primary[$p], $newtable2[$c])){					// add missed column in the array that have both primary
													
													for ($m =0; $m <count($missedcolumn); $m++){
														if(!in_array($newtable2[$c], $primary)){
															array_push($newtable2[$c], $missedcolumn[$m]);
														}
													}
												
												}
											}
										}	
										*/

										
										for ($i =0; $i < count($FK); $i++){
											
											if(count($primary) > 1){
												for ($x =0; $x < count($newtable2); $x++){
													if(in_array($primary[0], $newtable2[$x]) && in_array($primary[1], $newtable2[$x]) ){
														if(!in_array($FK[$i], $newtable2[$x]) && !in_array($FK[$i], $transitive)){
															array_push($newtable2[$c], $FK[$i]);
															/*	if(!in_array($FK[$i], $transitive) && !in_array($FK[$i], $transitive_table ) && !in_array($newtable2[$c], $PKFK3NF)){	// add FK to the primary table
																	array_push($newtable2[$c], $FK[$i]);
																}*/
														}	
													}
												}
											}
												
												
											if(!empty($missedcolumn)){
												if(count($primary) == 1){									// add missed column
													for ($m =0; $m <count($missedcolumn); $m++){
														if(!in_array($newtable2[$c], $primary)){								// add missedcolumn to the primary table
															array_push($newtable2[$c], $missedcolumn[$m]);
														}
													}
												}
											}
											
											
										}
									}
									
									else{
										if(count($primary) == 1){
											if(!empty($missedcolumn)){
												for ($c =0; $c < count($newtable2); $c++){		
													$tem = Array();
													for ($p =0; $p <count($primary); $p++){
														array_push($tem, $primary[$p]);
													}
												
													for ($m =0; $m <count($missedcolumn); $m++){
														if(!in_array($missedcolumn[$m], $tem)){
															if(!in_array($missedcolumn[$m], $FK)){
																array_push($tem, $missedcolumn[$m]);
															}
														}
													}
													
													for ($i =0; $i < count($FK); $i++){
														
														for ($t =0; $t < $countFD; $t++){
															if(in_array($FDrightArray[$t], $FK)){
																$tr = $FDleftArray[$t];
																
																if(!in_array($tr, $primary)){
																	array_push($transitive_table, $tr);		// find transitive table
																}
																
																if(!in_array($tr, $FK)){
																//	$transitive = $FDrightArray[$t];
																}
																if(!in_array($FK[$i], $transitive)){
																	array_push($tem, $FK[$i]);
																}
												
															}
														}
													}
												}
																
												array_push($newtable2, $tem);
											}	
										}
									}
								}
								
								
							/*	for ($i =0; $i < count($PKFK); $i++){
									if(!in_array($PKFK[$i], $FK2NF)){
										unset($PKFK[$i]);
									}
								}
								
								for ($i =0; $i < count($PKFK3NF); $i++){
									if(!in_array($PKFK3NF[$i], $FK)){
										unset($PKFK3NF[$i]);
									}
								}*/
								
								$newtable2NFtem2 = $newtable2NFtem;
								ksort($newtable2NFtem2, SORT_NUMERIC);
								$newtable2NFtem = array_values($newtable2NFtem2);
								
								$FK2NFtem = $FK2NF;
								ksort($FK2NFtem, SORT_NUMERIC);
								$FK2NF = array_values($FK2NFtem);
								
								$FKtem = $FK;
								ksort($FKtem, SORT_NUMERIC);
								$FK = array_values($FKtem);
								
								$newtable2tem2 = $newtable2;
								ksort($newtable2tem2, SORT_NUMERIC);			//reindex array newtable
								$newtable2 = array_values($newtable2tem2);
								
							/*	print_r($newtable2);
								echo "</br>";
								print_r($primary);
								echo "</br>";
								print_r($PKFK);
								echo "</br>";
								print_r($FK);
								echo "</br>";
								print_r($primary);
								print_r($PKFK3NF);
								print_r($PKFK);
								print_r($FK2NF);
								print_r($transitive_table);*/
								
								
								
								find3NF($target, $primary, $newtable2, $FK, $transitive_table,$transitive, $PKFK3NF, $primary, $newtable2NFtem, $FK2NF, $PKFK);
							}
							?>
						</div>		
						

						
									
					<!--	<div class="tab">
							<div style="width: 500px;  background-color: white; color: black; border-radius: 0px 0px 0px 0px; margin:0 auto; margin-top: 0px; margin-bottom: 20px; ">
									
								<div style="width: 750px; border-radius: 0px 0px 0px 0px; margin:10 auto; " >
								
									<table>
										<tbody> 
											<th>
												<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
												<td>
													How was the process of this table?
												</td>
											</th>
										</tbody>
									</table><br /><br />
									
									<table>
										<tbody> 
											<th>
											<form method="POST">
													<span style='font-size:70px;'><a href="" onclick="href='#?DoAction'">&#128532 </a></span>
													
													<input type="radio" name="stars" id="star2" required ontouchstart="ontouchstart" />
													<span style='font-size:70px;'>&#128577;</span>
													
													<input type="radio" name="stars" id="star3" required ontouchstart="ontouchstart"/>
													<span style='font-size:70px;'>&#128529;</span>
													
													<input type="radio" name="stars" id="star4" required ontouchstart="ontouchstart"/>
													<span style='font-size:70px;'>&#128578;</span>
													
													<input type="radio" name="stars" id="star5" required ontouchstart="ontouchstart"/>
													<span style='font-size:70px;'>&#128522;</span>
													
													<input type="radio" name="stars" id="star6" required ontouchstart="ontouchstart"/>
													<span style='font-size:70px;'>&#128525;</span>
												
												
												</br></br></br>
												 <div class="input-row">
													<!--<input type="text" name="comment" id="comment" width="100" placeholder="Add a Comment" required> 
												</div>
												<div>
													<center><input type="submit" class="btn btn-dark" id="submitButton" name="submitButton" value="SUBMIT" /></center>
												</div>
		
											</form>
											</th>
										</tbody>
									</table><br />
								</div>
							</div>
						</div>-->
								
						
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
                <p>©  <?php echo date('Y'); ?> All Rights Reserved.</a></p>
           
			</div>
    </div>
</footer>

</html>