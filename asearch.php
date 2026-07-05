<html>
<body style="color:black;" background="">
<style>
table
{
    border-style: solid;
	border-width : 4px;
	border-color: #ff0000;                 
	
	
}
        body {
            background-image: url(''); 
            
            background-repeat: no-repeat; 
            
            background-size: cover; 
            
            background-position: center; 
            
            background-attachment: fixed; 
        }


</style>
<form action="" method="POST">
<center><br> <!--For high--!><h1><i>Search Student Resume As Percentage</h1></i>
<input type="text" name="searchname"   placeholder="search 10 per...">
<input type="text" name="searchname1"  placeholder="search 12 per...">
<input type="text" name="searchname2"  placeholder="search degree per...">
<!--   for less 
<input type="text" name="searchname" placeholder="search 10 per...">
<input type="text" name="searchname1" placeholder="search 12 per...">
<input type="text" name="searchname2"placeholder="search degree per...">
--!>
<input type="submit" value="SEARCH" name="">

<br>
<button><a href="ahome.php">HOME</a></button>
<?php


   require_once("config.php");
   if($_SERVER["REQUEST_METHOD"] == "POST")
   {
	  
      $search  = $_POST["searchname"];
	  $search1 = $_POST["searchname1"];
      $search2 = $_POST["searchname2"];	  
	   $qry = mysql_query("SELECT * FROM resume WHERE r_10 >='%$search%' 
	          AND  r_12 >='%$search1%' AND r_deg >= '%$search2%' ");

	  while ($row = mysql_fetch_array($qry))
	  {
		 echo "<table border = '2'>
		 <tr>
		 
		 <th>Name</th>
		 <th>Cont</th>
		 <th>Mail</th>
		 <th>Job</th>
		 </tr>";
		 echo "<tr>";
		 echo"<td>".$row['r_name']."</td>";
		 echo"<td>".$row['r_cont']."</td>";
		 echo"<td>".$row['r_mail']."</td>";
		 echo"<td>".$row['r_job']."</td>";
	      echo "</tr>";
		}
    echo "</table>";
   }
   	 else{

	 }
	 
	
	?></center>
</form>
</body>
</html>