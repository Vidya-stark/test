<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>USER DFETAILS PAGE </title>
    </head>
    <body >
        <img align="top" src="one.jpg" width=200 height=175>
    <font size="22" color="red"> The Indian Army information system  </font>
<img align="right" src="one.jpg" width=200 height=175>

<hr size="3" noshade>
        <p><font size=5 color=red> <b>army vehicle  page</b></font></p>
        <table border="2">
            <tr>
                <th><font size=5 color=red>user  name</b></font></th>
                <th><font size=5 color=red>user dob</b></font></th>
                <th><font size=5 color=red>user uid</b></font></th>
                <th><font size=5 color=red>user mail</b></font></th>
                <th><font size=5 color=red>user username</b></font></th>
                <th><font size=5 color=red>user password</b></font></th>
            </tr>
        <?php
        $link= mysqli_connect("localhost", "root", "", "original_1");
        $query="SELECT * FROM `user_reg`";
         mysqli_select_db($link,"original_1");
        $result = mysqli_query($link, $query);
        while ($row = mysqli_fetch_array($result)){
            $user_name = $row[0];
            $use_uid = $row[1];
            $user_dob = $row[2];
            $user_mail = $row[3];
            $user_uname = $row[4];
            $user_password = $row[5];
            
          
            echo "<tr>
                   <td><font size=5 color=red><b>$user_name</b></font></td>
                    <td><font size=5 color=red><b>$use_uid</b></font></td>
                    <td><font size=5 color=red><b>$user_dob</b></font></td>
                    <td><font size=5 color=red><b>$user_mail</b></font></td>
                    <td><font size=5 color=red><b>$user_uname</b></font></td>
                        <td><font size=5 color=red><b>$user_password</b></font></td>
                    
                  </tr>";
            
        }           
        
        
       
        ?>
        </table>
        <a href="admin_login.php"><button style="height:40px;width:150px"> <b> ADMIN</b></button></a>
        <a href="user_login_page.php"><button style="height:40px;width:150px"> <b>USER</b></button></a>
    </body>
</html>
