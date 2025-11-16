<?php

$database = new mysqli("localhost", "root", "1234567890", "sistema-citas");
if ($database->connect_error) {
    die("Connection failed:  " . $database->connect_error);
}
