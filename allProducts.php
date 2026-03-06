<!DOCTYPE>
<?php 
session_start();
include("includes/db.php");
include ("functions/functions.php");
?>

<html>
	<head>
		<title>My College Store</title>
		
		<link rel="stylesheet" type="text/css" href="styles/styles.css" media="all"/>

	</head>
	<body>
	 <!--Main Container Starts Here-->
		<div class="main_wrapper">
		
		<!--Header Starts Here-->
			<div class="header_wrapper">			
					<img id="logo" src="images/logo.png"/>
			</div>
		<!--Header Endss Here-->

		<!--Navigation Starts-->
			<div class="menubar">
				<ul id="menu">
					<li><a href="http://localhost/studenthalver/home.php">Home</a></li>
					<li><a href="http://localhost/studenthalver/insertProducts.php">Sell</a></li>
					<li><a href="http://localhost/studenthalver/allProducts.php">Buy</a></li>
					<li><a href="http://localhost/studenthalver/customer/my_account.php">My Account</a></li>
					<li><a href="#">ContactUs</a></li>
					
					
				</ul>
				<div id="form">
					<form method="get" action="results.php" enctype="multipart/form-data">
						<input type="text" name="user_query" placeholder="search for a product" />
						<input type="submit" name="search" value="search"/>
					</form>
				</div>
			</div>
		<!--Navigation Ends-->
		
		<!--Content Wrapper Starts-->
			<div class="content_wrapper">
				<div id="sidebar">
					<div id="sidebar_title">Categories</div>
				
					<ul id="cats">
					
					<?php getCats(); ?>
						
					</ul> 
					
				
				<div id="sidebar_title">Departments</div>
				
					<ul id="cats">
						<?php getDepts(); ?>
					</ul> 
					
				</div>
				</div>		

				<div id="content_area">
					<div id="login"> 
					
					<span style="float:right; font-size:17px; padding:5px; line-height:40px;">
					
					<?php 
					if(isset($_SESSION['customer_email'])){
					echo "<b>Welcome:</b>" . $_SESSION['customer_email'] . "<b style='color:yellow;'></b>" ;
					}
					else {
					echo "<b>Welcome Guest:</b>";
					}
					?>
					
					
					<?php 
					if(!isset($_SESSION['customer_email'])){
					
					echo "<a href='index.php' style='color:orange;'>Login</a>";
					
					}
					else {
					echo "<a href='logout.php' style='color:orange;'>Logout</a>";
					}
					
					
					
					?>
					
					
					
					</span>
			</div>
					<div id="products_box">
					
					<?php
					
	$get_pro = "select * from products";
	$run_pro = mysqli_query($con, $get_pro);
		while($row_pro = mysqli_fetch_array($run_pro))
		{
		$pro_id = $row_pro['product_id'];
		$pro_cat = $row_pro['product_cat'];
		$pro_branch = $row_pro['product_branch'];
		$pro_title = $row_pro['product_title'];
		$pro_price = $row_pro['product_price'];
		$pro_image = $row_pro['product_image'];

		echo "
			<div id='single_product'>
			<h3>$pro_title</h3>
			<img src='admin_area/product_images/$pro_image' width='180' height='180' />
			<p><b>Rs. $pro_price</b></p>
			<a href='check.php?pro_id=$pro_id'>Details</a>
			</div>
		";
		}
		?>
					</div>
				</div>	
			</div>	
		<!--Content Wrapper Ends-->
		</div>

		<!--Footer Starts Here-->
			<div id="footer">
				<h3 style="text-align:center; padding-top:30px;">&copy; 2017 by www.StudentHalver.com</h3>
			</div>
		<!--Footer Ends Here-->
		
		
		<!--Main Container Starts Here-->
	</div>
	</body>
</html>