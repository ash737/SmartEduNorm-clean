<?php

// include('./process/connection.php');
 
  //check for valid user
// session_start();

?>
<!DOCTYPE html>
<html>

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
	<link rel="icon" href="img/logo.jpg" type="image/gif" sizes="16x16">
    <link href="https://afeld.github.io/emoji-css/emoji.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	
	
</head>
	<?php
		include('./lib/navheader.php');
	?>
	
</header>
    <!-- end header -->
	
<style>
	<?php include('./lib/cssindex.php'); ?>
</style>
	
<!-- body -->

<body  class="main-layout" style="background-repeat: no-repeat; background-attachment: fixed;"  >
  <div class="page-container">

	<!-- Add audio Modal -->
	<div class="modal fade text-center" id="addaudioModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- Add audio Modal -->
	
	<!-- register Modal -->
	<div class="modal fade text-center" id="registerModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- register Modal -->
	
	<!-- sign in Modal -->
	<div class="modal fade text-center" id="signInModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- sign in Modal -->
	
	<!-- Delete Modal -->
	<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="memberModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header bg-danger">
					<h4 class="modal-title" style="color: white;" id="memberModalLabel">Delete Audio</h4>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
				   
				</div>
				<div class="dash">

				</div>

			</div>
		</div>
	</div>
	<!-- End Delete Modal -->
	
    <section >
        <div id="myCarousel" class="carousel slide banner-main" data-ride="carousel">
            <ul >
                <li data-target="#myCarousel" data-slide-to="0" class=""></li>
              <!--  <li data-target="#myCarousel" data-slide-to="1" class="active"></li>
                <li data-target="#myCarousel" data-slide-to="2" class=""></li> -->
            </ul>
            <div >
			
                <div>
                    <img src="images/firstSlide.jpg" alt="First slide">
                    <div class="container">
                        <div class="carousel-caption relative">
                            <h3>ARITHMETICNORM</h3>

                            <a class="buynow" href="#about">About us</a>

                        </div>
                    </div>
                </div>
            </div>
           <!-- <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
                <i class='fa fa-angle-left'></i>
            </a>
            <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
                <i class='fa fa-angle-right'></i>
            </a> -->
        </div>
    </section>

    <!-- about -->
    <div id="about" class="about">

        <div class="container">
            <div class="row">
				
					<?php
					/*	$fetchVideos = mysqli_query($conn, "select * from audio where audioName= 'index' ");
																											
											while($row2= mysqli_fetch_assoc($fetchVideos)){
												   $location = $row2['audioLocation'];
												   $name = $row2['audioName'];
														?>
														<audio controls>
															<source src="<?php echo $location; ?>" type="audio/mpeg">
															</source>
														</audio>
														<?php
											}*/
														?>
													
				<div class="container">
					<div class="row">
						<?php
							if(!empty($_SESSION['position'])){
								if($_SESSION['position']=="Admin"){
								 
									?>		
									<li>
											<?php
												$result1=$conn->query("SELECT * From audio WHERE audioName = 'index' ");
												if($result1->num_rows == 0){
													?>
														<a  href="./process/addaudio.php"  class="btn btn-small btn-success"  type="button" class="btn btn-default" data-toggle="modal" data-target="#addaudioModal" ><font>Add Audio</font></a>
													<?php
												}
												if($row=$result1->fetch_assoc()){
													?>
															<a  href="./process/addaudio.php"  class="btn btn-small btn-success"  type="button" class="btn btn-default" data-toggle="modal" data-target="#addaudioModal" >
																<font>Edit Audio</font>
															</a>
															
														</li>
														
														
														<li class="col-md-5 co-sm-l2">
															<?php
																$result1=$conn->query("SELECT * From audio WHERE audioName = 'index' ");
																$row=$result1->fetch_assoc();
																echo '<td><a href="#deleteModal" id="audio_ID" class="btn btn-small btn-danger"
																							  data-toggle="modal"
																							  data-target="#deleteModal"
																							  data-id="'.$row["audio_ID"].'">Delete </a>
																						  </td>';
															?>
														</li>
													
													<?php
												}
								}
							}
						?>
					</div>
				</div>
                <div class="col-xl-5 col-lg-5 col-md-5 co-sm-l2">
                    <div class="about_box"><br>
                       <h2>About <br><strong class="black">ArithmeticNorm </strong></h2>
                        <p>ArithmeticNorm system will give you an interactive hands-on experience in database normalization process. The purpose of using ArithmeticNorm as a unique name of this system is that the whole system is depending on using arithmetic sciences to help you design your own database normal forms and helps to achieve a clear understanding of database normalization steps, without this science the system could be difficult if not impossible to develop.
</p>
                   <!--     <a href="#">Read More</a> -->
                    </div>
                </div>
                <div class="col-xl-7 col-lg-7 col-md-7 co-sm-l2">
                    <div class="about_img">
                        <figure><img src="images/Normabout.png" alt="img" /></figure>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end about -->


    <!-- contact -->

    <div id="contact" class="contact">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title">
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    <!-- end contact -->

    <!--  footer -->
    <footr>
        <!-- <div class="footer top_layer ">
            <div class="container">

                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                        <div class="address">
                            <a href="index.php"> <img src="images/Normlogo.png" alt="logo" /></a>
                            <p>Enhance teaching/learning database normalization for students so that users can properly utilize that database for further analysis </p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                        <div class="address">
                            <h3>Additional links</h3>
                            <ul class="Links_footer">
                                <li><img src="icon/3.png" alt="#" /> <a href="https://towardsdatascience.com/database-normalization-explained-53e60a494495">Normalization Explained</a> </li>
                                <li><img src="icon/3.png" alt="#" /> <a href="https://www.softwaretestinghelp.com/database-normalization-tutorial/">Normalization Tutorial</a> </li>
                                <li><img src="icon/3.png" alt="#" /> <a href="https://www.javaguicodexample.com/normalizationexerciseanswer.pdf">Normalization Exercises</a> </li>
                      
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-5 col-lg-5 col-md-6 col-sm-12">
                        <div class="address">
                            <h3>Contact Us</h3>

                            <ul class="loca">
                                <li>
                                    <img src="icon/email.png" alt="#" />B031810448@student.utem.edu.my</li>
                                <li>
                                    <img src="icon/call.png" alt="#" />+601110327665</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
     
        <div class="copyright">
            <div class="container">
                <p>© <?php echo date('Y'); ?> All Rights Reserved.</a></p>
           
        </div>
        </div>
    </footr>
    <!-- end footer -->
	
    <!-- Javascript files-->
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/plugin.js"></script>
	
    <!-- sidebar -->
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/custom.js"></script>
	
    <!-- javascript -->
    <script src="js/owl.carousel.js"></script>
    <script src="https:cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script>
	
	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	
	<!-- Latest compiled and minified JavaScript --> 
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	<script src="./js/jquery-3.3.1.min.js "></script>
	<script src="./js/bootstrap.min.js "></script>
	
	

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

    <script>
        $(document).ready(function() {
            $(".fancybox").fancybox({
                openEffect: "none",
                closeEffect: "none"
            });

            $(".zoom").hover(function() {

                $(this).addClass('transition');
            }, function() {

                $(this).removeClass('transition');
            });
        });
    </script>
	
    <script>
        // This example adds a marker to indicate the position of Bondi Beach in Sydney,
        // Australia.
       /* function initMap() {
            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 11,
                center: {
                    lat: 40.645037,
                    lng: -73.880224
                },
            });

            var image = 'images/maps-and-flags.png';
            var beachMarker = new google.maps.Marker({
                position: {
                    lat: 40.645037,
                    lng: -73.880224
                },
                map: map,
                icon: image
            });
        }*/
    </script>
	
	<script>
    /*$('#deleteModal').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var recipient = button.data('audio_ID') // Extract info from data-* attributes
          var modal = $(this);
          var dataString = 'audio_ID=' + recipient;

            $.ajax({
                type: "POST",
                url: "./process/deleteaudio.php",
                data: dataString,
                cache: false,
                success: function (data) {
                    console.log(data);
                    modal.find('.dash').html(data);
                },
                error: function(err) {
                    console.log(err);
                }
            });
    })*/
	
</script>
<!--End Trigger the delete modal box -->
<script>
 /*   $('#deleteModal').on('show.bs.modal', function (event) {
        var rowid = $(event.relatedTarget).data('audio_ID');
		var modal = $(this);
        $.ajax({
            type : "GET",
            url : './process/deleteaudio.php', //Here you will fetch records 
            data :  'rowid='+ rowid, //Pass $id
			cache: false,
            success : function(data){
            console.log(data);
                    modal.find('.dash').html(data);//Show fetched data from database
            },
                error: function(err) {
                    console.log(err);
			
        };
     });
});*/
</script>

	
	<!-- Trigger the register modal box 
	<script>
		$('#registerModal').on('show.bs.modal', function (event) {
			  var button = $(event.relatedTarget) // Button that triggered the modal
			  var modal = $(this);

				});
				
			 $.ajax({
                url: "./register.php",
                cache: false,
                success: function (data) {
                    console.log(data);
                    modal.find('.dash').html(data);
                },
                error: function(err) {
                    console.log(err);
                }
            });
		})
	</script>-->
	</div>
<?php

	/*	
	if(isset($_POST['submit'])){

		 $conn = new mysqli("localhost", "root", "", "arithnorm");
		 
		 /* check connection *
		if ($conn->connect_errno) {
			printf("Connect failed: %s\n", $conn->connect_error);
			exit();
		}
		
		$FName =  $_POST['FName'];
		$LName =  $_POST['LName'];
		$user_name =  $_POST['user_name'];
		$phoneNo =  $_POST['phoneNo'];
		$email =  $_POST['email'];
		$psw =  $_POST['psw'];
		$position = "normal_user";
		$gender=$_POST['gender'];
		$country=$_POST['country'];
		$DoB=$_POST['DoB'];
		


		$sql = "SELECT user_name From user WHERE user_name = ? Limit 1";

		$stmt = $conn->prepare($sql);
		$stmt->bind_param("s", $user_name);
		$stmt->execute();
		$stmt->bind_result($user_name);
		$stmt->store_result();
		$rnum = $stmt->num_rows;
	 
	 
		if ($rnum==0) {
			$stmt->close();
			
			if (isset($_FILES["avatar"]["tmp_name"]) !== false){
				$fileName = $_FILES["avatar"]["name"];
				$fileTmpLoc = $_FILES["avatar"]["tmp_name"];
				$fileType = $_FILES["avatar"]["type"];
				$fileSize = $_FILES["avatar"]["size"];
				$fileErrorMsg = $_FILES["avatar"]["error"];
				$kaboom = explode(".", $fileName);
				$fileExt = end($kaboom);
				list($width, $height) = getimagesize($fileTmpLoc);
				if($width < 10 || $height < 10){
					print '<script>alert("ERROR: That image has no dimensions");</script>';
					exit();	
				}
				$db_file_name = rand(100000000000,999999999999).".".$fileExt;
				if($fileSize > 1048576) {
					print '<script>alert("ERROR: Your image file was larger than 1mb");</script>';
					exit();	
				}

				else if (!preg_match("/\.(gif|jpg|png)$/i", $fileName) ) {
					print '<script>alert("ERROR: Your image file was not jpg, gif or png type");</script>';
					exit();
				}

				else if ($fileErrorMsg == 1) {
					print '<script>alert("ERROR: An unknown error occurred");</script>';
					exit();
				}
				 
				
				$profileImageName = time() .'_'.$_FILES['avatar']['name'];
				$target = 'images/profile/' . $profileImageName;
				$moveResult = move_uploaded_file($_FILES['avatar']['tmp_name'], $target);
				
				if ($moveResult != true) {
					print '<script>alert("ERROR: File upload failed");</script>';
				}
				
				$name = $_FILES['avatar']['name'];
				$target_dir = "images/profile/";
				$target_file = $target_dir . basename($_FILES["avatar"]["name"]);

				  // Select file type
				  $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

				  // Valid file extensions
				  $extensions_arr = array("jpg","jpeg","png","gif");

						// Upload file
						
					move_uploaded_file($_FILES['avatar']['tmp_name'],$target_dir.$name);
				  // Check extension
					if( in_array($imageFileType,$extensions_arr) ){
					 
						// Convert to base64 
						$image_base64 = file_get_contents($target) ;
						$image = 'data:image/'.$imageFileType.';base64,'. base64_encode($image_base64);
					}
				
			}
			else{
				$name="img_avatar.jpg";
				$target_dir = "images/profile/";
				$target = 'images/profile/' . $name;
				
				$target_file = $target_dir . basename($_FILES["avatar"]["name"]);
				$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
				
				$image_base64 = file_get_contents($target);
				$image = 'data:image/'.$imageFileType.';base64,'. base64_encode($image_base64);
				
			}
			
			$procedure = "CREATE PROCEDURE insert_user (IN user_name VARCHAR(20),IN FName VARCHAR(10), IN LName VARCHAR(10), IN phoneNo VARCHAR(20),
																							IN email VARCHAR(20), IN password  VARCHAR(20), IN position VARCHAR(20), IN gender VARCHAR(20), IN country VARCHAR(20), IN DoB VARCHAR(20) )
														INSERT INTO	user (user_name,FName,LName, phoneNo,email,password,position,gender,country,DoB) VALUES 
																(user_name, FName, LName, phoneNo , email, password, position, gender, country, DoB)";
			if(mysqli_query($conn, "DROP PROCEDURE IF EXISTS insert_user"))
			{
				if(mysqli_query($conn,$procedure))
				{
					$sql = "CALL insert_user('$user_name','$FName','$LName','$phoneNo' ,'$email','$psw','$position','$gender','$country', '$DoB')";
					$result = mysqli_query($conn,$sql);
				}
			}
			
			
		/*	$sql = "INSERT INTO user (user_name,FName,LName, phoneNo,email,password,position,gender,country,DoB) VALUES 
										('$user_name','$FName','$LName','$phoneNo' ,'$email','$psw','$position','$gender','$country', '$DoB')";
			$result= mysqli_query($conn, $sql);*
					
	
			$query = "insert into images(name,image,user_name) values('$name','".$image."','$user_name')";
			$result2= mysqli_query($conn,$query);
				
				if ($result && $result2)
				{
					mysqli_commit($conn);
					
					print '<script>alert("One Record Has Been Added");</script>';
					
				}
				else{
					print '<script>alert("No Record Added. Please Retry!");</script>';
				}	
			
		}
		 else{
			print '<script>alert("User Name is not available. Please Try Different Name!");</script>';
		 }
	}
	
	
	if(isset($_POST['signIn'])){

		 $conn = new mysqli("localhost", "root", "", "arithnorm");
		 
		 /* check connection *
		 if ($conn->connect_errno) {
			printf("Connect failed: %s\n", $conn->connect_error);
			exit();
		}
		
		$user_name =  $_POST['user_name'];
		$psw =  $_POST['psw'];
		

		$result=$conn->query("SELECT * FROM user WHERE user_name='" . $_POST['user_name'] . "' and password='". $_POST['psw']. "' Limit 1");
		$imageresult=$conn->query("SELECT * FROM images WHERE user_name='" . $_POST['user_name'] . "' ");
		
		if($result->num_rows == 0){
			print '<script>alert("User name Or password wrong, try again!");</script>';
			
			}
			else {
				
					$user =$result->fetch_assoc();
					$image =$imageresult->fetch_assoc();
					
					
						$_SESSION['user_name']=$user['user_name'];
						$_SESSION['FName']=$user['FName'];
						$_SESSION['LName']=$user['LName'];
						$_SESSION['phoneNo']=$user['phoneNo'];
						$_SESSION['email']=$user['email'];
						$_SESSION['position']=$user['position'];
						$_SESSION['gender']=$user['gender'];
						$_SESSION['profileImage']=$image['image'];
						$_SESSION['DoB']=$user['DoB'];
						$_SESSION['country']=$user['country'];
						$_SESSION['password']=$user['password'];
						
						echo "<META HTTP-EQUIV='Refresh' CONTENT='0; url=./index.php'>";
						
			}
	
	}
	
	if(isset($_POST['uploadaudio'])){
		
		$audioName="index";
		$maxsize = 5242880 * 2; // 10MB
		
		 $conn = new mysqli("localhost", "root", "", "arithnorm");
		 
		 /* check connection *
		 if ($conn->connect_errno) {
			printf("Connect failed: %s\n", $conn->connect_error);
			exit();
		}
		
		if(isset($_FILES['file']['name']) && $_FILES['file']['name']){
		   $name = $_FILES['file']['name'];
		   $target_dir = "audio/";
		   $target_file = $target_dir . $_FILES["file"]["name"];

		   // Select file type
		   $extension = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

		   // Valid file extensions
		   $extensions_arr = array("mp3","mpeg","wav","au","m4a");

		   // Check extension
		   if( in_array($extension,$extensions_arr) ){
		
				  // Check file size
				if(($_FILES['file']['size'] >= $maxsize) || ($_FILES["file"]["size"] == 0)) {
					print '<script>alert("File too large. File must be less than 10MB.");</script>';
				}else
					{
						 // Upload
						if(move_uploaded_file($_FILES['file']['tmp_name'],$target_file)){
						   // Insert record
						   $result2=$conn->query("SELECT * From audio WHERE audioName = 'index' ");
							if($result2->num_rows == 0){
								$query = "INSERT INTO audio(audioName,audioLocation,user_name) VALUES('".$audioName."','".$target_file."','".$_SESSION['user_name']."')";
								
							   if(mysqli_query($conn,$query)){;
									print '<script>alert("Upload successfully.");</script>';
									echo("<meta http-equiv='refresh' content='0'>");
							   }
							}
							else{
								$query = "update audio set audioLocation= '$target_file', user_name='".$_SESSION['user_name']."'  where audioName = '$audioName' ";
									if(mysqli_query($conn,$query)){
										print '<script>alert("Updated successfully.");</script>';
										echo("<meta http-equiv='refresh' content='0'>");
									}
							}
						}
					}

		    } else{
			   print '<script>alert("Invalid file extension.");</script>';
		   }
	    } else{
		   print '<script>alert("Please select a file.");</script>';
	   }
		echo("<meta http-equiv='refresh' content='0'>");
	}
	
	
		
	if(isset($_POST['deleteaudio'])){
		$audio_ID=$_POST['audio_ID'];
		$audioLocation=$_POST['audioLocation'];
		
		$sql= $conn->query("SELECT * from audio where audioName = 'index' ");
		$res = mysqli_fetch_assoc($sql);
		
		$query2 = "delete from audio where audio_ID ='".$res['audio_ID']."' ";
	
		if(mysqli_query($conn,$query2)){
			print '<script>alert("Deleted successfully.");</script>';
			unlink($res['audioLocation']);
			echo("<meta http-equiv='refresh' content='0'>");
		}
		
	}*/
?>

</body>

</html>