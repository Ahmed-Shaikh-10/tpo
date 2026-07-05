<?php
session_start();
if(!isset($_SESSION['login_user']))
{
header("Location:clogin.php");
}
include("config.php");
$user_check=$_SESSION['login_user'];
$ses_sql=mysql_query("select * from company where c_name='$user_check' OR c_cont='$user_check'
 OR c_mail='$user_check'");
$row=mysql_fetch_array($ses_sql);
?>
<html>
<body>
<center style="color:#FF0000;"><h1>
<?php
echo "Welcome Sir "."<del>".$data=$row['c_name' OR 'c_cont' OR 'c_mail'].
"</del> <tt><big>".$data=$row['c_visit']."</tt></big>";
?>
</center></h1>
</body>
</html>