<!DOCTYPE>
<?php 
session_start();
include("includes/db.php");
include ("functions/functions.php");
?>
<html>
<head>
<style>
body{
background-image:url("images/book.jpg");
background-size: cover;
padding: 0px;
margin: 0px;
}
nav{
padding : 0px;
margin: 0px;
}
span{
border: 1px solid #000000;
width: 300px;
}
span: hover{
background-color: #f0fff0;
}
a{
font-family: "lato",sans serif;
font-size: 25px;
text-decoration: none;
color: #000000;
}
a: hover{
color: #f0fff0;
}
footer{
height: 35px;
background-color:#32327e;
color: #fff;
font-size: 25px;
border: 1px solid #000000;
}
</style>
</head>       
<body>
<nav style="background-color:#32327e; border:1px solid #000000;" class="container-fluid">
<center><h style="color:#fff; font-size:25px;"> Welcome to Student Halver</h></span></center>
</nav>
<br><br><br><br>
<center><img src="images/logos.png" style="width: 250px; height:250px;"/></center>
<div class="container-fluid" style="height:265px;">
<br>
<center><div>

            
            
            <form  action="customer_register.php" method="post" enctype="multipart/form-data">
                    
                    <table  width="500" align="center" border="0" bgcolor="#32327e">
                        
                        <tr align="center">
                            <td style="color: #fff" colspan="3"><h2>Create an Account</h2></td>
                        </tr>
                        <br><br>
                        <tr>
                            <td style="color: #fff" align="right"><b>Name:</b></td>
                            <td style="color: #fff"><input type="text" name="c_name"  size="40" placeholder="enter your name" required/></td>
                        </tr>
                        
                        <tr>
                            <td style="color: #fff" align="right"><b>Email:</b></td>
                            <td style="color: #fff"><input type="text" name="c_email"  size="40" placeholder="enter your emailID" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" required/></td>
                        </tr>
                        
                        <tr>
                            <td style="color: #fff" align="right"><b>Password:</b></td>
                            <td style="color: #fff"><input type="password" name="c_pass" size="40" pattern=".{6,}" placeholder="enter atleast 6 characters" required/></td>
                        </tr>
                        
                        
                        
                        
                        
                        
                    <tr align="center">
                        <td style="color: #fff" colspan="6"><input type="submit" name="register" value="Create Account" /></td>
                    </tr>
                    
                    
                    
                    </table>

                
                </form>
            
            </div>
                <!--Content wrapper ends-->
        
        
        
        <footer>
<marquee>You must register to enter www.studenthalver.com</marquee>
</footer>
    
    
<!--Main Container ends here-->


</body>
</html>
<?php 
    if(isset($_POST['register'])){
    
        
        $ip = getIp();
        
        $c_name = $_POST['c_name'];
        $c_email = $_POST['c_email'];
        $c_pass = $_POST['c_pass'];
         
     $insert_c = "insert into customers (customer_ip,customer_name,customer_email,customer_pass) values ('$ip','$c_name','$c_email','$c_pass')";
    
    
        $run_c = mysqli_query($con, $insert_c); 
        
        $_SESSION['customer_email']=$c_email; 
        
        echo "<script>alert('Account has been created successfully, Thanks!')</script>";
        
        echo "<script>window.open('http://localhost/studenthalver/home.php','_self')</script>";
        
}


?>










