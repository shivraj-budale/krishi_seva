<?php

	require_once('lib/functions.php');

	$db = new db_functions();

	$flag=0;

	if(isset($_GET['login']))
	{
		$flag=5;
	}

	if(isset($_GET['logout']))
	{
		unset($_SESSION['mobile_no']);
	}

	if(isset($_POST['button']))
	{
		$mobile_number=$_POST['mo_no'];  
        $password=$_POST['pass'];
		
		$ret_password=$db->get_password($mobile_number);
		if($ret_password==$password)
		{
			$flag=1;
			
			$_SESSION['mobile_no']=$mobile_number;
			header("Location:profile.php");
		}
		else
		{
			$flag=2;
		}
	}
?>
<html>
<head>
	<title>Sign In</title>
	
	<link rel="stylesheet" type="text/css" href="css/design.css" />
</head>
<body style="background-image: url('tool_background.avif');background-size:cover;background-repeat:no-repeat;background-position:center;background-attachment:fixed;">
	
	<?php
		require_once('header.php');
	?>
	
	<div class="main">
		<br>
		<br><br>
        <h1 class="title">Sign In</h1>
		<?php
		
		if($flag==5)
		{
			?><h1 class="failed_msg">Please Login</h1><?php
		}
		elseif($flag==2)
		{
			?><h1 class="failed_msg">Login Failed</h1><?php
		}
		
		?>
    <div class="form">

<form action="login.php" method="POST">

    <label for="mo_no">Enter Your Mobile Number 
    <br>
        <input type="text" id="mo_no" name="mo_no" class="txtbox" placeholder="Enter Your Mobile Number" required>
    </label>
    <br>
    
    
   

    <label for="pass">Enter Password 
    <br>
        <input type="password" id="pass" name="pass" class="txtbox" placeholder="Enter Password" required>
    </label>
   
    <br>
    <br>
    <input type="submit"value="Login to Account" name="button" class="button">
</form>
<a href="forgotpass.php" class="fr_pass">Forgot Password ? click here</a> <br>
<a href="registeration.php" class="fr_pass">Do Not Have A Account ? click here </a>
</div>

	</div>
	
	<?php
		require_once('footer.php');
	?>
	
	
</body>
</html>