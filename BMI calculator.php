<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    $_SESSION['loggedin'] = false;
}

if (isset($_GET['action']) && $_GET['action'] == 'login') {
    $_SESSION['loggedin'] = true;
    echo 'ok';
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$bmi = null;
$category = null;
$color = null;
$advice = null;
$showNotification = false;

if (!isset($_SESSION['bmi_records'])) {
    $_SESSION['bmi_records'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['weight'], $_POST['height'], $_POST['unit'])) {

    $weight = floatval($_POST['weight']);
    $height = floatval($_POST['height']);
    $unit   = $_POST['unit'];

    if ($unit === 'imperial') {
        $bmi = ($weight / ($height * $height)) * 703;
    } else {
        $height_m = $height / 100;
        $bmi = $weight / ($height_m * $height_m);
    }

    $bmi = round($bmi, 1);

    if ($bmi < 18.5) {
        $category = 'Underweight';
        $color = '#60a5fa';
        $advice = 'Consider eating more nutrient-dense foods.';
    } elseif ($bmi < 25) {
        $category = 'Normal Weight';
        $color = '#34d399';
        $advice = 'Maintain your healthy lifestyle.';
    } elseif ($bmi < 30) {
        $category = 'Overweight';
        $color = '#fbbf24';
        $advice = 'Add more exercise and balanced diet.';
    } else {
        $category = 'Obese';
        $color = '#f87171';
        $advice = 'Consult a healthcare professional.';
    }

    $_SESSION['bmi_records'][] = [
        'weight' => $weight,
        'height' => $height,
        'bmi' => $bmi,
        'category' => $category
    ];

    $showNotification = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BMI Calculator Website</title>

<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<div class="wrapper">

<!-- LOGIN PAGE -->

<div class="card" id="loginPage" <?php if ($_SESSION['loggedin']) echo 'style="display:none;"'; ?>>

    <div class="header">
        <h1>Login</h1>
        <p>Login to Continue</p>
    </div>

    <input type="text" id="username" placeholder="Username">

    <input type="password" id="password" placeholder="Password">

    <button onclick="login()">Login</button>

</div>

<!-- BMI PAGE -->

<div class="card" id="bmiPage" <?php if (!$_SESSION['loggedin']) echo 'style="display:none;"'; ?>>

    <div class="header">
        <h1>BMI Calculator</h1>
        <p>Know your health status</p>
    </div>

    <div class="unit-toggle">
        <button id="metricBtn" class="active" onclick="setUnit('metric')">Metric</button>
        <button id="imperialBtn" onclick="setUnit('imperial')">Imperial</button>
    </div>

    <form method="POST">

        <input type="hidden" name="unit" id="unit" value="metric">

        <input type="number" step="0.1" name="weight" placeholder="Enter Weight" required>

        <input type="number" step="0.1" name="height" placeholder="Enter Height" required>

        <button type="submit">Calculate BMI</button>

    </form>

    <?php if($bmi): ?>

    <div class="result-box">

        <div class="bmi-value" style="color:<?= $color ?>">
            <?= $bmi ?>
        </div>

        <div class="category" style="color:<?= $color ?>">
            <?= $category ?>
        </div>

        <div class="advice">
            <?= $advice ?>
        </div>

    </div>

    <?php endif; ?>

    <button class="saved-btn" onclick="showSavedList()">
        View Saved List
    </button>

    <a href="?logout=1" class="logout-btn">Logout</a>

</div>

<!-- SAVED LIST PAGE -->

<div class="card hidden" id="savedPage">

    <div class="header">
        <h1>Saved BMI Records</h1>
    </div>

    <table>

        <tr>
            <th>Weight</th>
            <th>Height</th>
            <th>BMI</th>
            <th>Status</th>
        </tr>

        <?php foreach($_SESSION['bmi_records'] as $record): ?>

        <tr>
            <td><?= $record['weight'] ?></td>
            <td><?= $record['height'] ?></td>
            <td><?= $record['bmi'] ?></td>
            <td><?= $record['category'] ?></td>
        </tr>

        <?php endforeach; ?>

    </table>

    <button class="back-btn" onclick="backToBMI()">
        Back
    </button>

</div>

</div>

<script>
window.BMI_CALC_DATA = {
    showNotification: <?php echo json_encode($showNotification); ?>,
    bmi: <?php echo json_encode($bmi); ?>,
    category: <?php echo json_encode($category); ?>
};
</script>
<script src="script.js"></script>

</body>
</html>