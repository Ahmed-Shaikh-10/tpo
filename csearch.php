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
<h1><i>Search Students Resume as Per Marks:</h1></i>10th<br>
    <input type="text" name="searchname"><br>12th<br>
    <input type="text" name="searchname1"><br>Degree<br>
    <input type="text" name="searchname2"><br><br>
    <input type="submit" name="search">
</form>
<?php
require_once("config.php");

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $search = $_POST["searchname"];
    $search1 = $_POST["searchname1"];
    $search2 = $_POST["searchname2"];

    $qry = mysql_query("SELECT * FROM resume WHERE r_10 >='%$search%'
AND	r_12 >='%$search1%' AND r_deg >= '%$search2%'");

    echo "<table border='1'>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Cont</th>
                <th>Address</th>
                <th>Mail</th>
                <th>10th</th>
                <th>12th</th>
                <th>degree</th>
                <th>job</th>
            </tr>";

    while($row = mysql_fetch_array($qry))
    {
?>
        <tr>
            <td><?php echo $row['r_id']; ?></td>
            <td><?php echo $row['r_name']; ?></td>
            <td><?php echo $row['r_cont']; ?></td>
			<td><?php echo $row['r_add']; ?></td>
            <td><?php echo $row['r_mail']; ?></td>
            <td><?php echo $row['r_10']; ?></td>
            <td><?php echo $row['r_12']; ?></td>
            <td><?php echo $row['r_deg']; ?></td>
            <td><?php echo $row['r_job']; ?></td>
            <td>
                <a href="update.php?edit=<?php echo $row['r_id']; ?>">
                    <button>Select</button>
                </a>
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