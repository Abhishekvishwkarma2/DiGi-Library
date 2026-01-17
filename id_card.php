<?php 
    include_once('include/config.php');
    session_start();
    $id=$_REQUEST['id'];
    $msg="";
    $page_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $query_logo=mysqli_query($conn,"SELECT `id_header_logo` FROM `registrations_software` LIMIT 1");
    $row_logo=mysqli_fetch_assoc($query_logo);


?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <style>
        #qrcode img{
  width: 90px;
}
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
                            <div class="row mt-2" id='receipt_print' style="box-shadow: 0 0.5rem 1.5rem #bccfec">
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6" style="border:1px solid black;" id="id_card_card">
                                        
                                            <!-- <div class="col-xs-3 col-sm-3 col-md-3" style="border-right:1px solid black;height:280px;margin-left:-12px;">
                                                <img src="images/id_logo.jpg" id="id_logo">
                                            </div> -->
                                            
                                                
                                                    <?php
                                                        $id=$_REQUEST['id'];
                                                        $query=mysqli_query($conn,"SELECT * FROM `member` WHERE `id`='$id'");
                                                        $row=mysqli_fetch_assoc($query);
                                                        $group_name=$row['group_name'];
                                                        if($group_name=="Student"){
                                                            $third_label="Course";
                                                        }else{
                                                            $third_label="Department";    
                                                        }
                                                        $query_sign=mysqli_query($conn,"SELECT `photo`,`authorized_signatory` FROM `registrations_software` WHERE `id`='1'");
                                                        $row_sign=mysqli_fetch_assoc($query_sign);
                                                        $authority_signatory=$row_sign['authorized_signatory'];
                                                        $photo=$row_sign['photo'];
                                                    ?>
                                                        <div class="col-xs-12 col-sm-12 col-md-12">
                                                            <img src="images/<?php echo $row_logo['id_header_logo']; ?>" class="img img-fluid" style="margin-left: -12px;max-width: 100%;">
                                                          
                                                        </div>
                                                        <!-- <h4 class="text-center">Library Management System | DiGi-Library (1.0)</h4> -->
                                                        <div class="row" style="margin-top:40px;">
                                                            <div class="col-xs-8 col-sm-8 col-md-8 col-lg-6">
                                                                <p>Member ID : <?php echo $row['member_id'];?></p>
                                                                <p>Full Name : <?php echo $row['name'];?></p>
                                                                <p><?php echo $third_label; ?> : <?php echo $row['course'];?></p>
                                                                <p>Valid Upto : <?php echo $row['valid_upto'];?></p>
                                                                <p>Contact  : <?php echo $row['contact1'];?></p>
                                                                <p>Address  : <?php echo $row['address'];?></p>
                                                                <div id="qrcode"></div>
                                                                <!-- <div id="qrcode"><img src="images/qr.png" style="width:90px;"></div> -->
                                                            </div>
                                                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                                            <?php
                                                                if($group_name=="Student"){  
                                                            ?>  
                                                                <p>Session  : <?php echo $row['session'];?></p>
                                                            <?php
                                                                } 
                                                            ?> 
                                                                <p>Card No  : <?php echo $row['card_no'];?></p>
                                                                <img src="images/<?php echo $row['photo']; ?>" style="width:150px;height:150px;">
                                                                <img src="images/<?php echo $authority_signatory; ?>" style="width:100px;margin-top:-25px;"/>
                                                                <hr style="width: 125px;margin-left: -5px;"><h6>Auth. Signature</h6>

                                                            </div>
                                                            <!-- <img src="images/footer_border.jpg" style="width: 100%;opacity: 0.5;height: 33px;margin-top:71px;"/> -->
                                                        </div>
                                                    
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
                                    <!-- <img src="images/footer_border.jpg" class="img-responsive" style="width: 600px;opacity: 0.5;height: 66px;margin-left: -12px;height: 102px;"/> -->
                                        <div class="text-justify">
                                            <img src="images/<?php echo $photo; ?>" style="width:100px;margin-left:40%;">
                                            <h3 class="text-center">DiGi-Library <span style="font-size:12px">(1.0)</span></h3>
                                            <h6 class="text-center">Library Management System</h6>
                                            <ul>
                                                <li>This card is issued to one individual and must not be shared.</li>
                                                <li>Students must have to do entry in the register while entering the library.</li>
                                                <li>Always present this card to borrow, renew, or return library books.</li>
                                                <li>Report a lost or damaged card immediately. Replacement fees may apply.</li>
                                            </ul>
                                            <!-- <div class="bg-primary text-center text-white" style="padding: 5px;margin-left: -12px;margin-right: -12px;">
                                            <p><i class="fas fa-map-marker-alt"></i> &nbsp;&nbsp; 
                                        Jharkhand State Dental Council - </br>Old Building,G95,Sadar Hospital,Ranchi,Jharkhand-834001</p>
                                            <p><i class="far fa-envelope-open"></i> &nbsp;&nbsp; 
                                        jsdcofficeranchi@gmail.com | president.jsdc@gmail.com</p>
                                            <p><i class="fas fa-globe"></i> &nbsp;&nbsp; 
                                        https://jsdc.org.in/</p>
                                </div> -->
                                <!-- <img src="images/footer_border.jpg" class="img-responsive" style="width: 600px;opacity: 0.5;height: 33px;margin-left: -12px;margin-top: 190px;"/> -->
                                    </div>
                                </div>
                            </br>
                            <div id="buttons">
                                <!-- <button id="printbtn" class="btn btn-primary mt-2" onclick="window.print()";>Print</button>&nbsp; -->
                                <button id="downloadbtn" class="btn btn-primary mt-2">Download</button>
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
    <!-- Include QRCode.js library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

        <script>
                   document.getElementById('downloadbtn').addEventListener('click', function () {

const downloadButton = document.getElementById('downloadbtn');
const printButton = document.getElementById('printbtn');
const buttons = document.getElementById('buttons');

// Hide the download button before capturing the ID card
downloadButton.style.display = 'none';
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

var qrcode = new QRCode(document.getElementById("qrcode"));

function makeCode () {
  var elText = "<?php echo($page_url);?>";
  
  if (!elText.value) {
    // alert("Input a text");
    // elText.focus();
    // return;
  }
  
  qrcode.makeCode(elText);
}

makeCode();

// $("#text").on("blur", function () {
//   makeCode();
// }).on("keydown", function (e) {
//   if (e.keyCode == 13) {
//     makeCode();
//   }
// });
        </script>
</body>

</html>