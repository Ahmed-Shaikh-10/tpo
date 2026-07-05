<?php
include("clock.php");
?>
<html>
<head>
<title><?php
echo "Welcome Sir ".$data=$row['c_name' OR 'c_cont' OR 'c_mail'];
?></title>
<body>

    <style>
        body {
            background-image: url(''); 
            
            background-repeat: no-repeat; 
            
            background-size: cover; 
            
            background-position: center; 
            
            background-attachment: fixed; 
        }
    </style>
	<center>
<h1> Hii Welcome To Home Page Sir<h1>
<?php
echo " "."<big><u>".$data=$row['c_name' OR 'c_cont' OR 'c_mail']."</u></big>"."<br>";
?>
<button><a href="asearch.php">Search</a></button>
<button><a href="clogout.php">logout</a></button>
</center>
</body>
</html>
