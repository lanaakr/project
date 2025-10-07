<?php
include "cononDatabase.php";

function validateData($data){
    $data= trim($data);
   $data= htmlspecialchars($data);
   return $data;
 }

if($con->error == false){

    if(isset($_POST["creatAccount"])){
        $name = validateData($_POST["name"]);
        $emai = validateData($_POST["email"]);
        $password = password_hash(validateData($_POST["password"]),PASSWORD_BCRYPT);
        $type = $_POST["type"];

        $sql = "INSERT INTO users(name,email,password,type)
                    VALUES ('$name','$emai','$password','$type')";

        $result = $con->query($sql);

        if($result==true){
            header("location:login_manager_teacher.php?statusCode=201");
            //echo "insertion done";
        
        }else{
            echo "fail";
        }
    }
}


