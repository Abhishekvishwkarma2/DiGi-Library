<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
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
						<h3 class="fw-bold mb-3">Book Return register</h3>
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
								<a href="#">Book Return register</a>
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
                                <div class="form-group form-inline row g-2 align-items-center mb-3">   
                                    <div class="col-md-3">
                                         <input class="form-control" type="date" id="start_date" name="start_date">
                                    </div> 
                                    <div class="col-md-3">
                                        <input class="form-control"  type="date" id="end_date" name="end_date">
                                    </div> 
                                    <div class="col-md-3">
                                        <select class="form-control" id="status">
                                                <option value="">All</option>
                                                <option value="Issued">Issued</option>
                                                <option value="Available">Return</option>
                                            </select>
                                    </div> 
                                    <div class="col-md-3">
                                        <input class="form-control"  type="text" id="member_id" name="member_id" placeholder="Search By Member ID">
                                    </div> 
    
                                        </div>
                                        <button name="filter" class="btn btn-info btn-user btn-block" id="filter">Filter</button>

                                <div class="table-responsive mt-3">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>S.NO.</th>
                                                <th>Book ID</th>
                                                <th>Acc No</th>
                                                <th>Member ID</th>
                                                <th>Member Name</th>
                                                <th>Book Issue Date</th>
                                                <th>Book Return Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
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
	 <script>
     
        function datatable(){
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var status = $('#status').val();
            var member_id = $('#member_id').val();
            var table = $('#example').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/book_return_register.php",
                    type: "POST",
                    data: {
                        start_date: start_date,
                        end_date: end_date,
                        status: status,
                        member_id: member_id
                    }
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
                dom: '<"d-flex justify-content-between align-items-center mb-3"<"d-flex align-items-center"lB>f>tip',
                retrieve: true,
                buttons: [
                {
                    "extend":'excel',
                    // "text":'<button class="btn btn-success"><i class="fa fa-file-excel-o"></i>  Excel</button>',
                    "titleAttr": 'Excel',
                    
                },                  
                ],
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
            $('#filter').click(function(e){
                e.preventDefault();
                $('#example').DataTable().destroy();
                datatable();
            });
           
        });
    </script>
</body>
</html>