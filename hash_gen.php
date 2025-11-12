<?php
$password = "admin@1234";  // Your desired password
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
echo "Copy this hash into SQL:<br>";
echo "<strong>" . $hash . "</strong>";
?>