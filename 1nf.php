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
          <?php 
            function inferFDsFromHeaders(array $result, string $EmptyKey): array
            {
                
                $headers = $result['headers'];
                $data = $result['data'];
                
                $previewRows = array_slice($data, 0, 5); // only send first 5 rows
                
                $tableLines = [];
                $tableLines[] = implode("\t", $headers);
                foreach ($previewRows as $row) {
                    $line = [];
                    foreach ($headers as $header) {
                        $line[] = $row[$header] ?? '';
                    }
                    $tableLines[] = implode("\t", $line);
                }
                
                $formattedTable = implode("\n", $tableLines);
                
                $prompt = "I have extracted the following table from a CSV file:\n\n" . $formattedTable . "\n\nCan you help me identify the most suitable primary key or combination of columns that would uniquely identify each row in this dataset?\nThe goal is to ensure that the selected key(s) can act as a reliable identifier for each record, with no duplicates.\nList only the column names that should form the primary key, without explanation.";
               
                $postData = [
                    "model" => "claude-3-5-sonnet-20241022",
                    "max_tokens" => 1000,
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
                
                // Check for cURL error
                if (curl_errno($ch)) {
                    $error_msg = curl_error($ch);
                    curl_close($ch);
                    return ["Error: cURL failed with message - $error_msg"];
                }
                
                curl_close($ch);
                $result = json_decode($response, true);
                
                // Uncomment to debug the full API response:
                // echo "<pre>" . htmlspecialchars(print_r($result, true)) . "</pre>";
                
                if (!isset($result['content'][0]['text'])) {
                    // Check if there's an error message in the response
                    if (isset($result['error']['message'])) {
                        return ["Error: " . $result['error']['message']];
                    }
                    return ["Error: Could not fetch FDs."];
                }
                
                // Parse and return line-by-line FDs
                return array_filter(array_map('trim', explode("\n", $result['content'][0]['text'])));
            }
          
          ?>
           
            <div class="auto-container">
                <div class="sec-title centred mb_45">
                    <span class="sub-title">1NF</span>
                    <h2>Define Primary Key <br /> & Check Single Value</h2>
                </div>
                <div class="promotion-block-one">
                    <div class="inner-box">
                        <div class="shape" style="background-image: url(assets/images/shape/shape-2.png);"></div>
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12 col-sm-12 image-column">
                                <div class="image-box  image">  
                              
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
                                                        //      answersform($target,$correctanswerlist); 	  // print the correct answer
                                                                
                                                                
                                                            //display results
                                                            ?>
                                                            <div style="padding: 20px; background-color: white; color: black; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 0px; border-style: solid; margin-bottom: 20px; ">
                                                                <table class="table table-lg table-hover" id="myTable">
                                                                        <tr>
                                                                            <?php
                                                                            if(empty($answerlist)){
                                                                                $answerlist= "No answer!";
                                                                            }
                                                                                
                                                                                
                                                                                ?>
                                                                                <th scope="col" >Suggestion Primary Key</th>
                                                                        </tr>
                                                                    
                                                                    <tbody>
                                                                            <?php
                                                                            echo "<br />"."<td>";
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
                                                                            
                                                                            $EmptyKey = '';  

                                                                            $fds = inferFDsFromHeaders($result, $EmptyKey);
                                                                            
                                                                            if (count($fds) === 1 && str_starts_with($fds[0], 'Error')) {
                                                                                echo "<p style='color:red;'>" . htmlspecialchars($fds[0]) . "</p>";
                                                                            } else {
                                                                                echo "<ul>";
                                                                                foreach ($fds as $fd) {
                                                                                    echo "<li>" . htmlspecialchars($fd) . "</li>";
                                                                                }
                                                                                echo "</ul>";
                                                                            }


                                                                            /*
                                                                            foreach ($correctanswerlist as $value){ // Loop over the data using $i as index pointer\
                                                                                print_r($value);
                                                                                
                                                                                echo "<br />";
                                                                            }*/
                                                                            echo "</td>";
                                                                            
                                                                        
                                                                        
                                                                        ?>
                                                                        <div style="width: 750px; color: black; border-radius: 0px 0px 0px 0px; margin:10 auto; ">
                                                                            <table>
                                                                                <tbody> 
                                                                                    <th>
                                                                                        <td><img src="images/notice.png" width="100" height="100"  alt="#"></td>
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
                                                                                    <th  valign="center" style="background-color: #c59d5f !important;" valign="top"></th>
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
                                                                                    <button type="submit" name="submit" class="theme-btn-one">Submit</button>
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
             
            </div>
        </section>
        <!-- promotion-section end -->
      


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



        <!--Scroll to top-->
        <div class="scroll-to-top">
            <div>
                <div class="scroll-top-inner">
                    <div class="scroll-bar">
                        <div class="bar-inner"></div>
                    </div>
                    <div class="scroll-bar-text">Go To Top</div>
                </div>
            </div>
        </div>
        <!-- Scroll to top end -->
        
    </div>

  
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

</body><!-- End of .page_wrapper -->
</html>