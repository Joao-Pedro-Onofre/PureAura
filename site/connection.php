<?php

# CONNECTING TO DATABASE
$db = new mysqli('localhost', 'root', '', 'pureaura')
or die('Error connecting to MySql Server.');

mysqli_set_charset($db, 'utf8');

?>