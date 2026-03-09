<?php
$servername = getenv('DB_HOST') ?: "gateway01.ap-southeast-1.prod.aws.tidbcloud.com";
$username = getenv('DB_USER') ?: "39gbbMx1Br94x1b.root";
$password = getenv('DB_PASS') ?: "XqejPiJqef7QFFTT";
$dbname = getenv('DB_NAME') ?: "careersdb";
$port = getenv('DB_PORT') ?: 4000;

// Handle Optional SSL for managed databases (e.g., TiDB, Aiven)
$conn = mysqli_init();
$ca_path = getenv('DB_CA_PATH') ?: "tidb-ca.pem";

if ($servername !== "localhost" && file_exists($ca_path)) {
    mysqli_ssl_set($conn, NULL, NULL, $ca_path, NULL, NULL);
}

// Connect to the database with SSL flag ensured for remote hosts
$flags = ($servername !== "localhost") ? MYSQLI_CLIENT_SSL : 0;

if (!mysqli_real_connect($conn, $servername, $username, $password, $dbname, $port, NULL, $flags)) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
