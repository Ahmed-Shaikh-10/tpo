<html>
<body>
<center><?php
include("config.php");
if(($_SERVER['REQUEST_METHOD'] == 'POST'))
{

  
  $a = $_POST['name'];
  $b = $_POST['cont'];
  $c = $_POST['add'];
  $d = $_POST['mail'];
  $e = $_POST['visit'];
  $f = md5($_POST['pass']);
  $qry = mysql_query("INSERT INTO a_place.company (c_name ,c_cont,c_add,c_mail,c_visit,c_pass)
  VALUES ('$a' ,'$b','$c','$d','$e','$f')");

	if ($qry == true)
	{
	echo "<center><big>"."Back To Home Or Back"."</big</center><br>";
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
<button><a href="shome.php">Home</a></button>
  <button><a href="clogin.php">login</a></button>            

</center>
</body>
</html>