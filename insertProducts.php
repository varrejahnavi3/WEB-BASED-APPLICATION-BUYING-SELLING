<!DOCTYPE>
<?php 
session_start();
include("includes/db.php");
include ("functions/functions.php");
?>

<html>
	<head>
		<title>Inserting Product</title> 
		
<script src="//tinymce.cachefly.net/4.1/tinymce.min.js"></script>
<script>
        tinymce.init({selector:'textarea'});
</script>
		
		<link rel="stylesheet" type="text/css" href="styles/styles.css" media="all"/>
	</head>
	<body>
	 <!--Main Container Starts Here-->
		<div class="main_wrapper">
		
		<!--Header Starts Here-->
			<div class="header_wrapper">			
					<img id="logo" src="images/logo.png"/>
			</div>
		<!--header ends Here-->

		<!--navigation starts-->
			<div class="menubar">
				<ul id="menu">
					<li><a href="http://localhost/studenthalver/home.php">Home</a></li>
					<li><a href="http://localhost/studenthalver/insertProduct.php">Sell</a></li>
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
					
					echo "<a href='customer_login.php' style='color:orange;'>Login</a>";
					
					}
					else {
					echo "<a href='logout.php' style='color:orange;'>Logout</a>";
					}
					
					
					
					?>
					
					
					
					</span>
			</div>
				
					<div id="products_box">
						
						<form action="insertProducts.php" method="post" enctype="multipart/form-data"> 
		
		<table align="center" width="790" border="2" bgcolor="#fff">
			
			<tr align="center">
				<td colspan="7"><h2>Insert New Product Here</h2></td>
			</tr>
			
			<tr>
				<td align="right"><b>Product Title:</b></td>
				<td><input type="text" name="product_title" size="60" required/></td>
			</tr>

			<tr>
				<td align="right"><b>Book Author:</b></td>
				<td><input type="text" name="book_author" placeholder="enter name of the book's author" size="60" /></td>
			</tr>

			<tr>
				<td align="right"><b>Book Publisher:</b></td>
				<td><input type="text" name="book_publisher" placeholder="enter name of the book's publisher" size="60"/></td>
			</tr>			
			<tr>
				<td align="right"><b>Product Category:</b></td>
				<td>
				<select name="product_cat" >
					<option>Select a Category</option>
					<?php 
		$get_cats = "select * from categories";
	
		$run_cats = mysqli_query($con, $get_cats);
	
		while ($row_cats=mysqli_fetch_array($run_cats)){
	
		$cat_id = $row_cats['cat_id']; 
		$cat_title = $row_cats['cat_title'];
	
		echo "<option value='$cat_id'>$cat_title</option>";
	
	
	}
					
					?>
				</select>
				
				
				</td>
			</tr>
			<tr>
				<td align="right"><b>Product Department:</b></td>
				<td>
				<select name="product_branch" required>
					<option>Select a Branch</option>
					<?php 
						$get_depts = "select * from departments";
	
						$run_depts = mysqli_query($con, $get_depts);
	
						while ($row_depts=mysqli_fetch_array($run_depts)){
	
								$dept_id = $row_depts['dept_id']; 
								$dept_title = $row_depts['dept_title'];
	
						echo "<option value='$dept_id'>$dept_title</option>";
	
	
						}
					
					?>
				</select>
				
				
				</td>
			</tr>
			
			<tr>
				<td align="right"><b>Product Image:</b></td>
				<td><input type="file" name="product_image" required/></td>
			</tr>
			
			<tr>
				<td align="right"><b>Product Price:</b></td>
				<td><input type="text" name="product_price" autocomplete="off" required/></td>
			</tr>
			
			<tr>
				<td align="right"><b>Product Description:</b></td>
				<td><textarea name="product_desc" cols="20" rows="10"></textarea></td>
			</tr>
			
			<tr>
				<td align="right"><b>Product Keywords:</b></td>
				<td><input type="text" name="product_keywords" size="50" required/></td>
			</tr>

			<tr>
				<td align="right"><b>Student Name:</b></td>
				<td><input type="text" name="student_name" autocomplete="off" required/></td>
			</tr>

			<tr>
				<td align="right"><b>Contact Number:</b></td>
				<td><input type="text" name="student_contact" autocomplete="off" pattern="[0789][0-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9]" required/></td>
			</tr>
			
			<tr align="center">
				<td colspan="7"><input type="submit" name="insert_post" value="Insert Product Now"/></td>
			</tr>
		
		</table>
	
	
	</form>


</body> 
</html>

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
<?php 
//if it is isset---activated/ clicked
	if(isset($_POST['insert_post'])){
		
		//getting the text data from the fields
		$product_title = $_POST['product_title'];
		$book_author = $_POST['book_author'];
		$book_publisher = $_POST['book_publisher'];
		$product_cat= $_POST['product_cat'];
		$product_branch = $_POST['product_branch'];
		$product_price = $_POST['product_price'];
		$product_desc = $_POST['product_desc'];
		$product_keywords = $_POST['product_keywords'];
		$student_name = $_POST['student_name'];
		$student_contact = $_POST['student_contact'];
	
		//getting the image from the field
		$product_image = $_FILES['product_image']['name'];
		$product_image_tmp = $_FILES['product_image']['tmp_name'];
		
		move_uploaded_file($product_image_tmp,"admin_area/product_images/$product_image");
	
		$insert_product = "insert into products (product_cat,product_branch,product_title,book_author,book_publisher,product_price,product_desc,product_image,product_keywords,student_name,student_contact) values ('$product_cat','$product_branch','$product_title','$book_author','$book_publisher','$product_price','$product_desc','$product_image','$product_keywords','$student_name','$student_contact')";
		 
		 $insert_pro = mysqli_query($con, $insert_product);
		 
		 if($insert_pro){
		 
		 echo "<script>alert('Product Has been inserted!')</script>";
		 echo "<script>window.open('http://localhost/studenthalver/home.php','_self')</script>";
		 
		 }
	}
?>



