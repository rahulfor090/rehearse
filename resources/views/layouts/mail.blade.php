<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta  name="viewport" content="width=device-width, initial-scale=1">
<title>The Rehearse</title>
<style>
.logo img{ max-width:100%;}
</style>
</head>
<body>
<table width="100%" border="0" align="center" cellpadding="20" cellspacing="0" style="max-width:700px; font-family:'Trebuchet MS', Arial, Helvetica, sans-serif;color:#fff; font-size:14px;">
  <tr bgcolor="#034e78" height="75px;">
      <td>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td class="logo">
                <img src="{{asset('images/logonew.png')}}"/>
            </td>
             <td align="right"><a href="mailto:rehearse@theatreprofessionals.co.in" target="_blank" style="color:#FFF; text-decoration:none;">rehearse@theatreprofessionals.co.in</a><br> 
                 <a href="tel:+91-9834228737" style="color:#FFF; text-decoration:none;">+91-9834228737</a>
                 </td>
          </tr>
        </table>
     </td>
  </tr>
 
  <tr bgcolor="#dedede">
    <td>
   		@yield('content')
   	</td>
  </tr>
  <tr bgcolor="#014d6e">
    <td> 
        <p>Copyright ©<?php echo date("Y"); ?> Rehearse. All rights reserved. 
  </tr>
</table>
</body>
</html>
