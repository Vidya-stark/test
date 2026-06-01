<?php
        // put your code here
        $link= mysqli_connect("localhost", "root", "", "original");
        mysqli_select_db($link,"original");
        
        $query="INSERT INTO `army_vehicle`(`vehicle_name`, `vehicle_model`, `used_for`, `specified`) VALUES ('" . $_POST["t1"] ."','" . $_POST["t2"] . "','" . $_POST["t3"] . "','" . $_POST["t4"]   ."') ";
         if(mysqli_query($link, $query))
         {
             echo 'succesfully inserted';
         }
        echo "this page is the main page";
        
        ?>


<br>
<br>
<br><a href="army_vehicle_display_page.php"><input type="button"  value="to check "></a>