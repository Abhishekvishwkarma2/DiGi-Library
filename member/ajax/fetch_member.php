<?php
require_once("../include/config.php");

$member_id = $_POST['member_id'];

// 1. Get member info and group name
$member_query = mysqli_query($conn,"SELECT * FROM `member` WHERE `member_id`= '$member_id'");
$member_data = [];
if (mysqli_num_rows($member_query) == 0) {
    echo "Member not found.";
}
$row_member = mysqli_fetch_assoc($member_query);
$group_name = $row_member['group_name'];
$member_data[] = $row_member ;

// 2. Get max book limit from groups table
$group_query = mysqli_query($conn,"SELECT `allowed_books` FROM `group_fine_master` WHERE `group_name`= '$group_name'");
$group_row = mysqli_fetch_assoc($group_query);
$max_books = $group_row['allowed_books'];

// 3. Get books already issued (not returned)
$trans_query = mysqli_query($conn,"SELECT COUNT(*) as issued FROM books_transaction WHERE member_id = '$member_id' AND book_return_date IS NULL");
$issued_row = mysqli_fetch_assoc($trans_query);
$issued = $issued_row['issued'];

// 4. Calculate remaining
$remaining = $max_books - $issued;
echo json_encode([
    'member' => $member_data,
    'maxBooks' => $max_books,
    'issued_count' => $issued,
    'remaining' => $remaining
]);
?>
