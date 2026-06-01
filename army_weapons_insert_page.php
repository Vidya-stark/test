<?php
        // put your code here
        $link= mysqli_connect("localhost", "root", "", "original");
        mysqli_select_db($link,"original");
        
        $query="INSERT INTO `army_weapons`(`weapon_name`, `weapon_model`, `weapon_used_for`, `regiment`, `bullet_firing_rate`) VALUES ('" . $_POST["t1"] ."','" . $_POST["t2"] . "','" . $_POST["t3"] . "','" . $_POST["t4"]   ."','" . $_POST["t5"] . "') ";
         if(mysqli_query($link, $query))
         {
             echo 'succesfully inserted';
         }
        echo "this page is the main page";
        
        ?>


<br>
<br>
<br><a href="army_weapons_display_page.php"><input type="button"  value="to check "></a>