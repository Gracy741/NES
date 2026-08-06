<?php
$servername = '127.0.0.1';
$username = 'root';
$password = '';
$dbname = 'strong_commerce';
$port = 3306;

$conn = null;

// Quick socket check with 0.2s timeout to avoid 30s connection hang when MySQL is off
$socket = @fsockopen($servername, $port, $errno, $errstr, 0.2);
if ($socket) {
    fclose($socket);
    try {
        $conn = mysqli_init();
        if ($conn) {
            $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 1);
            @$conn->real_connect($servername, $username, $password, $dbname, $port);
            if ($conn->connect_error) {
                $conn = null;
            } else {
                $conn->set_charset('utf8mb4');
            }
        }
    } catch (Throwable $e) {
        $conn = null;
    }
}
