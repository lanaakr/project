<?php 
include "cononDatabase.php";
if (!$con->connect_error){
     if(isset($_POST["Add_News"])){
         $std_title = $_POST["title"];
         $std_category =$_POST["category"];
         $std_details =$_POST["details"];
         $users_id	 = intval($_POST['users_id']);
         $image_name = NULL;
         if (!empty($_FILES['image']['name'])) {
            $target_dir = "uploads/";
    
        
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
    
            $image_name = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $image_name;
    
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                die("فشل رفع الصورة.");
            }
        }
    $sql = "INSERT INTO news (title, category, details, image, users_id	) VALUES ( '$std_title','$std_category', '$std_details', '$image_name', $users_id)";
    $result = $con->query($sql);
    if($result == true){
        echo "The news has been added successfully" ;
    }else{
        echo "Failed to add";
    }


     }
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News</title>
</head>
<body>

<form action="add_news.php" method="POST" enctype="multipart/form-data">
<input type="text" name="title" placeholder="title " required><br>
<input type="text" name="category" placeholder="category" required><br>
<textarea name="details" placeholder="details" required></textarea><br>
<input type="file" name="image"><br>
<input type="hidden" name="user_id" value="1"> 
<input type="submit" name="Add_News" value="Add_News"  >
</form>


</body>
</html>












