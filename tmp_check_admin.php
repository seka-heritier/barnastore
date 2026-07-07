<?php
$pdo = new PDO('sqlite:C:\Users\ulk\barnastore\barnastore-main\database\database.sqlite');
$stmt = $pdo->query("SELECT email, is_admin, password FROM users WHERE email = 'admin@barnastore.com'");
foreach ($stmt as $row) {
    echo $row['email'] . '|' . $row['is_admin'] . '|' . $row['password'] . PHP_EOL;
}
