<?php
    //connection to the database
include('./connection.php');
	  
		//Include database connection
		
		$video_ID=isset($_GET['id']) ? $_GET['id'] : '';
						
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
</head>

<style>
	<?php include('../lib/cssheader.php'); ?>
	<?php include('../lib/cssindex.php'); ?>

</style>

<body>
	
<form method="POST" action="./theory.php" role="form">
	        <div class="modal-body">
                            <div class="form-group">
                                <h4 for="confirm">Are you sure want to delete this video?</h4>
                            </div>
                            <div class="form-group">
                                <input type="hidden" class="form-control" id="video_ID" name="video_ID" value="<?php echo $video_ID;?>" />  
                            </div>

            </div>
                            <div class="modal-footer">
		                    	<input type="submit"  class="btn btn-danger" name="deletevideo" style="width:70px; height:40px;" value="Yes" />
		                    	<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
	                    	</div>
	</form>
</body>
</html>
