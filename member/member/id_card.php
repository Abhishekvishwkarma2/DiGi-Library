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
    <style>
         @media print {
            #accordionSidebar{
                display:none;
            }
            #id_logo{
                height: 100%;
                width:120px!important;
            }
            #backbtn{
                display:none;
            }
            #buttons{
                display:none;
            }
            /* #id_card_card{
                width:40% !important;
            } */
            .col-md-6{
                max-width: 50% !important;
            }

        }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->

        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
        
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                        <!-- <div class="card-header py-3">
                            <h4 class="text-center mt-3">ID Card</h4>
                        </div> -->
                        <div class="card-body">
                        <a href="dashboard.php" class="btn btn-primary mt-2" id="backbtn">Back to Homepage</a>
                            <div class="row mt-2" id='receipt_print' style="box-shadow: 0 0.5rem 1.5rem #bccfec">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="border:1px solid black;" id="id_card_card">
                                        
                                            <!-- <div class="col-xs-3 col-sm-3 col-md-3" style="border-right:1px solid black;height:280px;margin-left:-12px;">
                                                <img src="images/id_logo.jpg" id="id_logo">
                                            </div> -->
                                            
                                                
                                                    <?php
                                                        $id=$_SESSION['id'];
                                                        $query=mysqli_query($conn,"SELECT * FROM `member` WHERE `id`='$id'");
                                                        $row=mysqli_fetch_assoc($query);
                                                    ?>
                                                    
                                                        <h4 class="text-center">Library Management System | DiGi-Library (1.0)</h4>
                                                        <h6 class="text-center">Library Card</h6>
                                                        <p>Name : <?php echo $row['name'];?></p>
                                                        <p>Username : <?php echo $row['username'];?></p>
                                                        <p>Contact  : <?php echo $row['contact1'];?></p>
                                                    
                                                    <!-- <div class="col-xs-4 col-sm-4 col-md-4 text-justify">
                                                        <div id="certificate_number">
                                                            <p>ID:<?php echo $row['certificate_number']?></p>
                                                        </div>
                                                        <div id="registration_number">
                                                            <p>Reg No:<?php echo $row['registration_number']?></p>
                                                        </div>
                                                        <img id="candidate_photo" src="admin/resources/<?php echo $row['photo'];?>" style="border:1px solid black;">
                                                    </div> -->
                                          
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6" style="border:1px solid black;" id="id_card_card">
                                        <div class="text-justify">
                                            <img src="http://localhost/lms/member/images/book_logo.png" style="width:100px;margin-left:40%;">
                                            <h2 class="text-center">Library Management System | </br>DiGi-Library (1.0)</h2>
                                            <!-- <div class="bg-primary text-center text-white" style="padding: 5px;margin-left: -12px;margin-right: -12px;">
                                            <p><i class="fas fa-map-marker-alt"></i> &nbsp;&nbsp; 
                                        Jharkhand State Dental Council - </br>Old Building,G95,Sadar Hospital,Ranchi,Jharkhand-834001</p>
                                            <p><i class="far fa-envelope-open"></i> &nbsp;&nbsp; 
                                        jsdcofficeranchi@gmail.com | president.jsdc@gmail.com</p>
                                            <p><i class="fas fa-globe"></i> &nbsp;&nbsp; 
                                        https://jsdc.org.in/</p>
                                </div> -->
                                    </div>
                                </div>
                            </br>
                            <div id="buttons">
                                <button id="printbtn" class="btn btn-primary mt-2" onclick="window.print()";>Print</button>
                                &nbsp;<button id="downloadbtn" class="btn btn-primary mt-2">Download</button>
                            </div>

                    
                            </div>
                        </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
               
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <!-- Include jsPDF library -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- Include html2canvas library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" integrity="sha512-BNaRQnYJYiPSqHHDb58B0yaPfCu+Wgds8Gp/gU33kqBtgNS4tSPHuGibyoeqMV/TJlSKda6FXzoEyYGjTe+vXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
                   document.getElementById('downloadbtn').addEventListener('click', function () {

const downloadButton = document.getElementById('downloadbtn');
const printButton = document.getElementById('printbtn');
const buttons = document.getElementById('buttons');

// Hide the download button before capturing the ID card
downloadButton.style.display = 'none';
printButton.style.display = 'none';
buttons.style.display = 'none';


const idCard = document.getElementById('receipt_print');

// Use html2canvas to capture the ID card and download as image
html2canvas(idCard).then(canvas => {
const link = document.createElement('a');
link.href = canvas.toDataURL(); // Convert canvas to image URL
link.download = 'id_card.png'; // Set the file name for download
link.click(); // Trigger the download

downloadButton.style.display = 'inline-block';
printButton.style.display = 'inline-block';
buttons.style.display = 'inline-block';
});
});
        </script>
</body>

</html>