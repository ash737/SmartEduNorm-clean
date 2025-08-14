<?php
    //connection to the database
include('./connection.php');

						
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
</head>

<style>
	<?php include('../cssheader.php'); ?>
</style>

<body>
<form method="POST" action="./profile.php" role="form">
	        <div class="modal-body">
                            <div class="form-group">
                                <h4 for="confirm">Are you sure want to delete your image ?</h4>
                            </div>
							<div>
							    <input type="hidden" class="form-control" id="image_ID" name="image_ID" value="<?php echo isset($_GET['image_ID']);?>" readonly="true" />  
							</div>

            </div>
                            <div class="modal-footer">
		                    	<input type="submit"  class="btn btn-primary" name="deleteimage" style="width:70px; height:40px;" value="Yes" />
		                    	<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
	                    	</div>
	</form>
</body>
</html>
