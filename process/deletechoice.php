<?php
    //connection to the database
include('./connection.php');
	  
		//Include database connection
		$choiceID=$_POST['choiceID'];
	//	$choiceID=isset($_GET['id']) ? $_GET['id'] : '';
						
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
	
<form method="POST" action="./testYourself.php" role="form">
	        <div class="modal-body">
                            <div class="form-group">
                                <h4 for="confirm">Are you sure want to delete this option ?</h4>
                            </div>
                            <div class="form-group">
                                <input type="hidden" class="form-control" id="choiceID" name="choiceID" value="<?php echo $choiceID;?>" />  
                            </div>

            </div>
                            <div class="modal-footer">
		                    	<input type="submit"  class="btn btn-danger" name="deleteoption" style="width:70px; height:40px;" value="Yes" />
		                    	<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
	                    	</div>
	</form>
</body>
</html>
