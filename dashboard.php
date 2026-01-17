<?php
    include_once('include/config.php');
    //include_once('login_check.php');
    session_start();
    include_once('login_check.php');

    $query_books = mysqli_query($conn,"SELECT COUNT(`accession_number`) AS books FROM `books`");
    $row_books = mysqli_fetch_assoc($query_books);
    $books = $row_books['books'];

    $query_issue = mysqli_query($conn,"SELECT COUNT(`book_issue_date`) AS issue FROM `books_transaction` WHERE `book_return_date` IS NULL");
    $row_issue = mysqli_fetch_assoc($query_issue);
    $issue = $row_issue['issue'];

    $query_receive = mysqli_query($conn,"SELECT COUNT(`book_issue_date`) AS receive FROM `books_transaction` WHERE `book_return_date` IS NOT NULL");
    $row_receive = mysqli_fetch_assoc($query_receive);
    $receive = $row_receive['receive'];

    $query_member = mysqli_query($conn,"SELECT COUNT(`name`) AS member FROM `member` WHERE 1");
    $row_member = mysqli_fetch_assoc($query_member);
    $member = $row_member['member'];

    $query_author = mysqli_query($conn,"SELECT DISTINCT author FROM books");
    $count_author  =mysqli_num_rows($query_author);
    $row_author = mysqli_fetch_assoc($query_author);

    $query_title = mysqli_query($conn,"SELECT DISTINCT title FROM books");
    $count_title  =mysqli_num_rows($query_title);
    $row_title = mysqli_fetch_assoc($query_title);

    $query_subject = mysqli_query($conn,"SELECT DISTINCT subject FROM books");
    $count_subject  =mysqli_num_rows($query_subject);
    $row_subject = mysqli_fetch_assoc($query_subject);

    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `role` FROM `admin` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $role=$row['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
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
					<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
						<div>
							<h3 class="fw-bold mb-3">Dashboard</h3>
							<!-- <h6 class="op-7 mb-2">Free Bootstrap 5 Admin Dashboard</h6> -->
						</div>
						<!-- <div class="ms-md-auto py-2 py-md-0">
							<a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
							<a href="#" class="btn btn-primary btn-round">Add Customer</a>
						</div> -->
					</div>
					<div class="row">
						
					 <div class="col-xl-4 col-md-4 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <a href="books.php">Books</a></div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $books; ?></div>
                                        </div>
                                      
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Issue Books -->
                        <div class="col-xl-4 col-md-4 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            <a href="book_return_register.php">Issue Book</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $issue; ?></div>
                                        </div>
                              
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Member-->
                        <?php
                            if($role == "admin"){
                        ?>
                        <div class="col-xl-4 col-md-4 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            <a href="member.php">Member</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $member; ?></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                                 <!-- Author -->
                                 <div class="col-xl-4 col-md-4 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <a href="books.php">Author</a></div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $count_author; ?></div>
                                        </div>
                                      
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="col-xl-4 col-md-4 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            <a href="books.php">Title</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $count_title; ?></div>
                                        </div>
                              
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Subject-->
                        <div class="col-xl-4 col-md-4 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            <a href="books.php">Subject</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $count_subject; ?></div>
                                        </div>

                                    </div>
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
	<!-- Chart JS -->
	<script src="assets/js/plugin/chart.js/chart.min.js"></script>
		<!-- Chart Circle -->
	<script src="assets/js/plugin/chart-circle/circles.min.js"></script>

</body>
</html>