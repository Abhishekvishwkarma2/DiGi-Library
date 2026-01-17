<?php
    include_once('include/config.php');
    session_start();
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
                                <h4 class="text-center mt-3">Books</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <div class="" style="float:right;">
                                    <a href="import_books.php" name="import" class="btn btn-primary"><i class="fas fa-file-import"></i> Import as Excel </a>
                                    <a href="export.php" download name="export" class="btn btn-primary"><i class="fas fa-file-export"></i> Export as Excel </a>
                                    <a href="add_book.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Books</a>
                                </div>

                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>S.NO.</th>
                                                <th>Accession Number</th>
                                                <th>Barcode</th>
                                                <th>Subject</th>
                                                <th>title</th>
                                                <th>Author</th>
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
      <!-- Import Books Modal -->
    <div class="modal" id="addbooks">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Add Books</h4>
            <!-- <button type="button" class="btn-close" data-dismiss="modal">X</button> -->
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="form-group">
                    <label>Accession Number <span class="text text-danger">*</span></label>
                    <input type="text" class="form-control" name="accession_number" id="accession_number" placeholder="Enter Accession Number" required>    
                </div>
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" name="barcode" id="barcode" placeholder="Enter Barcode Number">    
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title">    
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" class="form-control" name="author" id="author" placeholder="Enter Author">  
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter Subject" required>    
                </div>
                <div class="form-group">
                    <label>Publisher</label>
                    <input type="text" class="form-control" name="publisher" id="publisher" placeholder="Enter Publisher">    
                </div>
                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" class="form-control" name="edition" id="edition" placeholder="Enter Edition">  
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="text" class="form-control" name="year" id="year" placeholder="Enter Year">    
                </div>
                <div class="form-group">
                    <label>Pages</label>
                    <input type="text" class="form-control" name="pages" id="pages" placeholder="Enter No of pages">    
                </div>
                <div class="form-group">
                    <label>Vol</label>
                    <input type="text" class="form-control" name="vol" id="vol" placeholder="Enter Vol">  
                </div>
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
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks"></textarea>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Enter Location">    
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" class="form-control" name="topic" id="topic" placeholder="Enter Topic">  
                    <ul id="authoresult"></ul>  
                </div>
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" class="form-control" name="isbn" id="isbn" placeholder="Enter ISBN">    
                </div>
                
                
                <button name="register" class="btn btn-info btn-user btn-block">Register</button>
            </form>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

        </div>
    </div>
    </div>
    <!-- Add Books Modal -->
    <div class="modal" id="addbooks">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Add Books</h4>
            <!-- <button type="button" class="btn-close" data-dismiss="modal">X</button> -->
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="form-group">
                    <label>Accession Number <span class="text text-danger">*</span></label>
                    <input type="text" class="form-control" name="accession_number" id="accession_number" placeholder="Enter Accession Number" required>    
                </div>
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" name="barcode" id="barcode" placeholder="Enter Barcode Number">    
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title">    
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" class="form-control" name="author" id="author" placeholder="Enter Author">  
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter Subject" required>    
                </div>
                <div class="form-group">
                    <label>Publisher</label>
                    <input type="text" class="form-control" name="publisher" id="publisher" placeholder="Enter Publisher">    
                </div>
                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" class="form-control" name="edition" id="edition" placeholder="Enter Edition">  
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="text" class="form-control" name="year" id="year" placeholder="Enter Year">    
                </div>
                <div class="form-group">
                    <label>Pages</label>
                    <input type="text" class="form-control" name="pages" id="pages" placeholder="Enter No of pages">    
                </div>
                <div class="form-group">
                    <label>Vol</label>
                    <input type="text" class="form-control" name="vol" id="vol" placeholder="Enter Vol">  
                </div>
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
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks"></textarea>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Enter Location">    
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" class="form-control" name="topic" id="topic" placeholder="Enter Topic">  
                    <ul id="authoresult"></ul>  
                </div>
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" class="form-control" name="isbn" id="isbn" placeholder="Enter ISBN">    
                </div>
                
                
                <button name="register" class="btn btn-info btn-user btn-block">Register</button>
            </form>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>

        </div>
    </div>
    </div>
    <!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                <div class="form-group">
                    <label>Accession Number <span class="text text-danger">*</span></label>
                    <input type="text" class="form-control" name="accession_number" id="accession_number" placeholder="Enter Accession Number" required>    
                </div>
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" name="barcode" id="barcode" placeholder="Enter Barcode Number">    
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title">    
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" class="form-control" name="author" id="author" placeholder="Enter Author">  
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Enter Subject" required>    
                </div>
                <div class="form-group">
                    <label>Publisher</label>
                    <input type="text" class="form-control" name="publisher" id="publisher" placeholder="Enter Publisher">    
                </div>
                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" class="form-control" name="edition" id="edition" placeholder="Enter Edition">  
                </div>
                <div class="form-group">
                    <label>Year</label>
                    <input type="text" class="form-control" name="year" id="year" placeholder="Enter Year">    
                </div>
                <div class="form-group">
                    <label>Pages</label>
                    <input type="text" class="form-control" name="pages" id="pages" placeholder="Enter No of pages">    
                </div>
                <div class="form-group">
                    <label>Vol</label>
                    <input type="text" class="form-control" name="vol" id="vol" placeholder="Enter Vol">  
                </div>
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
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks"></textarea>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Enter Location">    
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" class="form-control" name="topic" id="topic" placeholder="Enter Topic">  
                    <ul id="authoresult"></ul>  
                </div>
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" class="form-control" name="isbn" id="isbn" placeholder="Enter ISBN">    
                </div>
                
                
                <button name="register" class="btn btn-info btn-user btn-block">Register</button>
            </form>
            </div>
        </div>
    </div>
</div>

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
                if(confirm("Are you sure want to delete this user?"))
                {
                    $.ajax({
                        url:"ajax/delete_book.php",
                        method:"POST",
                        data:{id:id},
                        success:function(data)
                        {
                            dataTable.ajax.reload();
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