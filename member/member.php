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
        #example_filter{
            float: right;
            margin-top: -82px;
        }
    </style>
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
                                <h4 class="text-center mt-3">Members</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <div class="" style="float:right;">
                                    <!-- <a href="import_members.php" name="import" class="btn btn-primary"><i class="fas fa-file-import"></i> Import Member </a>
                                    <a href="export_members.php" download name="export" class="btn btn-primary"><i class="fas fa-file-export"></i> Export Member </a> -->
                                    <a href="add_member.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Member</a>
                                </div>

                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>S.NO.</th>
                                                <th>Member ID</th>
                                                <th>Name</th>
                                                <th>Course</th>
                                                <th>Action</th>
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
    <script>
        function datatable(){
            var table = $('#example').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/members.php",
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
            $(document).on('click','#delete', function(){
                var id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Member?"))
                {
                    $.ajax({
                        url:"ajax/delete_member.php",
                        method:"POST",
                        data:{id:id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                            //console.log(data);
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