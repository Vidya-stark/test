<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>  ARMY NOTIFICATION PAGE </title>
    </head>
    <body  >
        <img align="top" src="one.jpg" width=200 height=175>
    <font size="22" color="red"> The Indian Army information system  </font>
<img align="right" src="one.jpg" width=200 height=175>

<hr size="3" noshade>
        <p><font size=5 color=black><b> ARMY NOTIFICATION PAGE</b></font></p>
        <table border="2" >
            <tr>
                <th> <font size=5 color=black>notification  name</b></font></th>
                <th> <font size=5 color=black>notification number</b></font></th>
                <th> <font size=5 color=black>notification type</b></font></th>
                <th> <font size=5 color=black>applicable for </b></font></th>
               
            </tr>
        <?php
        $link= mysqli_connect("localhost", "root", "", "original");
        $query="SELECT * FROM `army_notification`";
         mysqli_select_db($link,"original");
        $result = mysqli_query($link, $query);
        while ($row = mysqli_fetch_array($result)){
            $notification_name = $row[0];
            $notification_number = $row[1];
            $notification_type = $row[2];
            $notification_applicable = $row[3];
            
            
          
            echo "<tr>
                   <td><font size=5 color=black><b>$notification_name</b></font></td>
                    <td><font size=5 color=black><b>$notification_number</b></font></td>
                    <td><font size=5 color=black><b>$notification_type</b></font></td>
                    <td><font size=5 color=black><b>$notification_applicable</b></font></td>
                    
                    
                  </tr>";
            
        }           
        
        
       
        ?>
        </table>
    
        <a href="user.php"><button style="height:40px;width:150px"><b>BACK</b></button></a>
    
    </body>
</html>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        // put your code here
        ?>
    </body>
</html>
