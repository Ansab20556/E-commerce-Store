{{-- resources/views/shop/welcome.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Shoppatty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .container {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h1 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #555;
        }
        .btn {
            background: #4a90e2;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #357ab8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to <span style="color:#4a90e2;">Shoppatty</span>!</h1>
        <a href="#" class="btn">Buy Now</a>
    </div>
</body>
</html>
