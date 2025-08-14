<!DOCTYPE html>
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

<style>
    .drop-zone {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        background-color: #f9f9f9;
        padding-top: 100px;
        padding-bottom: 100px;
    }
    .drop-zone.dragover {
        background-color: #e9f7fe;
        border-color: #007bff;
    }
</style>

<!-- page wrapper -->
<body>

    <div class="boxed_wrapper">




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

 



        <!-- about-section -->
        <section class="about-section sec-pad">
            <div class="image_block_one">
                <div class="image-box">
                    <figure class="image-1 wow slideInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms"><img src="assets/images/resource/about-1.png" alt=""></figure>
                    <figure class="image-2"><img src="assets/images/resource/about-2.png" alt=""></figure>
                    <div class="shape">
                        <div class="shape-1"></div>
                        <div class="shape-2" style="background-image: url(assets/images/shape/shape-2.png);"></div>
                    </div>
                </div>
            </div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_one">
                            <div class="content-box">
                                <div class="sec-title mb_30">
                                    <span class="sub-title">Get Started</span>
                                    <h2> Normalization<span> Tool</span></h2>
                                </div>
                                <div class="text">
                                    <p>It is a design approach for modifying an existing schema to reduce redundancy and data dependencies.</p>
                                </div>
                                <div class="btn-box">
                                <form class="form-horizontal" action="uploadfile.php" method="post" name="upload_excel" enctype="multipart/form-data" onsubmit="return validateFileUpload();">
                                    <fieldset>

                                        <!-- Drag-and-Drop Area -->
                                        <div id="dropZone" class="drop-zone" ondragover="handleDragOver(event)" ondrop="handleFileDrop(event)">
                                            <p>Drag and drop your CSV file here or click to browse</p>
                                            <input type="file" name="file" id="file" class="input-large" required onchange="handleFileSelect(event)" hidden>
                                        </div>

                                        <!-- Hidden Input for File Name Display (Optional) -->
                                        <div id="fileNameDisplay" style="margin-top: 10px; display: none;"></div>

                                        <!-- Button -->
                                        <div class="form-group">
                                            <label class="col-md-4 control-label" for="singlebutton"> </label>
                                            <div class="col-md-4">
                                                <button type="submit" id="submit" name="Import" class="theme-btn-one" data-loading-text="Loading...">Upload</button>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>

                        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-section end -->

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
        <!-- main-footer end -->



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
    	
    <script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('file');
    const fileNameDisplay = document.getElementById('fileNameDisplay');

    // Handle drag over
    function handleDragOver(event) {
        event.preventDefault();
        dropZone.classList.add('dragover');
    }

    // Handle drag leave
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    // Handle file drop
    function handleFileDrop(event) {
        event.preventDefault();
        dropZone.classList.remove('dragover');
        const files = event.dataTransfer.files;
        if (files.length) {
            if (validateCSV(files[0])) {
                fileInput.files = files;
                updateFileNameDisplay(files[0].name);
            } else {
                alert('Please upload a valid CSV file.');
            }
        }
    }

    // Handle file selection
    function handleFileSelect(event) {
        const file = event.target.files[0];
        if (file) {
            if (validateCSV(file)) {
                updateFileNameDisplay(file.name);
            } else {
                alert('Please upload a valid CSV file.');
                fileInput.value = "";
            }
        }
    }

    // Validate CSV file
    function validateCSV(file) {
        const allowedExtension = /\.csv$/i;
        return allowedExtension.test(file.name);
    }

    // Update file name display
    function updateFileNameDisplay(fileName) {
        fileNameDisplay.style.display = 'block';
        fileNameDisplay.textContent = `Selected file: ${fileName}`;
    }

    // Validate file upload
    function validateFileUpload() {
        if (!fileInput.files.length) {
            alert('Please select a file before uploading.');
            return false;
        }
        const file = fileInput.files[0];
        if (!validateCSV(file)) {
            alert('Please upload a valid CSV file.');
            return false;
        }
        return true;
    }

    // Trigger file input on click
    dropZone.addEventListener('click', () => fileInput.click());
</script>

</body><!-- End of .page_wrapper -->
</html>
