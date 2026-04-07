<?php
include "../partail/functions.php";

session_unset();
session_destroy();

header("Location: login.php");
exit;
