<?php
function myheader(){
    $menubar=array("Home","About","Projects","Service","Contact Me");

    echo "<header><nav><ul>";
    foreach($menubar as $nav){
       echo "<li>$nav</li>";
    }
    echo "</u></nav>";
    echo"<div id='hero'><h1>Welcome to this site!</h1></div>";
    echo"</header>";
}
myheader();
?>