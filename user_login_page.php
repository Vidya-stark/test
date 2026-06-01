<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title> USER LOGIN PAGE </title>
    </head>
    <body background="k1.jpeg">
        <img align="top" src="one.jpg" width=200 height=175>
    <font size="22" color="red"> The Indian Army information system  </font>
<img align="right" src="one.jpg" width=200 height=175>

<hr size="3" noshade>
    <center>
        <p><font size=5 color=red><b>USER LOGIN PAGE</b></font></p>
    </center>
         <script type="text/javascript">
    function lo()
        {
            var username=document.getElementById("u").value;
            var password=document.getElementById("i").value;
            if(username=="user" && password=="password")
                 {window.location = "user.php";}
                
            else
                alert('incorrect');
        }
    </script>
    <div id="id1"  style="margin-top:20%; margin-left:10%;font-size: 50px;">
     <label>ID:
    <input type="text" id='u' ></label>
    <label>Password:
    <input type="password" id='i'></label>
    <input type="button" value="Submit" style="height:40px;width:150px" onclick="lo()">
    </div>
       
    </body>
</html>
