<?php
session_start();
if(!isset($_SESSION['login_user']))
{
header("Location:slogin.php");
}
include("config.php");
$user_check=$_SESSION['login_user'];
$ses_sql=mysql_query("select * from student where s_name='$user_check' OR s_cont='$user_check'
 OR s_mail='$user_check'");
$row=mysql_fetch_array($ses_sql);
?>
<html>
<body>
<center style="color:#FF0000;"><h1>
<?php
echo "Welcome "."<del>".$data=$row['s_name' OR 's_cont' OR 's_mail']."</del>";
?>
</center></h1>
</body>
</html>