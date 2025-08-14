<?php
    //connection to the database
include('./connection.php');
	  
	$audio_ID = $_POST['audio_ID'];
    $sql= $conn->query("SELECT * from audio where audio_ID = '$audio_ID' ");

	$res = mysqli_fetch_assoc($sql);

						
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
<form method="POST" action="./index.php" role="form">
	        <div class="modal-body">
                            <div class="form-group">
                                <h4 for="confirm">Are you sure want to delete this record ?</h4>
                            </div>
                            <div class="form-group">
                                <input type="hidden" class="form-control" id="audio_ID" name="audio_ID" value="<?php echo isset($_GET['audio_ID']);?>" readonly="true" />  
								<input type="hidden" class="form-control" id="location" name="location" value="<?php echo $res['audioLocation'];?>" readonly="true" /> 
                            </div>

            </div>
                            <div class="modal-footer">
		                    	<input type="submit"  class="btn btn-primary" style="width:70px; height:40px;" name="deleteaudio" value="Yes" />
		                    	<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
	                    	</div>
	</form>
</body>
</html>
