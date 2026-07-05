<?php
include("slock.php");
?>
<html>
<head>
<title><?php
echo "Welcome ".$data=$row['s_name' OR 's_cont' OR 's_mail'];
?></title>
<body>

    <style>
        body {
            background-image: url('sbh.jpg'); 
            
            background-repeat: no-repeat; 
            
            background-size: cover; 
            
            background-position: center; 
            
            background-attachment: fixed; 
        }
    </style>
	<center>
<h1> Hii This is Home Page<h1>
<?php
echo " "."<big><u>".$data=$row['s_name' OR 's_cont' OR 's_mail']."</u></big>"." You Can Add your Resume Here..!!<br>";
?>
<button><a href="rform.php">Add Resume</a></button>
<button><a href="slogout.php">logout</a></button>
</center>
</body>
</html>
