<html>
<body>
<center><?php
include("config.php");
if(($_SERVER['REQUEST_METHOD'] == 'POST'))
{

  
  $a = $_POST['name'];
  $b = $_POST['cont'];
  $c = $_POST['mail'];
  $d = $_POST['add'];
  $e = $_POST['10'];
  $f = $_POST['12'];
  $g = $_POST['deg'];
  $h = $_POST['job'];  
  $qry = mysql_query("INSERT INTO a_place.resume (r_name ,r_cont,r_mail,r_add,r_10,r_12,r_deg,r_job)
  VALUES ('$a' ,'$b','$c','$d','$e','$f','$g','$h')");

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
  <button><a href="rform.php">Back</a></button>            

</center>
</body>
</html>