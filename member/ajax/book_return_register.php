<?php
require_once("../include/config.php");
session_start();
$start_date=$_POST['start_date'];
$end_date=$_POST['end_date'];
$status=$_POST['status'];
$member_id=$_POST['member_id'];
$request=$_REQUEST;
$col =array(
    0  =>  'books_transaction.id',
    1  =>  'accession_number',
    // 2   =>  'name',
    // 3   =>  'email',
);  //create column like table in database
$sql ="SELECT * FROM `books_transaction` INNER JOIN member ON member.member_id = books_transaction.member_id WHERE 1";
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`book_issue_date`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`book_issue_date`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`book_issue_date`)  = '$end_date' ";
    }
}
if($status != ''){
    if ($status == "Issued") {
        $sql .= " AND `book_return_date` IS NULL";
    }else{
        $sql .= " AND `book_return_date` IS NOT NULL";
    }
}
if($member_id != ''){
    $sql .= " AND  `books_transaction`.`member_id`='$member_id'";

}
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `books_transaction` INNER JOIN member ON member.member_id = books_transaction.member_id WHERE 1";
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`book_issue_date`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`book_issue_date`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`book_issue_date`)  = '$end_date' ";
    }
}
if($status != ''){
    if ($status == "Issued") {
        $sql .= " AND `book_return_date` IS NULL";
    }else{
        $sql .= " AND `book_return_date` IS NOT NULL";
    }
}
if($member_id != ''){
    $sql .= " AND  `books_transaction`.`member_id`='$member_id'";

}

if(!empty($request['search']['value'])){
    $sql.=" AND accession_number Like '%".$request['search']['value']."%' ";
    //$sql.=" OR firstname Like '%".$request['search']['value']."%' ";
    // $sql.=" OR lastname Like '%".$request['search']['value']."%' ";
    // $sql.=" OR email Like '%".$request['search']['value']."%' ";
    // $sql.=" OR mobile_number Like '%".$request['search']['value']."%' ";
    // $sql.=" OR gender Like '%".$request['search']['value']."%' ";
    // $sql.=" OR dob Like '%".$request['search']['value']."%' ";
    // $sql.=" OR passing_year Like '%".$request['search']['value']."%' ";
    // $sql.=" OR status Like '%".$request['search']['value']."%' ";
    // $sql.=" OR passing_year Like '%".$request['search']['value']."%' ";
    // $sql.=" OR created_at Like '%".$request['search']['value']."%' ";
}
$query=mysqli_query($conn,$sql);
$totalData=mysqli_num_rows($query);

//Order
$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".
    $request['start']."  ,".$request['length']."  ";
$query=mysqli_query($conn,$sql);
$data=array();
 $i=1;
while($row=mysqli_fetch_array($query)){
    $id=$row['accession_number'];
    $query_book=mysqli_query($conn,"SELECT `accession_number` FROM `books` WHERE `id`='$id'");
    $row_book=mysqli_fetch_assoc($query_book);
    $accession_number=$row_book['accession_number'];
    $subdata=array();
    $subdata[]="$i";
    //$subdata[]='<input type="checkbox" class="checkbox" name="books[]" value="'.$row['accession_number'].'">';
    $subdata[]='<a href="view_book.php?id='.$id.'" name="view" id="'.$id.'" class="view text-dark">'.$id.'</a>';
    $subdata[]=$accession_number;
    $subdata[]=$row['member_id'];
    $subdata[]=$row['name'];
    $subdata[]=$row['book_issue_date'];
    $subdata[]=$row['book_return_date'];
    // $subdata[]='
    ;
    $i++;
    $data[]=$subdata;
}
$json_data=array(
    "draw"              =>  intval($request['draw']),
    "recordsTotal"      =>  intval($totalData),
    "recordsFiltered"   =>  intval($totalFilter),
    "data"              =>  $data
);
echo json_encode($json_data);
?>