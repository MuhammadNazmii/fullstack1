
<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// AMBIL DATA DARIPADA BORANG
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_matrik" => trim($_POST["no_matrik"] ?? ""),
    "telefon" => trim($_POST["telefon"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "program" => trim($_POST["program"] ?? ""),
    "tarikh" => trim($_POST["tarikh"] ?? ""),
    "masa_mula" => trim($_POST["masa_mula"] ?? ""),
    "masa_tamat" => trim($_POST["masa_tamat"] ?? ""),
    "bilangan" => trim($_POST["bilangan"] ?? ""),
    "tujuan" => trim($_POST["tujuan"] ?? "")
];

$source = $_POST["source"] ?? "mysql";

if (!in_array($source, ["session", "cookies", "mysql"])) {
    $source = "mysql";
}

// VALIDATION PHP
$errors = [];

// NAMA
if ($data["nama"] == "") {
    $errors["nama"] = "Sila isi nama penuh.";
}

// NO MATRIK
if ($data["no_matrik"] == "") {
    $errors["no_matrik"] = "Sila isi nombor matrik.";
}

// TELEFON
if ($data["telefon"] == "") {

    $errors["telefon"] = "Sila isi nombor telefon.";

} elseif (!preg_match("/^[0-9]{10,11}$/", $data["telefon"])) {

    $errors["telefon"] = "Nombor telefon mestilah 10 hingga 11 digit.";
}

// EMAIL
if ($data["email"] == "") {

    $errors["email"] = "Sila isi alamat email.";

} elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {

    $errors["email"] = "Alamat email tidak sah.";
}

// PROGRAM
if ($data["program"] == "") {
    $errors["program"] = "Sila isi program atau kelas.";
}

// TARIKH
$date = DateTime::createFromFormat("!Y-m-d", $data["tarikh"]);

if ($data["tarikh"] == "") {

    $errors["tarikh"] = "Sila pilih tarikh penggunaan.";

} elseif (!$date || $date->format("Y-m-d") != $data["tarikh"]) {

    $errors["tarikh"] = "Sila pilih tarikh yang sah.";
}

// MASA MULA
if ($data["masa_mula"] == "") {
    $errors["masa_mula"] = "Sila pilih masa mula.";
}

// MASA TAMAT
if ($data["masa_tamat"] == "") {

    $errors["masa_tamat"] = "Sila pilih masa tamat.";

} elseif (
    $data["masa_mula"] != "" &&
    $data["masa_tamat"] <= $data["masa_mula"]
) {

    $errors["masa_tamat"] = "Masa tamat mestilah selepas masa mula.";
}

// BILANGAN KOMPUTER
if ($data["bilangan"] == "") {

    $errors["bilangan"] = "Sila isi bilangan komputer.";

} elseif (
    !ctype_digit($data["bilangan"]) ||
    (int)$data["bilangan"] < 1 ||
    (int)$data["bilangan"] > 100
) {

    $errors["bilangan"] = "Bilangan komputer mestilah antara 1 hingga 100.";
}

// TUJUAN
if ($data["tujuan"] == "") {
    $errors["tujuan"] = "Sila nyatakan tujuan penggunaan makmal.";
}

// JIKA ADA ERROR
if (!empty($errors)) {

    $_SESSION["errors"] = $errors;
    $_SESSION["old_data"] = $data;

    $conn->close();

    header("Location: index.php?source=" . $source);
    exit();
}

// 1. SIMPAN DATA SESSION
$_SESSION["permohonan"] = $data;

// 2. SIMPAN DATA COOKIES (5 MINIT)
foreach ($data as $key => $value) {

    setcookie(
        $key,
        $value,
        time() + 300,
        "/"
    );
}

// 3. SIMPAN DATA MYSQL

// SEMAK REKOD SEDIA ADA
$result = $conn->query(
    "SELECT id FROM permohonan
     ORDER BY id ASC
     LIMIT 1"
);

if (!$result) {
    die("Database error: " . $conn->error);
}

if ($result->num_rows > 0) {

    // UPDATE REKOD
    $row = $result->fetch_assoc();

    $id = $row["id"];

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama = ?,
             no_matrik = ?,
             telefon = ?,
             email = ?,
             program = ?,
             tarikh = ?,
             masa_mula = ?,
             masa_tamat = ?,
             bilangan = ?,
             tujuan = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssssssisi",
        $data["nama"],
        $data["no_matrik"],
        $data["telefon"],
        $data["email"],
        $data["program"],
        $data["tarikh"],
        $data["masa_mula"],
        $data["masa_tamat"],
        $data["bilangan"],
        $data["tujuan"],
        $id
    );

} else {

    // INSERT REKOD PERTAMA
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (nama, no_matrik, telefon, email, program,
         tarikh, masa_mula, masa_tamat, bilangan, tujuan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssssss",
        $data["nama"],
        $data["no_matrik"],
        $data["telefon"],
        $data["email"],
        $data["program"],
        $data["tarikh"],
        $data["masa_mula"],
        $data["masa_tamat"],
        $data["bilangan"],
        $data["tujuan"]
    );
}

// JALANKAN QUERY
if (!$stmt->execute()) {
    die("Database error: " . $stmt->error);
}

// TUTUP CONNECTION
$stmt->close();
$conn->close();

// KEMBALI KE INDEX.PHP
header("Location: index.php?source=" . $source);
exit();
?>
