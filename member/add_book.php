<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');

    $msg="";
    if(isset($_POST['register'])){
        echo "<script>  
        if(confirm('Do you want to proceed ?')){
    </script>";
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
        //$remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
        $location=mysqli_real_escape_string($conn,$_POST['location']);
        $rack=mysqli_real_escape_string($conn,$_POST['rack']);
        $shelf=mysqli_real_escape_string($conn,$_POST['shelf']);
        $topic=mysqli_real_escape_string($conn,$_POST['topic']);
        $isbn=mysqli_real_escape_string($conn,$_POST['isbn']);
        $barcode=mysqli_real_escape_string($conn,$_POST['barcode']);
        $physical_status=mysqli_real_escape_string($conn,$_POST['physical_status']);
        $status="Available";

        $id=$_SESSION['id'];
        $query_username=mysqli_query($conn,"SELECT `name` FROM admin WHERE `id`='$id'");
        $row_username=mysqli_fetch_assoc($query_username);
        $name=$row_username['name'];


        $remarks="Books Inserted by ". $name;
        $sql="INSERT INTO `books`(`accession_number`, `title`, `author`, `subject`, `publisher`, `edition`, `year`, `pages`, `vol`, `source`, `bill_no`, `cost`, `class`, `book_number`, `withdrawal_number`, `remarks`, `location`, `rack`, `shelf`, `topic`, `isbn`, `barcode`,`status`,`physical_status`,`created_by`) VALUES ('$accession_number','$title','$author','$subject','$publisher','$edition','$year','$pages','$vol','$source','$bill_no','$cost','$class','$book_number','$withdrawal_number','$remarks','$location','$rack','$shelf','$topic','$isbn','$barcode','$status','$physical_status','$name')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg = '<div class="alert alert-success">Book Inserted Successfully</div>';
        }else{
            $msg = '<div class="alert alert-danger">Book Not Inserted</div>';    
        }
        echo "<script>  
    }
    </script>";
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
						<h3 class="fw-bold mb-3">Add Book</h3>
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
								<a href="#">Add Book</a>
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
                                <!-- <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-4 bg-primary p-5 text-white text-center">
                                        Last Accession  No. Entered </br>
                                        5813
                                    </div>
                                </div> -->
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Basic Details</h6></div>
                <div class="form-group">
                    <label>Accession Number <span class="text text-danger">*</span><span id="availability_check"></span></label>
                    <input type="text" class="form-control" name="accession_number" id="accession_number" placeholder="Enter Accession Number" required>    
                </div>
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" name="barcode" id="barcode" placeholder="Enter Barcode Number" readonly>    
                </div>
                <div class="form-group">
                    <label>Title</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title" required> 
                    <div id="TitleList"></div>   
                </div>
                <div class="form-group">
                    <label>Author</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="author" id="author" placeholder="Enter Author" required>  
                    <div id="AuthorList"></div>  
                </div>
                <div class="form-group">
                    <label>Publisher</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="publisher" id="publisher" placeholder="Enter Publisher" required>   
                    <div id="PublisherList"></div>   
                </div>
                <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Topic Info</h6></div>
                <div class="form-group">
                    <label>Subject</label><span class="text text-danger">*</span>
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter Subject" required>  
                    <div id="SubjectList"></div>   
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" class="form-control" name="topic" id="topic" placeholder="Enter Topic">  
                    <div id="TopicList"></div> 
                </div>
                <div class="bg-primary" style="padding:5px;"><h6 class="text-white">Edition & Volume</h6></div>
                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" class="form-control" name="edition" id="edition" placeholder="Enter Edition">  
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="text" class="form-control" name="year" id="year" placeholder="Enter Year">    
                </div>
                <div class="form-group">
                    <label>No of Pages</label>
                    <input type="text" class="form-control" name="pages" id="pages" placeholder="Enter No of pages">    
                </div>
                <div class="form-group">
                    <label>Volume</label>
                    <input type="text" class="form-control" name="vol" id="vol" placeholder="Enter Vol">  
                </div>
                <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Book Purchased from Where</h6></div>
                <div class="form-group">
                    <label>Source</label>
                    <input type="text" class="form-control" name="source" id="source" placeholder="Enter Source">    
                </div>
                <div class="form-group">
                    <label>Bill no.</label>
                    <input type="text" class="form-control" name="bill_no" id="bill_no" placeholder="Enter Bill Number">    
                </div>
                <div class="form-group">
                    <label>Cost</label>
                    <input type="text" class="form-control" name="cost" id="cost" placeholder="Enter Cost">    
                </div>
                <div class="form-group">
                    <label>Class</label>
                    <input type="text" class="form-control" name="class" id="class" placeholder="Enter Class"> 
                </div>
                <div class="form-group">
                    <label>Book No.</label>
                    <input type="text" class="form-control" name="book_number" id="book_number" placeholder="Enter Book Number">    
                </div>
                <div class="form-group">
                    <label>Withdrawal Number</label>
                    <input type="text" class="form-control" name="withdrawal_number" id="withdrawal_number" placeholder="Enter Withdrawal Number">    
                </div>
                <!-- <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks"></textarea>
                </div> -->
                <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Help me easily locate this book</h6></div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Enter Location">    
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Rack</label><span class="text text-danger">*</span>
                        <input type="text" class="form-control" name="rack" id="rack" placeholder="Enter Rack Number" required>    
                    </div>
                    <div class="form-group col-md-6">
                        <label>Shelf</label><span class="text text-danger">*</span>
                        <input type="text" class="form-control" name="shelf" id="shelf" placeholder="Enter Shelf Number" required>    
                    </div>
                </div>
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" class="form-control" name="isbn" id="isbn" placeholder="Enter ISBN">    
                </div>
                <div class="form-group">
                    <label>Book Physical Status</label>
                    <select class="form-control" name="physical_status" id="physical_status">
                        <option value="OK">OK</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
                
                
                <button name="register" class="btn btn-info btn-user btn-block">Submit</button>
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
            function updateBarcode() {
      let accession_number = $('#accession_number').val();
      $('#barcode').val(accession_number);
    }

    $('#accession_number').on('input', updateBarcode);

            $("#accession_number").on("keyup", function() {
                var accession_number = $(this).val();

                if (accession_number.length >= 3) { // Only check when the username is at least 3 characters long
                    $.ajax({
                        url: "ajax/check_accession_number.php",
                        type: "POST",
                        data: { accession_number: accession_number },
                        success: function(response) {
                            if (response == 'taken') {
                                $("#availability_check").text("Accession Number is not available.").css("color", "red");
                               
                            } else {
                                $("#availability_check").text("Accession Number is available.").css("color", "green");
                            }
                        }
                    });
                } else {
                    $("#availability_check").text(""); // Clear status if username is less than 3 characters
                }
            });
            //title
            $('#title').keyup(function() {
                let title = $(this).val();
                if (title.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_title.php',
                    method: 'POST',
                    data: {title: title},
                    success: function(data) {
                        $('#TitleList').fadeIn();
                        $('#TitleList').html(data);
                    }
                });
                } else {
                    $('#TitleList').fadeOut();
                }
            });
            $(document).on('click', '.title_suggestion', function() {
                $('#title').val($(this).text());
                $('#TitleList').fadeOut();
            });
             //Author
             $('#author').keyup(function() {
                let author = $(this).val();
                if (author.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_author.php',
                    method: 'POST',
                    data: {author: author},
                    success: function(data) {
                        $('#AuthorList').fadeIn();
                        $('#AuthorList').html(data);
                    }
                });
                } else {
                    $('#AuthorList').fadeOut();
                }
            });
            $(document).on('click', '.author_suggestion', function() {
                $('#author').val($(this).text());
                $('#AuthorList').fadeOut();
            });
             //Publisher
             $('#publisher').keyup(function() {
                let publisher = $(this).val();
                if (publisher.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_publisher.php',
                    method: 'POST',
                    data: {publisher: publisher},
                    success: function(data) {
                        $('#PublisherList').fadeIn();
                        $('#PublisherList').html(data);
                    }
                });
                } else {
                    $('#PublisherList').fadeOut();
                }
            });
            $(document).on('click', '.publisher_suggestion', function() {
                $('#publisher').val($(this).text());
                $('#PublisherList').fadeOut();
            });
             //Subject
             $('#subject').keyup(function() {
                let subject = $(this).val();
                if (subject.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_subject.php',
                    method: 'POST',
                    data: {subject: subject},
                    success: function(data) {
                        $('#SubjectList').fadeIn();
                        $('#SubjectList').html(data);
                    }
                });
                } else {
                    $('#SubjectList').fadeOut();
                }
            });
            $(document).on('click', '.subject_suggestion', function() {
                $('#subject').val($(this).text());
                $('#SubjectList').fadeOut();
            });
             //Topic
             $('#topic').keyup(function() {
                let topic = $(this).val();
                if (topic.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_topic.php',
                    method: 'POST',
                    data: {topic: topic},
                    success: function(data) {
                        $('#TopicList').fadeIn();
                        $('#TopicList').html(data);
                    }
                });
                } else {
                    $('#TopicList').fadeOut();
                }
            });
            $(document).on('click', '.topic_suggestion', function() {
                $('#topic').val($(this).text());
                $('TopicList').fadeOut();
            });
            
        });
               
    </script>
</body>
</html>