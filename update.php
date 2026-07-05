<?php
include("config.php");

$get = $_GET['edit'];

if(isset($_POST['submit']))
{
    $s  = $_POST['s'];
    //$j  = $_POST['j'];
    //$email = $_POST['email'];

    $qry1 = mysql_query("UPDATE resume SET r_select='$s' WHERE r_id='$get'");

    if($qry1)
    {
        echo "successful selected";
    }
    else
    {
        echo "error aqquress";
    }
}

$qry = mysql_query("SELECT * FROM resume WHERE r_id='$get'");

while($row = mysql_fetch_array($qry))
{
?>
<html>
<head>
</head>
<body>
<form action="" method="POST">
<center><h1>
<?php
echo " "."<big><tt>".$data=$row['c_name' OR 'c_cont' OR 'c_mail'].
"</tt></big>"." Sir You Can Select Student <br>";
?></h1>

    <input type="text" value="<?php echo $row['r_select']; ?>"name="s">
     
 <!--   <input type="text" value="<?php //echo $row['r_job']; ?>"name="j">

    <input type="text"value="<?php //echo $row['r_mail']; ?>"  name="mail">--!>
	
    <button type="submit" name="submit">Update</button>
    <button><a href="csearch.php">Back</a></button>

</form>
</center>
</body>
</html>
<?php
}
?>