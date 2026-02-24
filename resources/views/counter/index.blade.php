<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page Counter</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: #fff;
            padding: 40px 60px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center;
        }
        .label {
            font-size: 20px;
            color: #64748b;
        }
        .count {
            font-size: 64px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="box">
        <div class="label">Counter</div>
        <div class="count">{{ $count }}</div>
    </div>

</body>
</html>
