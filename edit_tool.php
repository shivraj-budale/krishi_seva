<?php

	require_once('lib/functions.php');

	$db = new db_functions();

	
	
	$flag=0;
   

    if(isset($_GET['edit_id']))
		{
			$var_edit_id	=	$_GET['edit_id'];
			
			$_SESSION['edit_id']	=	$var_edit_id;
		}
else if(isset($_SESSION['edit_id']))
		{
			$var_edit_id	=	$_SESSION['edit_id'];
		}
     $data=array();
     $data=$db->get_tool_data_id($var_edit_id);
     $ret_id=$data[0];
     $ret_part_name=$data[1];
	 $ret_compatible_with=$data[2];
     $ret_discription=$data[3];
     $ret_city=$data[4];
     $ret_image=$data[5];
     $ret_price=$data[6];
     $ret_mobile1=$data[7];
     $ret_mobile2=$data[8];
     $ret_reg_no=$data[9];
     $ret_date=$data[10];
     $ret_time=$data[11];
            
	if(isset($_POST['button']))
	{

		$target_path = "assets\images\_tractor_part_images/";  
		
		//Get file name and concat to target folder
		$target_path = $target_path.basename( $_FILES['part_image']['name']);   
		 		
		if(move_uploaded_file($_FILES['part_image']['tmp_name'], $target_path)) {  
			echo "File uploaded successfully!";  
		} 
		else
		{  
			echo "Sorry, file not uploaded, please try again!";  
		}  


		$image= basename( $_FILES['part_image']['name']);
		$part_name = $_POST['part_name'];
		$compatible_with = $_POST['compatible_with'];
		$part_description= $_POST['description'];
		$city = $_POST['city'];
		$price_range=$_POST['part_price'];
		$ph_no1=$_POST['ph_no1'];
        $ph_no2=$_POST['ph_no2'];
		$reg_no=9373118991;

		if($db->save_parts_id($part_name,$compatible_with,$part_description,$city,$price_range,$image,$ph_no1,$ph_no2,$reg_no,$var_edit_id))
		{
			$flag=1;
		}
		else
		{
			$flag=2;
		}


	}

	
	
?>
<html>
<head>
	<title>Add Tractor implements For Rent</title>
	
	<link rel="stylesheet" type="text/css" href="css/design.css" />
</head>
<body>
	
	<?php
		require_once('header.php');
	?>
	
	<div class="main">
		<h1 class="title">Add Tractor implements for Rent</h1>

		<?php

		 if($flag==1)
			{
		?>		
			<div class="success_msg">Tractor implements Added For Rent Successful</div>
		<?php	
			}
			else if($flag==2)
			{
		?>
			<div class="failed_msg">Failed,Tractor implement Not Added For Rent</div>
		<?php	
			}
		?>

	<div class="form" >

		<form action="edit_tool.php" method="POST" enctype="multipart/form-data">

		<label for="part_name">Enter Tractor implements Name 
		<input type="text" name="part_name"  class="txtbox" value="<?php echo $ret_part_name; ?>">
		</label>

		<label for="compatible_with">The Tractor implements Is Compatible With
		<input type="text" name="compatible_with"  class="txtbox" value="<?php echo $ret_compatible_with ;?>">
		</label>

		<label for="description">Enter The Description Of Tractor implements
		<input type="text" name="description"  class="txtbox" value="<?php echo $ret_discription; ?>">
		</label>

		<label for="city">Enter The City Where The Service Is Available
		<input type="text" name="city"  class="txtbox" value="<?php echo $ret_city; ?>">
		</label>

		<label for="part_image">Enter The Image Of Tractor implements
		<input type="file" name="part_image"  class="txtbox" >
		</label>

		<label for="part_price">Enter Expected Price Range
		<input type="text" name="part_price" class="txtbox" value="<?php echo $ret_price; ?>">
		</label>


		<label for="ph_no1">Enter Contact/Whatsapp Number
		<input type="text" name="ph_no1"  class="txtbox" value="<?php echo $ret_mobile1; ?>"">
		</label>

		
		<label for="ph_no2">Enter Alternate Contact/Whatsapp Number
		<input type="text" name="ph_no2" class="txtbox" value="<?php echo $ret_mobile2; ?>">
		</label>
			<br><br>

		<input type="submit" value="Add Crop For Sale" name="button" class="button">

		</form>
	</div>

	</div>
	
	<?php
		require_once('footer.php');
	?>
	
	
</body>
</html>