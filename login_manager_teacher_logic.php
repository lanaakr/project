<?php
session_start();
include "cononDatabase.php";

if($con->error == false){
    if(isset($_POST["login"])){
           $email = $_POST["email"];
           $password = $_POST["password"];

           $sql = "SELECT * FROM users WHERE email='$email'";
           $result = $con->query($sql);
           if($result->num_rows > 0){
               $data =$result->fetch_assoc();
            if(password_verify($password,$data["password"])){
                $_SESSION["authUser"] = $data;
                header("Location:Dashboard.php");
              //  echo "login done";

            }else{
               echo "login fail";
           }
           

    }else{
        echo "login fail";
    }
}

}
?>