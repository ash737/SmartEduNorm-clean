<!DOCTYPE html>
<?php
include('./process/practiceAnswersFunctions.php'); 

function inferFDsFromHeaders(array $result, string $EmptyKey): array
{
    $headers = $result['headers'];
    $data = $result['data'];

    // Use a sample (first 10 rows) to keep prompt size manageable
    $sampleData = array_slice($data, 0, 10);
    $formattedSample = "";

    foreach ($sampleData as $index => $row) {
        $formattedSample .= "Row " . ($index + 1) . ": ";
        $rowItems = [];
        foreach ($row as $key => $val) {
            $rowItems[] = "$key = \"$val\"";
        }
        $formattedSample .= implode(", ", $rowItems) . "\n";
    }



    $prompt = "You are a database normalization expert. Analyze the following data to identify the most likely functional dependencies (FDs) between the attributes.\n\n" .
        "Headers:\n" . implode(", ", $headers) . "\n\n" .
        "Sample Data:\n" . $formattedSample . "\n" .
        "Use your understanding of real-world semantics, values in the data, and best practices in database design.\n" .
        "For each FD, use the format 'A → B' (with A and B being attribute names), followed by a brief explanation in parentheses.\n" .
        "If an attribute clearly depends on a combination of two or more other attributes, include them as a composite determinant.\n" .
        "**Do not assume a dependency unless it is logically sound in real-world scenarios and supported by the data.**\n" .
        "**Avoid assuming that names or phone numbers are unique identifiers.**\n" .
        "Do NOT include any introduction or conclusion. Output only the list of FDs and their explanations. Double check that your answer is 100% correct before presenting.
        Only infer 'X → Y' if Y is *always* the same for X *within the sample*. 
Prefer more specific determinants (e.g., Room_No) over generalized ones (e.g., Room_Type) when they coexist.
";
       /* 
        
        $prompt = "You are a database normalization expert. Analyze the following data to identify the most likely functional dependencies (FDs) between the attributes.\n\n" .
        "Headers:\n" . implode(", ", $headers) . "\n\n" .
        "Sample Data:\n" . $formattedSample . "\n" .
        "Use your understanding of real-world semantics, values in the data, and best practices in database design.\n" .
        "For each FD, use the format 'A → B' (with A and B being attribute names), followed by a brief explanation in parentheses.\n" .
        "If an attribute clearly depends on a combination of two or more other attributes, include them as a composite determinant.\n" .
        "Do NOT include any introduction or conclusion. Output only the list of FDs and their explanations. Double check that your answer is 100% correct before presenting.";
        */

    $postData = [
        "model" => "claude-3-5-sonnet-20241022",
        "max_tokens" => 1500,
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 0.2
    ];

    $ch = curl_init("https://api.anthropic.com/v1/messages");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "x-api-key: {$EmptyKey}",
        "anthropic-version: 2023-06-01",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return ["Error: cURL failed with message - $error_msg"];
    }

    curl_close($ch);
    $result = json_decode($response, true);

    if (!isset($result['content'][0]['text'])) {
        if (isset($result['error']['message'])) {
            return ["Error: " . $result['error']['message']];
        }
        return ["Error: Could not fetch FDs."];
    }

    return array_filter(array_map('trim', explode("\n", $result['content'][0]['text'])));
}

function loadCSV($filename) {
    if (!file_exists($filename) || !is_readable($filename)) {
        throw new Exception("File does not exist or is not readable");
    }
    
    $rows = array_map('str_getcsv', file($filename));
    $headers = array_shift($rows); // Extract headers
    $data = [];

    foreach ($rows as $row) {
        if (count($row) === count($headers)) {
            $data[] = array_combine($headers, $row);
        }
    }

    return [$headers, $data];
}

function getAllFunctionalDependencies($data) {
    if (empty($data)) return [];

    $columns = array_keys($data[0]);
    $fds = [];

    $combinations = getColumnCombinations($columns);

    foreach ($combinations as $determinantCols) {
        $determinantKey = implode(",", $determinantCols);

        foreach ($columns as $dependent) {
            if (in_array($dependent, $determinantCols)) continue;

            $mapping = [];

            foreach ($data as $row) {
                $key = implode("|", array_map(fn($col) => $row[$col], $determinantCols));
                $value = $row[$dependent];

                if (!isset($mapping[$key])) {
                    $mapping[$key] = $value;
                } elseif ($mapping[$key] !== $value) {
                    continue 2;
                }
            }

            $fds[] = [$determinantCols, $dependent];
        }
    }

    return $fds;
}

function findFunctionalDependencies($data, $confidenceThreshold = 0.98) {
    if (empty($data)) {
        return [];
    }

    $headers = array_keys($data[0]);
    $dependencies = [];
    $stats = [];

    // جمع الإحصائيات
    foreach ($headers as $determinant) {
        foreach ($headers as $dependent) {
            if ($determinant === $dependent) continue;

            $stats[$determinant][$dependent] = [
                'total' => 0,
                'unique_keys' => [],
                'violations' => 0
            ];

            $uniqueValues = [];

            foreach ($data as $row) {
                $key = $row[$determinant];
                $value = $row[$dependent];

                if (empty($key) && $key !== 0 && $key !== '0') continue;

                if (!isset($uniqueValues[$key])) {
                    $uniqueValues[$key] = $value;
                } elseif ($uniqueValues[$key] !== $value) {
                    $stats[$determinant][$dependent]['violations']++;
                }
            }

            $stats[$determinant][$dependent]['unique_keys'] = $uniqueValues;
            $stats[$determinant][$dependent]['total'] = count($uniqueValues);
        }
    }

    // حساب الثقة confidence
    foreach ($headers as $determinant) {
        $dependencies[$determinant] = [];

        foreach ($headers as $dependent) {
            if ($determinant === $dependent) continue;

            $totalUniqueKeys = $stats[$determinant][$dependent]['total'];
            $violations = $stats[$determinant][$dependent]['violations'];

            if ($totalUniqueKeys > 0) {
                $confidence = 1 - ($violations / $totalUniqueKeys);

                if ($confidence >= $confidenceThreshold) {
                    if ($determinant !== $dependent) {
                        $dependencies[$determinant][] = $dependent;
                    }
                }
            }
        }

        if (empty($dependencies[$determinant])) {
            unset($dependencies[$determinant]);
        }
    }

    // حذف التبعيات الزائدة
    return removeRedundantFDs($dependencies);
}


function removeRedundantFDs($fds) {
    $cleanedFDs = [];

    foreach ($fds as $index => [$detCols, $dep]) {
        $otherFDs = $fds;
        unset($otherFDs[$index]);

        // حاول بناء Closure باستخدام بقية التبعيات
        $closure = attributeClosure($detCols, $otherFDs);

        if (!in_array($dep, $closure)) {
            $cleanedFDs[] = [$detCols, $dep];
        }
    }

    return $cleanedFDs;
}

// دالة لحساب Closure
function attributeClosure($attributes, $fds) {
    $closure = $attributes;

    do {
        $added = false;
        foreach ($fds as [$lhs, $rhs]) {
            if (array_diff($lhs, $closure) === []) {
                if (!in_array($rhs, $closure)) {
                    $closure[] = $rhs;
                    $added = true;
                }
            }
        }
    } while ($added);

    return $closure;
}





function simplifyFunctionalDependencies($fds) {
    $simple = [];

    foreach ($fds as $lhs => $rhsList) {
        foreach ($rhsList as $rhs) {
            $simple[$lhs][] = $rhs;
        }
    }

    return $simple;
}

function findCandidateKeys($data, $fds) {
    if (empty($data)) {
        return [];
    }
    
    $attributes = array_keys($data[0]);
    $simpleFDs = simplifyFunctionalDependencies($fds);
    
    // Find attributes that don't depend on any other attribute
    $notDependents = $attributes;
    foreach ($simpleFDs as $determinant => $dependents) {
        foreach ($dependents as $dependent) {
            if (($key = array_search($dependent, $notDependents)) !== false) {
                unset($notDependents[$key]);
            }
        }
    }
    $notDependents = array_values($notDependents);
    
    // Check if these attributes form a key or need to be combined
    $candidateKeys = [];
    
    // Check if any individual attribute is a key
    foreach ($notDependents as $attr) {
        $closure = computeClosure([$attr], $simpleFDs);
        if (count($closure) === count($attributes)) {
            $candidateKeys[] = [$attr];
        }
    }
    
    // If no individual attribute is a key, try combinations
    if (empty($candidateKeys)) {
        // Start with attributes that don't appear as dependents
        $potentialKey = $notDependents;
        
        // Check if the potential key is sufficient
        $closure = computeClosure($potentialKey, $simpleFDs);
        if (count($closure) === count($attributes)) {
            $candidateKeys[] = $potentialKey;
        } else {
            // Add more attributes until we have a key
            $remainingAttrs = array_diff($attributes, $potentialKey);
            foreach ($remainingAttrs as $attr) {
                $testKey = array_merge($potentialKey, [$attr]);
                $closure = computeClosure($testKey, $simpleFDs);
                if (count($closure) === count($attributes)) {
                    $candidateKeys[] = $testKey;
                    break;
                }
            }
        }
    }
    
    // If still no candidate keys, use all attributes as a last resort
    if (empty($candidateKeys)) {
        $candidateKeys[] = $attributes;
    }
    
    return $candidateKeys;
}

function computeClosure($attributes, $fds) {
    $closure = $attributes;
    $changed = true;

    while ($changed) {
        $changed = false;

        foreach ($fds as $determinant => $dependents) {
            $detAttrs = explode(",", $determinant);

            // تأكد أن كل عناصر determinant موجودة في الإغلاق الحالي
            if (count(array_diff($detAttrs, $closure)) === 0) {
                foreach ($dependents as $dependent) {
                    if (!in_array($dependent, $closure)) {
                        $closure[] = $dependent;
                        $changed = true;
                    }
                }
            }
        }
    }

    return $closure;
}


function normalizeDatabase($data, $fds) {
    if (empty($data)) {
        return [];
    }
    
    $normalizedTables = [];
    $simpleFDs = simplifyFunctionalDependencies($fds);
    $candidateKeys = findCandidateKeys($data, $fds);
    
    // Group FDs by common determinants (for entities)
    $entityGroups = [];
    
    foreach ($simpleFDs as $determinant => $dependents) {
        $entityGroups[$determinant] = array_merge([$determinant], $dependents);
    }
    
    // Create tables for each entity group
    $tableIndex = 0;
    foreach ($entityGroups as $key => $attributes) {
        $tableName = "Table_" . ++$tableIndex;
        $tableData = [];
        
        foreach ($data as $row) {
            $tableRow = [];
            $rowKey = $row[$key];
            
            // Skip if we've already added this entity
            if (isset($tableData[$rowKey])) {
                continue;
            }
            
            foreach ($attributes as $attr) {
                $tableRow[$attr] = $row[$attr];
            }
            
            $tableData[$rowKey] = $tableRow;
        }
        
        $normalizedTables[$tableName] = array_values($tableData);
    }
    
    // Create a relationship table for the main candidate key
    if (!empty($candidateKeys)) {
        $mainKey = $candidateKeys[0];
        
        // Find attributes not covered by entity tables
        $coveredAttributes = [];
        foreach ($entityGroups as $attributes) {
            $coveredAttributes = array_merge($coveredAttributes, $attributes);
        }
        $coveredAttributes = array_unique($coveredAttributes);
        
        $remainingAttributes = array_diff(array_keys($data[0]), $coveredAttributes);
        
        // If there are remaining attributes or we have a composite key, create a relationship table
        if (!empty($remainingAttributes) || count($mainKey) > 1) {
            $tableName = "Relationship_Table";
            $tableData = [];
            
            foreach ($data as $index => $row) {
                $compositeKey = "";
                $tableRow = [];
                
                // Add key attributes
                foreach ($mainKey as $keyAttr) {
                    $tableRow[$keyAttr] = $row[$keyAttr];
                    $compositeKey .= $row[$keyAttr] . "|";
                }
                
                // Add remaining attributes
                foreach ($remainingAttributes as $attr) {
                    $tableRow[$attr] = $row[$attr];
                }
                
                $tableData[$compositeKey] = $tableRow;
            }
            
            $normalizedTables[$tableName] = array_values($tableData);
        }
    }
    
    return $normalizedTables;
}

function formatFunctionalDependencies($simpleFDs, $headers) {
    $output = "<h3>التبعيات الوظيفية (Functional Dependencies) الصحيحة من هذا الجدول هي:</h3><ul>";
    
    foreach ($simpleFDs as $determinant => $dependents) {
        $output .= "<li><strong>$determinant</strong> → " . implode(", ", $dependents) . "</li>";
    }
    
    $output .= "</ul>";
    return $output;
}

function findFunctionalDependenciesFromPrimary($data, $primaryKey) {
    if (empty($data) || empty($primaryKey)) return [];

    if (!is_array($primaryKey)) {
        $primaryKey = [$primaryKey];
    }

    $headers = array_keys($data[0]);
    $dependencies = [];

    foreach ($headers as $dependent) {
        if (in_array($dependent, $primaryKey)) continue;

        $map = [];
        $isFunctional = true;

        foreach ($data as $row) {
            $key = '';
            foreach ($primaryKey as $pk) {
                $key .= $row[$pk] . '|';
            }

            if (!isset($map[$key])) {
                $map[$key] = $row[$dependent];
            } elseif ($map[$key] !== $row[$dependent]) {
                $isFunctional = false;
                break;
            }
        }

        if ($isFunctional) {
            $determinant = implode(', ', $primaryKey);
            $dependencies[$determinant][] = $dependent;
        }
    }

    return $dependencies;
}


function findAllFunctionalDependencies($data) {
    if (empty($data)) return [];

    $headers = array_keys($data[0]);
    $dependencies = [];

    // توليد كل التركيبات الممكنة للمحددات (1 أو أكثر)
    $n = count($headers);
    for ($i = 1; $i < (1 << $n); $i++) {
        $lhs = [];
        for ($j = 0; $j < $n; $j++) {
            if ($i & (1 << $j)) {
                $lhs[] = $headers[$j];
            }
        }

        // نتجاهل التركيبات التي تحتوي كل الأعمدة (لن تكون مفيدة)
        if (count($lhs) >= $n) continue;

        foreach ($headers as $rhs) {
            if (in_array($rhs, $lhs)) continue;

            $map = [];
            $isFunctional = true;

            foreach ($data as $row) {
                $key = '';
                foreach ($lhs as $col) {
                    $key .= $row[$col] . '|';
                }

                if (!isset($map[$key])) {
                    $map[$key] = $row[$rhs];
                } elseif ($map[$key] !== $row[$rhs]) {
                    $isFunctional = false;
                    break;
                }
            }

            if ($isFunctional) {
                $lhsKey = implode(', ', $lhs);
                $dependencies[$lhsKey][] = $rhs;
            }
        }
    }

    return $dependencies;
}



$compositeKeys[] = explode(",", $_POST['primary']);


list($headers, $data) = loadCSV($_POST['target']);


/*

$fds = getAllFunctionalDependencies($tableData);
$cleanedFDs = removeRedundantFDs($fds);

if (empty($cleanedFDs)) {
    echo "<p>لا توجد تبعيات وظيفية مكتشفة.</p>";
} else {
    echo "<h3>التبعيات الوظيفية بعد التنظيف:</h3><ul>";
    foreach ($cleanedFDs as [$detCols, $dep]) {
        echo "<li>" . implode(", ", $detCols) . " → $dep</li>";
    }
    echo "</ul>";
}*/



///////////////

if (empty($data)) {
	throw new Exception("No data found in the CSV file");
}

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
        </div>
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
				  <span class="sub-title"></span>
				  <h2>Normalization Guideline </h2>
			  </div>
			  <div class="promotion-block-one">
				  <div class="inner-box">
					  <div class="shape" style="background-image: url(assets/images/shape/shape-2.png);"></div>
					  <div class="row clearfix">
						  <div class="col-lg-12 col-md-12 col-sm-12 image-column">
							  <div class="image-box  image">  
							
							 			<div id="wrap"><br />
													<div class="container">
														<div style="width: 90%; margin:0 auto;">
															
															<!-- One "tab" for each step in the form: -->
															<div class="tab">
																</br>
															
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
																	
																	////////////////// Future work ///////////////////////////
																	
																// Function to check functional dependency
                                                                    function isFunctionalDependency($data, $lhs, $rhs) {
                                                                        // Group rows by the LHS values and check if each group has a unique RHS value
                                                                        $groups = [];
                                                                        
                                                                        foreach ($data as $row) {
                                                                            // Handle both single attributes and arrays of attributes for LHS
                                                                            if (is_array($lhs)) {
                                                                                $lhsValue = [];
                                                                                foreach ($lhs as $attr) {
                                                                                    $lhsValue[] = $row[$attr] ?? '';
                                                                                }
                                                                                $lhsKey = implode('|', $lhsValue);
                                                                            } else {
                                                                                $lhsKey = $row[$lhs] ?? '';
                                                                            }
                                                                            
                                                                            $rhsValue = $row[$rhs] ?? '';
                                                                            
                                                                            if (!isset($groups[$lhsKey])) {
                                                                                $groups[$lhsKey] = ['rows' => [], 'rhsValues' => []];
                                                                            }
                                                                            
                                                                            $groups[$lhsKey]['rows'][] = $row;
                                                                            $groups[$lhsKey]['rhsValues'][$rhsValue] = true;
                                                                        }
                                                                        
                                                                        // For each group of rows with the same LHS value, check if there's only one unique RHS value
                                                                        foreach ($groups as $group) {
                                                                            if (count($group['rhsValues']) > 1) {
                                                                                return false; // Multiple RHS values for same LHS = not a functional dependency
                                                                            }
                                                                        }
                                                                        
                                                                        return true;
                                                                    }
                                                                    
                                                                    function findFunctionalDependenciesnew($data, $primaryKey) {
                                                                        if (empty($data)) {
                                                                            return ["Error: No data found in the CSV file."];
                                                                        }
                                                                        
                                                                        $attributes = array_keys($data[0]);
                                                                        $primaryKeys = array_map('trim', explode(',', $primaryKey));
                                                                        
                                                                        // Validate primary keys exist in attributes
                                                                        foreach ($primaryKeys as $pk) {
                                                                            if (!in_array($pk, $attributes)) {
                                                                                return ["Error: Primary key '$pk' not found in data columns."];
                                                                            }
                                                                        }
                                                                        
                                                                        $fds = [];
                                                                        
                                                                        // Check each attribute as a potential determinant (LHS)
                                                                        foreach ($attributes as $lhs) {
                                                                            // Check each attribute as a potential dependent (RHS)
                                                                            foreach ($attributes as $rhs) {
                                                                                // Skip trivial dependencies like X → X
                                                                                if ($lhs === $rhs) continue;
                                                                                
                                                                                // Check if LHS → RHS is a functional dependency
                                                                                if (isFunctionalDependency($data, $lhs, $rhs)) {
                                                                                    $fds[] = "$lhs → $rhs";
                                                                                }
                                                                            }
                                                                        }
                                                                        
                                                                        // Check composite primary key as determinant if provided
                                                                        if (count($primaryKeys) > 1) {
                                                                            foreach ($attributes as $rhs) {
                                                                                if (!in_array($rhs, $primaryKeys) && 
                                                                                    isFunctionalDependency($data, $primaryKeys, $rhs)) {
                                                                                    $fds[] = implode(', ', $primaryKeys) . " → $rhs";
                                                                                }
                                                                            }
                                                                        }
                                                                        
                                                                        // Remove transitive dependencies
                                                                        $minimalFDs = removeTransitiveDependencies($fds);
                                                                        
                                                                        sort($minimalFDs);
                                                                        return $minimalFDs;
                                                                    }
                                                                    
                                                                    function removeTransitiveDependencies($fds) {
                                                                        $result = [];
                                                                        $dependencies = [];
                                                                        
                                                                        // Parse all FDs into a structured format
                                                                        foreach ($fds as $fd) {
                                                                            list($lhs, $rhs) = array_map('trim', explode('→', $fd));
                                                                            if (!isset($dependencies[$lhs])) {
                                                                                $dependencies[$lhs] = [];
                                                                            }
                                                                            $dependencies[$lhs][] = $rhs;
                                                                        }
                                                                        
                                                                        // Check each FD to see if it's transitive
                                                                        foreach ($fds as $fd) {
                                                                            list($lhs, $rhs) = array_map('trim', explode('→', $fd));
                                                                            
                                                                            $isTransitive = false;
                                                                            
                                                                            // Check if this dependency can be derived from other dependencies
                                                                            foreach ($dependencies as $determinant => $dependents) {
                                                                                if ($determinant != $lhs && in_array($rhs, $dependents)) {
                                                                                    // Check if lhs → determinant exists
                                                                                    if (isset($dependencies[$lhs]) && in_array($determinant, $dependencies[$lhs])) {
                                                                                        $isTransitive = true;
                                                                                        break;
                                                                                    }
                                                                                }
                                                                            }
                                                                            
                                                                            if (!$isTransitive) {
                                                                                $result[] = $fd;
                                                                            }
                                                                        }
                                                                        
                                                                        return $result;
                                                                    }
                                                                    
                                                                    // Helper function to check if one attribute set is a subset of another
                                                                    function isSubset($set1, $set2) {
                                                                        $set1Array = array_map('trim', explode(',', $set1));
                                                                        $set2Array = array_map('trim', explode(',', $set2));
                                                                        
                                                                        foreach ($set1Array as $item) {
                                                                            if (!in_array($item, $set2Array)) {
                                                                                return false;
                                                                            }
                                                                        }
                                                                        return true;
                                                                    }
                                                                    
                                                                    // === Load CSV Data ===
                                                                    $file = $target; // This should already be set earlier (e.g., from uploaded file)
                                                                    $data = array_map('str_getcsv', file($file));
                                                                    $header = array_map('trim', array_shift($data));
                                                                    
                                                                    // Create associative array from data
                                                                    $data = [];
                                                                    foreach (array_map('str_getcsv', file($file)) as $index => $row) {
                                                                        if ($index === 0) continue; // Skip header
                                                                        if (count($row) === count($header)) {
                                                                            $data[] = array_combine($header, $row);
                                                                        }
                                                                    }
                                                                    
                                                                    // === Get Primary Key from Form ===
                                                                    $primaryKey = $_POST['primary'] ?? ''; // fallback if not provided
                                                                    
                                                                    // === Compute FDs ===
                                                                    $fds = findFunctionalDependenciesnew($data, $primaryKey);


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
																	
																	<div style="padding:20px;width: 900; background-color: white; color: black; border-radius: 10px 10px 10px 10px; margin:20 auto; margin-top: 0px; margin-bottom: 20px; ">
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
																	
																	<div style="padding:20px;width: 900; background-color: white; color: black; border-radius: 10px 10px 10px 10px; margin:20 auto; margin-top: 0px; margin-bottom: 20px; ">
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
																	     
																		<div >
																			<?php
																			find1NF($target, $primary);
																			?>					

																									
																		    <?php
                                                                                $flatHeaders = [];
                                                                                foreach ($allRows as $row) {
                                                                                    foreach ($row as $header) {
                                                                                        if (!in_array($header, $flatHeaders)) {
                                                                                            $flatHeaders[] = $header;
                                                                                        }
                                                                                    }
                                                                                }
                                                                                
                                                                                $headers = $flatHeaders;
                                                                                
                                                                                $EmptyKey = '';  // Do NOT use the actual key in production
                                                                                
                                                                                $headers = [];
                                                                                $data = [];
                                                                                
                                                                                if (($handle = fopen($target, "r")) !== FALSE) {
                                                                                    $row = 0;
                                                                                    while (($line = fgetcsv($handle)) !== FALSE) {
                                                                                        if ($row === 0) {
                                                                                            $headers = $line;
                                                                                        } else {
                                                                                            $record = [];
                                                                                            foreach ($headers as $index => $headerName) {
                                                                                                $record[$headerName] = $line[$index] ?? '';
                                                                                            }
                                                                                            $data[] = $record;
                                                                                        }
                                                                                        $row++;
                                                                                    }
                                                                                    fclose($handle);
                                                                                }
                                                                                
                                                                                // Final structure to send to AI
                                                                                $result = [
                                                                                    'headers' => $headers,
                                                                                    'data' => $data
                                                                                ];
                                                                                                                                                            
                                                                                $fds = inferFDsFromHeaders($result, $EmptyKey);
                                                                                
                                                                                echo '<style>
                                                                                    .fd-container {
                                                                                        margin: 20px auto;
                                                                                        font-family: "Segoe UI", Roboto, Arial, sans-serif;
                                                                                    }
                                                                                    
                                                                                    .fd-header {
                                                                                        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
                                                                                        color: white;
                                                                                        padding: 15px 20px;
                                                                                        border-radius: 10px 10px 0 0;
                                                                                        font-size: 18px;
                                                                                        font-weight: 500;
                                                                                        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                                                                    }
                                                                                    
                                                                                    .fd-header i {
                                                                                        margin-right: 8px;
                                                                                    }
                                                                                    
                                                                                    .fd-hints-wrapper {
                                                                                        padding: 5px;
                                                                                        border-top: none;
                                                                                    }
                                                                                    
                                                                                    .fd-hint {
                                                                                        padding: 15px 20px;
                                                                                        margin: 10px;
                                                                                        border-radius: 8px;
                                                                                        background-color: #f8f9ff;
                                                                                        border-left: 4px solid #3a7bd5;
                                                                                        transition: all 0.3s ease;
                                                                                    }
                                                                                    
                                                                                    .fd-hint:hover {
                                                                                        transform: translateY(-2px);
                                                                                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
                                                                                        background-color: #f0f4ff;
                                                                                    }
                                                                                    
                                                                                    .fd-arrow {
                                                                                        color: #3a7bd5;
                                                                                        font-size: 18px;
                                                                                        margin: 0 8px;
                                                                                        display: inline-block;
                                                                                    }
                                                                                    
                                                                                    .fd-lhs {
                                                                                        font-weight: 600;
                                                                                        color: #444;
                                                                                        background-color: #e9ecef;
                                                                                        padding: 2px 8px;
                                                                                        border-radius: 4px;
                                                                                    }
                                                                                    
                                                                                    .fd-rhs {
                                                                                        font-weight: 600;
                                                                                        color: #444;
                                                                                        background-color: #e9ecef;
                                                                                        padding: 2px 8px;
                                                                                        border-radius: 4px;
                                                                                    }
                                                                                    
                                                                                    .fd-explanation {
                                                                                        margin-top: 8px;
                                                                                        color: #666;
                                                                                        font-size: 14px;
                                                                                        line-height: 1.5;
                                                                                        padding-left: 10px;
                                                                                        border-left: 2px solid #ddd;
                                                                                    }
                                                                                    
                                                                                    .fd-no-explanation {
                                                                                        color: #555;
                                                                                    }
                                                                                    
                                                                                    .fd-lightbulb {
                                                                                        color: #f9c846;
                                                                                        margin-right: 5px;
                                                                                    }
                                                                                </style>';
                                                                                
                                                                                // HTML container
                                                                                echo '
                                                                                <div style="background-color: #f0f4f8; border-left: 5px solid #007acc; padding: 16px; margin-bottom: 20px; border-radius: 6px;">
                                                                                    <strong>Suggested Functional Dependencies (FDs)</strong><br>
                                                                                    
                                                                                </div>';
                                                                                
                                                                                echo '<div>
                                                                                    <div class="fd-hints-wrapper">';
                                                                                
                                                                                // Generate explanations for each FD
                                                                                foreach ($fds as $fdLine) {
                                                                                    // Check if there's already an explanation in the format "LHS → RHS (explanation)"
                                                                                    if (preg_match('/^(.*?)\s*→\s*(.*?)\s*\((.*)\)$/', $fdLine, $matches)) {
                                                                                        $lhs = htmlspecialchars(trim($matches[1]));
                                                                                        $rhs = htmlspecialchars(trim($matches[2]));
                                                                                        $explanation = htmlspecialchars(trim($matches[3]));
                                                                                    } else {
                                                                                        // If not in that format, we'll split and generate our own explanation
                                                                                        $parts = explode('→', $fdLine);
                                                                                        $lhs = htmlspecialchars(trim($parts[0]));
                                                                                        $rhs = htmlspecialchars(trim($parts[1] ?? ''));
                                                                                        
                                                                                        // Generate an explanation based on the column names
                                                                                        if (strpos($lhs, 'id') !== false && strpos($rhs, 'name') !== false) {
                                                                                            $entity = str_replace('_id', '', $lhs);
                                                                                            $explanation = "The $entity identifier uniquely determines its name";
                                                                                        } elseif (strpos($lhs, 'id') !== false) {
                                                                                            $explanation = "This appears to be a key dependency where $lhs uniquely identifies $rhs";
                                                                                        } else {
                                                                                            $explanation = "Based on database normalization principles, $lhs determines the value of $rhs";
                                                                                        }
                                                                                    }
                                                                                    
                                                                                    echo "<div class='fd-hint'>
                                                                                            <span class='fd-lhs'>$lhs</span>
                                                                                            <span class='fd-arrow'>→</span>
                                                                                            <span class='fd-rhs'>$rhs</span>
                                                                                            <div class='fd-explanation'>
                                                                                                <span class='fd-lightbulb'>💡</span> $explanation
                                                                                            </div>
                                                                                          </div>";
                                                                                }
                                                                                
                                                                                echo '</div></div>';
                                                                                
                                                                                echo '<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>';
        																	                ?>
																	
																	
																
																			<div id="mainContentFunctionalDependency" style="padding:20px;">
																				<h2 style="border-bottom: dotted 1px;" data-toggle="tooltip" data-placement="right" title="Enter the functional dependencies that are present in your table.">Please Select the Suitable Functional Dependencies</h2>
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
																				
                                                                                            <form method="POST" action="./NormalForm2NF3NF.php" onsubmit="return validateBeforeSubmit()">
                                                                                                <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start;">
                                                                                                    
                                                                                                    <!-- Dependency Form Section -->
                                                                                                    <div style="flex: 1; min-width: 300px;">
                                                                                                        <div id="dataContainer">
                                                                                                            <div class="dependency-row" style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                                                                                                <input type="checkbox" name="chk[]" />
                                                                                                                
                                                                                                                <select id="FDleft" placeholder="Left Side" name="FDleft[]" class="col-76" required>
                                                                                                                  <option value="">Left Side</option>
                                                                                                                  <?php
                                                                                                                  for ($c = 0; $c < $num; $c++) {
                                                                                                                  ?>
                                                                                                                    <option value="<?php print_r($allRows[0][$c]); ?>"><?php print_r($allRows[0][$c]); ?></option>
                                                                                                                  <?php
                                                                                                                  }
                                                                                                                  ?>
                                                                                                                </select>
                                                                                            
                                                                                                                <img src="images/icon_arrow_right.png" width="30" height="30" style="vertical-align: middle;" />
                                                                                            
                                                                                                                <select placeholder="Right Side" name="FDright[]" class="col-76" required />
                                                                                            						<OPTION value="">Right Side </OPTION>
                                                                                            						<?php
                                                                                            						for ($c =0; $c <$num; $c++){
                                                                                            							?>
                                                                                            							<OPTION value="<?php print_r($allRows[0][$c]); ?>"> <?php print_r($allRows[0][$c]); ?> </OPTION>
                                                                                            							<?php
                                                                                            						}
                                                                                            						?>
                                                                                            					</select>
                                                                                                            </div>
                                                                                                        </div>
                                                                                            
                                                                                                        	<INPUT type="button" class="btn btn-primary" value="Add Another Dependency" onclick="addRow()" />
                                                                                                        	<INPUT type="button" class="btn btn-warning" value="Delete Dependency" onclick="deleteRow('dataTable')" />
                                                                                            
                                                                                                        <?php for ($c = 0; $c < $num; $c++) { ?>
                                                                                                            <input type="hidden" name="allRows[]" value="<?php echo $allRows[0][$c]; ?>" />
                                                                                                        <?php } ?>
                                                                                            
                                                                                                        <input type="hidden" name="target" id="target" value="<?php echo $target; ?>" />
                                                                                            			<input type="hidden" name="primary" id="primary" value="<?php echo $_POST['primary']; ?>" />
                                                                                            			</br></br></br><button type="submit" name="submit" style="border-radius: 10px;" class="FD">Submit</button>
                                                                                                    </div>
                                                                                            
                                                                                                </div>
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
										<button type="button" id="prevBtn" onclick="nextPrev(-1)" class="theme-btn-one">Previous</button>
										<button type="button" id="nextBtn" onclick="nextPrev(1)" class="theme-btn-one">Next</button>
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
                </div> 
			
			</div>
		</div>
		</section>
		<!-- promotion-section end -->
	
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
    // Add this function and call it from your form submission
    function validateBeforeSubmit() {
        const rows = document.querySelectorAll('.dependency-row');
        let isValid = true;
        
        rows.forEach(row => {
            const leftSelect = row.querySelector('select[name="FDleft[]"]');
            const rightSelect = row.querySelector('select[name="FDright[]"]');
            
            // If both selects are empty, make them non-required
            if (leftSelect.value === '' && rightSelect.value === '') {
                leftSelect.removeAttribute('required');
                rightSelect.removeAttribute('required');
            } else {
                // If one has a value, both should be required
                leftSelect.setAttribute('required', 'required');
                rightSelect.setAttribute('required', 'required');
                
                // Check if both have values
                if (leftSelect.value === '' || rightSelect.value === '') {
                    isValid = false;
                }
            }
        });
        
        return isValid;
    }
</script>

<SCRIPT >
		/*function addRow() {
		    var table = document.getElementById("dataTable");
            var row = table.insertRow(); // Create new row
        
            // Add checkbox column
            var cell1 = row.insertCell(0);
            var checkbox = document.createElement("input");
            checkbox.type = "checkbox";
            checkbox.name = "chk[]";
            cell1.appendChild(checkbox);
        
            // Add Left Side select column
            var cell2 = row.insertCell(1);
            var leftSelect = document.createElement("select");
            leftSelect.name = "FDleft[]";
            leftSelect.className = "col-76";
            leftSelect.required = true;
            
            // Add default empty option
            var defaultOption = document.createElement("option");
            defaultOption.value = "";
            defaultOption.textContent = "Left Side";
            leftSelect.appendChild(defaultOption);
        
            // Copy options from the first select
            var firstSelect = document.querySelector("select[name='FDleft[]']");
            if (firstSelect) {
                firstSelect.querySelectorAll("option:not(:first-child)").forEach(option => {
                    var newOption = document.createElement("option");
                    newOption.value = option.value;
                    newOption.textContent = option.textContent;
                    leftSelect.appendChild(newOption);
                });
            }
        
            cell2.appendChild(leftSelect);
        
            // Add arrow image column
            var cell3 = row.insertCell(2);
            var img = document.createElement("img");
            img.src = "images/icon_arrow_right.png";
            img.width = 50;
            img.height = 50;
            img.setAttribute("data-toggle", "tooltip");
            cell3.appendChild(img);
        
            // Add Right Side select column
            var cell4 = row.insertCell(3);
            var rightSelect = document.createElement("select");
            rightSelect.name = "FDright[]";
            rightSelect.className = "col-76";
            rightSelect.required = true;
        
            // Add default empty option
            var defaultOptionRight = document.createElement("option");
            defaultOptionRight.value = "";
            defaultOptionRight.textContent = "Right Side";
            rightSelect.appendChild(defaultOptionRight);
        
            // Copy options from the first select
            var firstRightSelect = document.querySelector("select[name='FDright[]']");
            if (firstRightSelect) {
                firstRightSelect.querySelectorAll("option:not(:first-child)").forEach(option => {
                    var newOption = document.createElement("option");
                    newOption.value = option.value;
                    newOption.textContent = option.textContent;
                    rightSelect.appendChild(newOption);
                });
            }
        
            cell4.appendChild(rightSelect);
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
		}*/
		
       function addRow() {
            const container = document.getElementById('dataContainer');
            const firstRow = container.querySelector('.dependency-row');
            const newRow = document.createElement('div');
            
            // Copy className and style from the first row
            newRow.className = firstRow.className;
            newRow.style = firstRow.style.cssText;
            
            // Clone the HTML structure but reset the selects
            newRow.innerHTML = `
                <input type="checkbox" name="chk[]" />
                <select placeholder="Left Side" name="FDleft[]" class="col-76" required>
                    ${Array.from(firstRow.querySelector('select[name="FDleft[]"]').options)
                        .map(opt => `<option value="${opt.value}">${opt.text}</option>`)
                        .join('')}
                </select>
                <img src="images/icon_arrow_right.png" width="30" height="30" style="vertical-align: middle;" />
                <select placeholder="Right Side" name="FDright[]" class="col-76" required>
                    ${Array.from(firstRow.querySelector('select[name="FDright[]"]').options)
                        .map(opt => `<option value="${opt.value}">${opt.text}</option>`)
                        .join('')}
                </select>
            `;
            
            // Add the new row to the container
            container.appendChild(newRow);
        }

        
        function deleteRow() {
            const container = document.getElementById('dataContainer');
            const rows = container.querySelectorAll('.dependency-row');
            if (rows.length > 1) {
                container.removeChild(rows[rows.length - 1]);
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