<?php
require_once("../include/config.php");
session_start();
$request=$_REQUEST;
$col =array(
    0  =>  'id',
    1  =>  'name',
    2   =>  'username',
    // 3   =>  'email',
);  //create column like table in database
$sql ="SELECT * FROM `member` WHERE 1";
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `member` WHERE 1";
if(!empty($request['search']['value'])){
    $sql.=" AND name Like '%".$request['search']['value']."%' ";
    $sql.=" OR username Like '%".$request['search']['value']."%' ";
    $sql.=" OR member_id Like '%".$request['search']['value']."%' ";
    $sql.=" OR id Like '%".$request['search']['value']."%' ";
    $sql.=" OR contact1 Like '%".$request['search']['value']."%' ";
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
    $subdata[]=$row['member_id'];
    $subdata[]=$row['name'];
    $subdata[]=$row['course'];
    $subdata[]='<a href="view_member.php?id='.$row['id'].'" name="view" id="'.$row['id'].'" class="btn btn-xs update btn-primary"><i class="fas fa-eye"></i></a>&nbsp;
                <a href="update_member.php?id='.$row['id'].'" name="update" id="'.$row['id'].'" class="btn btn-xs update btn-warning"><i class="fas fa-edit"></i></a>&nbsp;
                <a href="" type="button" id="delete" class="btn btn-xs btn-danger" data-id="'.$row['id'].'"><i class="fa fa-trash" aria-hidden="true"></i></a>
                <a href="id_card.php?id='.$row['id'].'" name="id_card" id="'.$row['id'].'" class="btn btn-xs id_card btn-info" target="_blank">Download ID Card</a>';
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