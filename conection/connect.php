<?php
$envOrDefault = function ($name, $default) {
    $value = getenv($name);
    return $value === false || $value === "" ? $default : $value;
};

$servername = $envOrDefault("DB_HOST", "db.fr-roub1.bengt.wasmernet.com");
$username = $envOrDefault("DB_USERNAME", "user_5ae55ebd");
$password = $envOrDefault("DB_PASSWORD", "pw_dYqsAJfSxWjFL3FfmNXr515Q7MJqpLRY");
$dbname = $envOrDefault("DB_NAME", "db_1d65450a");
$port = (int)$envOrDefault("DB_PORT", "20184");

// Krijimi i lidhjes me databazën
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Kontrollimi i lidhjes
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Compatibility helpers for the legacy PHP modules in this project.
// They keep the existing modules working on modern PHP/MySQLi installations.
if (!function_exists("mysql_query")) {
    function mysql_query($query) {
        global $conn;
        return mysqli_query($conn, $query);
    }

    function mysql_fetch_array($result) {
        return mysqli_fetch_array($result);
    }

    function mysql_fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }

    function mysql_error() {
        global $conn;
        return mysqli_error($conn);
    }
}
?>