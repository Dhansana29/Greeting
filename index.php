<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Greeting App</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #0b0f19; /* Dark blue*/
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #b0b3b8;
        }
        .container {
            background-color: #1a1f2e; 
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
            width: 350px;
        }
        h2 {
            color: #a389f4; /* Hedding purple */
            margin-top: 0;
            font-size: 32px;
        }
        p {
            margin-bottom: 30px;
            font-size: 14px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            display: inline-block;
            border: 1px solid #3a3f4e;
            border-radius: 8px;
            box-sizing: border-box;
            background-color: #111521;
            color: white;
            font-size: 14px;
        }
        input[type="text"]::placeholder {
            color: #5a5f6e;
        }
        button {
            width: 100%;
            background-color: #6c5ce7; /* purple button  */
            color: white;
            padding: 12px 20px;
            margin: 20px 0 0 0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #5a4bcf;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome</h2>
        <p>Please enter your name to receive a greeting.</p>
        <form action="process.php" method="POST">
            <input type="text" name="user_name" placeholder="Enter your name" required>
            <button type="submit">Get Greeting</button>
        </form>
    </div>
</body>
</html>