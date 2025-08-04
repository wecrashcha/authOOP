<?php
include("classes/user.php");

$user = new User("localhost", "root", "", "authoop");

// $user->delete("almer", "ameca.amorevero", "6969");
var_dump($user->getAll());


?>1