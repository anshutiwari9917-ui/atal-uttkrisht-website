
<?php
include 'conn.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    
        $query = "DELETE from staff_db where id = '$id'";
        $result = mysqli_query($conn,$query);
        header('Location: stafftable.php');
    
    }
?>

