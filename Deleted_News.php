<?php

include "cononDatabase.php";
if($_GET["id"]){
    $id = $_GET["id"];
$sql = "DELETE FROM news WHERE id =$users_id";
    $result = $con->query($sql);
    if($result == true){
        header("Location: view_news.php?delete=true");
            exit();
            }
}

?>