<!DOCTYPE HTML>
<html>
<head>
<style>
   body {
            background-image: url('tlo.png'); 
            
            background-repeat: no-repeat; 
            
            background-size: cover; 
            
            background-position: center; 
            
            background-attachment: fixed; 
        }</style>
<title>Student'S Registration</title>
</head>
<body background=".jpg">
<center>
<form id="reg" action="sinsert.php" method="POST">
<h1 style="color:black;">REGISTRATION FORM !!!</h1>
<hr> <p><i style="color:grey;">ENTER YOUR DETAILS BELOW<i/><p></hr>

<input type="text" name="name" id="name"
value="" placeholder="enter user name" ></br></br>
  
<input type="text" name="cont" id="name"
value="" placeholder="users contact" ></br></br>

 <input type="text" name="mail" id="name"
value="" placeholder="Enter Mail" ></br></br>

<input type="password" name="pass" id="name"
value="" placeholder="Enter Password" ></br></br>

  <button type="submit">SUBMIT</button>
  <input type="reset" name="reset" value="refresh"></br>
  ALREADY REGISTERED</br>
  <button><a href="slogin.php">login</a></button>
  <button><a href="sforgot.php">edit</a></button>
  
</form></center>
</body>
</html>


