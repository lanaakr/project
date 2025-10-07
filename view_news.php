<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8" />
    <title>عرض الأخبار</title>
    <style>
        /* هنا تضع كود CSS اللي بعثته لك */
        table {
          border-collapse: collapse;
          width: 100%;
          max-width: 800px;
          margin: 20px auto;
          font-family: Arial, sans-serif;
          box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
          border: 1px solid #ddd;
          padding: 10px 15px;
          text-align: left;
          vertical-align: middle;
        }

        th {
          background-color: #4CAF50;
          color: white;
          font-weight: bold;
        }

        tr:nth-child(even) {
          background-color: #f9f9f9;
        }

        tr:hover {
          background-color: #f1f1f1;
        }

        img {
          max-width: 100px;
          height: auto;
          border-radius: 5px;
          box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }

        a {
          color: #e74c3c;
          text-decoration: none;
          font-weight: bold;
          transition: color 0.3s ease;
        }

        a:hover {
          color: #c0392b;
          text-decoration: underline;
        }

        h3 {
          text-align: center;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          color: #333;
          margin-top: 30px;
        }
    </style>
</head>
<body>
<?php

include "cononDatabase.php";
if(isset($_GET["delete"])){
if($_GET["delete"]=="true"){
    echo "<h2> delete</h2>";
}
}

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if (isset($_GET['page']) && $_GET['page'] == 'view_news') {
    $result = $con->query("SELECT * FROM news ORDER BY id DESC");

    echo "<h3>All news</h3>";

    if ($result && $result->num_rows > 0) {
        echo "<table border='1' width='600'>";
        echo "<tr><th>ID</th><th>Title</th><th>Category</th><th>Details</th><th>Image</th><th>User ID</th><th>More</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['details']}</td>
                    <td><img src='uploads/{$row['image']}' width='100'></td>
                    <td>{$row['users_id']}</td>
                    <td width='80'>
                <a href='project/Deleted_News.php?id={$row['id']}' > Delete🗑️</a>
            </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='alert alert-info'>No news found.</div>";
    }
}

?>

</body>
</html>

