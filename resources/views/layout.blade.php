<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanad</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: 30px auto;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        input, textarea, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.95;
        }
        a {
            text-decoration: none;
            color: #2563eb;
            margin-right: 14px;
            font-weight: bold;
        }
        h1, h2 {
            margin-top: 0;
        }
        ul {
            padding-left: 20px;
        }
        .nav {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card nav">
            <a href="/">Home</a>
            <a href="/dashboard">Dashboard</a>
            <a href="/login-page">Login</a>
            <a href="/register-page">Register</a>
            <a href="/help-requests">Help Requests</a>
            <a href="/help-requests/create">Create Request</a>
        </div>

        @yield('content')
    </div>
</body>
</html>