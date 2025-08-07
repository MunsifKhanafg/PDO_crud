<?php
include './include/connect.php';


if(!isset($_GET['delete_id'])){
    echo "not select any data for deletion";
    exit;
}

$id=$_GET['delete_id'];
$deletdata="Delete from pdo_table where id=:id";
$delet_id_data=$pdo->prepare($deletdata);
$delet_id_data->bindParam(":id",$id);
try{
    $delet_id_data->execute();
    echo "<script>alert('data are successfully delete')</script>";
    header('location:display.php');
   
}catch(PDOException $e){
    echo $e->getMessage();
}
?>