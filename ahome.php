<?php
include("alock.php");
?>
<html>
<head>
<title><?php
echo "Welcome ".$data=$row['a_name' OR 'a_cont' OR 'a_mail'];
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
<h1> Hii Welcome To Home Page<h1>
<?php
echo " "."<big><u>".$data=$row['a_name' OR 'a_cont' OR 'a_mail']."</u></big>"." You Can Search Here..!!<br>";
?>
<button><a href="asearch.php">Search</a></button>
<button><a href="cform.php">Add Company</a></button><br>
<button><a href="alogout.php">logout</a></button>
</center>
</body>
</html>
