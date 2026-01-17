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
						<h3 class="fw-bold mb-3">Book Added by Me</h3>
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
								<a href="#">Book Added by Me</a>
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
                                  <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                <?php echo $msg; ?>
                                <div class="">
                                    <?php
                                        if($role=="admin"){
                                    ?>
                                    <select name="user" id="user" class="form-control">
                                        <option label="All"></option>
                                        <?php
                                            $query=mysqli_query($conn,"SELECT DISTINCT(`created_by`) FROM `books` WHERE 1");
                                            while($row=mysqli_fetch_assoc($query)){
                                        ?>
                                        <option value="<?php echo $row['created_by']; ?>"><?php echo $row['created_by']; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                    <button name="show" class="btn btn-primary btn-block mt-1" id="show">Show</button>
                                    <?php } ?>
                                </div>

                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered display" style="width:100%">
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
            var user = $('#user').val();
            var table = $('#example').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/books_added_by_me.php",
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
                // buttons: [
                // {
                //     "extend":'excel',
                //     "text":'<button class="btn"><i class="fa fa-file-excel-o" style="color: green;"></i>  Excel</button>',
                //     "titleAttr": 'Excel',
                    
                // },                  
                // ],
                //"sortable":false,
                //"searchable":true,
                // "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                //     if(aData[7]==1){
                //         $('td', nRow).addClass("bg-success");
                //         $('td:eq(7)',nRow).html("Approved");
                //     }
                //     else if(aData[7]==0){
                //         $('td', nRow).addClass("bg-danger");  
                //         $('td:eq(7)',nRow).html("Not Approved");
                //     }
                //     else if(aData[7]==2){
                //         $('td', nRow).addClass("bg-warning");
                //         $('td:eq(7)',nRow).html("Pending");
                //     }
                //     else if(aData[7]==3){
                //         $('td', nRow).addClass("bg-info");   
                //         $('td:eq(7)',nRow).html("Auto Approval");
                //     }
                // },
            });

            }
        $(document).ready(function() {
            datatable();
            $('#show').click(function(e){
        e.preventDefault();
        $('#example').DataTable().destroy();
        datatable();
    });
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