<?php
require_once "Staff.php";

if (isset($_GET['id'])) {
    $staff = new staff();
    $staff->delete($_GET['id']);
    if($conn->query($sql)===TRUE){
        echo"Record deleted successfully";
    } else{echo"error:".$conn->error;
    }
}
header("Location: index.php");
?>
