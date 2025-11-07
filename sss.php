<?php
//echo "1) ".basename("etc/php.ini");

//------------

/*$filename="/path/to/foo.txt";
if(file_exists($filename)){
    echo "پرونده $filename در حافظه موجود است";
}else {
    echo "پرونده $filename در حافظه موجود نیست";
}*/

//------------

/*$target_dir="/www/htdocs/inc/lib.inc.php";
echo pathinfo($target_dir,PATHINFO_DIRNAME)."<br>";
echo pathinfo($target_dir,PATHINFO_BASENAME)."<br>";
echo pathinfo($target_dir,PATHINFO_EXTENSION)."<br>";
echo pathinfo($target_dir,PATHINFO_FILENAME)."<br>";*/

//-------------

$info=getimagesize("/img/clock.jpg");
echo "<img src='/img/clock.jpg' $info[3] alt='getimagesize() example'>";
?>