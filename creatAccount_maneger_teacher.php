<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>creat account</title>
</head>
<body>
  <center> 
       <h1>Hello in website</h1>
       <form action="creatAccount_maneger_teacher_logic.php" method="post">
       <input type="text" name="name" placeholder="name"/>
       <br>
       <input type="email"  name="email" placeholder="email"/>
       <br>
       <input type="password"  name="password" placeholder="password"/>
       <br>
       manager
       <input type="radio"  name="type" placeholder="manager"/>
       teacher
       <input type="radio"  name="type" placeholder="teacher"/>

       <input type="submit" value= "creat" name="creatAccount"/>
</form>

</center>
</body>
</html>