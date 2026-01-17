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
						<h3 class="fw-bold mb-3">Books</h3>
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
											<div class="row mb-3">
												<div class="col-md-12 ms-md-auto py-2 py-md-0" style="float:right;">
													<?php
                                        				if($role!="subadmin"){
                                    				?>
													<a href="rejected_books.php" name="rejected_books" class="btn btn-primary"><i class="fas fa-times"></i> Show Rejected Books</a>
													<a href="import_books.php" name="import" class="btn btn-primary"><i class="fas fa-file-import"></i> Import as Excel </a>
													<a href="export.php" download name="export" class="btn btn-primary"><i class="fas fa-file-export"></i> Export as Excel </a>
													<?php } ?>
													<a href="add_book.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Books</a>
												</div>
											</div>
											<div class="table-responsive">
												<table class="table table-bordered display nowrap" id="salaryTable" class="display">
													<thead>
														<tr class="bg-dark text-white">
															<th>S.NO.</th>
															<th>ID</th>
															<th>Acc No</th>
															<th>Title</th>
															<th>Author</th>
															<th style="width:210px !important">Action</th>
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
     
        function datatable(){
            var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/books.php",
                    type: "POST",
                },
                "order": [[ 0, "desc" ]], //or asc 
                "columnDefs":[
                    {
                        "targets":[0,1,2,3],
                        "orderable":false, //true sorting enable
                         searchPanes: {
                    header: 'Length of Life'
                },
                    },
                ],
                "pageLength": 10,
                "lengthMenu": [ [10, 25, 50,100, 20000], [10, 25, 50,100, "All"] ],
                "oLanguage": {
                "sSearch": "Search",
            },
                dom: 'Blfrtip',
                retrieve: true,
            });

            }
        $(document).ready(function() {
            datatable();
            $(document).on('click','#delete', function(){
                var id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Book?"))
                {
                    $.ajax({
                        url:"ajax/delete_book.php",
                        method:"POST",
                        data:{id:id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                            alert(data.status);
                            dataTable.ajax.reload(null, true);
                        }
                    });
                }
                else{
                    return false;
                }
            });
           
        });
    </script>
</body>
</html>