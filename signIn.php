<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
		
	<link rel="stylesheet" href="css/demo.css">
	<link rel="stylesheet" href="css/sky-forms.css">
		
</head>
<style>
	<?php include('./lib/cssindex.php'); ?>
</style>

<body>

<form method="POST" action="./index.php">
	<div>
		<div class="modal-content">
			<div class="modal-header bg-secondary" >
				<h4 class="modal-title" style="color: white;" id="memberModalLabel">Sign In</h4>
				
			</div></br>
					
					<div class="row">
						<section class="col col-3"  align="right">
							<label>
								<i class="fa fa-user icon" style='font-size:35px'></i>
							</label>
						</section>
						
						<section class="col col-5">
							<label class="input">
								<input type="text" placeholder="User Name" name="user_name" id="user_name" required>
							</label>
						</section>
					</div>
					
					<div class="row">
						<section class="col col-3" align="right">
							<i class="fa fa-key icon" style='font-size:35px'></i>
						</section>
						
						<section class="col col-5">
							<label class="input">
								<input type="password" placeholder="**********" name="psw" id="psw" required>
							</label>
						</section>
					</div>
					
					
				<button type="submit" name="signIn" class="registerbtn">Sign In</button>
			
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			
		</div>
		
	</div>
  
  <div class="modal-footer">
  </div>
</form>

</body>
</html>
