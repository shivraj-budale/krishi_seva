-
  <?php
  	$x				=	1;
  	$flag			=	0;
  	if (isset($_POST["save_btn"])) {

  	$fileName = $_FILES["excel_file"]["tmp_name"];

      if ($_FILES["excel_file"]["size"] > 0) {

          $file = fopen($fileName, "r");

          while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
			  echo $x;
			  echo " =";
              if (isset($column[0])) {
                 echo $name = $column[0];
              }
			  echo "+";
  			 if (isset($column[1])) {
                 echo $mobile = $column[1];
              }
			  echo "+";
  			if (isset($column[2])) {
                 echo $email = $column[2];
              }
			echo "+";
  			if (isset($column[3])) {
                 echo $gender = $column[3];
              }
			  

			echo "<br />";
  			
  			$x++;
          }
      }
  }
  ?>


<form action="excel_upload.php" method="POST" enctype="multipart/form-data">
	<input type="file" name="excel_file" />
	<input type="submit" name="save_btn" />
</form>
</body>
</html>