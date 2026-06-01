<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title> ARMY WEAPONS PAGE  </title>
    </head>
    <body >
        <img align="top" src="one.jpg" width=200 height=175>
    <font size="22" color="red"> The Indian Army information system  </font>
<img align="right" src="one.jpg" width=200 height=175>

<hr size="3" noshade>
        <p><font size=5 color=black><b> army vehicle  page</b></font></p>
        <table border="2">
            <tr>
                <th><font size=5 color=black><b>weapon_name</b></font> </th>
                <th><font size=5 color=black><b>weapon_model model</b></font></th>
                <th><font size=5 color=black><b>weapon_used_for used for</b></font></th>
                <th><font size=5 color=black><b>regimenty</b></font></th>
                <th><font size=5 color=black><b>bullet_firing_rate</b></font></th>
            </tr>
        <?php
        $link= mysqli_connect("localhost", "root", "", "original");
        $query="SELECT * FROM `army_weapons` ";
         mysqli_select_db($link,"original");
        $result = mysqli_query($link, $query);
        while ($row = mysqli_fetch_array($result)){
            $weapon_name = $row[0];
            $weapon_model = $row[1];
            $weapon_used_for = $row[2];
            $regiment = $row[3];
            $bullet_firing_rate = $row[4];
            
            
          
            echo "<tr>
                   <td><font size=5 color=blue><b>$weapon_name</b></font></td>
                    <td><font size=5 color=blue><b>$weapon_model</b></font></td>
                    <td><font size=5 color=blue><b>$weapon_used_for</b></font></td>
                    <td><font size=5 color=blue><b>$regiment</b></font></td>
                    <td><font size=5 color=blue><b>$bullet_firing_rate</b></font></td>
                  </tr>";
            
        }           
        echo " army page ";
        
       
        ?>
        </table>
         
   
        <a href="user.php"><button style="height:40px;width:150px"> <b>BACK</b></button></a>
    
    </body>
</html>
