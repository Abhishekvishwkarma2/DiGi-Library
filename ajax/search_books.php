<?php
require_once("../include/config.php");
session_start();
$search_by=$_POST['search_by'];
$search_value=$_POST['search_value'];
$request=$_REQUEST;
$col =array(
    0  =>  'id',
    1  =>  'accession_number',
    // 2   =>  'name',
    // 3   =>  'email',
);  //create column like table in database
$sql ="SELECT * FROM `books` WHERE $search_by LIKE '%$search_value%'";
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `books` WHERE $search_by LIKE '%$search_value%'";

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
    $subdata=array();
    $subdata[]="$i";
    //$subdata[]='<input type="checkbox" class="checkbox" name="books[]" value="'.$row['accession_number'].'">';
    $subdata[]=$row['id'];
    $subdata[]=$row['accession_number'];
    $subdata[]=$row['author'];
    $subdata[]=$row['title'];
    $subdata[]=$row['subject'];
    $subdata[]=$row['rack'];
    $subdata[]=$row['shelf'];
    $subdata[]=$row['topic'];
    $subdata[]=$row['status'];
    $subdata[]='<a href="view_book.php?id='.$row['id'].'" name="view" id="'.$row['id'].'" class="btn btn-xs update btn-primary"><i class="fas fa-eye"></i></a>';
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