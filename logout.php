<?php

// CS20 Final Project: logout.php

session_start();
session_destroy();
header("Location: index.php");
exit;