<?php
include("config.php");
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
$u_name= $_POST['name'];
$u_pass= md5($_POST['password']);
$qry = mysql_query("UPDATE a_place.student SET s_pass ='$u_pass' WHERE student.s_name ='$u_name' OR 
student.s_name ='$u_name' OR student.s_name ='$u_name'");

if($qry == true)
  {
echo "password changed";
  }
else
  {
echo "not".mysql_error();
  }
}
else
{
echo "not post";
}

?>
