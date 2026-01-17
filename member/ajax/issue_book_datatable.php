<?php
require_once("../include/config.php");
session_start();
$request=$_REQUEST;
$col =array(
    0  =>  'accession_number',
    1  =>  'id',
    // 2   =>  'name',
    // 3   =>  'email',
);  //create column like table in database
$sql ="SELECT * FROM `books` WHERE 1";
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `books` WHERE 1";
if(!empty($request['search']['value'])){
    $sql.=" AND accession_number Like '%".$request['search']['value']."%' ";
    $sql.=" OR title Like '%".$request['search']['value']."%' ";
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
    // $subdata[]="$i";
    $subdata[]='<input type="checkbox" class="checkbox" name="books[]" value="'.$row['id'].'">';
    $subdata[]=$row['id'];
    $subdata[]=$row['accession_number'];
    $subdata[]=$row['title'];
    $subdata[]=$row['status'];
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