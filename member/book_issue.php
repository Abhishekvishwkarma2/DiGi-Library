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
        /* body {
            background: #f0f0f0;
            display: flex;
             height: 100vh; 
            justify-content: center;
            align-items: center;
            font-family: sans-serif;
            overflow: hidden;
        }

        .book-loader {
            text-align: center;
        }

        .book {
            position: relative;
            width: 60px;
            height: 80px;
            perspective: 600px;
            margin: 0 auto;
        }

        .page {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid #ccc;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transform-origin: left;
            animation: flip 1.5s infinite;
            border-radius: 4px;
        }

        .page:nth-child(1) {
            background: #FF6B6B;
            animation-delay: 0s;
        }

        .page:nth-child(2) {
            background: #6BCB77;
            animation-delay: 0.3s;
        }

        .page:nth-child(3) {
            background: #4D96FF;
            animation-delay: 0.6s;
        }

        @keyframes flip {
            0% {
                transform: rotateY(0deg);
                z-index: 3;
            }
            50% {
                transform: rotateY(-180deg);
                z-index: 1;
            }
            100% {
                transform: rotateY(-180deg);
                z-index: 1;
            }
        }

        p {
            margin-top: 20px;
            color: #555;
            font-size: 16px;
        }

        .main-content {
            display: none;
            animation: fadeIn 1s ease-in-out forwards;
            width: 100%;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        } */
    </style>
</head>

<body id="page-top">
<!-- Loader -->
<!-- <div class="book-loader" style="margin-top:10%;">
    <div class="book">
        <div class="page"></div>
        <div class="page"></div>
        <div class="page"></div>
    </div>
    <p>Loading...</p>
</div> -->

<!-- Main Content -->
<!-- <div id="wrapper" class="main-content" style="display: none;"> -->
<div id="wrapper" class="main-content">
    <?php include_once('include/sidebar.php'); ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include_once('include/topbar.php'); ?>
            <div class="container-fluid">
                <div class="row">
                    <div class="card shadow mb-4 mt-2" style="width:100% !important">
                        <div class="card-header py-3">
                            <h4 class="text-center mt-3">Books Issue</h4>
                        </div>
                        <div class="card-body">
                            <div id="msg"><?php echo $msg; ?></div>
                            <div class="row">
                                <div class="col-md-12">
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
        </div>

        <?php include_once('include/footer.php'); ?>
    </div>
</div>

<?php include_once('include/scrolltotop.php'); ?>
<?php include_once('include/script.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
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
