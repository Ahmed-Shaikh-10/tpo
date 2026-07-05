<?php
session_start();

include("config.php");
if(isset($_SESSION['login_user']))
{
	header("location:chome.php");
}
  if($_SERVER['REQUEST_METHOD'] == "POST")
{
	$myusername=$_POST ['username'];
	$mypassword=$_POST ['password'];
	$password=md5($mypassword);
	$sql="SELECT c_id FROM company WHERE c_name='$myusername' OR c_mail='$myusername' 
	OR c_cont='$myusername'
	AND c_pass='$password'";
	$result=mysql_query($sql);
	$row=mysql_fetch_array($result);
	
	
	$count=mysql_num_rows($result);


	if($count==1)
		
	
	{
		$_SESSION['login_user']=$myusername;
		header("location:chome.php");
	}
	else
	{
		echo "your login name or password is invalid";
}
}
?>

<html>
<head>
</head>

<body background=".jpg">
 <style>
        body {
            background-image: url(''); 
            background-repeat: no-repeat;
            background-size: cover; 
            background-position: center; 
            background-attachment: fixed; 
        }
    </style>
<form action="" method="POST">
<center style="color:#ff0000;">
<h2>Enter your name or password:<br></h2>
<input type="text" id="username" name="username"
value="" placeholder="Enter Username or Email or Contact">

<input type="password" id="password" name="password"
value="" placeholder="Enter Password">

<input type="submit" value="log in" >
</form><br>



</center>
</body>
</html>