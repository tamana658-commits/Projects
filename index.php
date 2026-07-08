<?php

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include 'config.php';

$admin_email = "kumaritamana658@gmail.com";

if (isset($_POST['register'])) {

    $name   = $conn->real_escape_string($_POST['name']);
    $age    = $conn->real_escape_string($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $city   = $conn->real_escape_string($_POST['city']);
    $phone  = $conn->real_escape_string($_POST['phone']);
    $blood  = $conn->real_escape_string($_POST['blood_group']);

    $sql = "INSERT INTO donors (name, age, gender, blood_group, phone, city)
            VALUES ('$name','$age','$gender','$blood','$phone','$city')";

    if ($conn->query($sql)) {

        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'kumaritamana658@gmail.com';
            $mail->Password = 'ozjucjcclosvqslj';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );


            $mail->setFrom('kumaritamana658@gmail.com', 'Blood Donation Portal');
            $mail->addAddress('kumaritamana658@gmail.com');

            $mail->isHTML(true);
            $mail->Subject = 'New Blood Donor Registration';
            $mail->Body = "
        <h3>New Donor Registered</h3>
        <b>Name:</b> $name <br>
        <b>Age:</b> $age <br>
        <b>Gender:</b> $gender <br>
        <b>City:</b> $city <br>
        <b>Blood Group:</b> $blood <br>
        <b>Phone:</b> $phone
    ";

            if ($mail->send()) {
                $success = "Donor Registered & Email Sent Successfully ✅";
            } else {
                $error = "Email NOT sent.";
            }
        } catch (Exception $e) {
            $error = "Mailer Error: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Database Error: " . $conn->error;
    }
}
?>
<style>
    /* ===== RESET ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', sans-serif;
    }

    body {
        background: linear-gradient(135deg, #f3e7ff, #f9f9ff);
    }

    /* ===== HEADER ===== */
    header {
        background: linear-gradient(90deg, #7a1f7a, rgb(255, 0, 111));
        color: #fff;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    header h1 {
        font-size: 30px;
        letter-spacing: 1px;
    }

    header p {
        margin-top: 8px;
        font-size: 16px;
        opacity: 0.9;
    }

    /* ===== NAVIGATION ===== */
    nav {
        background: #fff;
        padding: 15px;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }

    nav a {
        text-decoration: none;
        margin: 0 25px;
        font-weight: 600;
        color: rgb(160, 3, 71);
        font-size: 15px;
        transition: 0.3s;
    }

    nav a:hover {
        color: #000;
    }

    /* ===== CONTAINER ===== */
    .container {
        width: 90%;
        max-width: 680px;
        margin: 50px auto;
    }

    /* ===== CARD ===== */
    .card {
        background-color: rgb(151 3 67);
        padding: 35px;
        margin-bottom: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    .card h2 {
        margin-bottom: 25px;
        color: rgb(239 210 222);
        font-size: 22px;
    }

    /* ===== FORM INPUTS ===== */
    input,
    select {
        width: 100%;
        padding: 14px;
        margin-bottom: 18px;
        border-radius: 10px;
        border: 1px solid #ddd;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus,
    select:focus {
        border-color: #a832a8;
        box-shadow: 0 0 0 3px rgba(168, 50, 168, 0.1);
        outline: none;
    }

    /* ===== BUTTON ===== */
    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 10px;
        background: rgb(224 5 101);
        color: #fff;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(122, 31, 122, 0.3);
    }

    /* ===== SUCCESS / ERROR ===== */
    .success {
        background: #d4edda;
        color: #155724;
        padding: 12px;
        border-radius: 8px;
        margin-top: 15px;
    }

    .error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px;
        border-radius: 8px;
        margin-top: 15px;
    }

    /* ===== DONOR GRID ===== */
    .donor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    /* ===== DONOR CARD ===== */
    .donor-item {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        position: relative;
        transition: 0.3s;
    }

    .donor-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .donor-item strong {
        color: #7a1f7a;
    }

    /* ===== BLOOD BADGE ===== */
    .blood-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
        color: #fff;
    }

    /* Blood Colors */
    .blood-Aplus {
        background: #e74c3c;
    }

    .blood-Aminus {
        background: #c0392b;
    }

    .blood-Bplus {
        background: #3498db;
    }

    .blood-Bminus {
        background: #2980b9;
    }

    .blood-Oplus {
        background: #f1c40f;
        color: #000;
    }

    .blood-Ominus {
        background: #f39c12;
        color: #000;
    }

    .blood-ABplus {
        background: #9b59b6;
    }

    .blood-ABminus {
        background: #8e44ad;
    }

    /* ===== NO DATA ===== */
    .no-data {
        text-align: center;
        padding: 30px;
        color: #7a1f7a;
        font-weight: 600;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width: 768px) {
        header h1 {
            font-size: 22px;
        }

        .card {
            padding: 25px;
        }
    }

    .donor-item h3 {
        margin-bottom: 10px;
        color: #7a1f7a;
        font-size: 18px;
    }

    .donor-item p {
        margin-bottom: 6px;
        font-size: 14px;
        color: #444;
    }
</style>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation | GDC Hamirpur</title>
</head>

<body>

    <header>
        <h1>Blood Donation Portal</h1>
        <p>Donate Blood • Save Lives ❤️</p>
    </header>

    <nav>
        <a href="index.php">Register</a>
        <a href="search.php">Search</a>
    </nav>

    <div class="container">

        <div class="card" id="register">
            <h2>Register as Donor</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="number" name="age" placeholder="Age" required>

                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>

                <input type="text" name="city" placeholder="City" required>
                <input type="text" name="phone" placeholder="Phone Number" required>

                <select name="blood_group" required>
                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>O+</option>
                    <option>O-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>Other</option>
                </select>

                <button type="submit" name="register">Register Donor</button>

                <?php
                if (isset($success)) echo "<div class='success'>$success</div>";
                if (isset($error)) echo "<div class='error'>$error</div>";
                ?>
            </form>
        </div>



    </div>

</body>

</html>