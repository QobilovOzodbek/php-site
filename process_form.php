<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "kompaniya";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Ulanish xatosi: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ism = $_POST['ism'];
    $familiya = $_POST['familiya'];
    $viloyat = $_POST['viloyat'];
    $tuman = $_POST['tuman'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];

    $sql = "INSERT INTO shartnomalar (ism, familiya, viloyat, tuman, telefon, email)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $ism, $familiya, $viloyat, $tuman, $telefon, $email);

    if ($stmt->execute()) {
        header("Location: index.php?success=1");
        exit;
    } else {
        echo "Xatolik: " . $conn->error;
    }
}
$conn->close();
?>