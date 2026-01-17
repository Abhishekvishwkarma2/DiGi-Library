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
						<h3 class="fw-bold mb-3">Book Issue</h3>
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
								<a href="#">Book Issue</a>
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
                            			<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
											<input type="hidden" name="admin_name" value="<?php echo $name; ?>">
                                        <div class="form-group">
                                            <label>Member ID</label>
                                            <input type="text" class="form-control" name="member_id" id="member_id" placeholder="Enter Member ID">    
                                            <div id="MemberList"></div>
                                        </div>
                                        
                                        <button name="get" id="get" class="btn btn-info btn-user btn-block">Get</button>
                                        <div id="getDetails">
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
                                            <label>Course</label>
                                            <input type="text" class="form-control" name="course" id="course" placeholder="Enter Course" readonly>    
                                        </div>
                                        <table id="example" class="table table-bordered display" style="width:100%">
                                            <thead>
                                                <tr class="bg-dark text-white">
                                                    <th></th>
                                                    <th>Book ID</th>
                                                    <th>Accession Number</th>
                                                    <th>Title</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>   
                                        <button name="book_issue" id="book_issue" class="btn btn-info btn-user btn-block">Book Issue</button>
                                        </div>
                            			</form>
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

let selectedBooksGlobal = new Set();
let maxBooksAllowed = 0;
let remainingBooks = 0;
let dataTableInstance;

function enforceCheckboxLimit() {
    let checkedCount = $('.checkbox:checked').length;
    if (checkedCount >= remainingBooks) {
        $('.checkbox:not(:checked)').prop('disabled', true);
    } else {
        $('.checkbox:not(:disabled)').prop('disabled', false);
    }
}

function initializeDataTable() {
    if ($.fn.DataTable.isDataTable('#example')) {
        dataTableInstance.destroy(); // Re-destroy previous instance
        $('#example').empty();       // Clear old table
    }

    dataTableInstance = $('#example').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "ajax/issue_book_datatable.php",
            type: "POST"
        },
        order: [[1, "desc"]],
        columns: [
        { title: "", orderable: false },
        { title: "Book ID" },
        { title: "Accession Number" },
        { title: "Title" },
        { title: "Status" }
    ],
        columnDefs: [
            {
                targets: 0,
                //orderable: false,
                render: function (data, type, row) {
                    console.log(row);
                    if (row[4] === "Issued") {
                        return `<input type="checkbox" checked disabled>`;
                    } else {
                        let checked = selectedBooksGlobal.has(row[1]) ? 'checked' : '';
                        return `<input type="checkbox" class="checkbox book_check" value="${row[1]}" ${checked}>`;
                    }
                }
            }
        ],
        drawCallback: function () {
            $('.checkbox').each(function () {
                let bookId = $(this).val();
                if (selectedBooksGlobal.has(bookId)) {
                    $(this).prop('checked', true);
                }
            });
            enforceCheckboxLimit();
        }
    });

    // Checkbox change handling
    $(document).off('change', '.checkbox').on('change', '.checkbox', function () {
        let bookId = $(this).val();
        if ($(this).is(':checked')) {
            selectedBooksGlobal.add(bookId);
        } else {
            selectedBooksGlobal.delete(bookId);
        }
        enforceCheckboxLimit();
    });
}

$(document).ready(function () {
    $('#getDetails').hide();

    // setTimeout(function () {
    //         $(".book-loader").fadeOut(500, function () {
    //             $(".main-content").fadeIn(800);
    //             $("body").css("overflow", "auto");
    //         });
    //     }, 5000);
        //initializeDataTable
        function fetchMemberDetails(member_id) {
    $.ajax({
        url: 'ajax/fetch_member.php',
        type: 'POST',
        data: { member_id: member_id },
        dataType: 'json',
        success: function (data) {
            if (data.member && data.member.length > 0) {
                $('#name').val(data.member[0].name);
                $('#username').val(data.member[0].username);
                $('#contact_number').val(data.member[0].contact1);
                $('#course').val(data.member[0].course);

                maxBooksAllowed = parseInt(data.maxBooks);
                remainingBooks = parseInt(data.remaining);

                selectedBooksGlobal.clear();
                initializeDataTable();
            } else {
                alert("Member not found.");
            }
        },
        error: function () {
            alert("Error fetching member details.");
        }
    });
}
$('#get').on('click',function(e){
    e.preventDefault();
    let member_id = $('#member_id').val();
    fetchMemberDetails(member_id);

    $('#get').hide();
    $('#getDetails').show();
    });
        $('#member_id').keyup(function() {
                let member_id = $(this).val();
                if (member_id.length > 1) {
                $.ajax({
                    url: 'ajax/fetch_memberlist.php',
                    method: 'POST',
                    data: {member_id: member_id},
                    success: function(data) {
                        $('#MemberList').fadeIn();
                        $('#MemberList').html(data);
                    }
                });
                } else {
                    $('#MemberList').fadeOut();
                }
            });
            $(document).on('click', '.member_suggestion', function() {
                let member_id = $(this).text().trim(); // Correctly assign member_id
                $('#member_id').val(member_id);
                $('#MemberList').fadeOut();
                fetchMemberDetails(member_id)
            });
    // $('#member_id').on('blur', function() {
    //     let member_id = $(this).val();
    //     if (member_id === "") return;
    //     console.log(member_id);
    //     fetchMemberDetails(member_id)
    // });

    // Handle book issue
    $("#book_issue").click(function (e) {
        e.preventDefault();
        let member_id = $("#member_id").val();
        let selectedBooks = Array.from(selectedBooksGlobal);

        if (member_id === "") {
            alert("Please select a member.");
            return;
        }
        if (selectedBooks.length === 0) {
            alert("Please select at least one book.");
            return;
        }
        if(confirm("Are you sure want to Issue this Book?"))
        {
        $.ajax({
            url: "ajax/issue_book.php",
            type: "POST",
            data: { member_id: member_id, books: selectedBooks },
            success: function (response) {
            
                alert(response);
                //$('#msg').html(response);
                location.reload();
            }
        });
    }
    });
});
</script>
</body>
</html>