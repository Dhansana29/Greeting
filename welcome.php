<?php
$display_name = isset($_GET['name']) ? $_GET['name'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Greeting Result</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #0d1117; 
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .result-card {
            background-color: #161b22; 
            padding: 60px 40px;
            border-radius: 20px;
            text-align: center;
            width: 350px;
            border: 1px solid #30363d;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        h1 {
            color: #8957e5; 
            font-size: 38px;
            margin-bottom: 40px;
            margin-top: 0;
        }
        
        
        .back-btn {
            display: inline-block;
            background-color: #c9d1d9; 
            color: black; 
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px; 
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .back-btn:hover {
            background-color: #aeb6bf; 
        }
    </style>
</head>
<body>
    <div class="result-card">
        <h1>Hello, <?php echo htmlspecialchars($display_name); ?>!</h1>
        
        <a href="index.php" class="back-btn">Go Back</a>
    </div>
</body>
</html>