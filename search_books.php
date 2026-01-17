<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    $user_id=$_SESSION['id'];
    $query_role=mysqli_query($conn,"SELECT `role` FROM `admin` WHERE `id`='$user_id'");
    $row_role=mysqli_fetch_assoc($query_role);
    $role=$row_role['role'];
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
						<h3 class="fw-bold mb-3">Search Books</h3>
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
								<a href="#">Search Books</a>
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
                            			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
											<div class="row g-2 align-items-center mb-3">

    <div class="col-md-3">
        <select class="form-control" id="search_by">
            <option value="">Search Books</option>
            <option value="author">Author</option>
            <option value="title">Title</option>
            <option value="subject">Subject</option>
            <option value="rack">Rack</option>
            <option value="shelf">Shelf</option>
            <option value="topic">Topic</option>
            <option value="accession_number">Accession Number</option>
        </select>
    </div>

    <div class="col-md-4">
        <input type="text" id="search_value" name="search_value"
               class="form-control" placeholder="Search Value">
    </div>

    <div class="col-md-2">
        <button type="button" id="filter" class="btn btn-info w-100">
            SHOW
        </button>
    </div>

</div>

											<div class="table-responsive">
												<table class="table table-bordered display nowrap" id="salaryTable" class="display">
													<thead>
                                            <tr class="bg-dark text-white">
                                                <th>S.NO.</th>
                                                <th>ID</th>
                                                <th>Acc No</th>
                                                <th>Author</th>
                                                <th>Title</th>
                                                <th>Subject</th>
                                                <th>Rack</th>
                                                <th>Shelf</th>
                                                <th>Topic</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
												</table>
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
	<script>
     function datatable() {
    var search_by = $('#search_by').val();
    var search_value = $('#search_value').val();

    $('#salaryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "ajax/search_books.php",
            type: "POST",
            data: {
                search_by: search_by,
                search_value: search_value
            }
        },
        pageLength: 10,
        order: [[0, "desc"]],
        destroy: true
    });
}

$(document).ready(function () {
    //datatable(); // initial load

    $('#filter').click(function (e) {
        e.preventDefault();
        datatable();
    });
});
</script>

</body>
</html>