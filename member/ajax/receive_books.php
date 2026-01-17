<?php
include_once('../include/config.php');

if(isset($_POST['member_id'])){
    $member_id = $_POST['member_id'];

    // Fetch Member Details
    $member_query = mysqli_query($conn,"SELECT * FROM `member` WHERE `member_id`='$member_id'");
    $member_data = [];
    if(mysqli_num_rows($member_query) > 0){
        $row_member = mysqli_fetch_assoc($member_query);
        $group_name=$row_member['group_name'];
        $member_data[] = $row_member ;
    } else {
        $member_data = "<p>No member found.</p>";
    }

    //
    $group_query = mysqli_query($conn, "SELECT * FROM `group_fine_master` WHERE `group_name`='$group_name'");
    $group_data = mysqli_fetch_assoc($group_query);
    // Fetch Issued Books in table format
    $books_query = mysqli_query($conn,"SELECT * FROM `books_transaction` WHERE `book_return_date` IS NULL AND `member_id`='$member_id'");
    $books_data = [];
    if(mysqli_num_rows($books_query) > 0){
        while($row_book = mysqli_fetch_assoc($books_query)){

            $issue_date = new DateTime($row_book['book_issue_date']);
            $today = new DateTime();
            $interval = $issue_date->diff($today);
            $days_elapsed = $interval->days;
    
            $overdue_days = max(0, $days_elapsed - $group_data['days_allowed']);
            $fine = $overdue_days * $group_data['fine_per_day'];
    
            $row_book['days_elapsed'] = $days_elapsed;
            $row_book['overdue_days'] = $overdue_days;

            $row_book['fine'] = $fine;



            $books_data[] = $row_book;
        }
    } else {
        $books_data .= "<p>No books issued.</p>";
    }
    echo json_encode([
        'member' => $member_data,
        'books' => $books_data
    ]);
}
?>
