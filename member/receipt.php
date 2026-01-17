<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    $id=$_REQUEST['id'];
    $query=mysqli_query($conn,"SELECT books_transaction.*,member.*,books.accession_number AS acc_no FROM `books_transaction` INNER JOIN member ON member.member_id=books_transaction.member_id INNER JOIN books ON books.id=books_transaction.accession_number WHERE `books_transaction`.`id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $member_id=$row['member_id'];
    $member_name=$row['name'];
    $username=$row['username'];
    $contact1=$row['contact1'];
    $course=$row['course'];
    $fine=$row['fine'];
    $extra_days=$row['extra_days'];
    $book_id=$row['accession_number'];
    $acc_no=$row['acc_no'];
    $book_return_date = date('d-m-Y', strtotime($row['book_return_date'])); // assuming it's in Y-m-d format

?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <style>
        
        @media print {
            footer{
                display : none;    
            }
            #hidebuttons{
                display : none;
            }
            #hidealert{
                display : none;
            }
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
                                <h4 class="text-center mt-3">Receipt</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <div class="row p-3" id='receipt_print' style="border:5px solid #1b4e9b;">
                                <div class="col-xs-10 col-sm-10 col-md-10 m-auto d-block" id="jsdc_heading">
                                    <h2 id="jsdc_heading" class="text-center"> DiGi-Library (1.0) | Library Management System</h2>    
                                </div>
                                <div class="col-xs-10 col-sm-10 col-md-10 m-auto d-block text-center" id="jsdc_logo">
                                    <img src="images/sslnt_logo.png" style="width:200px;">
                                    <h4 class="text-center">SSLNT MAHILA MAHAVIDYALA</h4>
                                </div>
                                <div class="col-xs-10 col-sm-10 col-md-10 m-auto d-block text-center">
                                    <h3>Library Fine Receipt</h3>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-12 m-auto d-block">
                                    <div class="row">
                                        <div class="doctor_name">
                                            <p><b>Date : </b><span><?php echo $book_return_date;?></span> &nbsp;&nbsp;<b>Receipt Number : </b><span>1234</span></p>
                                        </div>  
                                    </div>
                                    <div class="row">
                                        <div class="doctor_name">
                                            <p><b>Member ID: </b><span><?php echo $member_id;?></span>&nbsp;&nbsp;<b>Member Name: </b><span><?php echo $member_name;?></span>&nbsp;&nbsp;<b>Contact : </b><span><?php echo $contact1;?></span>&nbsp;&nbsp;<b>Course: </b><span><?php echo $course;?></span></p>
                                        </div>  
                                    </div>
                                    <div class="">
                                        <table class="table">
                                            <thead class="bg-dark text-white">
                                                <th>Description</th>
                                                <th>Amount</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Library Fine ( Total No of Days Extra -   <?php echo $extra_days; ?>   ) for Book Acc No - <?php echo $acc_no; ?> / BOOK ID - <?php echo   $book_id;?>  </td>
                                                    <td id=""><?php echo $fine;?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div id="hidebuttons">
                                            <button id="print" class="btn btn-primary" onclick="printDiv('receipt_print')">Print</button>
                                            <button id="downloadbtn" class="btn btn-primary">Download</button>
                                        </div>
                                    </div>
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
       <!-- Include jsPDF library -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- Include html2canvas library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" integrity="sha512-BNaRQnYJYiPSqHHDb58B0yaPfCu+Wgds8Gp/gU33kqBtgNS4tSPHuGibyoeqMV/TJlSKda6FXzoEyYGjTe+vXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
    document.getElementById('downloadbtn').addEventListener('click', function () {
        const downloadButton = document.getElementById('downloadbtn');
        const printButton = document.getElementById('print');
        const jsdclogo = document.getElementById('jsdc_logo');
        const hidealert = document.getElementById('hidealert');

        // Hide the download button before capturing the ID card
        downloadButton.style.display = 'none';
        printButton.style.display = 'none';
        // hidealert.style.display = 'none';

        const idCard = document.getElementById('receipt_print');

        // Use html2canvas to capture the ID card and download as image
        html2canvas(idCard).then(canvas => {
            const link = document.createElement('a');
            link.href = canvas.toDataURL(); // Convert canvas to image URL
            link.download = 'receipt.png'; // Set the file name for download
            link.click(); // Trigger the download

            downloadButton.style.display = 'inline-block';
            printButton.style.display = 'inline-block';
            jsdclogo.style.display = 'inline-block';
            hidealert.style.display = 'inline-block';
        });
    });


            function printDiv(divName){
			var printContents = document.getElementById(divName).innerHTML;
			var originalContents = document.body.innerHTML;

			document.body.innerHTML = printContents;

			window.print();

			document.body.innerHTML = originalContents;

		}
        $(document).ready(function() {
            function updateBarcode() {
      let accession_number = $('#accession_number').val();
      $('#barcode').val(accession_number);
    }

    $('#accession_number').on('input', updateBarcode);

            $("#accession_number").on("keyup", function() {
                var accession_number = $(this).val();

                if (accession_number.length >= 3) { // Only check when the username is at least 3 characters long
                    $.ajax({
                        url: "ajax/check_accession_number.php",
                        type: "POST",
                        data: { accession_number: accession_number },
                        success: function(response) {
                            if (response == 'taken') {
                                $("#availability_check").text("Accession Number is not available.").css("color", "red");
                               
                            } else {
                                $("#availability_check").text("Accession Number is available.").css("color", "green");
                            }
                        }
                    });
                } else {
                    $("#availability_check").text(""); // Clear status if username is less than 3 characters
                }
            });
            //title
            $('#title').keyup(function() {
                let title = $(this).val();
                if (title.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_title.php',
                    method: 'POST',
                    data: {title: title},
                    success: function(data) {
                        $('#TitleList').fadeIn();
                        $('#TitleList').html(data);
                    }
                });
                } else {
                    $('#TitleList').fadeOut();
                }
            });
            $(document).on('click', '.title_suggestion', function() {
                $('#title').val($(this).text());
                $('#TitleList').fadeOut();
            });
             //Author
             $('#author').keyup(function() {
                let author = $(this).val();
                if (author.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_author.php',
                    method: 'POST',
                    data: {author: author},
                    success: function(data) {
                        $('#AuthorList').fadeIn();
                        $('#AuthorList').html(data);
                    }
                });
                } else {
                    $('#AuthorList').fadeOut();
                }
            });
            $(document).on('click', '.author_suggestion', function() {
                $('#author').val($(this).text());
                $('#AuthorList').fadeOut();
            });
             //Publisher
             $('#publisher').keyup(function() {
                let publisher = $(this).val();
                if (publisher.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_publisher.php',
                    method: 'POST',
                    data: {publisher: publisher},
                    success: function(data) {
                        $('#PublisherList').fadeIn();
                        $('#PublisherList').html(data);
                    }
                });
                } else {
                    $('#PublisherList').fadeOut();
                }
            });
            $(document).on('click', '.publisher_suggestion', function() {
                $('#publisher').val($(this).text());
                $('#PublisherList').fadeOut();
            });
             //Subject
             $('#subject').keyup(function() {
                let subject = $(this).val();
                if (subject.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_subject.php',
                    method: 'POST',
                    data: {subject: subject},
                    success: function(data) {
                        $('#SubjectList').fadeIn();
                        $('#SubjectList').html(data);
                    }
                });
                } else {
                    $('#SubjectList').fadeOut();
                }
            });
            $(document).on('click', '.subject_suggestion', function() {
                $('#subject').val($(this).text());
                $('#SubjectList').fadeOut();
            });
             //Topic
             $('#topic').keyup(function() {
                let topic = $(this).val();
                if (topic.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_topic.php',
                    method: 'POST',
                    data: {topic: topic},
                    success: function(data) {
                        $('#TopicList').fadeIn();
                        $('#TopicList').html(data);
                    }
                });
                } else {
                    $('#TopicList').fadeOut();
                }
            });
            $(document).on('click', '.topic_suggestion', function() {
                $('#topic').val($(this).text());
                $('TopicList').fadeOut();
            });
            
        });
               
    </script>

</body>

</html>