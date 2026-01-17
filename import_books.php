<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    require 'vendor/autoload.php'; // Load PhpSpreadsheet

    use phpOffice\phpspreadsheet\IOFactory;
    use phpOffice\phpspreadsheet\Spreadsheet;

   
    $msg="";
    if(isset($_POST['register'])){
        $accession_number=mysqli_real_escape_string($conn,$_POST['accession_number']);
        $title=mysqli_real_escape_string($conn,$_POST['title']);
        $author=mysqli_real_escape_string($conn,$_POST['author']);
        $subject=mysqli_real_escape_string($conn,$_POST['subject']);
        $publisher=mysqli_real_escape_string($conn,$_POST['publisher']);
        $edition=mysqli_real_escape_string($conn,$_POST['edition']);
        $year=mysqli_real_escape_string($conn,$_POST['year']);
        $pages=mysqli_real_escape_string($conn,$_POST['pages']);
        $vol=mysqli_real_escape_string($conn,$_POST['vol']);
        $source=mysqli_real_escape_string($conn,$_POST['source']);
        $bill_no=mysqli_real_escape_string($conn,$_POST['bill_no']);
        $cost=mysqli_real_escape_string($conn,$_POST['cost']);
        $class=mysqli_real_escape_string($conn,$_POST['class']);
        $book_number=mysqli_real_escape_string($conn,$_POST['book_number']);
        $withdrawal_number=mysqli_real_escape_string($conn,$_POST['withdrawal_number']);
        $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
        $location=mysqli_real_escape_string($conn,$_POST['location']);
        $topic=mysqli_real_escape_string($conn,$_POST['topic']);
        $isbn=mysqli_real_escape_string($conn,$_POST['isbn']);
        $barcode=mysqli_real_escape_string($conn,$_POST['barcode']);
        $status="Available";
        $sql="INSERT INTO `books`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `topic`, `isbn`, `barcode`,`status`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$topic','$isbn','$barcode','$status')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg = '<div class="alert alert-success">Book Inserted Successfully</div>';
        }else{
            $msg = '<div class="alert alert-danger">Book Not Inserted</div>';    
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
    <style>
        .school_logo{
        width:50px;
    }
    </style>
</head>
<body>
	<div class="wrapper">
		<!-- Sidebar -->
		<?php include_once('include/sidebar.php'); ?>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="main-header">
				<div class="main-header-logo">
					<!-- Logo Header -->
					<?php include_once('include/logo_header.php'); ?>
					<!-- End Logo Header -->
				</div>
				<!-- Navbar Header -->
				<?php include_once('include/topbar.php'); ?>
				<!-- End Navbar -->
			</div>
			
			<div class="container">
				<div class="page-inner">
					<div class="page-header">
						<h3 class="fw-bold mb-3">Import Books</h3>
						<ul class="breadcrumbs mb-3">
							<li class="nav-home">
								<a href="#">
									<i class="icon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Books</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Import Books</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<div class="card-title">Form Elements</div>
								</div> -->
                  				<div class="card-body">
                                	<div id="msg"><?php echo $msg; ?></div>
                                	<form id="uploadForm" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
										<input type="hidden" name="admin_name" value="<?php echo $name; ?>">
										<div class="form-group">
											<label>Select a file:</label>
											<input type="file" name="import_file" id="import_file">    
										</div>
										<div class="form-group">
											<input type="radio" name="upload_type" value="new" checked> Upload as New Record</br>
											<input type="radio" name="upload_type" value="existing"> Upload as Existing Record
										</div>
										<button type="submit" name="import_btn" class="btn btn-info btn-user btn-block">Import</button>
										<hr>
										<a href="resources/book_sample.xlsx" download>Click Here to Download Sample Excel File</a>
            						</form>
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>

	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
	 <script>
        $(document).ready(function() {
            $("#uploadForm").on('submit', function(e){
                e.preventDefault();
                var formData = new FormData(this);
                
                $.ajax({
                    url: "ajax/import_book.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response){
                        $("#msg").html(response);
                    }
                });
            });
        });
               
    </script>



</body>
</html>