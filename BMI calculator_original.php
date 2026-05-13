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

<style>
:root{
    --bg:#0b0f1a;
    --surface:#121929;
    --border:#1e2d45;
    --accent:#00e5ff;
    --accent2:#7c3aed;
    --text:#e2e8f0;
    --muted:#64748b;
    --radius:18px;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:var(--bg);
    font-family:'DM Sans',sans-serif;
    color:var(--text);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.wrapper{
    width:100%;
    max-width:520px;
}

.card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:35px;
    box-shadow:0 0 40px rgba(0,229,255,0.15);
}

.header{
    text-align:center;
    margin-bottom:25px;
}

.header h1{
    font-family:'Syne',sans-serif;
    font-size:42px;
    background:linear-gradient(135deg,#fff,var(--accent));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.header p{
    color:var(--muted);
    margin-top:8px;
}

.hidden{
    display:none;
}

input{
    width:100%;
    background:var(--bg);
    border:1px solid var(--border);
    color:var(--text);
    padding:14px;
    border-radius:12px;
    margin-bottom:15px;
    font-size:16px;
}

input:focus{
    outline:none;
    border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(0,229,255,0.15);
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,var(--accent2),var(--accent));
    color:white;
    font-family:'Syne',sans-serif;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
}

.unit-toggle{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.unit-toggle button{
    flex:1;
    background:#1e293b;
}

.unit-toggle button.active{
    background:linear-gradient(135deg,var(--accent2),var(--accent));
}

.result-box{
    margin-top:25px;
    background:#0f172a;
    padding:25px;
    border-radius:15px;
    text-align:center;
    animation: slideUp 0.5s ease;
}

.bmi-value{
    font-size:60px;
    font-family:'Syne',sans-serif;
    font-weight:800;
}

.category{
    margin-top:10px;
    font-size:18px;
    font-weight:bold;
}

.advice{
    margin-top:12px;
    color:var(--muted);
}

.saved-btn{
    margin-top:15px;
    background:#16a34a;
}

.back-btn{
    margin-top:15px;
    background:#ea580c;
}

.logout-btn{
    display: block;
    margin-top: 15px;
    color: #64748b;
    text-decoration: none;
    font-size: 14px;
    text-align: center;
}

.logout-btn:hover{
    color: #f87171;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background:#1e293b;
    padding:12px;
}

table td{
    padding:12px;
    border:1px solid #334155;
    text-align:center;
}

table tr:nth-child(even){
    background:#111827;
}

@keyframes slideUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>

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
let currentUnit = "metric";

function login(){
    let username = $("#username").val();
    let password = $("#password").val();

    if(username !== "" && password !== ""){
        $.post('?action=login', function(response){
            if(response === 'ok'){
                $("#loginPage").hide();
                $("#bmiPage").show();
            }
        });
    }
    else{
        alert("Please enter username and password");
    }
}

function setUnit(unit){
    currentUnit = unit;
    $("#unit").val(unit);

    if(unit === "metric"){
        $("#metricBtn").addClass("active");
        $("#imperialBtn").removeClass("active");
    } else {
        $("#imperialBtn").addClass("active");
        $("#metricBtn").removeClass("active");
    }
}

function showSavedList(){
    $("#bmiPage").addClass("hidden");
    $("#savedPage").removeClass("hidden");
}

function backToBMI(){
    $("#savedPage").addClass("hidden");
    $("#bmiPage").removeClass("hidden");
}

function showNotification(title, body) {
    if ('Notification' in window) {
        if (Notification.permission === 'granted') {
            new Notification(title, { body: body, icon: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJDMTMuMSAyIDE0IDIuOSAxNCA0VjE2QzE0IDE3LjEgMTMuMSAxOCAxMiAxOEMxMC45IDE4IDEwIDE3LjEgMTAgMTZWNFMxMC45IDIgMTIgMlpNMTIgMjJDMTMuNjYgMjIgMTMgMjAuNjYgMTMgMjBIMTFDMTEgMjAuNjYgMTEuNjYgMjIgMTIgMjJaIiBmaWxsPSIjMDBlNWZmIi8+Cjwvc3ZnPgo=' });
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    new Notification(title, { body: body, icon: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJDMTMuMSAyIDE0IDIuOSAxNCA0VjE2QzE0IDE3LjEgMTMuMSAxOCAxMiAxOEMxMC45IDE4IDEwIDE3LjEgMTAgMTZWNFMxMC45IDIgMTIgMlpNMTIgMjJDMTMuNjYgMjIgMTMgMjAuNjYgMTMgMjBIMTFDMTEgMjAuNjYgMTEuNjYgMjIgMTIgMjJaIiBmaWxsPSIjMDBlNWZmIi8+Cjwvc3ZnPgo=' });
                }
            });
        }
    }
}

$(document).ready(function(){
    if (window.BMI_CALC_DATA && window.BMI_CALC_DATA.showNotification) {
        showNotification('BMI Calculated', `Your BMI is ${window.BMI_CALC_DATA.bmi} - ${window.BMI_CALC_DATA.category}`);
    }
});

window.BMI_CALC_DATA = {
    showNotification: <?php echo json_encode($showNotification); ?>,
    bmi: <?php echo json_encode($bmi); ?>,
    category: <?php echo json_encode($category); ?>
};
</script>

</body>
</html>
