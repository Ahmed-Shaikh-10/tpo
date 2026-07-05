<html>
<head>
<style>
table{
    border-style:solid;
    border-width:5px;
    border-color:pink;
}
</style>
</head>
<body>
<center>
<form action="" method="POST">
<h1><i>Search Selected Students:</h1></i><br>
    <input type="text" name="searchname"><br><br>
    <!--<input type="text" name="searchname1"><br>Degree<br>
    <input type="text" name="searchname2"><br><br>--!>
    <input type="submit" name="search">
</form>
<?php
require_once("config.php");

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $search = $_POST["searchname"];
    //$search1 = $_POST["searchname1"];
    //$search2 = $_POST["searchname2"];

    $qry = mysql_query("SELECT * FROM resume WHERE r_select LIKE '%$search%' ");

    echo "<table border='1'>
            <tr> 
                <th>Id</th>
                <th>Name</th>
                <th>Cont</th>
                <th>Address</th>
                <th>Mail</th>
				<th>Selected</th>
            </tr>";?>
<?php echo "<sup><h2> Your Selected</sup></h2>";
    while($row = mysql_fetch_array($qry))
    {
?>
        <tr>
		    
            <td><?php echo $row['r_id']; ?></td>
            <td><?php echo $row['r_name']; ?></td>
            <td><?php echo $row['r_cont']; ?></td>
			<td><?php echo $row['r_add']; ?></td>
            <td><?php echo $row['r_mail']; ?></td>
			<td><?php echo $row['r_select']; ?></td>
            </td>
        </tr>
<?php
    }

    echo "</table>";
}
?>

</center>
</body>
</html>