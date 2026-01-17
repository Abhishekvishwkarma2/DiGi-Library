<?php
    include_once('include/config.php');
    require 'vendor/autoload.php'; // Load Composer packages
    session_start();
    include_once('login_check.php');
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
        $sql="INSERT INTO `books`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `topic`, `isbn`, `barcode`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$topic','$isbn','$barcode')";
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
						<h3 class="fw-bold mb-3">View Book</h3>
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
								<a href="#">View Book</a>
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
                                    <?php echo $msg; ?>
                                    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                        <?php
                                            $id=$_REQUEST['id'];
                                            $sql="SELECT * FROM `books` WHERE `id`='$id'";
                                            $query=mysqli_query($conn,$sql);
                                            $row=mysqli_fetch_assoc($query);
                                        ?>
                                        <div class="form-group">
                                            <label>Accession Number</label>
                                            <input type="text" class="form-control" name="accession_number" id="accession_number" value="<?php echo $row['accession_number']; ?>" placeholder="Enter Accession Number" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Barcode</label>
                                            <input type="text" class="form-control" name="barcode" id="barcode" value="<?php echo $row['barcode']; ?>" placeholder="Enter Barcode Number" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" class="form-control" name="title" id="title" value="<?php echo $row['title']; ?>" placeholder="Enter Title" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Author</label>
                                            <input type="text" class="form-control" name="author" id="author" value="<?php echo $row['author']; ?>" placeholder="Enter Author" readonly>  
                                        </div>
                                        <div class="form-group">
                                            <label>Subject</label>
                                            <input type="text" class="form-control" name="subject" id="subject" value="<?php echo $row['subject']; ?>" placeholder="Enter Subject" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Publisher</label>
                                            <input type="text" class="form-control" name="publisher" id="publisher" value="<?php echo $row['publisher']; ?>" placeholder="Enter Publisher" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Edition</label>
                                            <input type="text" class="form-control" name="edition" id="edition" value="<?php echo $row['edition']; ?>" placeholder="Enter Edition" readonly>  
                                        </div>
                                        <div class="form-group">
                                            <label>Year</label>
                                            <input type="text" class="form-control" name="year" id="year" value="<?php echo $row['year']; ?>" placeholder="Enter Year" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Pages</label>
                                            <input type="text" class="form-control" name="pages" id="pages" value="<?php echo $row['pages']; ?>" placeholder="Enter No of pages" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Vol</label>
                                            <input type="text" class="form-control" name="vol" id="vol" value="<?php echo $row['vol']; ?>" placeholder="Enter Vol" readonly>  
                                        </div>
                                        <div class="form-group">
                                            <label>Source</label>
                                            <input type="text" class="form-control" name="source" id="source" value="<?php echo $row['source']; ?>" placeholder="Enter Source" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Bill no.</label>
                                            <input type="text" class="form-control" name="bill_no" id="bill_no" value="<?php echo $row['bill_no']; ?>" placeholder="Enter Bill Number" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Cost</label>
                                            <input type="text" class="form-control" name="cost" id="cost" value="<?php echo $row['cost']; ?>" placeholder="Enter Cost" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Class</label>
                                            <input type="text" class="form-control" name="class" id="class" value="<?php echo $row['class']; ?>" placeholder="Enter Class" readonly> 
                                        </div>
                                        <div class="form-group">
                                            <label>Book No.</label>
                                            <input type="text" class="form-control" name="book_number" id="book_number" value="<?php echo $row['book_number']; ?>" placeholder="Enter Book Number" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Withdrawal Number</label>
                                            <input type="text" class="form-control" name="withdrawal_number" id="withdrawal_number" value="<?php echo $row['withdrawal_number']; ?>" placeholder="Enter Withdrawal Number" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Remarks</label>
                                            <textarea class="form-control" name="remarks" id="remarks" readonly><?php echo $row['remarks']; ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Location</label>
                                            <input type="text" class="form-control" name="location" id="location" value="<?php echo $row['location']; ?>" placeholder="Enter Location" readonly>    
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>Rack</label>
                                                <input type="text" class="form-control" name="rack" id="rack" value="<?php echo $row['rack']; ?>" placeholder="Enter Rack Number" readonly>    
                                            </div>    
                                            <div class="form-group col-md-6">
                                                <label>Shelf</label>
                                                <input type="text" class="form-control" name="shelf" id="shelf" value="<?php echo $row['shelf']; ?>" placeholder="Enter Shelf Number" readonly>    
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Topic</label>
                                            <input type="text" class="form-control" name="topic" id="topic" value="<?php echo $row['topic']; ?>" placeholder="Enter Topic" readonly>  
                                            <ul id="authoresult"></ul>  
                                        </div>
                                        <div class="form-group">
                                            <label>ISBN</label>
                                            <input type="text" class="form-control" name="isbn" id="isbn" value="<?php echo $row['isbn']; ?>" placeholder="Enter ISBN" readonly>    
                                        </div>
                                        <div class="form-group">
                                            <label>Book Physical Status</label>
                                            <input type="text" class="form-control" name="physical_status" id="physical_status" value="<?php echo $row['physical_status']; ?>" readonly>    
                                        </div>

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
</body>
</html>