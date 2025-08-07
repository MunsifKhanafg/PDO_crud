<?php
include './include/connect.php';

function updatebyid($pdo, $id) {
  $update = "SELECT * FROM pdo_table WHERE id = :id";
  $updation = $pdo->prepare($update);
  $updation->bindParam(':id', $id);
  $updation->execute();
  return $updation->fetch(PDO::FETCH_ASSOC);
}

if (!isset($_GET['update_id'])) {
  echo "No data for updation";
  exit;
}

$id = $_GET['update_id'];
$UPD = updatebyid($pdo, $id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $phone = $_POST['phone'];
  $place = $_POST['place'];
  $email = $_POST['email'];


  if(empty($username) || !preg_match("/[A-Za-z\s]/",$username)){
    echo "name is requrid and contain only character and space only";}
  elseif(!preg_match('/\d{10,15}/',$phone) || empty($phone)){
    echo "phone number are requrid and also phone number  are not valid";}
elseif(empty($place)){
    echo "place are requuid";
}else{
  $select = "UPDATE pdo_table SET username = :username, phone = :phone, place = :place, email = :email WHERE id = :id";
  $newup = $pdo->prepare($select);
  $newup->bindParam(':username', $username);
  $newup->bindParam(':phone', $phone);
  $newup->bindParam(':place', $place);
  $newup->bindParam(':email', $email);
  $newup->bindParam(':id', $id);

  try {
    $newup->execute();
    echo "Data updated successfully";
    header("Location: display.php"); // Redirect to the display page
exit(); // Redirect to the same page
    
  } catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
}
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PDO - CRUD Operation</title>
    <link rel="stylesheet" href="style.css?v1=a" />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  </head>
  <body>
    <div class="container">
      <form class="form" method="post" action="">
        <div class="form-input-container">
          <input type="text" class="form-input" id="username" name="username" value="<?php echo $UPD['username']; ?>" />
        </div>
        <div class="form-input-container">
          <input type="text" class="form-input" id="place" name="place" value="<?php echo ($UPD['place']); ?>" />
        </div>
        <div class="form-input-container">
          <input type="text" class="form-input" id="phone" name="phone" value="<?php echo $UPD['phone']; ?>" />
        </div>
        <div class="form-input-container">
          <input type="text" class="form-input" id="email" name="email" value="<?php echo ($UPD['email']); ?>" />
        </div>
        <input type="submit" value="Update" class="form-btn" name="submit"  />
      </form>
    </div>
  </body>
</html>
