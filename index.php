<?php
$successful_accounts = [];
$failed_accounts = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accountsInput = $_POST['accounts'] ?? '';
    $accounts = explode("\n", $accountsInput);

    foreach ($accounts as $account) {
        $account = trim($account);
        if (empty($account)) continue;

        list($email, $password) = explode(":", $account);
        $url = "http://" . $_SERVER['HTTP_HOST'] . "/exxenapi.php?email=" . urlencode($email) . "&password=" . urlencode($password);
        $response = file_get_contents($url);

        if (trim($response) == "Yes") {
            $successful_accounts[] = $email;
        } else {
            $failed_accounts[] = $email;
        }
    }
}

if (isset($_GET['download']) && !empty($successful_accounts)) {
    $filename = "exxenbasarili.txt";
    $file_content = implode("\n", $successful_accounts);
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $file_content;
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exxen Hesap Kontrolü</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            color: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .container {
            background-color: #fff;
            color: #333;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            animation: fadeIn 1s ease-out;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        textarea {
            width: 100%;
            height: 150px;
            margin-bottom: 20px;
            padding: 12px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            background-color: #f9f9f9;
            resize: none;
            transition: all 0.3s ease;
        }
        textarea:focus {
            border-color: #007BFF;
            background-color: #fff;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            padding: 12px;
            margin-top: 15px;
            border-radius: 8px;
            font-weight: bold;
            animation: slideUp 0.5s ease-out;
        }
        .success {
            background-color: #28a745;
            color: white;
        }
        .failure {
            background-color: white;
            border: 2px solid #dc3545;
            color: #dc3545;
        }
        .download-btn {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 20px;
            cursor: pointer;
            display: none;
            transition: background-color 0.3s ease;
        }
        .download-btn:hover {
            background-color: #218838;
        }
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: scale(0.95);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        @keyframes slideUp {
            0% {
                opacity: 0;
                transform: translateY(10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .accordion {
            background-color: #007BFF;
            color: white;
            cursor: pointer;
            padding: 10px;
            width: 100%;
            text-align: left;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }
        .accordion:hover {
            background-color: #0056b3;
        }
        .panel {
            padding: 10px;
            display: none;
            background-color: #f1f1f1;
            border-radius: 8px;
            margin-top: 10px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 768px) {
            h1 {
                font-size: 20px;
            }
            button, textarea, .download-btn, .accordion {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Exxen Checker</h1>
    <form action="" method="POST">
        <label for="accounts">Hesapları Girin (e-posta:şifre formatında, her satırda bir hesap):</label><br>
        <textarea name="accounts" id="accounts" placeholder="email1:pass1&#10;email2:pass2&#10;..." required></textarea><br>
        <button type="submit">Checkle</button>
    </form>

    <?php if (!empty($successful_accounts) || !empty($failed_accounts)) { ?>
        <?php if (!empty($successful_accounts)) { ?>
            <button class="accordion">Başarılı Hesaplar (<?php echo count($successful_accounts); ?>)</button>
            <div class="panel">
                <ul>
                    <?php foreach ($successful_accounts as $email) { ?>
                        <li><?php echo $email; ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <?php if (!empty($failed_accounts)) { ?>
            <button class="accordion">Başarısız Hesaplar (<?php echo count($failed_accounts); ?>)</button>
            <div class="panel">
                <ul>
                    <?php foreach ($failed_accounts as $email) { ?>
                        <li><?php echo $email; ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form method="GET" action="" style="margin-top: 20px;">
            <button class="download-btn" type="submit" name="download" value="1">Başarıları İndir</button>
        </form>
    <?php } ?>
</div>

<script>
    var acc = document.getElementsByClassName("accordion");
    for (var i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.display === "block") {
                panel.style.display = "none";
            } else {
                panel.style.display = "block";
            }
        });
    }

    <?php if (!empty($successful_accounts)) { ?>
        document.querySelector('.download-btn').style.display = 'block';
    <?php } ?>
</script>

</body>
</html>
