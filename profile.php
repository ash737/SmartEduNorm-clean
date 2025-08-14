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
    <title>Profile </title>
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
	<link rel="icon" href="img/logo.jpg" type="image/gif" sizes="16x16">
    <link href="https://afeld.github.io/emoji-css/emoji.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	
	<meta name='viewport' content='width=device-width, initial-scale=1'>
	<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
</head>

<style>
	* {
	  box-sizing: border-box;
	}

	body {
	  background-color: #f1f1f1;
	}

	#regForm {
	  background-color: #ffffff;
	  margin: 100px auto;
	  font-family: Raleway;
	  padding: 40px;
	  width: 70%;
	  min-width: 300px;
	}

	h1 {
	  text-align: center;  
	}

	input {
	  padding: 10px;
	  width: 50%;
	  font-size: 17px;
	  font-family: Raleway;
	  border: 1px solid #aaaaaa;
	}

	/* Mark input boxes that gets an error on validation: */
	input.invalid {
	  background-color: #ffdddd;
	}

	/* Hide all steps by default: */
	.tab {
	  display: none;
	}

	button {
	  background-color: #4CAF50;
	  color: #ffffff;
	  border: none;
	  padding: 10px 20px;
	  font-size: 17px;
	  font-family: Raleway;
	  cursor: pointer;
	}

	button:hover {
	  opacity: 0.8;
	}

	#prevBtn {
	  background-color: #bbbbbb;
	}

	/* Make circles that indicate the steps of the form: */
	.step {
	  height: 15px;
	  width: 15px;
	  margin: 0 2px;
	  background-color: #bbbbbb;
	  border: none;  
	  border-radius: 50%;
	  display: inline-block;
	  opacity: 0.5;
	}

	.step.active {
	  opacity: 1;
	}

	/* Mark the steps that are finished and valid: */
	.step.finish {
	  background-color: #4CAF50;
	}

	.modal-ku {
	  width: 1100px;
	  margin: auto;
	}

	.avatar {
		  vertical-align: middle;
		  width: 90px;
		  height: 90px;
		  border-radius: 50%;
		  display: black;
		  margin: 10px auto;
		}
		
	.avatarDisplay {
		  vertical-align: middle;
		  width: 250px;
		  height: 250px;
		  border-radius: 50%;
		  display: black;
		  margin: 10px auto;
		}
		
		.danger{
			background-color: #B22222;
			font-size: 10px;
			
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
	 ?>
</header>

<!-- body -->
<body>

	<!-- update profile Modal -->
	<div class="modal fade text-center" id="updateProfileModal">
	  <div class="modal-dialog">
		<div class="modal-content">
		</div>
	  </div>
	</div>
	<!-- update profile Modal -->
	
	
	<!-- delete image Modal -->
	<div class="modal fade" id="deleteimageModal" tabindex="-1" role="dialog" aria-labelledby="memberModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header bg-danger">
					<h4 class="modal-title" style="color: white;" id="memberModalLabel">Delete Image</h4>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
				   
				</div>
				<div class="dash">

				</div>

			</div>
		</div>
	</div>
	<!-- delete image Modal -->
	
<div style="color: black; border-radius: 0px 0px 0px 0px;  margin:0 auto; margin-top: 80px; border-style: non; margin-bottom: 50px; ">

     
	<?php

			 $conn = new mysqli("localhost", "root", "", "arithnorm");
			 
			 /* check connection */
			 if ($conn->connect_errno) {
				printf("Connect failed: %s\n", $conn->connect_error);
				exit();
			}
	?>
	
<div class="container">
	<div class="row">
		<div style="width: 900px; background-color: SlateGrey; color: Snow; border-radius: 30px 30px 30px 30px; margin:0 auto; margin-top: 10px; border-style: solid; margin-bottom: 10px; ">
							
			<div><br>
				<section class="col col-10">
					<div class="col col-6">
						<li>
							<a href="./process/updateProfile.php" class="fas fa-pen" style="color:green" data-toggle="modal" data-target="#updateProfileModal" class= "col col-10"  >
								
							</a>
							
							<a alt="Delete Photo" href="#deleteimageModal" id="audio_ID" data-toggle="modal"
																	  data-target="#deleteimageModal"
																	  data-id="$row['image']" ><font color="red"><i class="fa fa-trash"></i></font>
							</a>
						</li>
				
					</div>
				</section>
			</div>
			
			<div class="col-11 offset-md-1 form-div">
				<table>
					<tbody>
						<tr>
							<td>
								<?php
								
									 $sql3 = "select image from images where user_name='".$_SESSION['user_name']."'";
									 $result = mysqli_query($conn,$sql3);
									 $row = mysqli_fetch_array($result);

									 $image_src = $row['image'];

									if($result->num_rows == 0){
										?>
											<img src="./images/profile/img_avatar.jpg" alt="Avatar" class="avatarDisplay">
											
										<?php
									}
									else{
									?>

										<img src='<?php echo $_SESSION['profileImage']; ?>' alt="Avatar" class="avatarDisplay">
										
									<?php
									}
								?>
							</td>
							
							<td>
								<div style=" color: white; padding: 20px 0px 20px 0px; margin: 0 auto; border-radius: 15px 15px 15px 15px; margin-bottom: 20px; margin-left: 60px;">

									<div>
										<label for="user_name"><b> User Name: </b></label>
										<?php echo $_SESSION['user_name']; ?>
									</div>
									
									<div>
										<label for="FName_LName"><b> Name: </b></label>
										<?php echo $_SESSION['FName']." ".$_SESSION['LName']; ?>
									</div>
									
									<div>
										<label for="phoneNo"><b> Phone Number: </b></label>
										<?php echo $_SESSION['phoneNo']; ?>
									</div>
									
									<div>
										<label for="Email"><b> Email: </b></label>
										<?php echo $_SESSION['email']; ?>
									</div>
									
									<div>
										<label for="Gender"><b> Gender: </b></label>
										<?php echo $_SESSION['gender']; ?>
									</div>
									
									<div>
										<label for="Gender"><b> Country: </b></label>
										<?php echo $_SESSION['country']; ?>
									</div>
									
									<div>
										<label for="Gender"><b> DoB: </b></label>
										<?php echo $_SESSION['DoB']; ?>
									</div>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			
		</div>
	</div>
</div>

</div>

	<!-- footer -->
	<footer>
		<div class="copyright">
				<div class="container">
					<p>© 2021 All Rights Reserved.</a></p>
			   
				</div>
		</div>
	</footer>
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
        function initMap() {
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
        }
    </script>

	<script>
    $('#deleteimageModal').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget) // Button that triggered the modal
          var recipient = button.data('image_ID') // Extract info from data-* attributes
          var modal = $(this);
          var dataString = 'image_ID=' + recipient;

            $.ajax({
                type: "POST",
                url: "./process/deleteavatar.php",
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
    })
	
	</script>

<?php

		
	if(isset($_POST['edit'])){

		 $conn = new mysqli("localhost", "root", "", "arithnorm");
		 
		 /* check connection */
		 if ($conn->connect_errno) {
			printf("Connect failed: %s\n", $conn->connect_error);
			exit();
		}
		
		$FName =  $_POST['FName'];
		$LName =  $_POST['LName'];
		$olduser_name =  $_POST['olduser_name'];
		$user_name =  $_POST['newuser_name'];
		$phoneNo =  $_POST['phoneNo'];
		$email =  $_POST['email'];
		$gender=$_POST['gender'];
		$country=$_POST['country'];
		$DoB=$_POST['DoB'];
		$psw1=$_POST['psw1'];
		$psw2=$_POST['psw2'];

		$sql = "SELECT user_name From user WHERE user_name = '$user_name' AND user_name <> '$olduser_name' ";

		$stmt = $conn->prepare($sql);
		$stmt->bind_param("s", $user_name);
		$stmt->execute();
		$stmt->bind_result($user_name);
		$stmt->store_result();
		$rnum = $stmt->num_rows;
		
		 if ($rnum==0) {
			 $stmt->close();
				
				if (isset($_FILES["avatar"]["name"]) && $_FILES["avatar"]["tmp_name"] != ""){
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
					
					//	$picurl = "../user/$olduser_name/$avatar"; 
						
					
				//	if (file_exists($picurl)) { unlink($picurl); }
					$profileImageName = time() .'_'.$_FILES['avatar']['name'];
					$target = 'images/profile/' . $profileImageName;
					
					  $name = $_FILES['avatar']['name'];
					  $target_dir = "images/profile/";
					  $target_file = $target_dir . basename($_FILES["avatar"]["name"]);
					  move_uploaded_file($_FILES['avatar']['tmp_name'],$target_dir.$profileImageName);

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
							
								$sql2="select * from images where user_name='$user_name'";
								$res2=$conn->query($sql2);
								
								if ($res2->num_rows == 0) {
									// Insert record
									$query = "insert into images(name,image,user_name) values('$name','".$image."','$user_name')";
									mysqli_query($conn,$query);
									$_SESSION['profileImage']=$image;
								}
								
								else{
									// update record
									$query = "update images set name= '$name',image='".$image."' where user_name='$user_name' ";
									mysqli_query($conn,$query);
									$_SESSION['profileImage']=$image;
								}
								
							
						}
				}
				
				// update record
				if($psw1 != $psw2){
					print '<script>alert("Password do not match");</script>';
				}
				else{
					$sql = "update user set FName= '$FName', LName='$LName', phoneNo= '$phoneNo',email='$email',gender='$gender', country='$country', DoB='$DoB',password='$psw1'
							where user_name='$user_name' LIMIT 1";
						
					if($query = mysqli_query($conn, $sql)){
						
						$_SESSION['user_name']=$user_name;
						$_SESSION['FName']=$FName;
						$_SESSION['LName']=$LName;
						$_SESSION['phoneNo']=$phoneNo;
						$_SESSION['email']=$email;
						$_SESSION['gender']=$gender;
						$_SESSION['DoB']=$DoB;
						$_SESSION['country']=$country;
						$_SESSION['password']=$psw1;
						
						
						echo("<meta http-equiv='refresh' content='0'>");
						print '<script>alert("Data updated");</script>';
						$cess_class="alert-success";
						
					}else{
						print '<script>alert("Database Error: Failed to save user data");</script>';
						$cess_class="alert-danger";
					}
				}
				mysqli_close($conn);
			//	header("location: ../profile.php?u=$olduser_name");
				exit();
				
				
		}
		 else{
			print '<script>alert("User Name is not available. Please Try Different Name!");</script>';
		 }
	}
	
		if(isset($_POST['deleteimage'])){
			$image_ID=$_POST['image_ID'];
			$name="img_avatar.jpg";
			$target_dir = "images/profile/";
			$target = 'images/profile/' . $name;
			
			$target_file = $target_dir . basename($_FILES["avatar"]["name"]);
			$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
			
			$image_base64 = file_get_contents($target);
			$image = 'data:image/'.$imageFileType.';base64,'. base64_encode($image_base64);
			
			$sql2="select * from images where user_name='".$_SESSION['user_name']."' ";
			$res2=$conn->query($sql2);
			
			if ($res2->num_rows == 0) {
				// Insert record
				$query = "insert into images(name,image,user_name) values('$name','".$image."','".$_SESSION['user_name']."')";
				$_SESSION['profileImage']=$image;
				if(mysqli_query($conn,$query)) {
					print '<script>alert("Deleted successfully.");</script>';
					echo("<meta http-equiv='refresh' content='0'>");
				}
			}
			
			else{
				// update record
				$query = "update images set name= '$name',image='".$image."' where user_name='".$_SESSION['user_name']."' ";
				$_SESSION['profileImage']=$image;
				if(mysqli_query($conn,$query)) {
					print '<script>alert("Deleted successfully.");</script>';
					echo("<meta http-equiv='refresh' content='0'>");
				}
			}
								
			
		}
	?>
</body>
</html>