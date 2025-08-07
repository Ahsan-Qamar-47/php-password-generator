<?php
$generatedPassword = '';
$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passwordLength = $_POST["passwordLength"];

    if (is_numeric($passwordLength) && $passwordLength >= 5 && $passwordLength <= 50) {
        $characterPool = '';

        if (isset($_POST["useLowercase"])) $characterPool .= 'abcdefghijklmnopqrstuvwxyz';
        if (isset($_POST["useUppercase"])) $characterPool .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        if (isset($_POST["useNumbers"]))   $characterPool .= '0123456789';
        if (isset($_POST["useSymbols"]))   $characterPool .= '!@#$%^&*()_+-=[]{}|;:,.<>?';

        if ($characterPool === '') {
            $errorMessage = "Please select at least one character type.";
        } else {
            $password = '';
            for ($i = 0; $i < $passwordLength; $i++) {
                $index = random_int(0, strlen($characterPool) - 1);
                $password .= $characterPool[$index];
            }
            $generatedPassword = htmlspecialchars($password);
        }
    } else {
        $errorMessage = "Please select a length between 5 and 50.";
    }
}

function getPasswordStrength($password) {
    if (empty($password)) return ['strength' => '', 'class' => '', 'width' => '0%'];
    
    $score = 0;
    if (strlen($password) >= 8) $score++;
    if (strlen($password) >= 12) $score++;
    if (preg_match('/[a-z]/', $password)) $score++;
    if (preg_match('/[A-Z]/', $password)) $score++;
    if (preg_match('/[0-9]/', $password)) $score++;
    if (preg_match('/[^A-Za-z0-9]/', $password)) $score++;

    if ($score <= 2) return ['strength' => 'Weak', 'class' => 'weak', 'width' => '33%'];
    if ($score <= 4) return ['strength' => 'Medium', 'class' => 'medium', 'width' => '66%'];
    return ['strength' => 'Strong', 'class' => 'strong', 'width' => '100%'];
}

$currentLength = isset($_POST["passwordLength"]) ? $_POST["passwordLength"] : 12;
$strengthInfo = getPasswordStrength($generatedPassword);
?>