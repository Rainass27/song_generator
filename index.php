<!DOCTYPE html>
<html>
<head>
    <title>Match My Mood</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(-45deg, #667eea, #764ba2, #6c63ff, #928dab);
        background-size: 400% 400%;
        animation: gradientMove 12s ease infinite;
        transition: background 0.8s ease;<!DOCTYPE html>
<html>
<head>
    <title>Match My Mood</title>

    <style>
    body {
    font-family: Arial, sans-serif;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background-image: linear-gradient(-45deg, #667eea, #764ba2, #6c63ff, #928dab);
    background-size: 400% 400%;
    animation: gradientMove 12s ease infinite;
    transition: background 0.8s ease;
}

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .container {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        text-align: center;
        width: 450px;
        animation: fadeIn 0.6s ease-in-out;
    }

    h1 {
        margin-bottom: 20px;
    }

    input {
        width: 85%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 16px;
    }

    button {
        margin-top: 15px;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        background: #6c63ff;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    button:hover {
        transform: scale(1.05);
        background: #574fd6;
    }

    .result {
        margin-top: 20px;
        animation: slideUp 0.5s ease forwards;
    }

    .reset {
        margin-top: 15px;
        background: #444;
    }

    .reset:hover {
        background: #222;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    @keyframes slideUp {
        from {opacity: 0; transform: translateY(15px);}
        to {opacity: 1; transform: translateY(0);}
    }
    </style>

    <script>
        function showLoading() {
            document.getElementById("btn").innerText = "Generating...";
        }

        function resetApp() {
            window.location.href = "index.php";
        }
    </script>
</head>

<body>

<div class="container">

<h1>🎵 Match My Mood</h1>

<form method="POST" onsubmit="showLoading()">
    <input type="text" name="mood_text" placeholder="How are you feeling?" required>
    <br>
    <button id="btn" type="submit">Generate Playlist</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $text = escapeshellarg($_POST["mood_text"]);
    $command = "\"C:\\Users\\Raina\\anaconda3\\python.exe\" mood_detector.py $text";
    $output = trim(shell_exec($command));
if (strpos($output, "happy") !== false) {
    $detected = "Happy 😊";
    $bg = "linear-gradient(-45deg, #ff9a9e, #fad0c4, #fbc2eb, #a6c1ee)";
} elseif (strpos($output, "sad") !== false) {
    $detected = "Sad 😢";
    $bg = "linear-gradient(-45deg, #4e73df, #224abe, #1cc88a, #36b9cc)";
} else {
    $detected = "Chill 😌";
    $bg = "linear-gradient(-45deg, #667eea, #764ba2, #6c63ff, #928dab)";
}


    // Apply animated gradient dynamically
   echo "<script>
    document.body.style.backgroundImage = '$bg';
</script>";


    echo "<div class='result'>";
    echo "<h3>Detected Mood: $detected</h3>";
    echo "<p>🎧 Opening your playlist...</p>";
    echo "<button class='reset' onclick='resetApp()'>Try Another Mood</button>";
    echo "</div>";

    echo "<script>
        setTimeout(function() {
            window.open('$output', '_blank');
        }, 1500);
    </script>";
}
?>

</div>

</body>
</html>
