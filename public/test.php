<?php
$to = "rahulsaxena.indian@gmail.com";
$subject = "My subject";
$txt = "Hello world!";
$headers = "From: info@theatreprofessionals.co.in" . "\r\n" ."CC: rahukumartiwari.indian.com";
if(mail($to,$subject,$txt,$headers))
	echo "Yes";
else
	echo "No";

print_r(error_get_last());
//phpinfo();
echo "Hello<hr>";
$cmd ='ls';
exec($cmd,$o);
print_r($o);
echo shell_exec('ls');
?>
