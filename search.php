<?php
include 'config.php';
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
        background: rgb(151 3 67);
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
    <title>Search Donors</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Search Blood Donors</h1>
        <p>Find donors quickly ❤️</p>
    </header>

    <nav>
        <a href="index.php">Register</a>
        <a href="search.php">Search</a>
    </nav>

    <div class="container">

        <div class="card">
            <h2>Search Donors</h2>

            <form method="GET">
                <select name="search_blood" required>
                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>O+</option>
                    <option>O-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                </select>

                <button type="submit">Search Donor</button>
            </form>
        </div>

        <?php
        if (isset($_GET['search_blood']) && $_GET['search_blood'] != "") {

            $blood = $conn->real_escape_string($_GET['search_blood']);
            $result = $conn->query("SELECT * FROM donors WHERE blood_group='$blood'");

            echo "<div class='card'>";

            if ($result->num_rows > 0) {

                echo "<div class='donor-grid'>";

                while ($row = $result->fetch_assoc()) {

                    $blood_class = str_replace(['+', '-'], ['plus', 'minus'], $row['blood_group']);

                    echo "<div class='donor-item'>
                        <div class='blood-badge blood-{$blood_class}'>{$row['blood_group']}</div>
                        <h3>{$row['name']}</h3>
                        <p> <strong>Age:</strong> {$row['age']}</p>
                        <p> <strong>Gender:</strong> {$row['gender']}</p>
                        <p> <strong>City:</strong> {$row['city']}</p>
                        <p> <strong>Contact:</strong> {$row['phone']}</p>
                      </div>";
                }

                echo "</div>";
            } else {
                echo "<div class='no-data'>No Donors Found</div>";
            }

            echo "</div>";
        }
        ?>

    </div>

</body>

</html>