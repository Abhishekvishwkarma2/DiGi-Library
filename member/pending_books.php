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
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="card shadow mb-4 mt-2" style="width:100% !important">
                            <div class="card-header py-3">
                                <h4 class="text-center mt-3">Pending Books</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <!-- <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                        <div class="form-group form-inline row">    
                                            <select class="col-md-4 form-control"  name="status" id="status">
                                            <option label="Status"></option>
                                            <option value="Issued">Issued</option>
                                            <option value="Available">Available</option>
                                            </select>
                                        </div>
                                        <button name="filter" class="btn btn-info btn-user btn-block" id="filter">Filter</button>
                                    </form> -->
                                    <div class="form-group form-inline row">    
                                            <input class="col-md-3 form-control" type="date" id="start_date" name="start_date">
                                            <input class="col-md-3 form-control"  type="date" id="end_date" name="end_date">
                                            <input class="col-md-3 form-control"  type="text" id="member_id" name="member_id" placeholder="Search By Member ID">

                                            <!-- <a href="export_book_return" download>Export</a> -->
                                        </div>
                                        <button name="filter" class="btn btn-info btn-user btn-block" id="filter">Filter</button>

                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>S.NO.</th>
                                                <th>Accession Number</th>
                                                <th>Member ID</th>
                                                <th>Book Issue Date</th>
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
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<!-- JSZip and pdfmake for Excel/PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        function datatable(){
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            var member_id = $('#member_id').val();
            var status = $('#status').val();
            var table = $('#example').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/pending_books.php",
                    type: "POST",
                    data: {
                        start_date: start_date,
                        end_date: end_date,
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
                   //   "text":'<button class="btn"><i class="fa fa-file-excel-o" style="color: green;"></i>  Excel</button>',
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