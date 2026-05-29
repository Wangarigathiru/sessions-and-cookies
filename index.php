<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form method="post">
       <input type="text" placeholder="Username" name="username">
       <button type="Submit">
        Login
       </button>
</form>
<form method="post">
       <input type="text" placeholder="Username" name="username" required>
       <button type="Submit">
        Login
       </button>
</form>

<?php
session_start();
if(isset($_POST['username'])){
    $_SESSION['username'] = 
    $_POST['username'];
    echo "Welcome, " .
    $_SESSION['username'] . "!";
}
?>
</body>
</html>