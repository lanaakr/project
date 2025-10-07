<?php

 include "cononDatabase.php";
        if (isset($_GET['page']) && $_GET['page'] == 'show_category') {
            $result = $con->query("SELECT * FROM categories ORDER BY id DESC");
            echo "<h3>All Category</h3>";
            if ($result->num_rows > 0) {
                echo "<table border=1px width=200   >";
                echo "<tr><th>ID</th><th>Category Name</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            
                          </tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='alert alert-info'>No categories found.</div>";
            }
        }
        ?>
        