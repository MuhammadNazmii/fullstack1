
<?php
session_start();

// Default data
$data = [
    "nama" => "",
    "no_kp" => "",
    "no_matrik" => "",
    "telefon" => "",
    "email" => "",
    "program" => "",
    "tajuk" => "",
    "kategori" => "",
    "tujuan" => "",
    "tarikh" => ""
];

// Get selected source
$source = $_GET["source"] ?? "session";

if (!in_array($source, ["session", "cookies", "mysql"])) {
    $source = "session";
}

$errors = [];

// Get data from Session
if ($source == "session" && isset($_SESSION["permohonan"])) {
    $data = $_SESSION["permohonan"];
}

// Get data from Cookies
if ($source == "cookies") {
    foreach ($data as $key => $value) {
        $data[$key] = $_COOKIE[$key] ?? "";
    }
}

// Get data from MySQL
if ($source == "mysql") {

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli("localhost", "root", "", "borang_permohonan");

    if (!$conn->connect_error) {

        $result = $conn->query(
            "SELECT * FROM fasa1_permohonan WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = array_merge($data, $result->fetch_assoc());
        }

        $conn->close();

    } else {
        $errors["_database"] = "MySQL tidak dapat disambungkan.";
    }
}

// Get old data after validation errors
if (isset($_SESSION["old_data"])) {
    $data = $_SESSION["old_data"];
    unset($_SESSION["old_data"]);
}

// Get validation errors
if (isset($_SESSION["errors"])) {
    $errors = $_SESSION["errors"];
    unset($_SESSION["errors"]);
}

// Display interface
require 'borang.view.php';

