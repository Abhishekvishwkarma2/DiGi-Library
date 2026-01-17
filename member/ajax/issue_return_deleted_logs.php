<?php
require_once("../include/config.php");
session_start();
$request=$_REQUEST;
$col =array(
    0  =>  'books_transaction.id',
    1  =>  'accession_number',
    // 2   =>  'name',
    // 3   =>  'email',
);  //create column like table in database
$sql ="SELECT * FROM `books_transaction` WHERE 1";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `books_transaction` WHERE 1";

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
    $member_id=$row['member_id'];
    // $query_book=mysqli_query($conn,"SELECT `accession_number` FROM `books` WHERE `id`='$id'");
    // $row_book=mysqli_fetch_assoc($query_book);
    // echo $accession_number=$row_book['accession_number'];
    $subdata=array();
    $subdata[]="$i";
    //$subdata[]='<input type="checkbox" class="checkbox" name="books[]" value="'.$row['accession_number'].'">';
    $subdata[]='<a href="view_book.php?id='.$id.'" name="view" id="'.$id.'" class="view text-dark">'.$id.'</a>';
    $subdata[]='<a href="view_member.php?id='.$member_id.'" name="view" id="'.$member_id.'" class="view text-dark">'.$member_id.'</a>';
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