<?php
// index.php - Homepage displaying real-time cryptocurrency prices and market trends
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coinbase Clone - Homepage</title>
    <style>
        /* Amazing CSS: Modern, sleek, professional like Coinbase */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        header {
            background-color: #0052d4;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        header h1 {
            margin: 0;
            font-size: 2.5em;
            letter-spacing: 1px;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #1a1f2e;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .crypto-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .crypto-card {
            background-color: #242a3d;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .crypto-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,82,212,0.5);
        }
        .crypto-card h3 {
            margin: 10px 0;
            font-size: 1.5em;
        }
        .price {
            font-size: 1.8em;
            color: #00ff85;
        }
        .trend {
            font-size: 1.2em;
            color: #ff4d4d;
        }
        .trend.up {
            color: #00ff85;
        }
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
        .auth-links a {
            color: #0052d4;
            text-decoration: none;
            font-weight: bold;
            margin: 0 10px;
            padding: 10px 20px;
            background-color: #ffffff;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .auth-links a:hover {
            background-color: #e6e6e6;
        }
        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            .crypto-card {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to CryptoExchange</h1>
    </header>
    <div class="container">
        <h2>Real-Time Cryptocurrency Prices</h2>
        <div id="crypto-list" class="crypto-list"></div>
        <div class="auth-links">
            <a href="#" onclick="redirectTo('signup.php')">Sign Up</a>
            <a href="#" onclick="redirectTo('login.php')">Login</a>
        </div>
    </div>

    <script>
        // Internal JS for fetching real-time prices using CoinGecko API
        function fetchCryptoPrices() {
            fetch('https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&order=market_cap_desc&per_page=10&page=1')
                .then(response => response.json())
                .then(data => {
                    const cryptoList = document.getElementById('crypto-list');
                    cryptoList.innerHTML = '';
                    data.forEach(coin => {
                        const card = document.createElement('div');
                        card.classList.add('crypto-card');
                        card.innerHTML = `
                            <h3>${coin.name} (${coin.symbol.toUpperCase()})</h3>
                            <p class="price">$${coin.current_price.toFixed(2)}</p>
                            <p class="trend ${coin.price_change_percentage_24h > 0 ? 'up' : ''}">
                                ${coin.price_change_percentage_24h.toFixed(2)}% (24h)
                            </p>
                        `;
                        cryptoList.appendChild(card);
                    });
                })
                .catch(error => console.error('Error fetching prices:', error));
        }

        // Redirect function using JS
        function redirectTo(page) {
            window.location.href = page;
        }

        // Fetch prices on load and every 60 seconds
        fetchCryptoPrices();
        setInterval(fetchCryptoPrices, 60000);
    </script>
</body>
</html>
php<?php
// signup.php - User signup with 2FA setup
session_start();

// Database connection
$db_host = 'localhost'; // Assume localhost, adjust if needed
$db_name = 'db3k1osv741t0g';
$db_user = 'uaosgoziu56jm';
$db_pass = 'i0yvztqo0dbe';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // Simple 2FA secret (for demo, use base32 random)
    $twofa_secret = base64_encode(random_bytes(10));

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, twofa_secret) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $twofa_secret);
    if ($stmt->execute()) {
        echo "<script>alert('Signup successful! Your 2FA secret: $twofa_secret (Save it for authenticator app)'); redirectTo('login.php');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        /* Amazing CSS: Clean, modern form */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background-color: #1a1f2e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            width: 300px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #242a3d;
            color: #ffffff;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #0052d4;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #003bb3;
        }
        a {
            color: #0052d4;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Sign Up</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Sign Up</button>
        <a href="#" onclick="redirectTo('login.php')">Already have an account? Login</a>
    </form>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// login.php - User login with 2FA
session_start();

// Database connection
$db_host = 'localhost';
$db_name = 'db3k1osv741t0g';
$db_user = 'uaosgoziu56jm';
$db_pass = 'i0yvztqo0dbe';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $twofa_code = $_POST['twofa_code'];

    $stmt = $conn->prepare("SELECT id, password, twofa_secret FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // Simple 2FA check: For demo, assume code is hash of secret + time, but simplify to match secret
            if ($twofa_code === $row['twofa_secret']) { // In real, use TOTP library
                $_SESSION['user_id'] = $row['id'];
                echo "<script>alert('Login successful!'); redirectTo('dashboard.php');</script>";
            } else {
                echo "<script>alert('Invalid 2FA code');</script>";
            }
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Similar amazing CSS as signup */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background-color: #1a1f2e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            width: 300px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #242a3d;
            color: #ffffff;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #0052d4;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #003bb3;
        }
        a {
            color: #0052d4;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Login</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="twofa_code" placeholder="2FA Code" required>
        <button type="submit">Login</button>
        <a href="#" onclick="redirectTo('signup.php')">Create an account</a>
    </form>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// dashboard.php - User dashboard with links to features
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

// Database connection
$db_host = 'localhost';
$db_name = 'db3k1osv741t0g';
$db_user = 'uaosgoziu56jm';
$db_pass = 'i0yvztqo0dbe';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user balances (assume tables exist: wallets)
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT currency, balance FROM wallets WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$balances = [];
while ($row = $result->fetch_assoc()) {
    $balances[$row['currency']] = $row['balance'];
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* Amazing CSS: Dashboard layout */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            margin: 0;
        }
        nav {
            background-color: #0052d4;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: #ffffff;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #1a1f2e;
            border-radius: 10px;
        }
        .balance {
            text-align: center;
            font-size: 1.5em;
        }
        .links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .links a {
            padding: 15px 30px;
            background-color: #242a3d;
            border-radius: 8px;
            text-decoration: none;
            color: #ffffff;
            transition: background-color 0.3s;
        }
        .links a:hover {
            background-color: #0052d4;
        }
    </style>
</head>
<body>
    <nav>
        <a href="#" onclick="redirectTo('wallet.php')">Wallet</a>
        <a href="#" onclick="redirectTo('buy.php')">Buy</a>
        <a href="#" onclick="redirectTo('sell.php')">Sell</a>
        <a href="#" onclick="redirectTo('history.php')">History</a>
        <a href="#" onclick="redirectTo('logout.php')">Logout</a>
    </nav>
    <div class="container">
        <h2>Your Portfolio</h2>
        <?php foreach ($balances as $currency => $balance): ?>
            <p class="balance"><?php echo $currency; ?>: <?php echo $balance; ?></p>
        <?php endforeach; ?>
        <div class="links">
            <!-- Additional links if needed -->
        </div>
    </div>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// wallet.php - Crypto wallet system for deposits, withdrawals
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

// Database connection
$db_host = 'localhost';
$db_name = 'db3k1osv741t0g';
$db_user = 'uaosgoziu56jm';
$db_pass = 'i0yvztqo0dbe';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Generate wallet address if not exists (dummy)
$stmt = $conn->prepare("SELECT address FROM wallets WHERE user_id = ? AND currency = 'BTC'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    $address = 'dummy_wallet_' . bin2hex(random_bytes(16));
    $insert = $conn->prepare("INSERT INTO wallets (user_id, currency, balance, address) VALUES (?, 'BTC', 0, ?)");
    $insert->bind_param("is", $user_id, $address);
    $insert->execute();
    $insert->close();
} else {
    $row = $result->fetch_assoc();
    $address = $row['address'];
}
$stmt->close();

// Handle deposit/withdraw (dummy, just update balance)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $amount = floatval($_POST['amount']);
    $currency = 'BTC'; // Simplify to BTC

    if ($action == 'deposit') {
        $stmt = $conn->prepare("UPDATE wallets SET balance = balance + ? WHERE user_id = ? AND currency = ?");
        $stmt->bind_param("dis", $amount, $user_id, $currency);
        $stmt->execute();
        // Log transaction
        $log = $conn->prepare("INSERT INTO transactions (user_id, type, amount, currency, timestamp) VALUES (?, 'deposit', ?, ?, NOW())");
        $log->bind_param("ids", $user_id, $amount, $currency);
        $log->execute();
        $log->close();
        echo "<script>alert('Deposit successful!');</script>";
    } elseif ($action == 'withdraw') {
        // Check balance
        $bal_stmt = $conn->prepare("SELECT balance FROM wallets WHERE user_id = ? AND currency = ?");
        $bal_stmt->bind_param("is", $user_id, $currency);
        $bal_stmt->execute();
        $bal_result = $bal_stmt->get_result();
        $bal_row = $bal_result->fetch_assoc();
        if ($bal_row['balance'] >= $amount) {
            $stmt = $conn->prepare("UPDATE wallets SET balance = balance - ? WHERE user_id = ? AND currency = ?");
            $stmt->bind_param("dis", $amount, $user_id, $currency);
            $stmt->execute();
            // Log
            $log = $conn->prepare("INSERT INTO transactions (user_id, type, amount, currency, timestamp) VALUES (?, 'withdraw', ?, ?, NOW())");
            $log->bind_param("ids", $user_id, $amount, $currency);
            $log->execute();
            $log->close();
            echo "<script>alert('Withdrawal successful!');</script>";
        } else {
            echo "<script>alert('Insufficient balance');</script>";
        }
        $bal_stmt->close();
    }
    $stmt->close();
}

// Fetch balance
$bal_stmt = $conn->prepare("SELECT balance FROM wallets WHERE user_id = ? AND currency = 'BTC'");
$bal_stmt->bind_param("i", $user_id);
$bal_stmt->execute();
$bal_result = $bal_stmt->get_result();
$balance = $bal_result->fetch_assoc()['balance'];
$bal_stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet</title>
    <style>
        /* Amazing CSS for wallet */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background-color: #1a1f2e;
            padding: 20px;
            border-radius: 10px;
        }
        .balance {
            text-align: center;
            font-size: 2em;
        }
        form {
            margin-top: 20px;
        }
        input {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            background-color: #242a3d;
            color: #ffffff;
            border: none;
            border-radius: 5px;
        }
        button {
            padding: 10px;
            background-color: #0052d4;
            color: #ffffff;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
            margin-top: 10px;
        }
        .address {
            word-break: break-all;
            text-align: center;
            margin: 10px 0;
        }
        a {
            display: block;
            text-align: center;
            color: #0052d4;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your Wallet</h2>
        <p class="balance">Balance: <?php echo $balance; ?> BTC</p>
        <p class="address">Wallet Address: <?php echo $address; ?></p>
        <form method="POST">
            <input type="hidden" name="action" value="deposit">
            <input type="number" name="amount" placeholder="Deposit Amount" required step="0.0001">
            <button type="submit">Deposit (Dummy)</button>
        </form>
        <form method="POST">
            <input type="hidden" name="action" value="withdraw">
            <input type="number" name="amount" placeholder="Withdraw Amount" required step="0.0001">
            <button type="submit">Withdraw (Dummy)</button>
        </form>
        <a href="#" onclick="redirectTo('dashboard.php')">Back to Dashboard</a>
    </div>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// buy.php - Buy trading system
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

// For simplicity, market order: fetch price and "buy"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $currency = $_POST['currency'];
    $amount = floatval($_POST['amount']);
    // Fetch real price from API (in JS, but for server, use curl)
    $api_url = "https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd";
    $response = json_decode(file_get_contents($api_url), true);
    $price = $response['bitcoin']['usd'];
    $total_cost = $amount * $price; // Assume buying with USD balance, but simplify

    // Assume user has USD wallet, but for demo, just add to BTC and log
    $user_id = $_SESSION['user_id'];
    $conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db3k1osv741t0g');
    $stmt = $conn->prepare("UPDATE wallets SET balance = balance + ? WHERE user_id = ? AND currency = ?");
    $stmt->bind_param("dis", $amount, $user_id, $currency);
    $stmt->execute();
    $stmt->close();
    // Log
    $log = $conn->prepare("INSERT INTO transactions (user_id, type, amount, currency, price, timestamp) VALUES (?, 'buy', ?, ?, ?, NOW())");
    $log->bind_param("idsd", $user_id, $amount, $currency, $price);
    $log->execute();
    $log->close();
    $conn->close();
    echo "<script>alert('Buy successful!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Crypto</title>
    <style>
        /* Amazing CSS */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background-color: #1a1f2e;
            padding: 20px;
            border-radius: 10px;
        }
        form {
            margin-top: 20px;
        }
        input, select {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            background-color: #242a3d;
            color: #ffffff;
            border: none;
            border-radius: 5px;
        }
        button {
            padding: 10px;
            background-color: #0052d4;
            color: #ffffff;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
        }
        #chart {
            margin-top: 20px;
        }
        a {
            display: block;
            text-align: center;
            color: #0052d4;
            margin-top: 20px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <h2>Buy Cryptocurrency</h2>
        <form method="POST">
            <select name="currency">
                <option value="BTC">Bitcoin (BTC)</option>
                <!-- Add more -->
            </select>
            <input type="number" name="amount" placeholder="Amount" required step="0.0001">
            <button type="submit">Buy (Market Order)</button>
        </form>
        <canvas id="chart" width="400" height="200"></canvas>
        <a href="#" onclick="redirectTo('dashboard.php')">Back</a>
    </div>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }

        // Fetch historical data for chart
        fetch('https://api.coingecko.com/api/v3/coins/bitcoin/market_chart?vs_currency=usd&days=7')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('chart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.prices.map(p => new Date(p[0]).toLocaleDateString()),
                        datasets: [{
                            label: 'BTC Price',
                            data: data.prices.map(p => p[1]),
                            borderColor: '#00ff85',
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: false }
                        }
                    }
                });
            });
    </script>
</body>
</html>
php<?php
// sell.php - Sell trading system (similar to buy)
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $currency = $_POST['currency'];
    $amount = floatval($_POST['amount']);
    $api_url = "https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd";
    $response = json_decode(file_get_contents($api_url), true);
    $price = $response['bitcoin']['usd'];

    $user_id = $_SESSION['user_id'];
    $conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db3k1osv741t0g');

    // Check balance
    $bal_stmt = $conn->prepare("SELECT balance FROM wallets WHERE user_id = ? AND currency = ?");
    $bal_stmt->bind_param("is", $user_id, $currency);
    $bal_stmt->execute();
    $bal_result = $bal_stmt->get_result();
    $bal_row = $bal_result->fetch_assoc();
    if ($bal_row['balance'] >= $amount) {
        $stmt = $conn->prepare("UPDATE wallets SET balance = balance - ? WHERE user_id = ? AND currency = ?");
        $stmt->bind_param("dis", $amount, $user_id, $currency);
        $stmt->execute();
        $stmt->close();
        // Log
        $log = $conn->prepare("INSERT INTO transactions (user_id, type, amount, currency, price, timestamp) VALUES (?, 'sell', ?, ?, ?, NOW())");
        $log->bind_param("idsd", $user_id, $amount, $currency, $price);
        $log->execute();
        $log->close();
        echo "<script>alert('Sell successful!');</script>";
    } else {
        echo "<script>alert('Insufficient balance');</script>";
    }
    $bal_stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Crypto</title>
    <style>
        /* Same as buy */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background-color: #1a1f2e;
            padding: 20px;
            border-radius: 10px;
        }
        form {
            margin-top: 20px;
        }
        input, select {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            background-color: #242a3d;
            color: #ffffff;
            border: none;
            border-radius: 5px;
        }
        button {
            padding: 10px;
            background-color: #0052d4;
            color: #ffffff;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
        }
        #chart {
            margin-top: 20px;
        }
        a {
            display: block;
            text-align: center;
            color: #0052d4;
            margin-top: 20px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <h2>Sell Cryptocurrency</h2>
        <form method="POST">
            <select name="currency">
                <option value="BTC">Bitcoin (BTC)</option>
            </select>
            <input type="number" name="amount" placeholder="Amount" required step="0.0001">
            <button type="submit">Sell (Market Order)</button>
        </form>
        <canvas id="chart" width="400" height="200"></canvas>
        <a href="#" onclick="redirectTo('dashboard.php')">Back</a>
    </div>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }

        fetch('https://api.coingecko.com/api/v3/coins/bitcoin/market_chart?vs_currency=usd&days=7')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('chart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.prices.map(p => new Date(p[0]).toLocaleDateString()),
                        datasets: [{
                            label: 'BTC Price',
                            data: data.prices.map(p => p[1]),
                            borderColor: '#ff4d4d',
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: false }
                        }
                    }
                });
            });
    </script>
</body>
</html>
php<?php
// history.php - Transaction history and portfolio
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = new mysqli('localhost', 'uaosgoziu56jm', 'i0yvztqo0dbe', 'db3k1osv741t0g');

// Fetch transactions
$stmt = $conn->prepare("SELECT type, amount, currency, price, timestamp FROM transactions WHERE user_id = ? ORDER BY timestamp DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}
$stmt->close();

// Portfolio: calculate profit/loss (simple, assume buy/sell logs)
$profit_loss = 0; // Dummy calculation
foreach ($transactions as $tx) {
    if ($tx['type'] == 'buy') {
        $profit_loss -= $tx['amount'] * $tx['price'];
    } elseif ($tx['type'] == 'sell') {
        $profit_loss += $tx['amount'] * $tx['price'];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
    <style>
        /* Amazing CSS */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #0a0e17;
            color: #ffffff;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background-color: #1a1f2e;
            padding: 20px;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #242a3d;
        }
        th {
            background-color: #0052d4;
        }
        .profit-loss {
            text-align: center;
            font-size: 1.5em;
            margin-top: 20px;
            color: ${profit_loss > 0 ? '#00ff85' : '#ff4d4d'};
        }
        a {
            display: block;
            text-align: center;
            color: #0052d4;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Transaction History</h2>
        <table>
            <tr>
                <th>Type</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Price</th>
                <th>Date</th>
            </tr>
            <?php foreach ($transactions as $tx): ?>
                <tr>
                    <td><?php echo $tx['type']; ?></td>
                    <td><?php echo $tx['amount']; ?></td>
                    <td><?php echo $tx['currency']; ?></td>
                    <td><?php echo $tx['price'] ? '$' . $tx['price'] : 'N/A'; ?></td>
                    <td><?php echo $tx['timestamp']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p class="profit-loss">Profit/Loss: $<?php echo $profit_loss; ?></p>
        <a href="#" onclick="redirectTo('dashboard.php')">Back</a>
    </div>

    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// logout.php - Logout
session_start();
session_destroy();
echo "<script>redirectTo('index.php');</script>";
?>

<script>
    function redirectTo(page) {
        window.location.href = page;
    }
</script>
