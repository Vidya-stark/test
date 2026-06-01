<?php
        // put your code here

        $link= mysqli_connect("localhost", "root", "", "original");
        mysqli_select_db($link,"original");
        
        $query="INSERT INTO `army_notification`(`notification_name`, `notification_number`, `notification_type`, `notification_applicable`) VALUES ('" . $_POST["t1"] ."','" . $_POST["t2"] ."','" . $_POST["t3"] ."','" . $_POST["t4"] ."') ";
         if(mysqli_query($link, $query))
         {
             echo 'succesfully inserted';
         }
       
        
        ?>


<br>
<br>
<br><a href="admin.php"><input type="button"  value="click"></a>