<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* Reset بسيط */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f0f2f5;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }

        h1 {
            margin-bottom: 30px;
            color: #222;
        }

        nav {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 20px;
        }

        nav a {
            text-decoration: none;
            color: #007bff;
            font-weight: 600;
            padding: 10px 15px;
            border-radius: 6px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        nav a:hover {
            background-color: #007bff;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
            }

            nav a {
                text-align: center;
            }
        }
    </style>
</head>
<body>
<center>
           <h1>Hello <?php echo $_SESSION["authUser"]["name"] ?> in Dashboard</h1>
</center>
 <nav >
        <a href="category_add.php?page=category_add" >Add Category</a>
        <a href="show_category.php?page=show_category" >Show Categories</a>
        <a href="add_news.php?page=add_News" > Add News </a>
        <a href="view_news.php?page=view_news" > view_news </a>

    </nav>
      
</body>
</html>