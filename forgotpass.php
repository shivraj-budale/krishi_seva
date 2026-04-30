<?php

	require_once('lib/functions.php');

	$db = new db_functions();

	
	if(isset($_POST['button']))
	{
		$mobile_number=$_POST['mo_no'];  
        $otp=$_POST['pass'];
      
	}
?>
<html>

<head>
    <title>Home</title>

    <link rel="stylesheet" type="text/css" href="css/design.css" />
</head>

<body>

    <?php
		require_once('header.php');
	?>

    <div class="main">
        <h1 class="title">Sign In</h1>
        <div class="form">

            <form action="forgotpass.php" method="POST">

                <label for="mo_no">Enter Your Mobile Number
                    <br>
                    <input type="text" id="mo_no" name="mo_no" class="txtbox" placeholder="Enter Your Mobile Number"
                        required>
                </label>
                <br>




                <label for="pass">Enter Your OTP
                    <br>
                    <input type="password" id="pass" name="pass" class="txtbox" placeholder="Enter Password" required>
                </label>

                <br>
                <br>
                <input type="submit" value="Request Password" name="button" class="button">
            </form>
            <a href="login.php" class="fr_pass">Know your password? click here</a>
        </div>
    </div>
    <?php
		require_once('footer.php');
	?>


</body>

</html>