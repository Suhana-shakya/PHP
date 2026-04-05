<?php
$filename="D:\BCA 3rd Sem\OOPinJava\input.txt";
$fp=fopen($filename,"r");
$content=fread($fp,filesize($filename));
echo "$content "."<br>";
fclose($fp);

$filename="D:\BCA 3rd Sem\OOPinJava\input.txt";
$fp=fopen($filename,"w");
fwrite($fp,'PHP is a Scripting');
echo 'File written successfully <br>';
fclose($fp);

$filename="D:\BCA 3rd Sem\OOPinJava\input.txt";
$fp=fopen($filename,"a");
$data=" This is a new line of text.";
fwrite($fp,$data);
echo "File updated successfully";
fclose($fp);
?>