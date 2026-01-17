<?php
    include_once('include/config.php');
    session_start();
    $msg="";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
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
                                <h4 class="text-center mt-3">Books Issue</h4>
                            </div>
                            <div class="card-body">
                                <div id="msg"><?php echo $msg; ?></div>
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                            <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                                            <div class="form-group">
                                                <label>Member ID</label>
                                                <input type="text" class="form-control" name="member_id" id="member_id" placeholder="Enter Member ID">    
                                            </div>
                                            <div class="form-group">
                                                <label>Name</label>
                                                <input type="text" class="form-control" name="name" id="name" placeholder="Enter Barcode Number">    
                                            </div>
                                            <div class="form-group">
                                                <label>Username</label>
                                                <input type="text" class="form-control" name="username" id="username" placeholder="Enter Title">    
                                            </div>
                                            <div class="form-group">
                                                <label>Contact number</label>
                                                <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Enter Barcode Number">    
                                            </div>
                                            <button name="book_issue" id="book_issue" class="btn btn-info btn-user btn-block">Book Issue</button>
                                        </form>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <h6>List of Books</h6> 
                                        <table id="example" class="table table-bordered display" style="width:100%">
                                            <thead>
                                                <tr class="bg-dark text-white">
                                                    <th></th>
                                                    <th>Accession Number</th>
                                                    <th>Title</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $query=mysqli_query($conn,"SELECT * FROM `books` WHERE 1");
                                                    while($row=mysqli_fetch_assoc($query)){
                                                ?>
                                                <tr>
                                                    <td><input type='checkbox' name='books[]' value='<?php echo $row['accession_number']; ?>'></td>
                                                    <td><?php echo $row['accession_number']; ?></td>
                                                    <td><?php echo $row['title']; ?></td>
                                                    <td><?php echo $row['status']; ?></td>
                                                </tr>
                                                <?php
                                                    }
                                                ?>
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
        $(document).ready(function() {
            $('#example').DataTable();
            $('#card_number').blur(function() {
                // if (event.which === 9 || event.which === 13) {  // Tab (9) or Enter (13)
   
                    let card_number = $(this).val();
                    $.ajax({
                        url: 'ajax/fetch_member.php',
                        type: 'POST',
                        data: { card_number: card_number },
                        dataType: 'json',
                        success: function(data) {
                                $('#name').val(data.name);
                                $('#username').val(data.username);
                                $('#contact_number').val(data.contact1);
                        }
                    });
            });
            $("#book_issue").click(function(){
        var member_id = $("#member_id").val();
        var selectedBooks = $("input[name='books[]']:checked").map(function(){
            return $(this).val();
        }).get();

        if(member_id === "") {
            alert("Please select a member.");
            return;
        }
        if(selectedBooks.length === 0) {
            alert("Please select at least one book.");
            return;
        }

        $.ajax({
            url: "ajax/issue_books.php",
            type: "POST",
            data: { member_id: member_id, books: selectedBooks },
            success: function(response) {
                // alert(response);
                // location.reload();
                $('#msg').html(response);
            }
        });
    });
        });
    </script>
</body>

</html>