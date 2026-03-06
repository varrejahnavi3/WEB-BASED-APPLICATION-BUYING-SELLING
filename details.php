<!DOCTYPE>
<?php 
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
					<li><a href="#">My Account</a></li>
					<li><a href="#">Contact us</a></li>
					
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
						
					<div id="products_box">
					<?php
					if(isset($_GET['pro_id']))
					{
						$product_id=$_GET['pro_id'];
						$get_pro = "select * from products where product_id='$product_id'";

	$run_pro = mysqli_query($con, $get_pro);
	while($row_pro = mysqli_fetch_array($run_pro))
	{
		$pro_id = $row_pro['product_id'];
		$pro_title = $row_pro['product_title'];
		$bk_author = $row_pro['book_author'];
		$bk_publisher = $row_pro['book_publisher'];
		$pro_price = $row_pro['product_price'];
		$pro_image = $row_pro['product_image'];
		$pro_desc  = $row_pro['product_desc'];
		$stu_name = $row_pro['student_name'];
		$stu_contact = $row_pro['student_contact'];
		
		if(empty($bk_author)&&empty($bk_publisher))
		{
			echo "
			<div id='single_product'>
			<h1>$pro_title</h1>
			<img width='300' height='400' src='admin_area/product_images/$pro_image' />
			<h3><b>Price : Rs. $pro_price</b></h3>
			<p><b>Description:</b>$pro_desc</p>
			<p><b>Seller Name:</b>$stu_name</p>
			<p><b>Phone Number:</b>$stu_contact</p>
			<a href='home.php?pro_id=$pro_id'>Go Back</a>
			</div>
		";
		}
		else
		{
		echo "
			<div id='single_product'>
			<h1>$pro_title</h1>
			<img width='300' height='400' src='admin_area/product_images/$pro_image' />
			
			<h3><b>Price : Rs. $pro_price</b></h3>
			<h3><b>Author :</b>$bk_author</h3>
			<h3><b>Publisher :</b>$bk_publisher</h3>
			<p><b>Description :</b>$pro_desc</p>
			<p><b>Seller Name :</b>$stu_name</p>
			<p><b>Phone Number :</b>$stu_contact</p>
			<a href='home.php?pro_id=$pro_id'>Go Back</a>
			
			</div>
		";
		}
			}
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