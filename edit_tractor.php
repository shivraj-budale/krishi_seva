<?php

require_once('lib/functions.php');

$db= new db_functions();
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
        $data=$db->get_mytractor_data_id($var_edit_id);

        $ret_id=$data[0];
        $ret_tractor_company=$data[1];
        $ret_tractor_model=$data[2];
        $ret_tractor_type=$data[3];
        $ret_tractor_no=$data[4];
        $ret_drive=$data[5];
        $ret_price_range=$data[6];
        $ret_image=$data[7];
        $ret_city=$data[8];
        $ret_mobile1=$data[9];
        $ret_mobile2=$data[10];
        $ret_reg_no=$data[11];
        $ret_date=$data[12];
        $ret_time=$data[13];



if(isset($_POST['button']))
	{
		$target_path = "assets\images\_tractor_images/";  
			
			//Get file name and concat to target folder
			$target_path = $target_path.basename( $_FILES['image']['name']);   
					
			if(move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {  

				echo "File uploaded successfully!";  
			} else{  
				echo "Sorry, file not uploaded, please try again!";  
			}  

			$image=basename( $_FILES['image']['name']); 

            $tractor_company=$_POST['tractor_company'];
            $tractor_model=$_POST['tractor_model'];
            $tractor_type=$_POST['tractor_type'];
            $tractor_no=$_POST['tractor_no'];
            $driver=$_POST['driver'];
            $expected_price=$_POST['expected_price'];
            $city=$_POST['city'];
            $phone_no1=$_POST['ph_no1'];
            $phone_no2=$_POST['ph_no2'];
            $reg_no=9373118991;

            if($db->save_edit_tractor($tractor_company,$tractor_model,$tractor_type,$tractor_no,$driver,$expected_price,$image,$city,$phone_no1,$phone_no2,$reg_no,$var_edit_id))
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
	<title>Add Tractor For Rent</title>
	
	<link rel="stylesheet" type="text/css" href="css/design.css" />
</head>
<body  style="background-image: url('tool_background.avif');background-size:cover;background-repeat:no-repeat;background-position:center">
	
	<?php
		require_once('header.php');
	?>
	
	<div class="main">
        <h1 class="title">Add Tractor For Rent </h1>

        <?php
		
		 if($flag==1)
			{
		?>		
			<div class="success_msg">Tractor Detials Updated Successfully</div>
		<?php	
			}
			else if($flag==2)
			{
		?>
			<div class="failed_msg">Failed, tractor Details were not Updated</div>
		<?php	
			}
       
		?>
        <div class="form">
            <form action="edit_tractor.php" method="POST" enctype="multipart/form-data">
                <label for="tractor_company">Enter Tractor Company Name
                    <input type="text" name="tractor_company" class="txtbox" value="<?php echo $ret_tractor_company ;?>">
                </label>
                <label for="tractor_company">Enter Tractor Model
                    <input type="text" name="tractor_model" class="txtbox" value="<?php echo $ret_tractor_model ;?>">
                </label>
                <label for="tractor_type">Enter Tractor type
                    <input type="text" name="tractor_type" class="txtbox" value="<?php echo $ret_tractor_type ;?>">
                </label>
                <label for="tractor_no">Enter Tractor No
                    <input type="text" name="tractor_no" class="txtbox" value="<?php echo $ret_tractor_no ;?>">
                </label>
                <select name="driver"  style="width: 300px;height:25px;margin:10px;">
                    <option value="<?php echo $ret_drive ;?>"><?php echo $ret_drive ;?></option>
				<option value="">with driver/Without driver</option>
				<option value="With driver">With Driver</option>
				<option value="Without driver">With Out Driver</option>
			    </select>
                <label for="expected_price">Enter Expected Price Per Acre
                    <input type="text" name="expected_price" class="txtbox" value="<?php echo $ret_price_range ;?>">
                </label>
               
                <label for="image" style="margin: 10px;">Enter image of Tractor
                    <br>
                    <input type="file" name="image" class="txtbox" style="width:200px;margin:10px;">
                </label>
                
                <label for="city">Enter the city where the Service Is available
                    <input type="text" name="city" class="txtbox" value="<?php echo $ret_city ;?>">
                </label>
                

                <label for="ph_no1">Enter Contact/Whatsapp Number
                    <input type="text" name="ph_no1" id="ph_no1" class="txtbox" value="<?php echo $ret_mobile1 ;?>">
                    </label>

		
                <label for="ph_no2">Enter Alternate Contact/Whatsapp Number
                <input type="text" name="ph_no2" id="ph_no2" class="txtbox" value="<?php echo $ret_mobile2 ;?>">
                </label>
		<br>
      
			<br>

		<input type="submit" value="Add Crop For Sale" name="button" class="button" style="height: 30px;">
		</form>
                
            </form>
        </div>
	
	</div>
	
	<?php
		require_once('footer.php');
	?>
	
	
</body>
</html>