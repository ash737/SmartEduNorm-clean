<?php
    //connection to the database
include('./connection.php');
	  
		//Include database connection
		
		$theory_ID=isset($_GET['id']) ? $_GET['id'] : '';
						
?>
<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="./css/style.css" rel="stylesheet" />
</head>

<style>

	upload_max_filesize = 1000M;
	post_max_size = 1000M;
	* {
	  box-sizing: border-box;
	}

	body {
	  background-color: #f1f1f1;
	}

	.modal-ku {
	  width: 2;
	  margin: auto;
	}

	.dropdown-item {
		color: white;
		cursor: pointer;
		float: right;
		line-height: 1.5;
		}
		
	.dropdown-item:hover {
		background-color: #1C321A;
		color: #22A617;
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
		background-color: #1C321A;
		color: #22A617;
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

 
	  
	.danger{
		background-color: #B22222;
		color: white;
		padding: 1px 5px;
		border: none;
		border-radius: 1px;
		cursor: pointer;
		float: left;
		
	}
	
	<?php include('../lib/cssindex.php'); ?>

</style>

<body>
	
<form method="POST" action="./theory.php" role="form">
	        <div class="modal-body">
                            <div class="form-group">
                                <h4 for="confirm">Are you sure want to delete this topic?</h4>
                            </div>
                            <div class="form-group">
                                <input type="hidden" class="form-control" id="theory_ID" name="theory_ID" value="<?php echo $theory_ID;?>" />  
                            </div>

            </div>
                            <div class="modal-footer">
		                    	<input type="submit"  class="btn btn-danger" name="deletetheory" style="width:70px; height:40px;" value="Yes" />
		                    	<button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
	                    	</div>
	</form>
</body>
</html>
