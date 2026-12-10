
<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

// Get form data
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_kp" => trim($_POST["no_kp"] ?? ""),
    "no_matrik" => trim($_POST["no_matrik"] ?? ""),
    "telefon" => trim($_POST["telefon"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "program" => trim($_POST["program"] ?? ""),
    "tajuk" => trim($_POST["tajuk"] ?? ""),
    "kategori" => trim($_POST["kategori"] ?? ""),
    "tujuan" => trim($_POST["tujuan"] ?? ""),
    "tarikh" => trim($_POST["tarikh"] ?? "")
];

$source = $_POST["source"] ?? "session";

if (!in_array($source, ["session", "cookies", "mysql"])) {
    $source = "session";
}

$errors = [];

// Check empty fields
foreach ($data as $key => $value) {
    if ($value == "") {
        $errors[$key] = "Sila isi ruangan ini.";
    }
}

// Check IC number
if ($data["no_kp"] != "") {
    if (!ctype_digit($data["no_kp"])) {
        $errors["no_kp"] = "Nombor kad pengenalan mestilah angka sahaja.";
    } elseif (strlen($data["no_kp"]) != 12) {
        $errors["no_kp"] = "Nombor kad pengenalan mestilah 12 digit.";
    }
}

// Check phone number
if ($data["telefon"] != "" && !ctype_digit($data["telefon"])) {
    $errors["telefon"] = "Nombor telefon mestilah angka sahaja.";
}

// Check email
if ($data["email"] != "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "E-mel anda tidak lengkap atau tidak sah.";
}

// Check category
$categories = [
    "Web Development",
    "Mobile Application",
    "Artificial Intelligence",
    "Internet of Things",
    "Cybersecurity",
    "Multimedia"
];

if ($data["kategori"] != "" && !in_array($data["kategori"], $categories)) {
    $errors["kategori"] = "Sila pilih kategori yang sah.";
}

// Check date
if ($data["tarikh"] != "") {
    $date = DateTime::createFromFormat("!Y-m-d", $data["tarikh"]);

    if (!$date || $date->format("Y-m-d") != $data["tarikh"]) {
        $errors["tarikh"] = "Sila pilih tarikh yang sah.";
    }
}

// Return to form if there are errors
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old_data"] = $data;

    header("Location: index.php?source=" . $source);
    exit();
}

// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    $_SESSION["errors"] = [
        "_database" => "MySQL tidak dapat disambungkan."
    ];

    $_SESSION["old_data"] = $data;

    header("Location: index.php?source=" . $source);
    exit();
}

$conn->set_charset("utf8mb4");

// Save in Session
$_SESSION["permohonan"] = $data;

// Save in Cookies for 3 minutes
foreach ($data as $key => $value) {
    setcookie($key, $value, time() + 180, "/");
}

// Save in MySQL
$sql = "INSERT INTO fasa1_permohonan
(id, nama, no_kp, no_matrik, telefon, email, program, tajuk, kategori, tujuan, tarikh)
VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
ON DUPLICATE KEY UPDATE
nama = VALUES(nama),
no_kp = VALUES(no_kp),
no_matrik = VALUES(no_matrik),
telefon = VALUES(telefon),
email = VALUES(email),
program = VALUES(program),
tajuk = VALUES(tajuk),
kategori = VALUES(kategori),
tujuan = VALUES(tujuan),
tarikh = VALUES(tarikh)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $_SESSION["errors"] = [
        "_database" => "Ralat semasa menyediakan data MySQL."
    ];
    $_SESSION["old_data"] = $data;

    $conn->close();

    header("Location: index.php?source=" . $source);
    exit();
}

$stmt->bind_param(
    "ssssssssss",
    $data["nama"],
    $data["no_kp"],
    $data["no_matrik"],
    $data["telefon"],
    $data["email"],
    $data["program"],
    $data["tajuk"],
    $data["kategori"],
    $data["tujuan"],
    $data["tarikh"]
);

if (!$stmt->execute()) {
    $_SESSION["errors"] = [
        "_database" => "Data gagal disimpan ke MySQL."
    ];
    $_SESSION["old_data"] = $data;
}

$stmt->close();
$conn->close();

// Return to index.php
header("Location: index.php?source=" . $source);
exit();
