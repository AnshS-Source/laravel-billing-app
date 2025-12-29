<!DOCTYPE html>
<html>
<head>
    <title>Billing App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
        }
        header {
            background: #222;
            color: #fff;
            padding: 15px;
        }
        nav a {
            color: #fff;
            margin-right: 15px;
            text-decoration: none;
        }
        .container {
            background: #fff;
            padding: 20px;
            margin-top: 20px;
            border-radius: 5px;
        }
        input, button {
            padding: 8px;
            margin-top: 8px;
            width: 100%;
        }
        button {
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<header>
    <nav>
        <a href="/">Home</a>
        <a href="/invoices">Invoices</a>
        <a href="/invoice/create">Create Invoice</a>
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

</body>
</html>
