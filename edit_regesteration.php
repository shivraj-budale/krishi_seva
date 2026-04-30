<?php
require_once('lib/functions.php');
$db = new db_functions();


$flag = 0;
if(isset($_GET['edit_id']))
{
    $var_edit_id	=	$_GET['edit_id'];
    
    $_SESSION['edit_id']	=	$var_edit_id;
}
else if(isset($_SESSION['edit_id']))
{
    $var_edit_id	=	$_SESSION['edit_id'];
}

if(isset($_POST['submit']))
	{
		$full_name	=	$_POST['full_name'];
		$phone_number=$_POST['phone_number'];
        $email_id=$_POST['email_id'];
        $profession=$_POST['profession'];
        $password=$_POST['password'];

        if($db->update_user_record($full_name,$phone_number,$email_id,$profession,$password,$var_edit_id))
		{
			$flag = 1;
		}
		else{
			$flag = 2;
		}
    }

    $user_data=array();
    $user_data=$db->get_previous_user_data($var_edit_id);


    if(!empty($user_data))
    {
        $ret_name=$user_data[0];
        $ret_phone_no=$user_data[1];
        $ret_email_id=$user_data[2];
        $ret_profession=$user_data[3];
        $ret_password=$user_data[4];
    }

?>

<html>

<head>
    <title>Edit-User-Record</title>

    <link rel="stylesheet" type="text/css" href="css/design.css" />
</head>

<body>

    <?php
		require_once('header.php');
	?>

    <div class="main">

    <h1 class="title">Registeration Editing Form</h1>

    <?php

        if($flag==1)
        {
           ?> <h1 class="success_msg">User-record Updated Successfully</h1><?php
        }

        elseif($flag==2)
        {
            ?><h1 class="failed_msg">User-Record Updation Failed</h1><?php
        }

    ?>


        <div class="form">

            <form action="edit_regesteration.php" method="POST">
                <label for="full_name">Enter Your Full Name
                    <br>
                    <input type="text" name="full_name" class="txtbox" placeholder="Enter Your Full Name" required value="<?php echo $ret_name; ?>">
                </label>
                <br>
                <label for="ph_no">Enter Your Mobile Number
                    <br>
                    <input type="text" name="phone_number" class="txtbox" placeholder="Enter Your Mobile Number" required value="<?php echo $ret_phone_no; ?>">
                </label>
                <br>
                <label for="email_id">Enter Your Email-ID
                    <br>
                    <input type="email" name="email_id" class="txtbox" placeholder="Enter Your Email-Address" required value="<?php echo $ret_email_id; ?>">
                </label>
                <br>
                <br>
                <select name="profession" id="profession" class="select_lists">
                    <option value="<?php echo $ret_profession; ?>"><?php echo $ret_profession; ?></option>
                    <option value="">Select Your Profession</option>
                    <option value="Farmer">Farmer</option>
                    <option value="Crop Whole Seller">Crop Whole Seller</option>
                    <option value="Agribuissness">Agribuissness</option>
                </select>
                <br>
                <br>
                <label for="password">Enter Password
                    <br>
                    <input type="password" id="password" name="password" class="txtbox" placeholder="Enter Password"
                        required value="<?php echo $ret_password; ?>">
                </label>

                <br>
                <br>
                <input type="submit" value="Save Changes" name="submit" class="button">
            </form>
        </div>


    </div>

    <?php
		require_once('footer.php');
	?>


</body>

</html>