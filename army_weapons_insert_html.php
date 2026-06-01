<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title> ARMY WEAPONS PAGE </title>
    </head>
    <body background="w1.jpeg">
        <img align="top" src="one.jpg" width=200 height=175>
    <font size="22" color="red"> The Indian Army information system  </font>
<img align="right" src="one.jpg" width=200 height=175>

<hr size="3" noshade>
    <center>   
<form action="army_weapons_insert_page.php" method="post"> 
          <font size="5" color="white"> <b>  WEAPON NAME::  </b> </font> <input type="text" name="t1" style="height:25px;width:400px"><br>
           <font size="5" color="white"> <b> WEAPON MODEL:: </b> </font><input type="text" name="t2" style="height:25px;width:400px"><br>
            <font size="5" color="white"> <b>WEAPON  USED FOR:: </b> </font><input type="text" name="t3" style="height:25px;width:350px"><br>
            <font size="5" color="white"> <b>REGIMENT:: </b> </font><input type="text" name="t4" style="height:25px;width:400px"><br>
            <font size="5" color="white"> <b> BULLET FIRING RATE :: </b> </font><input type="text" name="t5" style="height:25px;width:350px"><br>
       <input type="submit" value="INSERT" style="height:40px;width:150px">
       </form>
    </center>
    <center>
        <br><br>
        <a href="admin.php"><button style="height:40px;width:150px"> <b>ADMIN</b></button></a>
    </center>
    </body>
</html>
