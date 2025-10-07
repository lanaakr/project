<?php
 include "cononDatabase.php";
 if (isset($_GET['page']) && $_GET['page'] == 'category_add') {
     if (isset($_POST['save_category'])) {
         $cat_name = $_POST['category_name'];
         $stmt = $con->prepare("INSERT INTO categories (name) VALUES (?)");
         $stmt->bind_param("s", $cat_name);
         $stmt->execute();
         $stmt->close();
         echo "Done!";
     }}
     ?>
     <h3>Add Category</h3>
     <form method="POST">
         <input type="text" name="category_name" placeholder="Category Name" >
         <input type="submit" name="save_category" value="save"  >
     </form>