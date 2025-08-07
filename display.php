<?php
include './include/connect.php';

// dispaly=;
function display_all_data($pdo){
$dispaly_query=$pdo->query("select * from pdo_table");
return ($dispaly_query->fetchAll(PDO::FETCH_ASSOC));
}
$dispaly=display_all_data($pdo);

?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Display Data</title>
    <link rel="stylesheet" href="style.css?va=1" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
  </head>
  <body>


         
    <div class="table_container">
      <table class="table">
         <thead>
          <?php 
      if(count($dispaly)>0){
        echo "
     
          
<tr>
  <th>Sl No</th>
  <th>Username</th>
  <th>Mobile</th>
  <th>Place</th>
  <th>Email</th>
  <th>Action</th>
</tr>

</thead>
"; }
else{
  echo "not found any data";
}
?>
<?php
$num=1;

foreach($dispaly as $data) :{


?>
<tbody><tr>
  <td><?php echo $num++; ?></td>
  <td><?php echo $data['username'] ?></td>
  <td><?php echo $data['phone'] ?></td>
  <td><?php echo $data['place'] ?></td>
  <td><?php echo $data['email'] ?></td>
 
  <td>
    <a href='update.php? update_id=<?php echo $data['id'] ?>';
      ><i class='fa-solid fa-pen-to-square'></i
    ></a>
    <a href='delete.php?delete_id=<?php echo $data['id']?>' onclick="return confirm('Are you want to delete ')"><i class='fa-solid fa-trash'  ></i>
  <script> </script>
  
  </a>
  </td>
</tr>
        </tbody>
       <?php } endforeach   ?>
      </table>
    </div>

   
  </body>
</html>
