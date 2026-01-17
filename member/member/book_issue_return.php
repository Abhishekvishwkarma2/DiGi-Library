<?php 
    include_once('include/config.php');
    session_start();
    $id=$_SESSION['id'];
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
                                <h4 class="text-center mt-3">Book Issue/Return Log</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <div class="table-responsive">
                                    <table id="example" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr class="bg-dark text-white">
                                                <th>S.NO.</th>
                                                <th>Accession Number</th>
                                                <th>Issue Date</th>
                                                <th>Return Date</th>
                                                <th>Difference Days</th>
                                                <!-- <th>Fine/Day</th> -->
                                                <th>Fine</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        //$member_id=$row['id'];
                                        $query_fine=mysqli_query($conn,"SELECT * FROM `member` INNER JOIN group_fine_master ON group_fine_master.group_name = member.group_name WHERE member.id='$id'");
                                        $row_fine=mysqli_fetch_assoc($query_fine);
                                        $allowed_days=$row_fine['days_allowed'];
                                        $fine_per_day=$row_fine['fine_per_day'];
//                                         echo $sql="SELECT 
//     accession_number,
//     book_issue_date,
//     book_return_date,
//     DATEDIFF(CURDATE(), book_issue_date) AS date_difference,
    
//     CASE 
//         WHEN DATEDIFF(CURDATE(), book_issue_date) > $allowed_days 
//         THEN (DATEDIFF(CURDATE(), book_issue_date) - $allowed_days)
//         ELSE 0 
//     END AS overdue_days,

//     CASE 
//         WHEN DATEDIFF(CURDATE(), book_issue_date) > $allowed_days 
//         THEN (DATEDIFF(CURDATE(), book_issue_date) - $allowed_days) * $fine_per_day
//         ELSE 0 
//     END AS fine

// FROM `books_transaction` WHERE `book_return_date` IS NULL;
// ";
                                        $sql="SELECT * FROM `books_transaction` WHERE `member_id`='$id'";
                                        $query=mysqli_query($conn,$sql);
                                        $i=1;
                                            while($row=mysqli_fetch_assoc($query)){
                                                
                                        ?>
                                        <tr>
                                            <th><?php echo $i; ?></th>
                                            <th><?php echo $row['accession_number']; ?></th>
                                            <th><?php echo $row['book_issue_date']; ?></th>
                                            <th><?php echo $row['book_return_date']; ?></th>
                                            <th><?php echo $row['extra_days']; ?></th>
                                            <!-- <th><?php echo $fine_per_day; ?></th> -->
                                            <th><?php echo $row['fine']; ?></th>
                                        </tr>
                                        <?php
                                        $i++;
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

</body>

</html>