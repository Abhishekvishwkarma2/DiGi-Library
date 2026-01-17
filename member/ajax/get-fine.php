<?php
include_once('../include/config.php');

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $query = "SELECT due_date, return_date FROM issued_books WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($due_date, $return_date);
    $stmt->fetch();
    $stmt->close();

    $fine = 0;
    if ($due_date && $return_date) {
        $due = new DateTime($due_date);
        $returned = new DateTime($return_date);
        $overdue_days = max(0, $returned > $due ? $returned->diff($due)->days : 0);
        $fine = $overdue_days * 10;
    }

    echo $fine;
}

$connection->close();
?>
