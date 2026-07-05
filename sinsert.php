<html>
<body>
<center><?php
include("config.php");
if(($_SERVER['REQUEST_METHOD'] == 'POST'))
{

  
  $a = $_POST['name'];
  $b = $_POST['cont'];
  $c = $_POST['mail'];
  $d = md5($_POST['pass']);
  $qry = mysql_query("INSERT INTO a_place.student (s_name ,s_cont,s_mail,s_pass)
  VALUES ('$a' ,'$b','$c','$d')");

	if ($qry == true)
	{
	echo "<center><big>"."Back To Login"."</big</center><br>";
	}
	else
	{
	echo "not".mysql_error();
	}

}
else
	{
	echo "Request method is not POST";
	}
?>
<button><a href="slogin.php">login</a></button>
</center>
</body>
</html>