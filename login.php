<?php

$username=$_POST['username'];
$password=$_POST['password'];

if($username=="Maahi" && $password=="1421")
{
    header("Location: admin_dashboard.php");
}
elseif($username=="Om" && $password=="2409")
{
    header("Location: admin_dashboard.php");
}
else
{
    echo "<h1>Invalid Login</H1>";
    echo "<hr>";
    echo "\n<button onclick='history.back()'>⬅ Back to Login</button>";
    /*header("Location: invalid_login.php");*/
}

?>