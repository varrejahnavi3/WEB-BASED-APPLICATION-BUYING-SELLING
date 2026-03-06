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
height: 30px;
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
<center><h style="color:#fff; font-size:30px;"> Welcome to Student Halver</h></span></center>
</nav>
<br><br><br><br>
<center><img src="images/logos.png" style="width: 250px; height:250px;"/></center>
<div class="container-fluid" style="height:265px;">
<br>
<center><div>
    <form method="post" action=""> 
        
        <table align="center" width="500"  border="0" bgcolor="#32327e"> 
            
            <tr align="center">
                <td colspan="3"><h2 style="color: #fff">Login or Register to Buy!</h2></td>
            </tr>
            
            <tr height="20px">
                <td style="color: #fff" align="right"><b>Email:</b></td>
                <td style="color: #fff"><input type="text" name="email" placeholder="enter email" size="40" required/></td>
            </tr>
            
            <tr>
                <td style="color: #fff" align="right"><b>Password:</b></td>
                <td style="color: #fff"><input type="password" name="pass" placeholder="enter password" size="40" required/></td>
            </tr>
            
            
            
            <tr style="color: #fff" align="center">
                <td  style="color: #fff" colspan="3"><input type="submit" name="login" value="Login" /></td>
            </tr>
            
        
        
        </table> 
    
            <h2 style="padding-left:100px;"><a href="customer_register.php" style="text-decoration:none; text-align: left; color:#fff">New User? Register Here</a></h2>

    
    </form>
</div>


<footer>
<marquee>You must login to enter www.studenthalver.com</marquee>
</footer>
</body>
</html>
<?php 
    if(isset($_POST['login'])){
    
        $c_email = $_POST['email'];
        $c_pass = $_POST['pass'];
        
        $sel_c = "select * from customers where customer_pass='$c_pass' AND customer_email='$c_email'";
        
        $run_c = mysqli_query($con, $sel_c);
        
        $check_customer = mysqli_num_rows($run_c); 
        
        if($check_customer==0){
        
        echo "<script>alert('Password or email is incorrect, plz try again!')</script>";
        exit();
        }
        $ip = getIp(); 
        
        
        
        if($check_customer>0){
        
        $_SESSION['customer_email']=$c_email; 
        
        echo "<script>alert('You logged in successfully, Thanks!')</script>";
        echo "<script>window.open('http://localhost/studenthalver/home.php','_self')</script>";
        
        }
        
    }
    
    
    ?>
    

