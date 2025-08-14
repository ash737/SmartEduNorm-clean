<html>

<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
	 <!-- Fav Icon -->
	<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <title>Normalization Tool </title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Tweaks for older IEs-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
</head>


<style>
	<?php include('../csspractice.php'); ?>
</style>

<header>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
</header>


<body>
 
	<?php
	
	function find1NF($target, $primary){
		
			$handle = fopen($target,'r');
								
			if(($getData = fgetcsv($handle)) !== FALSE){
				$i=1;
				$PK_columns = Array();
				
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
				
				if (($handle = fopen($target, "r")) !== FALSE) {
					while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
						for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
						
							if (in_array($getData[$i], $primary)){
								$PK_columns[] = $i;		// Fetch no of PK
							}
						}
					}
				}
						
				// start table
				
				finduniquedata($target, $primary);
			
				// end table
			
			}
	}
	
	
	
	function finduniquedata($target, $primary){
		$handle = fopen($target,'r');
								
		if(($getData = fgetcsv($handle)) !== FALSE){
			$i=1;
			$PK_columns = Array();
			
			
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
			
			if (($handle = fopen($target, "r")) !== FALSE) {
				while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
					for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
						if (in_array($getData[$i], $primary)){
							$PK_columns[] = $i;		// Fetch no of PK
						}
					}
				}
			}
			
			
			
			$findsimilarRows= Array();
			$newRow = Array();
			if (($handle = fopen($target, "r")) !== FALSE) {
				while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {

					
					for ($i = 0; $i < $num; $i++) { 			// get all rows values from csv file in one array
					//	if (!in_array($i, $PK_columns)){	
							array_push($findsimilarRows, $getData[$i]);
					//	}
						
					}
				}
				
				
			//	print_r($findsimilarRows);
				$newnum= $num - count($PK_columns);				// saperate each row of the array
				$allRows = Array();
				$c =0;
				$a =0;
				
				for ($i =0; $i < $rowcount + 1; $i++){
					for ($c =$a; $c <$a + $num; $c++){
						array_push($newRow, $findsimilarRows[$c]);
					}
					$a = $a + $num;
					
					
					array_push($allRows, $newRow);				//combine all data for each row
					$newRow = Array();
				}
			//	print_r($allRows);
				echo "</br>";
			//	print_r($newtable);
				$n = Array();
				$data=Array();
				
				for ($i = 0; $i < count($allRows[0]); $i++) { // Loop over the data using $i as index pointer\
					if (in_array($allRows[0][$i], $primary)){
						array_push($n, $i);		// Fetch no of PK
					}
				}
				
				$alldata = $allRows;
					echo "<div class='table-responsive'><table id='myTable' class='table table-striped table-bordered'>										<thead></thead><tbody>";
						for ($c =0; $c < count($alldata); $c++){
							echo "<tr>";	
							
								
								echo "<td class='tightcell' style='background:green'>";
								for ($a = 0; $a < $num; $a++) { // Loop over the data using $i as index pointer\
									if (in_array($a, $n)){
										echo "<font color = 'white'>".$alldata[$c][$a]."</font>";
									}
								}
								echo "</td>";
								
								for ($a = 0; $a < $num; $a++) { // Loop over the data using $i as index pointer\
									if (!in_array($a, $n)){
										echo "<td>".$alldata[$c][$a]."</td>";
									}
								}
						
						
							
							echo "</tr>";
							
						}	
					
				echo "</table></div>";
			}
		}
	}
	
	
	
	
	function find2NF($target, $primary, $newtable, $FK2NF, $PKFK){
		
		$handle = fopen($target,'r');
								
		if(($getData = fgetcsv($handle)) !== FALSE){
			$i=1;
			$PK_columns = Array();
			
			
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
			
			if (($handle = fopen($target, "r")) !== FALSE) {
				while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
					for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
					
						if (in_array($getData[$i], $primary)){
							$PK_columns[] = $i;		// Fetch no of PK
						}
					}
				}
			}
			
			
			
			$findsimilarRows= Array();
			$newRow = Array();
			if (($handle = fopen($target, "r")) !== FALSE) {
				while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {

					
					for ($i = 0; $i < $num; $i++) { 			// get all rows values from csv file in one array
					//	if (!in_array($i, $PK_columns)){	
							array_push($findsimilarRows, $getData[$i]);
					//	}
						
					}
				}
				
				
			//	print_r($findsimilarRows);
				$newnum= $num - count($PK_columns);				// saperate each row of the array
				$allRows = Array();
				$c =0;
				$a =0;
				
				for ($i =0; $i < $rowcount + 1; $i++){
					for ($c =$a; $c <$a + $num; $c++){
						array_push($newRow, $findsimilarRows[$c]);
					}
					$a = $a + $num;
					
					
					array_push($allRows, $newRow);				//combine all data for each row
					$newRow = Array();
				}
			//	print_r($allRows);
				echo "</br>";
			//	print_r($newtable);
				$n = Array();
				$data=Array();
				
				
					
					for ($i =0; $i < count($newtable); $i++){				//find Partial dependency
						for ($c =0; $c < count($allRows[0]); $c++){
							if(in_array($allRows[0][$c], $newtable[$i])){
								array_push($n, $c);
								
							}
						}
						
						$alldata = Array();
					//	print_r($num);
						for ($c =0; $c < $rowcount +1; $c++){
							for ($a =0; $a < $num; $a++){
								if(in_array($a, $n)){
									
									array_push($data, $allRows[$c][$a]);
								}
								else{
									continue;
								}
							}
							if(!in_array($data, $alldata)){
								array_push($alldata, $data);
							}
							$data = Array();
						}
						
						$countnewdata = count($alldata);
						
						$primaryTable = False;
						if(count($primary) > 1){
							for ($p=0; $p < count($alldata[0]); $p++){			//find primary table
								for ($p2=0; $p2 < count($primary); $p2++){
									if(in_array($primary[$p2], $alldata[0])){
										for ($p3= $p2 + 1; $p3 < count($primary)- $p2; $p3++){
											if(in_array($primary[$p3], $alldata[0])){
												$primaryTable = True;
											}
										}
									}
								}
							}
						}
						else{
							$PKFK = Array();
							for ($p=0; $p < count($alldata[0]); $p++){			//find primary table
								if(in_array($alldata[0][$p], $primary)){
									$primaryTable = True;
								}
							}
						}
						
							// print each table of 2NF
							echo "<div class='table-responsive'><table style='width: 20;' id='myTable' class='table table-striped table-bordered'>
												<thead></thead><tbody>";
							
								for ($c =0; $c < count($alldata); $c++){
									
									echo "<tr>";
									
									
									for ($a=0; $a < count($n); $a++){
										if($primaryTable == True){
											
											if(in_array($alldata[$c][$a], $FK2NF)){
												echo "<td class='tightcell' style='background:blue'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else if(in_array($alldata[$c][$a], $primary)){
												if(in_array($alldata[$c][$a], $PKFK)){
													echo "<td class='tightcell' style='background:gray'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
												else{
													echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
											}
											
											else{
												echo "<td>".$alldata[$c][$a]."</td>";
											}
										}
										
										
										else{
											if(in_array($alldata[$c][$a], $FK2NF)){
												echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else if(in_array($alldata[$c][$a], $primary)){
												echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else{
												echo "<td>".$alldata[$c][$a]."</td>";
											}
										}
									}
									
									echo "</tr>";
									
									
								}	
							echo "</td>";
						echo "</table></div>";	
						
						$data = Array();
						$n = Array();
						
					}
				
			}
		}
	}
	
	
	
	
	function find3NF($target, $primary, $newtable, $FK, $transitive_table ,$transitive, $PKFK3NF, $primary2NF, $newtable2NFtem, $FK2NF, $PKFK){
		
		$handle = fopen($target,'r');
								
		if(($getData = fgetcsv($handle)) !== FALSE){
			$i=1;
			$PK_columns = Array();
			
			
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
			
			if (($handle = fopen($target, "r")) !== FALSE) {
				while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
					for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
					
						if (in_array($getData[$i], $primary)){
							$PK_columns[] = $i;		// Fetch no of PK
						}
					}
				}
			}
			
			
			
			$findsimilarRows= Array();
			$newRow = Array();
			if (($handle = fopen($target, "r")) !== FALSE) {
				while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {

					
					for ($i = 0; $i < $num; $i++) { 			// get all rows values from csv file in one array
					//	if (!in_array($i, $PK_columns)){	
							array_push($findsimilarRows, $getData[$i]);
					//	}
						
					}
				}
				
				
			//	print_r($findsimilarRows);
				$newnum= $num - count($PK_columns);				// saperate each row of the array
				$allRows = Array();
				$c =0;
				$a =0;
				
				for ($i =0; $i < $rowcount + 1; $i++){
					for ($c =$a; $c <$a + $num; $c++){
						array_push($newRow, $findsimilarRows[$c]);
					}
					$a = $a + $num;
					
					
					array_push($allRows, $newRow);				//combine all data for each row
					$newRow = Array();
				}
			//	print_r($allRows);
				echo "</br>";
			//	print_r($newtable);
				$n = Array();
				$data=Array();
				
				if(count($newtable) == count($newtable2NFtem)){
					?>
					
					<table class="table table-lg table-hover" id="myTable">
						<tr align="center" ><br/><br/><h1><font color="green" style='font-size:70px;'> <span style='font-size:70px;'>&#10004;</span>3NF</font></h1></tr>
					</table>
					
								
					<div style="width: 690px;  color: black; margin:0 auto; margin-top: 0px; margin-bottom: 20px; ">
						
						<div style="background: white;border-radius: 20px; border: 1px solid;width: 750px; margin:10 auto; " >
						
							<table>
								<tbody> 
									<th>
										<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
										<td>
											A table is in 3NF if it is in 2NF and it includes no transitive dependency.</br>
											Your table already meets 3NF rules.
										</td>
									</th>
								</tbody>
							</table><br />
						</div>
					</div>
					
					<?php
					find2NF($target, $primary, $newtable2NFtem, $FK2NF, $PKFK);
				}
				
				else{
					?>
					

					<table class="table table-lg table-hover" id="myTable">
						<tr align="center" ><br/><br/><h1><font color="green" style='font-size:70px;'> <span style='font-size:100px; color:red;'>&#10008;</span> 3NF</font></h1></tr>
					</table>
					
					<div style="width: 690px; color: black; margin:0 auto; margin-top: 0px; margin-bottom: 20px; ">
						
						<div style="background: white;border-radius: 20px; border: 1px solid;width: 750px; margin:10 auto; " >
							<table>
								<tbody> 
									<th>
										<td><img src="images/notice.png" width="80" height="80"  alt="#"></td>
										<td>
											A table is in 3NF if it is in 2NF and it includes no transitive dependency.</br>
											Based on the functional dependency that you have entered, the following is the 3NF of the relations.
										</td>
									</th>
								</tbody>
							</table><br />
						</div>
					</div>
					
					<table>
						<tr>
							<td style="padding: 10px;">
								<i class='fas fa-key' style='font-size:30px;color:green;'></i>
							</td>
							
							<td>
								<label style=" margin:10;">PK</label>
							</td>
						
							<td style="padding: 10px;">
								<i class='fas fa-key' style='font-size:30px;color:blue; '></i>
							</td>
							<td>
								<label style=" margin:10;">FK</label>
							</td>
							
							<td style="padding: 10px;">
								<i class='fas fa-key' style='font-size:30px;color:gray; '></i>
							</td>
							<td>
								<label style=" margin:10;">PK & FK</label>
							</td>
						</tr>
					</table>

					<?php
					find2NF($target, $primary2NF, $newtable2NFtem, $FK2NF, $PKFK);
					?>
					<center><img src="images/arrow.png" width="80" height="80"  alt="#"></center>
					</br>
					<?php
					
					for ($i =0; $i < count($newtable); $i++){				//find Partial dependency
						for ($c =0; $c < count($allRows[0]); $c++){
							if(in_array($allRows[0][$c], $newtable[$i])){
								array_push($n, $c);
								
							}
						}
						
						$alldata = Array();
					//	print_r($num);
						for ($c =0; $c < $rowcount +1; $c++){
							for ($a =0; $a < $num; $a++){
								if(in_array($a, $n)){
									
									array_push($data, $allRows[$c][$a]);
								}
								else{
									continue;
								}
							}
							if(!in_array($data, $alldata)){
								array_push($alldata, $data);
							}
							$data = Array();
						}
						
						$countnewdata = count($alldata);
						
						$primaryTable = False;
						$primaryTablefortransitive = False;
						$transitiveTable = False;
						
						if(count($primary) > 1){
							for ($p=0; $p < count($alldata[0]); $p++){			//find primary table
								for ($p2=0; $p2 < count($primary); $p2++){
									if(in_array($primary[$p2], $alldata[0])){
										$primaryTablefortransitive = True;
										for ($p3= $p2 + 1; $p3 < count($primary)- $p2; $p3++){
											if(in_array($primary[$p3], $alldata[0])){
												$primaryTable = True;
											}
										}
									}
								}
							}
							
						}
						
						
						else{
							$PKFK = Array();
							for ($p=0; $p < count($alldata[0]); $p++){			//find primary table
								if(in_array($alldata[0][$p], $primary)){
									$primaryTablefortransitive = True;
									$primaryTable = True;
								}
							}
						}
						
						
						
						if(count($transitive_table) > 1){
							for ($p=0; $p < count($alldata[0]); $p++){			//find transitive table
								for ($p2=0; $p2 < count($transitive_table); $p2++){
									if(in_array($transitive_table[$p2], $alldata[0])){
										for ($p3= $p2 + 1; $p3 < count($transitive_table)- $p2; $p3++){
											if(in_array($transitive_table[$p3], $alldata[0])){
												$transitiveTable = True;
											}
										}
									}
								}
							}
						}
						else{
							$PKFK = Array();
							for ($p=0; $p < count($alldata[0]); $p++){			//find transitive table
								if(in_array($alldata[0][$p], $transitive_table)){
									$transitiveTable = True;
								}
							}
						}
						
							// print each table of 2NF
							echo "<div class='table-responsive'><table style='width: 20;' id='myTable' class='table table-striped table-bordered'>
												<thead></thead><tbody>";
							
								for ($c =0; $c < count($alldata); $c++){
									
									echo "<tr>";
									
									
									for ($a=0; $a < count($n); $a++){
										
										if($primaryTable == True && $transitiveTable == FALSE){
											if(in_array($alldata[$c][$a], $FK)){
												echo "<td class='tightcell' style='background:blue'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else if(in_array($alldata[$c][$a], $primary)){
												if(in_array($alldata[$c][$a], $PKFK3NF)){
													echo "<td class='tightcell' style='background:gray'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
												else{
													echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
											}
											
											else{
												echo "<td>".$alldata[$c][$a]."</td>";
											}
										}
										
										
										else if($transitiveTable == True && $primaryTable == True){
											if(in_array($alldata[$c][$a], $FK)){
												echo "<td class='tightcell' style='background:blue'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else if(in_array($alldata[$c][$a], $primary)){
												if(in_array($alldata[$c][$a], $PKFK3NF)){
													echo "<td class='tightcell' style='background:gray'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
												else{
													echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
											}
											else{
												echo "<td>".$alldata[$c][$a]."</td>";
											}
										}
										
										
										else if($transitiveTable == True && $primaryTable == FALSE){
											if($primaryTablefortransitive == True){
												if(in_array($alldata[$c][$a], $primary) || in_array($alldata[$c][$a], $transitive_table)){
													echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
												
												else if(in_array($alldata[$c][$a], $FK)){

													if(in_array($alldata[$c][$a], $PKFK3NF)){
														echo "<td class='tightcell' style='background:gray'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
													}
													else{
														echo "<td class='tightcell' style='background:blue'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
													}
												}
												
												else{
													echo "<td>".$alldata[$c][$a]."</td>";
												}
											}
											
											
											else{
												if(in_array($alldata[$c][$a], $primary) || in_array($alldata[$c][$a], $transitive_table)){
												echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
												
												else if(in_array($alldata[$c][$a], $FK)){

													if(in_array($alldata[$c][$a], $PKFK3NF)){
														echo "<td class='tightcell' style='background:gray'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
													}
													else{
														echo "<td class='tightcell' style='background:blue'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
													}
												}
												
												else{
													echo "<td>".$alldata[$c][$a]."</td>";
												}
												
											}
										}
										
										else if($primaryTablefortransitive == True){
												if(in_array($alldata[$c][$a], $primary) || in_array($alldata[$c][$a], $transitive_table)){
												echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
												}
												
												else if(in_array($alldata[$c][$a], $FK)){

													if(in_array($alldata[$c][$a], $PKFK3NF)){
														echo "<td class='tightcell' style='background:gray'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
													}
													else{
														echo "<td class='tightcell' style='background:blue'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
													}
												}
												
												else{
													echo "<td>".$alldata[$c][$a]."</td>";
												}
											}
										
										else{
											if(in_array($alldata[$c][$a], $FK)){
												echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else if(in_array($alldata[$c][$a], $primary)){
												echo "<td class='tightcell' style='background:green'>"."<font color='white'>".$alldata[$c][$a]."</font>"."</td>";
											}
											
											else{
												echo "<td>".$alldata[$c][$a]."</td>";
											}
										}
									}
									
									echo "</tr>";
									
									
								}	
							echo "</td>";
						echo "</table></div>";	
						
						$data = Array();
						$n = Array();
						
					}
				}
			}
		}
		
	}
	
	
	
	function findsimilarity($arraylist, $newnum){
		$array = Array();
		$count = count($arraylist);
		$list = Array();
		$rownum = Array();
		$allrownum = Array();
		
		for ($c = 0; $c < $newnum; $c++) {
			for ($i = 0; $i < $newnum; $i++) {
				for ($a =$i+1; $a < $count; $a++){
					if($arraylist[$i][$c] === $arraylist[$a][$c]){
						if (!in_array($i, $list) || !in_array($a, $list)){
							if(!empty($array)){
								if (!in_array($i, $array)){	
										array_push($array, $i);
										array_push($list, $i);
									}
								if (!in_array($a, $array)){
									array_push($array, $a);
									array_push($list, $a);
								}
							}
							else{
								if (!in_array($arraylist[0][$c], $allrownum)){
									array_push($allrownum, $arraylist[0][$c]);
								}
								
								if($i == $a){
									array_push($array, $a);
									array_push($list, $a);
								}else{
									array_push($array, $i);
									array_push($array, $a);
									
									array_push($list, $i);
									array_push($list, $a);
								}
							}
						}
					}
					
				}
				
				array_push($rownum, $array);
			//	print_r($array);
				$array = Array();
				
			}
			$filterrownum[] = array_filter($rownum);
			array_push($allrownum, $filterrownum);
			
			$rownum = Array();
			$list = Array();
			$filterrownum = Array();
		}
		
		$newTable= Array();
		$countallrownum = count($allrownum);
	//	print_r($allrownum[15]);echo "</br>";
	//	print_r($allrownum[23]);
		
	/*	for ($c = 0; $c < $countallrownum; $c++) {
			if($allrownum[$c +1] === $allrownum[$c +3]){
				array_push($newTable, $allrownum[$c]);
				array_push($newTable, $allrownum[$c + 2]);
				
			}$c++;
			
		}*/
	//	print_r($newTable);
			
	//		echo "</br>";	
			
		
			
	//	return $array;
	}
	
	
	
	function findpartialdependency($target, $primary){
		$handle = fopen($target,'r');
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
			
			$csvData = file_get_contents($target);
			$lines = explode(PHP_EOL, $csvData);
			$array = array();
			$first_row = array_shift($lines);
			foreach ($lines as $line) {
				$newLine = str_getcsv($line);
				if(isset($newLine[0]) && !empty($newLine[0])){
					$array[] = str_getcsv($line);
					
				}
			}
			
			$compositelist = Array();
			$compositelistall = Array();
			$newPK = Array();
			$listofPK = Array();
			$dependency = Array();
			$samelistofdependency = Array();
			$alldependency = Array();
			
			// start composite key
			for($c=0; $c < $num; $c++){ 		
				for($i=0; $i < $num; $i++){
					for($a=0; $a < $rowcount; $a++){
						$composite1 = $array[$a][$i];
						$composite2 = $array[$a][$c];
						$composite  = $composite1 . $composite2;
						$samecomposite= $composite2 . $composite1;
						
						if(empty($compositelist)){
							$compositelist[] = $composite;
							$compositelistall []  = $composite;
						}
						else{
							if(!in_array($samecomposite,$compositelistall)){
							
								$compositelist[] = $composite;
							//	$compositelistall []  = $composite;
							}
						}
						
						$countcomposite =  array_count_values($compositelist);
						$uniqecomposire = count(array_unique($compositelist));	
						
					}
					
					if( $uniqecomposire == $rowcount){	// find list of unique composite key
						$newPK[] = $getData[$c];		
						$newPK[] = $getData[$i];
					}
					
					else{
						if($getData[$c] != $getData[$i]){	// find list of dependency composite key
						
							$dependency[] = $getData[$c];	
							$dependency[] = $getData[$i];
							
							$samelistofdependency = $getData[$i];
							$samelistofdependency = $getData[$c];
							$countelement =  count($alldependency);
							
							if(empty($alldependency)){
								array_push($alldependency, $dependency);
							}
							else{
								if(elementexists($alldependency , $samelistofdependency) != TRUE){
									array_push($alldependency, $dependency);
								}
							}
						}
					}
					
					unset($dependency);
					unset($compositelist);
				}	
			}	
			// End composite key
			
			
			$countcompde =  count($alldependency);
			
			$newtable = Array();
			$skip_columns_data = Array();
			$value = Array();
			$skiporigincolumns = Array();
			$skip_origin_columns_data = Array();
			
			
			
			?>
			<table>
				<tr>
					<?php
					for($i=0; $i < $countcompde; $i++){
						?>
						<td  class="col-md-1">
							<?php
							
							$countnewtable= count($alldependency[$i]);
							unset($newtable);
							unset($skip_columns_data);	
							
							for($co=0; $co < $countnewtable; $co++){
								$newtable[] = $alldependency[$i][$co];			//catch each dependency
								
							}
							
							for($s=1; $s < $countnewtable; $s++){
								$skiporigincolumns[] = $newtable[$s];
							}
							
							// start new table
							echo "<div class='table-responsive'><table style='width: 60px; background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px;' id='myTable' class='table table-striped table-bordered'>
										<thead></thead><tbody>";
								if (($handle = fopen($target, "r")) !== FALSE) {				// determain skip columns
									if (($getData = fgetcsv($handle, 1000, ",")) !== FALSE ){
										for ($e = 0; $e < $num; $e++) {
											if(!in_array($getData[$e],$newtable)){
												$skip_columns_data[] = $e;
											}
											if(in_array($getData[$e],$skiporigincolumns)){
												$skip_origin_columns_data[] = $e;
											}
										}
									}
								}
								
								
							$countcolumns = count($newtable);
							$newtable = Array();
							$FNF = Array();
							
							if (($handle = fopen($target, "r")) !== FALSE) { 			//print rows of csv file
							
								while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE ) {
									// this array will hold the results
									$unique_ids = array();
									echo "<tr>";
									for ($c = 0; $c < $num; $c++) {				 // Loop over the data using $i as index pointer\
										if(in_array($c,$skip_columns_data)){
											continue;  							// skip columns
										}
										else{
											$colnum =0;
											$skipcount=count($skip_columns_data);
											$colnum = $num - $skipcount;
											$countFNF = count($FNF);
											$newFNF = array();
											$a1 = array();
											echo "<td>".$getData[$c]."</td>";	// print data of columns
											
											for ($i= 0; $i < $colnum+1 ; $i++) { // num of column for new table
												if(in_array($i,$skip_columns_data)){
													continue;  							// skip columns
												}
												else{
													$a1[] = $getData[$i];
												//	print_r($a1);
												}
												
											}
										//	print_r($a1);
										//	echo "dddd"."<br>";
											
											$FNF[] = $getData[$c];
											$unique_ids[$getData[$c]] = true;
											
										//	$FNF[] = $getData[$c];
										//	print_r($getData[$c]); echo "<br />";
										
									//	print_r($getData[0]);
									//	echo "<br>"."<br>";
									//	$r =count(array_keys($unique_ids));
									//	echo $r."<br>";
										
											
											if($a1 == array_keys($unique_ids)){
												for ($i= 0; $i < $colnum+1 ; $i++) { // num of column for new table
													if(in_array($i,$skip_columns_data)){
														continue;  							// skip columns
													}
													else{
													//	echo "<td>".$getData[$i]."</td>";	// print data of columns
													}
													
												}
												
											}
											
										//	echo $getData[$c]."dd";
										//	for($v = 0; $v < $countcolumns; $v++){
											//	array_push($value, $getData[$c]);
										//	}
										}
									}
									
									
									
									echo "</tr>";
									
									
								/*	
									
									
									for ($a = 0; $a < $countFNF ; $a++) { // num of value in new table
										$a1[] = $FNF[$a];
										
										for ($i= 0; $i < $colnum ; $i++) { // num of column for new table
											
										}
										print_r($a1);
										$a++;
										echo "<br>";
										$newFNF = array_map(null, $a1);
									}
									
									
									print_r($newFNF);
									$details = unique_multidim_array($newFNF,'0');
									$countnewrow= array_sum($details);
									
								//	print_r($countnewrow);
									
									for ($c = 0; $c < $num; $c++) {	
									//	echo "<td>".$details[$c]."</td>";	// print data of columns
									}*/
									
								}
							echo "<br>"."<br>";	
						//	var_dump(array_keys($unique_ids));
						//	print_r(array_keys($unique_ids));
						//	echo " Is duplicate row";
						//	print_r(var_dump(array_keys($unique_ids)));
							}
							echo "</table></div>";	
							// end new table
							
						//	print_r($details);
							?>
						</td>
					<?php
					}
					?>
					
					<td  class="col-md-1">
						<?php
						// start table
						echo "<div class='table-responsive'><table id='myTable' style='width: 60px;' class='table table-striped table-bordered'>
									<thead></thead><tbody>";
									
						/*		if (($handle = fopen($target, "r")) !== FALSE) {				// determain skip columns
									if (($getData = fgetcsv($handle, 1000, ",")) !== FALSE ){
										for ($e = 0; $e < $num; $e++) {
											if(!in_array($getData[$e], $newtable)){
												$skip_columns_data[] = $e;
											}
										}
									}
								}				*/						
							
							
								if (($handle = fopen($target, "r")) !== FALSE) {
									while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
										//print rows of csv file
										echo "<tr>";
										for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
											if(in_array($i,$skip_origin_columns_data)){
												continue;  							// skip columns
											}
											else{
												echo "<td>".$getData[$i]."</td>";
											}
										}
										echo "</tr>";
									}
								}
								
						echo "</table></div>";	
						// end table
						?>
					</td>
				</tr>
			</table>
			<?php
		}
	}
	
	
	function unique_multidim_array($array, $key) {
		$temp_array = array();
		$i = 0;
		$key_array = array();
	   
		foreach($array as $val) {
			if (!in_array($val[$key], $key_array)) {
				$key_array[$i] = $val[$key];
				$temp_array[$i] = $val;
			}
			$i++;
		}
		return $temp_array;
	}

	
	function elementexists($alldependency , $samelistofdependency){
		$countelement =  count($alldependency);
		for($i=0; $i < $countelement; $i++){
			if($samelistofdependency[0] = $alldependency[$i][0] && $samelistofdependency[1] = $alldependency[$i][1]){
				return true;
			}
			
			else{
				return false;
			}
		}
	}
	
	
	function checkPK($count, $rows){
		if($count != $rows){
			return false;
		}
		else{
			return true;
		}
	}
	
	
	function get_all_records($target, $correctanswerlist){
		
		$handle = fopen($target,'r');
		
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
			
			// start table
			echo "<div class='table-responsive'><table id='myTable' class='table table-striped table-bordered'>
						<thead></thead><tbody>";
					if (($handle = fopen($target, "r")) !== FALSE) {
						while (($getData = fgetcsv($handle, 1000, ",")) !== FALSE) {
							//print rows of csv file
							echo "<tr>";
							for ($i = 0; $i < $num; $i++) { // Loop over the data using $i as index pointer\
								echo "<td>".$getData[$i]."</td>";
							}
							echo "</tr>";
						}
					}
			// end table
			echo "</table></div>";	
			
			
		}
	}
	
	function findcompositePK($target){
		
		$handle = fopen($target,'r');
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
			
			$csvData = file_get_contents($target);
			$lines = explode(PHP_EOL, $csvData);
			$array = array();
			$first_row = array_shift($lines);
			foreach ($lines as $line) {
				$newLine = str_getcsv($line);
				if(isset($newLine[0]) && !empty($newLine[0])){
					$array[] = str_getcsv($line);
					
				}
			}
			
			$compositelist = Array();
			$newPK = Array();
			$suggestPK = Array();
			
			//	print_r($array[$c]);
			//	echo "<br />";
			for($c=0; $c < $num; $c++){ 
				for($i=0; $i < $num; $i++){
					for($a=0; $a < $rowcount; $a++){
						$composite1 = $array[$a][$i];
							
						$composite2 = $array[$a][$c];
						
						$composite = $composite1 . $composite2;
						$compositelist[] = $composite;
					//	print_r($composite);
					//	echo "<br />";
					}
				//	print_r($compositelist);
					$countcomposite =  array_count_values($compositelist);
					$uniqecomposire = count(array_unique($compositelist));
					
				//	print_r($uniqecomposire);
					if( $uniqecomposire == $rowcount){
						$newPK[] = $getData[$c];
						$newPK[] = $getData[$i];
					//	$listofPK[] = str_getcsv($getData[$c]);
					//	$listofPK[] = str_getcsv($getData[$i]);
					//	print_r($getData[$i]);
					//	print_r($getData[$c]);
					
					}	
					
				//	echo "<br /><br />";
					unset($compositelist);
				}	
			}
			return $newPK;
		}
	}
	
	
	
	
	function answersform($target, $correctanswerlist){
		
		$handle = fopen($target,'r');
		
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
		}
		
		//skip first row	
		$csvData = file_get_contents($target);
		$lines = explode(PHP_EOL, $csvData);
		$array = array();
		$first_row = array_shift($lines);
		foreach ($lines as $line) {
			$newLine = str_getcsv($line);
			if(isset($newLine[0]) && !empty($newLine[0])){
				$array[] = str_getcsv($line);
			}
		}
	
		
		// checkbox questions form	
		foreach ($correctanswerlist as $answer){ // Loop over the data using $i as index pointer\
		//	print_r($answer);
			echo "<br />";
		}
		?>
			<form method="post" action="./practiceAnswers.php">
				 <label>What is the PK in this table?</label>
				<?php
			
				$countpk=0; 
				for ($i = 0; $i < $num; $i++) {
					$column= array(); 
					foreach($array as $result){	// catch each columns
						$column[] = $result[$i];
					//	print_r($result[$i]);
					}
					
					$countuniqe = 0;
					$countuniqe= count(array_unique($column)); // no of 
					
					if(checkPK($countuniqe, $rowcount) == true){ // count pk
					//	print_r($countuniqe);
					//	print_r(checkPK($countuniqe, $rowcount));
						$countpk++;
					}	
					
					$handle = fopen($target,'r');
					if(($getData = fgetcsv($handle)) !== FALSE){
					//	echo array_values($getData)[$i];
						echo "<br />";
						?>
							<label class="container">
							<?php
						//	$result = !empty(array_intersect($getData[$i], $correctanswerlist));
								if((in_array($getData[$i], $correctanswerlist, TRUE)) ){
									
									?>
									<input type="checkbox"  name="question1[]" id="question1[]" checked = "checked" onclick="return false;"/><font color = "#4CAF50"><b> <?php echo " </n><b>".array_values($getData)[$i]."</b>";?> </b></font> <?php 
								}
								else{
									?> 
									<input type="checkbox" name="question1[]" id="question1[]" onclick="return false;" /></n><?php echo " </n>".array_values($getData)[$i]; ?>
									<?php
								}
									?>
							
							</label>	
								
						<?php
							
					}													
					
				}
				echo "<br />";
				?>
					<label class="container">
					<?php
					if((in_array("None of the above", $correctanswerlist, TRUE)) ){
						?>
							<input type="checkbox" name="question1[]" id="question1[]" checked = "checked" onclick="return false;" /><font color="green"> </n><b>None of the above</b></font><br />
						<?php 
					}
					else{
						?>
						<input type="checkbox" name="question1[]" id="question1[]" onclick="return false;" /> </n>None of the above <br />
						<?php 
						
					} ?>
					
						<span class="checkmark"></span>
					</label>
					<input type="hidden" name="countpk" id="countpk" value="<?php echo $countpk; ?>" />
					<input type="hidden" name="target" id="target" value="<?php echo $target; ?>" />
			
			<table>
			<tr>
			<form id="regForm" action="">
				<table class="table table-lg table-hover" id="myTable" >
				<th  valign="center" style="background-color: #c59d5f !important;" valign="top"></th>
				<td><b> Composite key </b><br /> 
				<?php
				$skip = array();
				for($i=0; $i<count(findcompositePK($target)); $i++){
					if((findcompositePK($target))[$i] != (findcompositePK($target))[$i+1]){
						$com1= (findcompositePK($target))[$i] . (findcompositePK($target))[$i+1];
						$com2= (findcompositePK($target))[$i+1] . (findcompositePK($target))[$i];
						if(!in_array($com2,$skip) && !in_array($com1,$skip) ){
							$skip[] = $com1;
							$primary[] = (findcompositePK($target))[$i];
							$primary[] = (findcompositePK($target))[$i+1];
							?>
							<input type="checkbox" name="primary[]" id="primary[]" value="primary[]" checked = "checked" onclick="return false;" required />
							<font color="green"> 
								
								<?php 
									print_r((findcompositePK($target))[$i]);
									echo " & ";
									print_r((findcompositePK($target))[$i+1]);
									$i++;
									echo "</br>";
								?> 
							</font>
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
				</td>
				</table>
			</form>
			</tr>
			<!--
			<tr>
			<form id="regForm" action="">
				<table class="table table-lg table-hover" id="myTable" >
				<label> Please select the suitable PK for your table </label>
				<th  valign="center" class="bg-success" valign="top"></th>
				<td>
					<input type="radio"  id="keyType" name="keyType" value="SinglePK" oninput="this.className = ''"></n>Single PK 
					<input type="radio"  id="keyType" name="keyType" value="CompositePK" oninput="this.className = ''"></n>Composite PK 
				</td>
				</table>
			</form>
			</tr>-->
			</table>
			
			<?php //onchange="this.form.submit();"
		/*	if(isset($_POST)){
				echo "sss";
				if(!empty($_POST['keyType'])){
					if($_POST['keyType'] = "CompositePK"){
						?>
						<form method="post">
							<table class="table table-lg table-hover" id="myTable" >
								<th  valign="left" class="bg-success" ></th>
								<td><b>Select Composite key </b><br /> 
								<?php
								for($i=0; $i<count(findcompositePK($target)); $i++){
									$primary[] = (findcompositePK($target))[$i];
									$primary[] = (findcompositePK($target))[$i+1];
									?>
									<input type="radio" name="primary[]" id="primary[]" value="primary[]" oninput="this.className = ''" required />
									<font color="green"> 
										
										<?php 
											print_r((findcompositePK($target))[$i]);
											echo " & ";
											print_r((findcompositePK($target))[$i+1]);
											$i++;
											echo "</br>";
										?> 
									</font>
									<?php
									unset($primary);
								}
								?>
								</td>
							</table>
						</form>
						<?php
					}
				}
			}*/
										
	}
	
	
	// ================= Improved Normalization Logic =================

    function normalizeTo1NF($data) {
        $normalized = [];
        foreach ($data as $row) {
            foreach ($row as $key => $value) {
                if (strpos($value, ',') !== false) {
                    $values = explode(',', $value);
                    foreach ($values as $val) {
                        $temp = $row;
                        $temp[$key] = trim($val);
                        $normalized[] = $temp;
                    }
                    continue 2;
                }
            }
            $normalized[] = $row;
        }
        return $normalized;
    }
    
    function normalizeTo2NF($data, $primaryKeys) {
        $nonKeys = array_diff(array_keys($data[0]), $primaryKeys);
        $partialDependencies = [];
        $mainTable = [];
        $lookupTables = [];
    
        foreach ($nonKeys as $col) {
            foreach ($primaryKeys as $pk) {
                $compositeSet = [];
                foreach ($data as $row) {
                    $compositeSet[$row[$pk]][] = $row[$col];
                }
                $uniqueCombinations = array_map('array_unique', $compositeSet);
                $allSingleValued = true;
                foreach ($uniqueCombinations as $values) {
                    if (count($values) > 1) {
                        $allSingleValued = false;
                        break;
                    }
                }
                if ($allSingleValued) {
                    $partialDependencies[$col] = $pk;
                    break;
                }
            }
        }
    
        foreach ($data as $row) {
            $main = $row;
            foreach ($partialDependencies as $col => $pk) {
                unset($main[$col]);
                $lookupTables[$col][$row[$pk]] = $row[$col];
            }
            $mainTable[] = $main;
        }
    
        return [
            'mainTable' => $mainTable,
            'lookupTables' => $lookupTables,
        ];
    }
    
    function normalizeTo3NF($data, $primaryKeys) {
        $nonKeys = array_diff(array_keys($data[0]), $primaryKeys);
        $transitiveDeps = [];
        $mainTable = [];
        $subTables = [];
    
        foreach ($nonKeys as $col1) {
            foreach ($nonKeys as $col2) {
                if ($col1 == $col2) continue;
                $mapping = [];
                foreach ($data as $row) {
                    $mapping[$row[$col1]][] = $row[$col2];
                }
                $valid = true;
                foreach ($mapping as $values) {
                    if (count(array_unique($values)) > 1) {
                        $valid = false;
                        break;
                    }
                }
                if ($valid) {
                    $transitiveDeps[$col2] = $col1;
                }
            }
        }
    
        foreach ($data as $row) {
            $main = $row;
            foreach ($transitiveDeps as $col => $depCol) {
                unset($main[$col]);
                $subTables[$col][$row[$depCol]] = $row[$col];
            }
            $mainTable[] = $main;
        }
    
        return [
            'mainTable' => $mainTable,
            'subTables' => $subTables,
        ];
    }

	?>
	</body>
	
	<script type="text/javascript">
		function submitform()
		{
		  document.selectform.submit();
		}
	</script>
	
</html>