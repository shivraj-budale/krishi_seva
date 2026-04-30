<?php
require_once('lib/functions.php');

$db=new db_functions();


?>
<html>

<head>
    <title>
        Implemnts Report
    </title>
</head>

<body>


    <?php
    require_once('header.php');
    ?>

    <table border="2" cellspacing="2" cellpadding="10">
            <thead>
            <th>
                Sr. No.
            </th>
            <th>
                Id
            </th>
            <th>
                Part Name
            </th>
            <th>
                Compatible With
            </th>
            <th>
                Description
            </th>
            <th>
                City
            </th>
            <th>
                Phone Number
            </th>
            <th>
                Reg No
            </th>
            <th>
                Date
            </th>
            <th>
                Time
            </th>
            <th>
                Action
            </th>
            <th>
                Action
            </th>

        </thead>
        <tbody>

        <?php

            $retdata=array();
            $row=0;
            $retdata =  $db->get_tractor_implemnts_data();
          
         
                foreach($retdata as $data)
                {
                    $sr=$row+1;
                    $id=$retdata[$row][0];
                    $partname=$retdata[$row][1];
                    $compatible_with=$retdata[$row][2];
                    $description=$retdata[$row][3];
                    $city=$retdata[$row][4];
                    $expected_price=$retdata[$row][5];
                    $phone_no1=$retdata[$row][6];
                    $phone_no2=$retdata[$row][7];
                    $reg=$retdata[$row][8];
                    $date=$retdata[$row][9];
                    $time=$retdata[$row][10];

                    ?>
                    <tr>
                    <td><?php echo $sr ?></td> 
                    <tr></tr><?php


               
            }


        ?>
            
        </tbody>


    </table>





    <?php
    require_once('footer.php')
    ?>

</body>

</html>