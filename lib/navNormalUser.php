	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" crossorigin="anonymous"></script>
	
	<meta name='viewport' content='width=device-width, initial-scale=1'>
	<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
	
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
	
		<?php include('./lib/cssindex.php'); ?>
	</style>
	<!-- header inner -->
        <div class="header">

            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col logo_section">
                        <div class="full">
                            <div class="center-desk">
                                <div class="logo">
									<a href="index.php"><img src="images/Normlogo.png" alt="#"></a>
                                </div>
                            </div>
								<?php echo "<h4>".$_SESSION['FName']." ".$_SESSION['LName']."</h4>"; ?>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                        <div class="location_icon_bottum_tt">
                            <ul>
								<li></li>
								<li></li>
								<li></li>
                                <li>
									<table>
										<div>
											<td style="background-color:#00FF00">
												<th>
													<a href="./profile.php" >
														<h5><font color="#FFFFFF" class="fas fa-user-circle"  style="margin-top: 10px; margin-right: 10px; margin-bottom: 10px; margin-left: 10px;"> Profile </font></h5>
													</a>
												</th>
											</td>
											
										</div>
										<div></div>
										<div>
											<td style="background-color:#00FF00">
												<th>
													<a  href="./results.php">
														<h5><font color="#FFFFFF" class="fa fa-area-chart" style="margin-top: 10px; margin-right: 10px; margin-bottom: 10px; margin-left: 10px;"> Results </font></h5>
													</a>
												</th>
											</td>
										</div>
										
										<div>
											<td style="background-color:#00FF00">
												<th>
													<a  href="./process/logout.php">
														<h5><font color="#FFFFFF" class="fa fa-sign-out" style="margin-top: 10px; margin-right: 10px; margin-bottom: 10px; margin-left: 10px;"> logout  </font></h5>
													</a>
												</th>
											</td>
										</div>
									</table>
								</li>
                            </ul>	
                        </div>	
                    </div>
                </div>
				
                <div class="row">
                    <div class="col-md-12 location_icon_bottum">
                       <div class="row">
                            <div class="col-md-10 ">
                                <div class="menu-area">
                                    <div class="limit-box">
                                        <nav class="main-menu">
                                            <ul class="menu-area-main">
											
												<?php
													if($_SERVER['PHP_SELF'] == '/Norm/index.php'){
														?>
															<li> <a href="#about"><font class="dropdown-item"> About</font></a> </li>
															<li><a href="./theory.php"><font class="dropdown-item"> Theory</font> </a></li>
															<li><a href="./practice.php"><font class="dropdown-item"> Practice</font></a></li>
															<li><a href="./testYourself.php"><font class="dropdown-item">Test Yourself </font></a></li>
															<li><a href="#contact"><font class="dropdown-item">Contact Us </font></a></li>
														<?php
													}else{
														
													?>
														<li> <a href="index.php"><font class="dropdown-item"> Home</font></a> </li>
														<li><a href="./theory.php"><font class="dropdown-item"> Theory</font> </a></li>
														<li><a href="./practice.php"><font class="dropdown-item"> Practice</font></a></li>
														<li><a href="./testYourself.php"><font class="dropdown-item">Test Yourself </font></a></li>
														<?php
													}
													?>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                           <!--     <form class="search">
                                    <input class="form-control" type="text" placeholder="Search">
                                    <button><img src="images/search_icon.png"></button>
                                </form> -->
                            </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end header inner -->
		