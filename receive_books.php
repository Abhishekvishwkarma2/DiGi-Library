<?php
    include_once('include/config.php');
    session_start();
    include_once('login_check.php');
    $msg="";
    $book_return_by=$_SESSION['id'];
    if(isset($_POST['book_return'])){
        echo "<script>  
        if(confirm('Do you want to proceed ?')){
    </script>";
        $book_ids = explode(',', $_POST['book_ids']);
        $today = date("Y-m-d");

        foreach ($book_ids as $id) {
            $id = $id;
            $book_return_date=date('Y-m-d');
            //$fine=mysqli_real_escape_string($conn,$_POST['fine']);
            $admin_id=$_SESSION['id'];
            $query_admin=mysqli_query($conn,"SELECT `id`,`username` FROM `admin` WHERE `id`='$admin_id'");
            $row_admin=mysqli_fetch_assoc($query_admin);
            $book_return_by=$row_admin['username'];

            $member_id = $_POST['member_id'];

            // Fetch Member Details
            $member_query = mysqli_query($conn,"SELECT * FROM `member` WHERE `member_id`='$member_id'");
            $member_row=mysqli_fetch_assoc($member_query);
            $group_name=$member_row['group_name'];
            $member_username=$member_row['username'];

            $group_query = mysqli_query($conn, "SELECT * FROM `group_fine_master` WHERE `group_name`='$group_name'");
            $group_data = mysqli_fetch_assoc($group_query);
            $books_query = mysqli_query($conn,"SELECT * FROM `books_transaction` WHERE `book_return_date` IS NULL AND `accession_number`='$id'");
            while($books_row=mysqli_fetch_assoc($books_query)){
            $issue_date = new DateTime($books_row['book_issue_date']);
            $today = new DateTime();
            $interval = $issue_date->diff($today);
            $days_elapsed = $interval->days;

            $overdue_days = max(0, $days_elapsed - $group_data['days_allowed']);
            $fine = $overdue_days * $group_data['fine_per_day'];

            $row_book['days_elapsed'] = $days_elapsed;
            $row_book['overdue_days'] = $overdue_days;

            $row_book['fine'] = $fine;



            //$books_data[] = $row_book;
            // You could update each with individual fine if needed
            // echo "UPDATE `books_transaction` SET `book_return_date`='$book_return_date',`fine`='$fine',`extra_days`='$overdue_days',`book_return_by`='$book_return_by' WHERE `accession_number`='$id'";
            // echo "UPDATE `books` SET `status`='Available' WHERE `id`='$id'";
            // exit;
            $update = "UPDATE `books_transaction` SET `book_return_date`='$book_return_date',`fine`='$fine',`extra_days`='$overdue_days',`book_return_by`='$book_return_by' WHERE `accession_number`='$id'";
            $query_update=mysqli_query($conn,$update);
            if($query_update){
                $update_book_status=mysqli_query($conn,"UPDATE `books` SET `status`='Available' WHERE `id`='$id'");
                if($update_book_status){
                    $msg='<div class="alert alert-success">Book return Successfully!</div>';
                }
            }else{
                $msg='<div class="alert alert-success">Book Not returned!</div>';
            }
        }
    }
    echo "<script>  
}
</script>";
      }

//     echo "<h2>Payment Successful. Books returned!</h2>";
// } else {
//     echo "Missing data.";
// }

  //  }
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
						<h3 class="fw-bold mb-3">Receive</h3>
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
								<a href="#">Receive</a>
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
                                    <div id="msg"><?php echo $msg; ?></div>
                                    <div class="row">
                            			    <div class="col-xs-4 col-sm-4 col-md-4">
                                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                            <input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                                            <div class="form-group">
                                                <label>Member ID</label>
                                                <input type="text" class="form-control" name="member_id" id="member_id" placeholder="Enter Member ID">    
                                            </div>
                                            <button name="search" id="search" class="btn btn-info btn-user btn-block">Search</button>
                                            <div id="hideInputs">
                                                <div class="form-group">
                                                    <label>Name</label>
                                                    <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" readonly>    
                                                </div>
                                                <div class="form-group">
                                                    <label>Username</label>
                                                    <input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" readonly>    
                                                </div>
                                                <div class="form-group">
                                                    <label>Contact number</label>
                                                    <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Enter Contact Number" readonly>    
                                                </div>
                                                <div class="form-group">
                                                    <label>Fine</label>
                                                    <input type="text" class="form-control" name="fine" id="fine" placeholder="Fine" readonly>    
                                                </div>
                                                <input type="hidden" name="book_ids" id="book_ids">
                                                <!-- <div class="form-group row">
                                                    <div class="col-md-4">
                                                        <label>Differnce days</label>
                                                        <input type="text" class="form-control" name="fine" id="fine" value="7">  
                                                    </div> 
                                                    <div class="col-md-4">
                                                        <label>Fine Per Day</label>
                                                        <input type="text" class="form-control" name="fine" id="fine" value="10">  
                                                    </div> 
                                                    <div class="col-md-4">
                                                        <label>Total Fine</label>
                                                        <input type="text" class="form-control" name="fine" id="fine" value="70">  
                                                    </div>  
                                                </div> -->
                                                <button name="book_return" id="book_return" class="btn btn-info btn-user btn-block">Book return</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-xs-8 col-sm-8 col-md-8">
                                        <div class="table-responsive">
                                        <table id="example" class="table table-bordered display" style="width:100%"> 
                                            <thead>
                                                <tr class="bg-dark text-white">
                                                    <th></th>
                                                    <th>Acc No</th>
                                                    <th>Issue Date</th>
                                                    <th>Overdue Date</th>
                                                    <th>Fine</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody">
                                        
                                            </tbody>
                                        </table>   
										</div>
                                    </div>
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
function datatable() {
    var table = $('#example').DataTable();
}
let totalFine = 0;
let selectedIds = [];
        $(document).ready(function() {
            $('#hideInputs').hide();
            $('#example').hide();
            $('#search').click(function(e) {
                e.preventDefault();
        var memberId = $("#member_id").val().trim();
        if(memberId != ""){
            $.ajax({
                url: "ajax/receive_books.php",
                method: "POST",
                data: { member_id: memberId },
                dataType: "json",
                success: function(response){
                    // console.log(response);
                    //$("#member_details").html(response.member);
                    //$("#book_details").html(response.books);
                    $('#hideInputs').show();
                    $('#example').show();
                    $('#search').hide();
                    $('#name').val(response.member[0].name);
                    $('#username').val(response.member[0].username);
                    $('#contact_number ').val(response.member[0].contact1);
                    let tableRows = '';
      response.books.forEach(function(book) {
        tableRows += `
          <tr>
            <td><input type="checkbox" class="checkbox" id="id" name="books[]" value="${book.accession_number}"></td>
            <td>${book.accession_number}</td>
            <td>${book.book_issue_date}</td>
            <td>${book.overdue_days}</td>
            <td class="fine">${book.fine}</td>
          </tr>
        `;
      });
      $('#tbody').html(tableRows);
                }
            });
        } else {
            alert("Please enter a Member ID.");
        }

        datatable();
        $("#book_return").click(function(){

var member_id = $("#member_id").val();
var selectedBooks = Array.from(selectedBooksGlobal);

if(member_id === "") {
    alert("Please select a member.");
    return;
}
if(selectedBooks.length === 0) {
    alert("Please select at least one book.");
    return;
}
$.ajax({
    url: "ajax/issue_book.php",
    type: "POST",
    data: { member_id: member_id, books: selectedBooks },
    success: function(response) {
        $('#msg').html(response);
    }
});
});
    });

    $(document).on('change', '.checkbox', function () {
    const row = $(this).closest('tr'); // get the row
    const id = $(this).val();
    const fine = parseFloat(row.find('.fine').text()); // get fine from cell
    console.log(fine);

    if ($(this).is(':checked')) {
      totalFine += fine;
      selectedIds.push(id);
    } else {
      totalFine -= fine;
      selectedIds = selectedIds.filter(item => item !== id);
    }

    $('#fine').val(totalFine.toFixed(2));
    $('#book_ids').val(selectedIds.join(','));
  });

    // $('.checkbox').on('change', function() {
    //     alert("hello");
    //     const row = $(this).closest('tr'); // get the row
    // const fine = parseFloat(row.find('.fine').text()); // get fine from cell

    // if ($(this).is(':checked')) {
    //   totalFine += fine;
    // } else {
    //   totalFine -= fine;
    // }
    // alert(totalFine);
    // $('#fine').val(totalFine);

    // if ($(this).is(':checked')) {
    //   let recordId = $(this).val();

    //   $.ajax({
    //     url: 'ajax/get-fine.php',
    //     type: 'POST',
    //     data: { id: recordId },
    //     dataType: 'json',
    //     success: function(data) {
    //       $('#name').val(data.name);
    //       $('#email').val(data.email);
    //       $('#phone').val(data.phone);
    //     }
    //   });
    // }
  //});

        });
    </script>
</body>
</html>