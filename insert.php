<?php
include './include/connect.php';
if($_SERVER['REQUEST_METHOD']=='POST')

// insert data into database

$username=$_POST['username'];
 $phone=$_POST['phone'];
 $place=$_POST['place'];
 $email=$_POST['email'];
 
 if(empty($username) || !preg_match("/[A-Za-z\s]/",$username)){
    echo "name is requrid and contain only character and space only";}
elseif(!preg_match('/\d{10,15}/',$phone) || empty($phone)){
    echo "phone number are requrid and also phone number  are not valid";
}
elseif(empty($place)){
    echo "place are requuid";
}
 else{

 $already_e_present="select count(*) from pdo_table where email=:email";
$already_present=$pdo->prepare($already_e_present);
$already_present->bindParam(':email',$email);
$already_present->execute();
$presnet_email=$already_present->fetchColumn();
if($presnet_email>0){
    echo "this email already available";
}
else{


$inset=$pdo->prepare("insert into  pdo_table (username,phone,place,email) values (:username,:phone,:place,:email)");
$inset->bindParam(':username',$username);
$inset->bindParam(':phone',$phone);
$inset->bindParam(':place',$place);
$inset->bindParam(':email',$email);


try{
$inset->execute();
}
catch(PDOException $e){
    echo $e->getMessage();
}
}}


 
?>