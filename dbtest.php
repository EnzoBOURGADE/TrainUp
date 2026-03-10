<?php
$c = mysqli_connect('db', 'root', 'root', 'train_up');
if (!$c) {
    die(mysqli_connect_error());
}
echo 'DB OK';
