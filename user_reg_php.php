<?php
        // put your code here

        $link= mysqli_connect("localhost", "root", "", "original_1");
        mysqli_select_db($link,"original_1");
        
        $query="INSERT INTO `user_reg`(`user_name`, `user_uid`, `user_dob`, `user_mail`, `user_uname`, `user_password`) VALUES ('" . $_POST["u1"] ."','" . $_POST["u2"] . "','" . $_POST["u3"] . "','" . $_POST["u4"]   ."','" . $_POST["u5"] . "','" . $_POST["u6"] . "') ";
         if(mysqli_query($link, $query))
         {
             echo 'succesfully inserted';
         }
        echo "this page is the main page";
        
        ?>
 

<br>
<br>
<br><a href="user_details_page.php"><input type="button"  value="click to view"></a>