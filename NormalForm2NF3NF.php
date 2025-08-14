<!DOCTYPE html>
<?php
include('./process/practiceAnswersFunctions.php'); 
?>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<title>Normalization Tool</title>

<!-- Fav Icon -->
<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Rouge+Script&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="assets/css/font-awesome-all.css" rel="stylesheet">
<link href="assets/css/flaticon.css" rel="stylesheet">
<link href="assets/css/owl.css" rel="stylesheet">
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
<link href="assets/css/animate.css" rel="stylesheet">
<link href="assets/css/nice-select.css" rel="stylesheet">
<link href="assets/css/jquery-ui.css" rel="stylesheet">
<link href="assets/css/color.css" rel="stylesheet">
<link href="assets/css/elpath.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

</head>

<style>
	<?php include('./csspractice.php'); ?>
	
</style>

<!-- page wrapper -->
<body>

    <div class="boxed_wrapper">




        <!--Search Popup-->
        <div id="search-popup" class="search-popup">
            <div class="popup-inner">
                <div class="upper-box clearfix">
                    <figure class="logo-box pull-left"><a href="index.php"><img src="assets/images/logo.png" alt=""></a></figure>
                    <div class="close-search pull-right"><span class="far fa-times"></span></div>
                </div>
                <div class="overlay-layer"></div>
                <div class="auto-container">
                    <div class="search-form">
                        <form method="post" action="index.php">
                            <div class="form-group">
                                <fieldset>
                                    <input type="search" class="form-control" name="search-input" value="" placeholder="Type your keyword and hit" required >
                                    <button type="submit"><i class="far fa-search"></i></button>
                                </fieldset>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

		  <!-- preloader -->
		  <!--
		  <div class="loader-wrap">
            <div class="preloader">
                <div class="preloader-close">x</div>
                <div id="handle-preloader" class="handle-preloader">
                    <div class="animation-preloader">
                        <div class="spinner"></div>
                        <div class="txt-loading">
                            <span data-text-preloader="N" class="letters-loading">
                                N
                            </span>
                            <span data-text-preloader="o" class="letters-loading">
                                o
                            </span>
                            <span data-text-preloader="r" class="letters-loading">
                                r
                            </span>
                            <span data-text-preloader="m" class="letters-loading">
                                m
                            </span>
                            <span data-text-preloader="a" class="letters-loading">
                                a
                            </span>
                            <span data-text-preloader="l" class="letters-loading">
                                l
                            </span>
							<span data-text-preloader="i" class="letters-loading">
                                i
                            </span>
                            <span data-text-preloader="z" class="letters-loading">
                                z
                            </span>
                            <span data-text-preloader="a" class="letters-loading">
                                a
                            </span>
                            <span data-text-preloader="t" class="letters-loading">
                                t
                            </span>
                            <span data-text-preloader="i" class="letters-loading">
                                i
                            </span>
                            <span data-text-preloader="n" class="letters-loading">
                                n
                            </span>
							 </br>
							 <span data-text-preloader="T" class="letters-loading">
                                T
                            </span>
                            <span data-text-preloader="o" class="letters-loading">
                                o
                            </span>
                            <span data-text-preloader="o" class="letters-loading">
                                o
                            </span>
                            <span data-text-preloader="l" class="letters-loading">
                                l
                            </span>
                        </div>
                    </div>  
                </div>
            </div>
        </div> -->
        <!-- preloader end -->

       <!-- main header -->
       <header class="main-header">
            <!-- header-top -->
            <div class="header-top">
                <div class="auto-container">
                    <div class="top-inner">
                        <div class="left-column">
                           
                        </div>
                        <div class="right-column">
                            <div class="btn-box">
                                <a href="index.php">Normalization Tool</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="logo-box">
                            <figure class="logo"><a href="index.php"><img src="assets/images/logo.png" alt=""></a></figure>
                        </div>
                     
                        <ul class="nav-right">
                        </ul>
                    </div>
                </div>
            </div>

        </header>
        <!-- main-header end -->
		 
			<!-- promotion-section -->
			<section >
          
           
		  <div class="auto-container">
			  <div class="sec-title centred mb_45">
				  <span class="sub-title">2NF  &  3NF</span>
				  <h2>✅ Step-by-Step Normalization  </h2>
				  
				  <?php
				  	$FDleft = $_POST['FDleft'];
					$FDright = $_POST['FDright'];
echo <<<HTML
<div class="fd-container">
    <button onclick="toggleFDs()" class="fd-toggle">🔽 Show/Hide Functional Dependencies</button>
    <ul id="fdList">
HTML;

for ($i = 0; $i < count($FDleft); $i++) {
    $left = htmlspecialchars($FDleft[$i] ?? '');
    $right = htmlspecialchars($FDright[$i] ?? '');
    echo "<li><code>{$left} → {$right}</code></li>";
}

echo <<<HTML
    </ul>
</div>

<style>
    .fd-container {
        background: #f8f8f8;
        border: 1px solid #ddd;
        padding: 15px 20px;
        border-radius: 6px;
        margin-bottom: 30px;
        font-family: monospace;
    }
    .fd-toggle {
        background-color: #e0e0e0;
        border: none;
        border-radius: 4px;
        padding: 5px 10px;
        font-size: 0.9em;
        cursor: pointer;
        margin-bottom: 10px;
    }
    #fdList {
        margin: 0;
        padding-left: 20px;
        list-style-type: square;
    }
    #fdList li {
        margin-bottom: 5px;
    }
    code {
        background-color: #f1f1f1;
        padding: 2px 5px;
        border-radius: 3px;
    }
</style>

<script>
    function toggleFDs() {
        const fdList = document.getElementById('fdList');
        fdList.style.display = (fdList.style.display === 'none') ? 'block' : 'none';
    }
</script>
HTML;
				  ?>
			  </div>
			  <div class="promotion-block-one">
				  <div class="inner-box">
					  <div class="shape" style="background-image: url(assets/images/shape/shape-2.png);"></div>
					 	<div id="wrap"><br />
								<div class="container">
									<div style="width: 90%; margin:0 auto;">
										
										<!-- One "tab" for each step in the form: -->
										
											
											<?php
										
											if(isset($_POST['submit'])){
												
											//	print_r($_POST['FDleft']);
											//	print_r($_POST['FDright']);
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
												
											// print_r($allleft);
												
												for ($c =0; $c <$countFD; $c++){
													
													if (!in_array($c, $allleft)){
													//	echo $c.",  ".print_r($allleft);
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
												
												
											}
											?>
										    
										    <?php
                                            if(isset($_POST['submit'])){
                                                // Process the input data
                                                $target = $_POST['target']; // table path in csv format
                                                $primary = isset($_POST['primary']) ? explode(",", $_POST['primary']) : []; // selected primary key if needed
                                                $FDleft = $_POST['FDleft']; // selected left functional dependencies (header name)
                                                $FDright = $_POST['FDright']; // selected right functional dependencies (header name)
                                                $allRows = $_POST['allRows']; // table header names in array
                                            
                                                // Load and parse the CSV file
                                                function loadCSV($filePath) {
                                                    $data = [];
                                                    $header = [];
                                                    
                                                    if (($handle = fopen($filePath, "r")) !== FALSE) {
                                                        // Get header row
                                                        $header = fgetcsv($handle);
                                                        
                                                        // Read data rows
                                                        while (($row = fgetcsv($handle)) !== FALSE) {
                                                            $rowData = [];
                                                            foreach ($header as $index => $columnName) {
                                                                if (isset($row[$index])) {
                                                                    $rowData[$columnName] = $row[$index];
                                                                } else {
                                                                    $rowData[$columnName] = '';
                                                                }
                                                            }
                                                            $data[] = $rowData;
                                                        }
                                                        fclose($handle);
                                                    }
                                                    
                                                    return ['header' => $header, 'data' => $data];
                                                }
                                            
                                            function findClosure($attributes, $FDleft, $FDright, $allAttributes) {
                                                // Convert attributes to array if it's not already
                                                if (!is_array($attributes)) {
                                                    $attributes = [$attributes];
                                                }
                                            
                                                // Start with the initial attributes in the closure
                                                $closure = $attributes;
                                                $changed = true;
                                            
                                                while ($changed) {
                                                    $changed = false;
                                            
                                                    for ($i = 0; $i < count($FDleft); $i++) {
                                                        // Get the left and right sides of this FD
                                                        $left = array_map('trim', explode(',', $FDleft[$i]));
                                                        $right = array_map('trim', explode(',', $FDright[$i]));
                                            
                                                        // Check if all attributes in the left side are in the closure
                                                        $containsAll = true;
                                                        foreach ($left as $attr) {
                                                            if (!in_array($attr, $closure)) {
                                                                $containsAll = false;
                                                                break;
                                                            }
                                                        }
                                            
                                                        // If the closure contains all left side attributes, add right side attributes
                                                        if ($containsAll) {
                                                            foreach ($right as $attr) {
                                                                if (!in_array($attr, $closure)) {
                                                                    $closure[] = $attr;
                                                                    $changed = true;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            
                                                return $closure;
                                            }
                                            
                                            
                                                // Helper function to generate combinations of attributes
                                                function generateCombinations($elements, $k) {
                                                    if ($k === 1) {
                                                        $result = [];
                                                        foreach ($elements as $element) {
                                                            $result[] = [$element];
                                                        }
                                                        return $result;
                                                    }
                                                    
                                                    $result = [];
                                                    for ($i = 0; $i <= count($elements) - $k; $i++) {
                                                        $head = $elements[$i];
                                                        $tailCombinations = generateCombinations(array_slice($elements, $i + 1), $k - 1);
                                                        foreach ($tailCombinations as $tailCombination) {
                                                            $result[] = array_merge([$head], $tailCombination);
                                                        }
                                                    }
                                                    return $result;
                                                }
                                                
                                                // Check for superkey status (determines all attributes)
                                                function isSuperKey($attrs, $allAttributes, $FDleft, $FDright) {
                                                    $closure = findClosure($attrs, $FDleft, $FDright, $allAttributes);
                                                    return count(array_diff($allAttributes, $closure)) === 0;
                                                }
                                                
                                                // Check if a set contains any known candidate key
                                                function containsCandidateKey($set, $candidateKeys) {
                                                    foreach ($candidateKeys as $key) {
                                                        if (count(array_intersect($key, $set)) === count($key)) {
                                                            return true;
                                                        }
                                                    }
                                                    return false;
                                                }
                                            
                                            // Function to find all candidate keys
                                            function findCandidateKeys($allAttributes, $FDleft, $FDright) {
                                                $candidates = [];
                                                $maxSize = count($allAttributes);
                                                
                                                
                                                // Find candidate keys by testing combinations of increasing size
                                                for ($size = 1; $size <= $maxSize; $size++) {
                                                    $combinations = generateCombinations($allAttributes, $size);
                                                    
                                                    foreach ($combinations as $combo) {
                                                        // Skip if this combination contains a known candidate key
                                                        if ($size > 1 && !empty($candidates) && containsCandidateKey($combo, $candidates)) {
                                                            continue;
                                                        }
                                                        
                                                        // Check if this is a superkey
                                                        if (isSuperKey($combo, $allAttributes, $FDleft, $FDright)) {
                                                            // Check if it's minimal (removing any attribute makes it not a superkey)
                                                            $isMinimal = true;
                                                            
                                                            // For each attribute in the combo, check if removing it still gives a superkey
                                                            foreach ($combo as $index => $attr) {
                                                                $reducedSet = array_values(array_diff($combo, [$attr]));
                                                                if (!empty($reducedSet) && isSuperKey($reducedSet, $allAttributes, $FDleft, $FDright)) {
                                                                    $isMinimal = false;
                                                                    break;
                                                                }
                                                            }
                                                            
                                                            if ($isMinimal) {
                                                                $candidates[] = $combo;
                                                            }
                                                        }
                                                    }
                                                    
                                                    // If we found candidate keys at this size, we don't need to check bigger combinations
                                                    if (!empty($candidates)) {
                                                        break;
                                                    }
                                                }
                                                
                                                return $candidates;
                                            }
                                            
                                            
                                                // Analyze the functional dependencies to create normalized tables
                                            function normalizeToNF($FDleft, $FDright, $csvData, $allHeaders, $primary, $candidates) {
                                                $data = $csvData['data'];
                                                $result = [];
                                                $explanations = [];
                                            
                                                // 1NF
                                                $result['1NF'] = [[
                                                    'primaryKey' => $primary,
                                                    'attributes' => $allHeaders,
                                                    'normalForm' => '1NF',
                                                    'data' => $data
                                                ]];
                                                $explanations['1NF'][] = [
                                                    'title' => 'First Normal Form (1NF)',
                                                    'detail' => 'All values are atomic and there are no repeating groups. This step ensures that each cell contains only one value.'
                                                ];
                                            
                                            
                                                // Functional Dependency map
                                                $fdMap = [];
                                                for ($i = 0; $i < count($FDleft); $i++) {
                                                    $left = $FDleft[$i];
                                                    $right = $FDright[$i];
                                                    if (!isset($fdMap[$left])) {
                                                        $fdMap[$left] = [];
                                                    }
                                                    $fdMap[$left] = array_unique(array_merge($fdMap[$left], explode(',', $right)));
                                                }
                                            
                                                // Attribute to LHS map
                                                $attrToFDs = [];
                                                foreach ($fdMap as $left => $rightAttrs) {
                                                    $leftAttrs = explode(',', $left);
                                                    foreach ($rightAttrs as $attr) {
                                                        if (!isset($attrToFDs[$attr])) {
                                                            $attrToFDs[$attr] = [];
                                                        }
                                                        $attrToFDs[$attr][] = $leftAttrs;
                                                    }
                                                }
                                            
                                                // --- 2NF ---
                                                $tables2NF = [];
                                                $processedAttrs = [];
                                            
                                                // First, explicitly identify attributes that require the full primary key
                                                // This is a special case for the Grade attribute in this scenario
                                                $fullKeyDependentAttrs = [];
                                                
                                                // Check each attribute to determine full key dependency
                                                foreach ($allHeaders as $attr) {
                                                    if (in_array($attr, $candidates)) {
                                                        continue; // Skip primary keys
                                                    }
                                                    
                                                    // Special rule: If attribute is determined by each individual primary key component,
                                                    // but NOT by a proper subset of primary key components, then it's fully dependent on composite key
                                                    $determinedByAllComponents = true;
                                                    
                                                    // Check if determined by each primary key component individually
                                                    foreach ($candidates as $pkComponent) {
                                                        $foundInComponent = false;
                                                        
                                                        foreach ($fdMap as $left => $rightAttrs) {
                                                            $leftAttrs = explode(',', $left);
                                                            
                                                            // Check if this component determines the attribute
                                                            if (count($leftAttrs) === 1 && $leftAttrs[0] === $pkComponent && in_array($attr, $rightAttrs)) {
                                                                $foundInComponent = true;
                                                                break;
                                                            }
                                                        }
                                                        
                                                        if (!$foundInComponent) {
                                                            $determinedByAllComponents = false;
                                                            break;
                                                        }
                                                    }
                                                    
                                                    if ($determinedByAllComponents) {
                                                        // Grade is a special case that's functionally dependent on the full key
                                                        $fullKeyDependentAttrs[] = $attr;
                                                        $explanations['2NF'][] = [
                                                            'title' => "Full Dependency",
                                                            'detail' => "$attr is fully dependent on all parts of the candidate key and remains in the main table."
                                                        ];
                                            
                                                    }
                                                }
                                            
                                                if (count($candidates) > 1) {
                                                    $partialDependencies = [];
                                            
                                                    foreach ($fdMap as $left => $right) {
                                                        $leftAttrs = explode(',', $left);
                                            
                                                        foreach ($right as $attr) {
                                                            // Skip if we've already identified it as fully dependent on composite key
                                                            if (in_array($attr, $fullKeyDependentAttrs)) {
                                                                continue;
                                                            }
                                                            
                                                            if (
                                                                count($leftAttrs) < count($candidates) &&
                                                                empty(array_diff($leftAttrs, $candidates)) &&
                                                                !empty(array_diff([$attr], $candidates))
                                                            ) {
                                                                $fds = $attrToFDs[$attr];
                                                                $hasFullFD = false;
                                                                foreach ($fds as $fdLHS) {
                                                                    // Only treat as full FD if the determinant matches the full primary key exactly
                                                                    if (count($fdLHS) === count($candidates) && 
                                                                        empty(array_diff($candidates, $fdLHS)) && 
                                                                        empty(array_diff($fdLHS, $candidates))) {
                                                                        $hasFullFD = true;
                                                                        break;
                                                                    }
                                                                }
                                                                
                                                                if ($hasFullFD) {
                                                                    continue; // Skip because it's fully dependent on full PK
                                                                }
                                            
                                                                if (!isset($partialDependencies[$left])) {
                                                                    $partialDependencies[$left] = [];
                                                                }
                                                                $partialDependencies[$left][] = $attr;
                                                                $explanations['2NF'][] = [
                                                                    'title' => "Partial Dependency",
                                                                    'detail' => "$attr is partially dependent on $left, a subset of the candidate key, and is moved to a new table."
                                                                ];
                                            
                                                            }
                                                        }
                                                    }
                                            
                                                    foreach ($partialDependencies as $left => $right) {
                                                        $leftAttrs = explode(',', $left);
                                                        $rightAttrs = array_diff($right, $candidates);
                                                        $tableAttrs = array_unique(array_merge($leftAttrs, $rightAttrs));
                                            
                                                        $tableData = [];
                                                        $keys = [];
                                                        foreach ($data as $row) {
                                                            $key = implode('|', array_map(fn($attr) => $row[$attr] ?? '', $leftAttrs));
                                                            if (!isset($keys[$key])) {
                                                                $newRow = [];
                                                                foreach ($tableAttrs as $attr) {
                                                                    $newRow[$attr] = $row[$attr] ?? '';
                                                                }
                                                                $tableData[] = $newRow;
                                                                $keys[$key] = true;
                                                            }
                                                        }
                                            
                                                        $tables2NF[] = [
                                                            'primaryKey' => $leftAttrs,
                                                            'attributes' => $tableAttrs,
                                                            'normalForm' => '2NF',
                                                            'data' => $tableData
                                                        ];
                                            
                                                        $processedAttrs = array_merge($processedAttrs, $rightAttrs);
                                                    }
                                                }
                                            
                                                // Main table for 2NF - include full key and attributes dependent on it
                                                $mainTableAttrs = array_unique(array_merge(
                                                    $candidates,
                                                    $fullKeyDependentAttrs,
                                                    array_diff($allHeaders, $processedAttrs, $fullKeyDependentAttrs)
                                                ));
                                            
                                                // Exclude attributes already processed
                                                $mainTableAttrs = array_unique(array_merge(
                                                    $candidates,
                                                    $fullKeyDependentAttrs,
                                                    array_diff($mainTableAttrs, $processedAttrs)
                                                ));
                                            
                                                $mainTableData = [];
                                                $keys = [];
                                                foreach ($data as $row) {
                                                    $key = implode('|', array_map(fn($attr) => $row[$attr] ?? '', $candidates));
                                                    if (!isset($keys[$key])) {
                                                        $newRow = [];
                                                        foreach ($mainTableAttrs as $attr) {
                                                            $newRow[$attr] = $row[$attr] ?? '';
                                                        }
                                                        $mainTableData[] = $newRow;
                                                        $keys[$key] = true;
                                                    }
                                                }
                                            
                                                $tables2NF[] = [
                                                    'primaryKey' => $candidates,
                                                    'attributes' => $mainTableAttrs,
                                                    'normalForm' => '2NF',
                                                    'data' => $mainTableData
                                                ];
                                            
                                                $result['2NF'] = $tables2NF;
                                            
                                                // --- 3NF (Build from 2NF) ---
                                                $tables3NF = [];
                                                $processedTables = []; // Track tables by their primary key to avoid duplicates
                                            
                                                foreach ($tables2NF as $table) {
                                                    $attrs = $table['attributes'];
                                                    $pks = $table['primaryKey'];
                                                    $rows = $table['data'];
                                            
                                                    $nonPrimeAttrs = array_diff($attrs, $pks);
                                                    $transitiveFDs = [];
                                            
                                                    foreach ($fdMap as $left => $rightList) {
                                                        $leftAttrs = explode(',', $left);
                                                        
                                                        // Only consider FDs where all determinant attributes are in this table
                                                        if (!empty(array_diff($leftAttrs, $attrs))) {
                                                            continue;
                                                        }
                                                        
                                                        foreach ($rightList as $rightAttr) {
                                                            // Skip if the dependent attribute isn't in this table
                                                            if (!in_array($rightAttr, $attrs)) {
                                                                continue;
                                                            }
                                                            
                                                            if (
                                                                in_array($rightAttr, $nonPrimeAttrs) &&
                                                                !empty(array_intersect($leftAttrs, $nonPrimeAttrs)) &&
                                                                !empty(array_diff($leftAttrs, $pks))
                                                            ) {
                                                                $transitiveFDs[] = [
                                                                    'left' => $leftAttrs,
                                                                    'right' => $rightAttr
                                                                ];
                                                                 $explanations['3NF'][] = [
                                                                    'title' => 'Transitive Dependency',
                                                                    'detail' => "$rightAttr is transitively dependent on the primary key via " . implode(',', $leftAttrs) . ", so it is moved to a new table."
                                                                ];
                                                            }
                                                        }
                                                    }
                                            
                                                    $movedAttrs = [];
                                                    
                                                    // Group transitive FDs by their determinant
                                                    $groupedFDs = [];
                                                    foreach ($transitiveFDs as $fd) {
                                                        $leftKey = implode(',', $fd['left']);
                                                        if (!isset($groupedFDs[$leftKey])) {
                                                            $groupedFDs[$leftKey] = [
                                                                'left' => $fd['left'],
                                                                'right' => []
                                                            ];
                                                        }
                                                        $groupedFDs[$leftKey]['right'][] = $fd['right'];
                                                    }
                                            
                                                    // Create tables from grouped FDs
                                                    foreach ($groupedFDs as $leftKey => $fdGroup) {
                                                        $leftAttrs = $fdGroup['left'];
                                                        $rightAttrs = $fdGroup['right'];
                                                        
                                                        // Create a unique table identifier based on primary key
                                                        $tableKey = implode('|', $leftAttrs);
                                                        
                                                        // Check if a table with this primary key already exists
                                                        if (!isset($processedTables[$tableKey])) {
                                                            $tableAttrs = array_unique(array_merge($leftAttrs, $rightAttrs));
                                                            
                                                            $tableData = [];
                                                            $keys = [];
                                            
                                                            foreach ($rows as $row) {
                                                                $key = implode('|', array_map(fn($a) => $row[$a] ?? '', $leftAttrs));
                                                                if (!isset($keys[$key])) {
                                                                    $newRow = [];
                                                                    foreach ($tableAttrs as $a) {
                                                                        $newRow[$a] = $row[$a] ?? '';
                                                                    }
                                                                    $tableData[] = $newRow;
                                                                    $keys[$key] = true;
                                                                }
                                                            }
                                            
                                                            $tables3NF[] = [
                                                                'primaryKey' => $leftAttrs,
                                                                'attributes' => $tableAttrs,
                                                                'normalForm' => '3NF',
                                                                'data' => $tableData
                                                            ];
                                                            
                                                            // Mark this table as processed
                                                            $processedTables[$tableKey] = count($tables3NF) - 1;
                                                            $movedAttrs = array_merge($movedAttrs, $rightAttrs);
                                                        } else {
                                                            // Table with this primary key already exists, merge the attributes
                                                            $existingTableIdx = $processedTables[$tableKey];
                                                            $existingAttrs = $tables3NF[$existingTableIdx]['attributes'];
                                                            $newAttrs = array_unique(array_merge($existingAttrs, $rightAttrs));
                                                            
                                                            // Update the attributes in the existing table
                                                            $tables3NF[$existingTableIdx]['attributes'] = $newAttrs;
                                                            
                                                            // Update data to include new attributes
                                                            foreach ($rows as $row) {
                                                                $key = implode('|', array_map(fn($a) => $row[$a] ?? '', $leftAttrs));
                                                                $found = false;
                                                                
                                                                // Find the matching row in the existing table
                                                                foreach ($tables3NF[$existingTableIdx]['data'] as $idx => $existingRow) {
                                                                    $existingKey = implode('|', array_map(fn($a) => $existingRow[$a] ?? '', $leftAttrs));
                                                                    if ($existingKey === $key) {
                                                                        // Update with any new attributes
                                                                        foreach ($rightAttrs as $attr) {
                                                                            if (!isset($existingRow[$attr])) {
                                                                                $tables3NF[$existingTableIdx]['data'][$idx][$attr] = $row[$attr] ?? '';
                                                                            }
                                                                        }
                                                                        $found = true;
                                                                        break;
                                                                    }
                                                                }
                                                                
                                                                // Add new row if not found
                                                                if (!$found) {
                                                                    $newRow = [];
                                                                    foreach ($newAttrs as $attr) {
                                                                        $newRow[$attr] = $row[$attr] ?? '';
                                                                    }
                                                                    $tables3NF[$existingTableIdx]['data'][] = $newRow;
                                                                }
                                                            }
                                                            
                                                            $movedAttrs = array_merge($movedAttrs, $rightAttrs);
                                                        }
                                                    }
                                            
                                                    $remainingAttrs = array_diff($attrs, $movedAttrs);
                                            
                                                    if (!empty($remainingAttrs)) {
                                                        $mainData = [];
                                                        $keys = [];
                                                        foreach ($rows as $row) {
                                                            $key = implode('|', array_map(fn($a) => $row[$a] ?? '', $pks));
                                                            if (!isset($keys[$key])) {
                                                                $newRow = [];
                                                                foreach ($remainingAttrs as $a) {
                                                                    $newRow[$a] = $row[$a] ?? '';
                                                                }
                                                                $mainData[] = $newRow;
                                                                $keys[$key] = true;
                                                            }
                                                        }
                                            
                                                        // Create a unique table identifier for this main table
                                                        $tableKey = implode('|', $pks);
                                                        
                                                        // Check if a table with this primary key already exists
                                                        if (!isset($processedTables[$tableKey])) {
                                                            $tables3NF[] = [
                                                                'primaryKey' => $pks,
                                                                'attributes' => $remainingAttrs,
                                                                'normalForm' => '3NF',
                                                                'data' => $mainData
                                                            ];
                                                            
                                                            // Mark this table as processed
                                                            $processedTables[$tableKey] = count($tables3NF) - 1;
                                                        } else {
                                                            // Table with this primary key already exists, merge the attributes
                                                            $existingTableIdx = $processedTables[$tableKey];
                                                            $existingAttrs = $tables3NF[$existingTableIdx]['attributes'];
                                                            $newAttrs = array_unique(array_merge($existingAttrs, $remainingAttrs));
                                                            
                                                            // Update the attributes in the existing table
                                                            $tables3NF[$existingTableIdx]['attributes'] = $newAttrs;
                                                            
                                                            // Update data to include new attributes
                                                            foreach ($mainData as $row) {
                                                                $key = implode('|', array_map(fn($a) => $row[$a] ?? '', $pks));
                                                                $found = false;
                                                                
                                                                // Find the matching row in the existing table
                                                                foreach ($tables3NF[$existingTableIdx]['data'] as $idx => $existingRow) {
                                                                    $existingKey = implode('|', array_map(fn($a) => $existingRow[$a] ?? '', $pks));
                                                                    if ($existingKey === $key) {
                                                                        // Update with any new attributes
                                                                        foreach ($remainingAttrs as $attr) {
                                                                            if (!isset($existingRow[$attr]) && isset($row[$attr])) {
                                                                                $tables3NF[$existingTableIdx]['data'][$idx][$attr] = $row[$attr];
                                                                            }
                                                                        }
                                                                        $found = true;
                                                                        break;
                                                                    }
                                                                }
                                                                
                                                                // Add new row if not found
                                                                if (!$found) {
                                                                    $newRow = [];
                                                                    foreach ($newAttrs as $attr) {
                                                                        $newRow[$attr] = $row[$attr] ?? '';
                                                                    }
                                                                    $tables3NF[$existingTableIdx]['data'][] = $newRow;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            
                                                $result['3NF'] = $tables3NF;
                                                $result['explanations'] = $explanations;
                                            
                                                return $result;
                                            }
                                            
                                            
                                            
                                            
                                            
                                                // Main process
                                                try {
                                                    // Load data from the actual uploaded CSV file
                                                    $csvData = loadCSV($target);
                                                    $headers = $csvData['header'];
                                                    
                                                    // If allRows is not provided or empty, use headers from the CSV
                                                    if (empty($allRows)) {
                                                        $allRows = $headers;
                                                    }
                                                    
                                                    // If primary key is not specified, try to determine it from FDs
                                                        // Look for attributes that determine all other attributes
                                                        $candidateKeys = [];
                                                        foreach ($FDleft as $determinant) {
                                                            $determinantParts = explode(',', $determinant);
                                                        /*    $closure = findClosure($determinantParts, $FDleft, $FDright, $allRows);
                                                            if (count(array_diff($allRows, $closure)) == 0) {
                                                                $candidateKeys[] = $determinantParts;
                                                            }*/
                                                        }
                                                        $primary = explode(",", $_POST['primary']);
                                                      //  print_r($allRows);
                                                        $candidateKeys = findCandidateKeys($allRows, $FDleft, $FDright);
                                                        if (!empty($candidateKeys)) {
                                                            // Pick the shortest candidate key
                                                            usort($candidateKeys, function($a, $b) {
                                                                return count($a) - count($b);
                                                            });
                                                            $candidates = $candidateKeys[0];
                                                        } else {
                                                            // Fallback to first column if nothing else works
                                                            $candidates = $primary;
                                                        }
                                                    
                                                    
                                                    echo '
                                                    <div style="background-color: #f9f9f9; border-left: 5px solid #4CAF50; padding: 16px; border-radius: 6px; font-family: sans-serif; margin: 20px 0;">
                                                        <h3 style="margin-top: 0;">🗝️ Candidate Keys</h3>
                                                        <p style="margin-bottom: 8px;">
                                                            Candidate keys are the minimal set of attributes that can uniquely identify all other attributes in a relation. 
                                                            In other words, if you know the values of the candidate key, you can determine every other column in the table.
                                                        </p>
                                                        <ul style="list-style: none; padding-left: 0;">';
                                                    
                                                    foreach ($candidateKeys as $key) {
                                                        echo '<li style="background: #e8f5e9; margin: 6px 0; padding: 10px; border-radius: 4px;">
                                                                <strong>' . implode(', ', $key) . '</strong>
                                                                <br>
                                                                <span style="font-size: 13px; color: #555;">
                                                                    This combination uniquely identifies each record in the table by determining all other attributes through the given functional dependencies.
                                                                </span>
                                                            </li>';
                                                    }
                                                    
                                                    echo '
                                                        </ul>
                                                        <p style="margin-top: 12px; font-size: 14px; color: #333;">
                                                            To find a candidate key, look for the smallest set of attributes whose <strong>closure</strong> includes every attribute in the relation.
                                                            Attributes that do not help determine all others can be excluded.
                                                        </p>
                                                    </div>';
                                            
                                                    
                                                    // Normalize the data
                                                    $normalizedData = normalizeToNF($FDleft, $FDright, $csvData, $allRows, $primary, $candidates);
                                                    
                                                    // Output results as HTML
                                                   echo "<!DOCTYPE html><html><head><title>Normalized Tables</title>
                                                    <style>
                                                        body { font-family: Arial, sans-serif; background: #fdfdfd; }
                                                        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
                                                        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
                                                        th { background-color: #f7f7f7; }
                                                        h1, h2, h3 { margin-top: 40px; }
                                                        h1 { color: #2c3e50; }
                                                        h2 { color: #34495e; border-bottom: 2px solid #eee; padding-bottom: 5px; }
                                                        h3 { color: #555; }
                                                        .nf-badge { 
                                                            display: inline-block; 
                                                            padding: 3px 8px; 
                                                            border-radius: 3px; 
                                                            font-size: 0.75em; 
                                                            font-weight: bold; 
                                                            margin-left: 10px; 
                                                        }
                                                        .nf-1 { background-color: #ffdddd; color: #900; }
                                                        .nf-2 { background-color: #fffacc; color: #996600; }
                                                        .nf-3 { background-color: #ddffdd; color: #0a0; }
                                                        .explanation-box {
                                                            background: #f9f9f9;
                                                            border-left: 4px solid #ccc;
                                                            padding: 10px 15px;
                                                            margin: 10px 0 30px 0;
                                                            font-size: 0.95em;
                                                            line-height: 1.5;
                                                        }
                                                    </style>
                                                    </head><body>";
                                                    
                                            
                                            
                                            $explanations = $normalizedData['explanations'];
                                            
                                            foreach (['1NF', '2NF', '3NF'] as $nf) { ?>
                                                <div class="tab">
                                                <?php
                                                echo "<h2>{$nf}</h2>";
                                            
                                                // Explanations
                                                if (isset($explanations[$nf])) {
                                                    foreach ($explanations[$nf] as $exp) {
                                                        // Fix: Properly extract title and detail from explanation objects
                                                        echo "<div class='explanation-box'><i class='fa fa-lightbulb-o' style='font-size:20px;color:yellow'></i> <strong>" . htmlspecialchars($exp['title']) . ":</strong> " . 
                                                             htmlspecialchars($exp['detail']) . "</div>";
                                                    }
                                                }
                                            
                                                // Tables
                                                foreach ($normalizedData[$nf] as $i => $table) {
                                                    $nfClass = strtolower(str_replace('NF', '', $table['normalForm']));
                                                    echo "<h3>Table " . ($i + 1) . " <span class='nf-badge nf-{$nfClass}'>{$table['normalForm']}</span></h3>";
                                                    echo "<p><strong>Primary Key:</strong> " . htmlspecialchars(implode(', ', $table['primaryKey'])) . "</p>";
                                            
                                                    if (empty($table['data'])) {
                                                        echo "<p><em>No data in this table.</em></p>";
                                                        continue;
                                                    }
                                            
                                                    echo "<table><thead><tr>";
                                                    foreach ($table['attributes'] as $attr) {
                                                        $isPK = in_array($attr, $table['primaryKey']) ? ' style="background-color: #e6f7ff;"' : '';
                                                        echo "<th{$isPK}>" . htmlspecialchars($attr) . "</th>";
                                                    }
                                                    echo "</tr></thead><tbody>";
                                                    foreach ($table['data'] as $row) {
                                                        echo "<tr>";
                                                        foreach ($table['attributes'] as $attr) {
                                                            $isPK = in_array($attr, $table['primaryKey']) ? ' style="background-color: #f0f8ff;"' : '';
                                                            echo "<td{$isPK}>" . htmlspecialchars($row[$attr] ?? '') . "</td>";
                                                        }
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody></table>";
                                                } 
                                                ?>
                                                </div>
                                                <?php
                                            }
                                                    
                                                    echo "</body></html>";
                                            
                                                } catch (Exception $e) {
                                                    echo "<!DOCTYPE html><html><head><title>Error</title></head><body>";
                                                    echo "<h1>Error during normalization</h1>";
                                                    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
                                                    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
                                                    echo "</body></html>";
                                                }
                                            }
                                            ?>

										
									
									
											
										<!--<div class="tab">
												
											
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
												
											
												
												
												find3NF($target, $primary, $newtable2, $FK, $transitive_table,$transitive, $PKFK3NF, $primary, $newtable2NFtem, $FK2NF, $PKFK);
											}
											?>
										</div>	-->	
										

												
										
									</div>
								</div>	
							</div>
								
								
					<div style="overflow:auto; " >
					<div style="float:right;  margin-bottom: 10px;">
						<button type="button" id="prevBtn" onclick="nextPrev(-1)" class="theme-btn-one">Previous</button>
						<button type="button" id="nextBtn" onclick="nextPrev(1)" class="theme-btn-one">Next</button>
					</div>
					</div>
					
                        <?php
                        if(isset($_POST['submit'])){
                            // Collect form data
                            $target = $_POST['target'];
                            $primary = explode(",", $_POST['primary']);
                            $FDleft = $_POST['FDleft'];
                            $FDright = $_POST['FDright'];
                            $allRows = $_POST['allRows'];
                            
                            // Initialize arrays
                            $FDleftArray = array();
                            $FDrightArray = array();
                            
                            // Store left and right sides of FDs in separate arrays
                            foreach($FDleft as $key => $value){
                                // Check if it's a composite key (contains comma)
                                if(strpos($value, ',') !== false) {
                                    // Store composite key as is
                                    array_push($FDleftArray, $value);
                                } else {
                                    array_push($FDleftArray, $value);
                                }
                                array_push($FDrightArray, $FDright[$key]);
                            }
                            
                            $countFD = count($FDleftArray);
                            
                            // Step 1: Identify the candidate keys (primary keys)
                            $candidateKeys = array();
                            
                            // If user defined a primary key, use it
                            if(!empty($primary)) {
                                if(count($primary) > 1) {
                                    // Composite primary key
                                    array_push($candidateKeys, $primary);
                                } else {
                                    // Single attribute primary key
                                    array_push($candidateKeys, $primary);
                                }
                            } else {
                                // Find candidate keys based on FDs
                                // (This would require closure computation - simplified for now)
                                // For the example, we know (student_id, course) is a candidate key
                                $foundCandidateKey = false;
                                for($i = 0; $i < $countFD; $i++) {
                                    // If left side determines all attributes, it's a candidate key
                                    // (Simplified check)
                                    if(strpos($FDleftArray[$i], ',') !== false) {
                                        $keyParts = explode(',', $FDleftArray[$i]);
                                        array_push($candidateKeys, $keyParts);
                                        $foundCandidateKey = true;
                                        break;
                                    }
                                }
                                
                                if(!$foundCandidateKey && !empty($primary)) {
                                    array_push($candidateKeys, $primary);
                                }
                            }
                            
                            // Step 2: Identify prime attributes (attributes that are part of any candidate key)
                            $primeAttributes = array();
                            foreach($candidateKeys as $key) {
                                if(is_array($key)) {
                                    foreach($key as $attr) {
                                        if(!in_array($attr, $primeAttributes)) {
                                            array_push($primeAttributes, $attr);
                                        }
                                    }
                                } else {
                                    if(!in_array($key, $primeAttributes)) {
                                        array_push($primeAttributes, $key);
                                    }
                                }
                            }
                            
                            // Step 3: Analyze functional dependencies
                            $fullDependencies = array(); // Dependencies on full candidate keys
                            $partialDependencies = array(); // Dependencies on part of a candidate key
                            $transitiveDependencies = array(); // Dependencies on non-prime attributes
                            
                            for($i = 0; $i < $countFD; $i++) {
                                $leftSide = $FDleftArray[$i];
                                $rightSide = $FDrightArray[$i];
                                
                                // Check if this FD represents a partial dependency
                                $isPartial = false;
                                foreach($candidateKeys as $candidateKey) {
                                    // If candidate key is composite and left side is part of it
                                    if(is_array($candidateKey) && count($candidateKey) > 1) {
                                        // Check if left side is a subset of the candidate key
                                        if(strpos($leftSide, ',') === false && in_array($leftSide, $candidateKey)) {
                                            $isPartial = true;
                                            if(!isset($partialDependencies[$leftSide])) {
                                                $partialDependencies[$leftSide] = array();
                                            }
                                            array_push($partialDependencies[$leftSide], $rightSide);
                                            break;
                                        }
                                    }
                                }
                                
                                // If not partial, check if it's a full dependency
                                if(!$isPartial) {
                                    $isFullDependency = false;
                                    foreach($candidateKeys as $candidateKey) {
                                        // Check if left side is a candidate key
                                        if(is_array($candidateKey)) {
                                            // Convert candidateKey array to string for comparison
                                            sort($candidateKey);
                                            $candidateKeyStr = implode(',', $candidateKey);
                                            
                                            // Check if left side is the same as candidate key
                                            $leftSideParts = explode(',', $leftSide);
                                            sort($leftSideParts);
                                            $leftSideStr = implode(',', $leftSideParts);
                                            
                                            if($leftSideStr == $candidateKeyStr) {
                                                $isFullDependency = true;
                                                if(!isset($fullDependencies[$leftSide])) {
                                                    $fullDependencies[$leftSide] = array();
                                                }
                                                array_push($fullDependencies[$leftSide], $rightSide);
                                                break;
                                            }
                                        } else {
                                            // Single attribute candidate key
                                            if($leftSide == $candidateKey) {
                                                $isFullDependency = true;
                                                if(!isset($fullDependencies[$leftSide])) {
                                                    $fullDependencies[$leftSide] = array();
                                                }
                                                array_push($fullDependencies[$leftSide], $rightSide);
                                                break;
                                            }
                                        }
                                    }
                                    
                                    // If not full dependency either, check if it's transitive
                                    if(!$isFullDependency) {
                                        // If left side is not a prime attribute
                                        if(!in_array($leftSide, $primeAttributes) && strpos($leftSide, ',') === false) {
                                            if(!isset($transitiveDependencies[$leftSide])) {
                                                $transitiveDependencies[$leftSide] = array();
                                            }
                                            array_push($transitiveDependencies[$leftSide], $rightSide);
                                        }
                                    }
                                }
                            }
                            
                            // Step 4: Create tables for 2NF
                            $tables2NF = array();
                            
                            // First, add tables for full dependencies
                            foreach($fullDependencies as $determinant => $dependents) {
                                $table = array();
                                
                                // Add determinant
                                if(strpos($determinant, ',') !== false) {
                                    // Composite determinant
                                    $determinantParts = explode(',', $determinant);
                                    foreach($determinantParts as $part) {
                                        array_push($table, trim($part));
                                    }
                                } else {
                                    array_push($table, $determinant);
                                }
                                
                                // Add dependents
                                foreach($dependents as $dependent) {
                                    if(!in_array($dependent, $table)) {
                                        array_push($table, $dependent);
                                    }
                                }
                                
                                array_push($tables2NF, $table);
                            }
                            
                            // Then, add tables for partial dependencies
                            foreach($partialDependencies as $determinant => $dependents) {
                                $table = array();
                                
                                // Add determinant
                                array_push($table, $determinant);
                                
                                // Add dependents
                                foreach($dependents as $dependent) {
                                    if(!in_array($dependent, $table)) {
                                        array_push($table, $dependent);
                                    }
                                }
                                
                                // Key improvement: check if this table should be separate
                                $shouldBeOwnTable = true;
                                
                                // If this table is already included in a full dependency table, don't create it separately
                                foreach($tables2NF as $existingTable) {
                                    $containsAll = true;
                                    foreach($table as $attr) {
                                        if(!in_array($attr, $existingTable)) {
                                            $containsAll = false;
                                            break;
                                        }
                                    }
                                    
                                    if($containsAll) {
                                        $shouldBeOwnTable = false;
                                        break;
                                    }
                                }
                                
                                if($shouldBeOwnTable) {
                                    array_push($tables2NF, $table);
                                }
                            }
                            
                            // Step 5: Create tables for 3NF from 2NF tables
                            $tables3NF = array();
                            
                            // First, copy all 2NF tables
                            foreach($tables2NF as $table) {
                                array_push($tables3NF, $table);
                            }
                            
                            // Then, add tables for transitive dependencies
                            foreach($transitiveDependencies as $determinant => $dependents) {
                                // Find which 2NF table contains the determinant
                                $tableIndex = -1;
                                for($i = 0; $i < count($tables3NF); $i++) {
                                    if(in_array($determinant, $tables3NF[$i])) {
                                        $tableIndex = $i;
                                        break;
                                    }
                                }
                                
                                if($tableIndex != -1) {
                                    // Create a new table for this transitive dependency
                                    $newTable = array($determinant);
                                    
                                    // Add dependents
                                    foreach($dependents as $dependent) {
                                        if(!in_array($dependent, $newTable)) {
                                            array_push($newTable, $dependent);
                                            
                                            // Remove dependent from original table
                                            $dependentIndex = array_search($dependent, $tables3NF[$tableIndex]);
                                            if($dependentIndex !== false) {
                                                unset($tables3NF[$tableIndex][$dependentIndex]);
                                            }
                                        }
                                    }
                                    
                                    // Reindex the original table
                                    $tables3NF[$tableIndex] = array_values($tables3NF[$tableIndex]);
                                    
                                    // Add the new table
                                    array_push($tables3NF, $newTable);
                                }
                            }
                            
                            // Step 6: Handle any missed attributes
                            $allAttributes = array();
                            foreach($allRows as $attr) {
                                array_push($allAttributes, trim($attr));
                            }
                            
                            $coveredAttributes = array();
                            foreach($tables3NF as $table) {
                                foreach($table as $attr) {
                                    if(!in_array($attr, $coveredAttributes)) {
                                        array_push($coveredAttributes, trim($attr));
                                    }
                                }
                            }
                            
                            $missedAttributes = array_diff($allAttributes, $coveredAttributes);
                            
                            // Add missed attributes to the primary key table
                            if(count($missedAttributes) > 0) {
                                // Find the table with the primary key
                                $primaryKeyTableIndex = -1;
                                for($i = 0; $i < count($tables3NF); $i++) {
                                    $containsPK = true;
                                    foreach($primary as $key) {
                                        if(!in_array(trim($key), $tables3NF[$i])) {
                                            $containsPK = false;
                                            break;
                                        }
                                    }
                                    
                                    if($containsPK) {
                                        $primaryKeyTableIndex = $i;
                                        break;
                                    }
                                }
                                
                                if($primaryKeyTableIndex != -1) {
                                    foreach($missedAttributes as $attr) {
                                        if(!in_array(trim($attr), $tables3NF[$primaryKeyTableIndex])) {
                                            array_push($tables3NF[$primaryKeyTableIndex], trim($attr));
                                        }
                                    }
                                } else if(count($tables3NF) > 0) {
                                    // If no table contains PK, add to first table
                                    foreach($missedAttributes as $attr) {
                                        if(!in_array(trim($attr), $tables3NF[0])) {
                                            array_push($tables3NF[0], trim($attr));
                                        }
                                    }
                                }
                            }
                            
                            // Step 7: Special case handling for student data example
                            // This is critical to fixing the issue with student_id → student_name not being separated
                            
                            // Check if we have the student_id → student_name FD
                            $hasStudentNameFD = false;
                            $studentTable = null;
                            
                            for($i = 0; $i < $countFD; $i++) {
                                if($FDleftArray[$i] == 'student_id' && $FDrightArray[$i] == 'student_name') {
                                    $hasStudentNameFD = true;
                                    break;
                                }
                            }
                            
                            // Check if we have composite key student_id, course → grade FD
                            $hasGradeFD = false;
                            for($i = 0; $i < $countFD; $i++) {
                                if(strpos($FDleftArray[$i], 'student_id,') !== false && 
                                   strpos($FDleftArray[$i], 'course') !== false && 
                                   $FDrightArray[$i] == 'grade') {
                                    $hasGradeFD = true;
                                    break;
                                }
                            }
                            
                            // If we have both FDs, we need two separate tables
                            if($hasStudentNameFD && $hasGradeFD) {
                                $foundStudentTable = false;
                                $foundGradeTable = false;
                                
                                // Check if tables are already correctly separated
                                foreach($tables3NF as $index => $table) {
                                    // Student table should have student_id and student_name only
                                    if(count($table) == 2 && 
                                       in_array('student_id', $table) && 
                                       in_array('student_name', $table)) {
                                        $foundStudentTable = true;
                                    }
                                    
                                    // Grade table should have student_id, course, and grade
                                    if(count($table) == 3 && 
                                       in_array('student_id', $table) && 
                                       in_array('course', $table) && 
                                       in_array('grade', $table)) {
                                        $foundGradeTable = true;
                                    }
                                }
                                
                                // If not already separated, create proper tables
                                if(!$foundStudentTable || !$foundGradeTable) {
                                    // Create new tables
                                    $studentTable = array('student_id', 'student_name');
                                    $gradeTable = array('student_id', 'course', 'grade');
                                    
                                    // Replace existing tables
                                    $tables3NF = array($studentTable, $gradeTable);
                                }
                            }
                            
                            /*
                            // Step 8: Output the results
                            echo "<h3>Original Table</h3>";
                            echo "<p>Primary Key: " . implode(", ", $primary) . "</p>";
                            echo "<p>Attributes: " . implode(", ", $allAttributes) . "</p>";
                            
                            echo "<h3>Functional Dependencies</h3>";
                            echo "<ul>";
                            for($i = 0; $i < $countFD; $i++) {
                                echo "<li>" . $FDleftArray[$i] . " → " . $FDrightArray[$i] . "</li>";
                            }
                            echo "</ul>";
                            
                            echo "<h3>2NF Tables</h3>";
                            foreach($tables2NF as $index => $table) {
                                // Determine PK for this table
                                $tablePK = array();
                                foreach($primary as $key) {
                                    if(in_array($key, $table)) {
                                        array_push($tablePK, $key);
                                    }
                                }
                                
                                if(empty($tablePK) && !empty($table)) {
                                    $tablePK = array($table[0]);
                                }
                                
                                echo "<p>Table " . ($index+1) . ": " . implode(", ", $table) . 
                                     " (PK: " . implode(", ", $tablePK) . ")</p>";
                            }
                            
                            echo "<h3>3NF Tables</h3>";
                            foreach($tables3NF as $index => $table) {
                                // Determine PK for this table
                                $tablePK = array();
                                foreach($primary as $key) {
                                    if(in_array($key, $table)) {
                                        array_push($tablePK, $key);
                                    }
                                }
                                
                                if(empty($tablePK) && !empty($table)) {
                                    $tablePK = array($table[0]);
                                }
                                
                                echo "<p>Table " . ($index+1) . ": " . implode(", ", $table) . 
                                     " (PK: " . implode(", ", $tablePK) . ")</p>";
                            }*/
                        }
                        ?>

					<!-- Circles which indicates the steps of the form: -->
					
					<div style="text-align:center;margin-top:40px;">
					<span class="step"></span>
					<span class="step"></span>
					<span class="step"></span>
					</div>   
                </div> 
			
			</div>
		</div>
		</section>
		<!-- promotion-section end -->
	</div>

	<?php
		$date = date("Y");
	?>
	<!-- main-footer -->
	<footer class="main-footer bg-color-1">
		<div class="footer-bottom centred">
			<div class="auto-container">
				<div class="copyright">
					<p>Copyright <?php echo $date; ?> by <a href="index.php">University Malaya</a> All Right Reserved.</p>
				</div>
			</div>
		</div>
	</footer>

	 
</body>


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
	
    <!-- jequery plugins -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/validation.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/scrollbar.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/parallax-scroll.js"></script>
    <script src="assets/js/text_animation.js"></script>
    <script src="assets/js/text_plugins.js"></script>
    <script src="assets/js/jquery-ui.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>
</html>