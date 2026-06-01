<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>ARMY VEHICLE PAGE</title>
    </head>
    <body                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         >
        <img align="top" src="one.jpg" width=200 height=175>
    <font size="22" color="red"> The Indian Army information system  </font>
<img align="right" src="one.jpg" width=200 height=175>

<hr size="3" noshade>
        <p> <font size=5 color=black><b>army vehicle  page</b></font></p>
        <table border="2" >
            <tr>
                <th><font size=5 color=black><b>vehicle name</b></font></th>
                <th><font size=5 color=black><b>vehicle model</b></font></th>
                <th><font size=5 color=black><b>vehicle used for</b></font></th>
                <th><font size=5 color=black><b>specilization</b></font></th>
            </tr>
        <?php
        $link= mysqli_connect("localhost", "root", "", "original");
        $query="SELECT * FROM `army_vehicle` ";
         mysqli_select_db($link,"original");
        $result = mysqli_query($link, $query);
        while ($row = mysqli_fetch_array($result)){
            $vehicle_name = $row[0];
            $vehicle_model = $row[1];
            $used_for = $row[2];
            $specified = $row[3];
            
          
            echo "<tr>
                   <td><font size=5 color=blue><b>$vehicle_name</b></font></td>
                    <td><font size=5 color=blue><b>$vehicle_model</b></font></td>
                    <td><font size=5 color=blue><b>$used_for</b></font></td>
                    <td><font size=5 color=blue><b>$specified</b></font></td>
                    
                  </tr>";
            
        }           
        
        
       
        ?>
        </table>
         <a href="user.php"><button style="height:40px;width:150px"> <b>BACK</b></button></a>
         
    </body>
</html>
