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
<title>Company'S Registration</title>
</head>
<body background="">
<center>
<form id="reg" action="cinsert.php" method="POST">
<h1 style="color:black;">Registration FORM !!!</h1>
<hr> <p><i style="color:grey;">ENTER YOUR DETAILS BELOW<i/><p></hr>

<input type="text" name="name" id="name"
value="" placeholder="enter name" ></br></br>
  
<input type="text" name="cont" id="name"
value="" placeholder="users contact" ></br></br>

<input type="text" name="add" id="name"
value="" placeholder="Enter Address" ></br></br>

 <input type="text" name="mail" id="name"
value="" placeholder="Enter Mail" ></br></br>

<input type="text" name="visit" id="name"
value="" placeholder="enter your type" ></br></br>

<input type="password" name="pass" id="name"
value="" placeholder="enter Password" ></br></br>

  <button type="submit">SUBMIT</button>
  <input type="reset" name="reset" value="refresh"></br>
    <button><a href="clogin.php">login</a></button>            

  </form></center>
</body>
</html>


