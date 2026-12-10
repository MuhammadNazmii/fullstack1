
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

$source = $_GET["source"] ?? "session";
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
        $result = $conn->query("SELECT * FROM fasa1_permohonan WHERE id = 1");

        if ($result && $result->num_rows > 0) {
            $data = array_merge($data, $result->fetch_assoc());
        }

        $conn->close();
    } else {
        $errors["_database"] = "MySQL tidak dapat disambungkan.";
    }
}

// Get previous data after validation error
if (isset($_SESSION["old_data"])) {
    $data = $_SESSION["old_data"];
    unset($_SESSION["old_data"]);
}

if (isset($_SESSION["errors"])) {
    $errors = $_SESSION["errors"];
    unset($_SESSION["errors"]);
}

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Projek Inovasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4 mb-5">

    <!-- SESSION, COOKIES AND MYSQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?source=cookies" class="btn btn-primary">
            Cookies
        </a>

        <a href="index.php?source=mysql" class="btn btn-primary">
            MySQL
        </a>

    </div>

    <!-- FORM TITLE -->
    <h3 class="text-center mb-4">
        BORANG PERMOHONAN SOKONGAN PROJEK INOVASI DIGITAL
    </h3>

    <?php if (isset($errors["_database"])): ?>
        <p class="text-danger">
            <?= htmlspecialchars($errors["_database"]) ?>
        </p>
    <?php endif; ?>

    <!-- APPLICATION FORM -->
    <form action="proses.php" method="POST">

        <input type="hidden" name="source" value="<?= htmlspecialchars($source) ?>">

        <div class="mb-3">
            <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control"
                   value="<?= htmlspecialchars($data["nama"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["nama"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" name="no_kp" class="form-control"
                   value="<?= htmlspecialchars($data["no_kp"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["no_kp"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombor Matrik <span class="text-danger">*</span></label>
            <input type="text" name="no_matrik" class="form-control"
                   value="<?= htmlspecialchars($data["no_matrik"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["no_matrik"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombor Telefon <span class="text-danger">*</span></label>
            <input type="text" name="telefon" class="form-control"
                   value="<?= htmlspecialchars($data["telefon"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["telefon"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="text" name="email" class="form-control"
                   value="<?= htmlspecialchars($data["email"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["email"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Program / Kelas <span class="text-danger">*</span></label>
            <input type="text" name="program" class="form-control"
                   value="<?= htmlspecialchars($data["program"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["program"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Tajuk Projek <span class="text-danger">*</span></label>
            <input type="text" name="tajuk" class="form-control"
                   value="<?= htmlspecialchars($data["tajuk"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["tajuk"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori Projek <span class="text-danger">*</span></label>

            <select name="kategori" class="form-select">
                <option value="">-- Pilih Kategori --</option>

                <option value="Web Development" <?= $data["kategori"] == "Web Development" ? "selected" : "" ?>>Web Development</option>

                <option value="Mobile Application" <?= $data["kategori"] == "Mobile Application" ? "selected" : "" ?>>Mobile Application</option>

                <option value="Artificial Intelligence" <?= $data["kategori"] == "Artificial Intelligence" ? "selected" : "" ?>>Artificial Intelligence</option>

                <option value="Internet of Things" <?= $data["kategori"] == "Internet of Things" ? "selected" : "" ?>>Internet of Things</option>

                <option value="Cybersecurity" <?= $data["kategori"] == "Cybersecurity" ? "selected" : "" ?>>Cybersecurity</option>

                <option value="Multimedia" <?= $data["kategori"] == "Multimedia" ? "selected" : "" ?>>Multimedia</option>
            </select>

            <small class="text-danger"><?= htmlspecialchars($errors["kategori"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Tujuan Permohonan <span class="text-danger">*</span></label>
            <textarea name="tujuan" class="form-control" rows="4"><?= htmlspecialchars($data["tujuan"]) ?></textarea>
            <small class="text-danger"><?= htmlspecialchars($errors["tujuan"] ?? "") ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Projek <span class="text-danger">*</span></label>
            <input type="date" name="tarikh" class="form-control"
                   value="<?= htmlspecialchars($data["tarikh"]) ?>">
            <small class="text-danger"><?= htmlspecialchars($errors["tarikh"] ?? "") ?></small>
        </div>

        <button type="submit" class="btn btn-success w-100">
            Submit
        </button>

    </form>

</div>

</body>
</html>
