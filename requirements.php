<?php
if ((int)phpversion() > 7) {
    echo "<h1>Current PHP Version is : " . phpversion() . " , but this project requires php version 7.x</h1>";
    exit;
}
