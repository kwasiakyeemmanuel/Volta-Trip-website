<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pilgrimage_db";
$con = mysqli_connect($servername, $username, $password, $dbname);
if (!$con) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Simple admin password (change this value immediately)
// NOTE: For production, replace with a proper auth system and use HTTPS.
$ADMIN_PASS = 'admin123';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $pw = isset($_POST['password']) ? $_POST['password'] : '';
    if ($pw === $ADMIN_PASS) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $login_error = 'Invalid password';
    }
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['is_admin']);
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Require auth for all other actions
if (empty($_SESSION['is_admin'])) {
    // show login form
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Admin Login — Volta Trip</title>
        <style>
            body{font-family:Arial,Helvetica,sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#f6fffb;color:#063627}
            .card{background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 24px rgba(0,0,0,0.08);width:360px}
            input[type=password]{width:100%;padding:10px;margin-top:8px;margin-bottom:12px;border:1px solid #ddd;border-radius:6px}
            button{background:#10b981;color:#fff;padding:10px 12px;border:none;border-radius:6px;cursor:pointer}
            .error{color:#b00020;margin-bottom:8px}
            .note{font-size:13px;color:#4b5563;margin-top:12px}
        </style>
    </head>
    <body>
        <div class="card">
            <h2 style="margin:0 0 8px 0">Admin Login</h2>
            <form method="post" action="admin.php">
                <input type="hidden" name="action" value="login" />
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" />
                <?php if (!empty(
                    $login_error
                )): ?>
                    <div class="error"><?php echo htmlspecialchars($login_error); ?></div>
                <?php endif; ?>
                <div style="text-align:right"><button type="submit">Log in</button></div>
            </form>
            <div class="note">Change <code>$ADMIN_PASS</code> in <code>admin.php</code> after first use. This is a simple admin helper—not a full auth solution.</div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// At this point, user is authenticated

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = mysqli_prepare($con, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: admin.php');
    exit;
}

// Handle update (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $country_code = trim($_POST['country_code']);
    $local_phone = trim($_POST['local_phone']);
    $age = (int)$_POST['age'];
    $trip = trim($_POST['trip']);
    $catholic = ($_POST['catholic'] === 'yes') ? 'yes' : 'no';
    $payment_method = trim($_POST['payment_method']);

    $stmt = mysqli_prepare($con, "UPDATE users SET name=?, email=?, country_code=?, local_phone=?, age=?, trip=?, catholic=?, payment_method=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssisssi', $name, $email, $country_code, $local_phone, $age, $trip, $catholic, $payment_method, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: admin.php');
    exit;
}

// Fetch users
$res = mysqli_query($con, "SELECT id,name,email,country_code,local_phone,age,trip,catholic,payment_method,registration_date FROM users ORDER BY id DESC");
$users = [];
while ($row = mysqli_fetch_assoc($res)) $users[] = $row;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin — Volta Trip</title>
    <style>
        /* Glassmorphism: subtle translucent panels */
        :root{--glass-bg:rgba(255,255,255,0.72);--glass-bg-dark:rgba(12,12,12,0.5);--glass-border:rgba(255,255,255,0.34);--glass-blur:6px}
        body{font-family:Inter,Arial,sans-serif;margin:0;padding:18px;background:#f6fffb;color:#063627}
        h1{margin:0 0 12px 0}
        .toolbar{display:flex;gap:8px;align-items:center;margin-bottom:12px}
    .btn{background:#10b981;color:#fff;padding:8px 10px;border-radius:6px;text-decoration:none}
    /* make the main content card glass-like */
    .toolbar, table, .card, form.edit-form{background:var(--glass-bg);border:1px solid var(--glass-border);backdrop-filter:blur(var(--glass-blur));-webkit-backdrop-filter:blur(var(--glass-blur));}
    .table-wrap{overflow:auto}
    table{width:100%;min-width:720px;border-collapse:collapse;background:transparent;border-radius:8px;overflow:hidden}
        th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
        th{background:linear-gradient(90deg,#e6fff7,#f1fbf7)}
        tr:last-child td{border-bottom:none}
        .muted{color:#6b7280;font-size:13px}
        .small{font-size:13px}
        form.edit-form{display:flex;flex-direction:column;gap:8px}
        input[type=text], input[type=number], select{padding:8px;border:1px solid #ddd;border-radius:6px}
        .actions{display:flex;gap:6px}
        .danger{background:#ef4444}
        @media (prefers-reduced-motion: reduce) { .toolbar, table, .card { backdrop-filter:none; -webkit-backdrop-filter:none; } }
    </style>
</head>
<body>
    <div style="display:flex;justify-content:space-between;align-items:center">
        <h1>Registrations — Admin</h1>
        <div class="toolbar">
            <a class="btn" href="index.php">Open site</a>
            <a class="btn" href="admin.php?action=logout">Log out</a>
        </div>
    </div>

    <?php if (isset($_GET['edit']) && is_numeric($_GET['edit'])):
        $editId = (int)$_GET['edit'];
        $stmt = mysqli_prepare($con, "SELECT id,name,email,country_code,local_phone,age,trip,catholic,payment_method FROM users WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt,'i',$editId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        if ($row):
    ?>
        <h2 style="margin-top:8px">Edit — #<?php echo $row['id']; ?></h2>
        <form method="post" class="edit-form" action="admin.php">
            <input type="hidden" name="action" value="update" />
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
            <label>Name<input name="name" value="<?php echo htmlspecialchars($row['name']); ?>" type="text" required></label>
            <label>Email<input name="email" value="<?php echo htmlspecialchars($row['email']); ?>" type="text" required></label>
            <label>Country code<input name="country_code" value="<?php echo htmlspecialchars($row['country_code']); ?>" type="text"></label>
            <label>Phone<input name="local_phone" value="<?php echo htmlspecialchars($row['local_phone']); ?>" type="text"></label>
            <label>Age<input name="age" value="<?php echo htmlspecialchars($row['age']); ?>" type="number" min="1"></label>
            <label>Trip<input name="trip" value="<?php echo htmlspecialchars($row['trip']); ?>" type="text"></label>
            <label>Catholic <select name="catholic"><option value="yes" <?php if($row['catholic']==='yes') echo 'selected'; ?>>yes</option><option value="no" <?php if($row['catholic']==='no') echo 'selected'; ?>>no</option></select></label>
            <label>Payment method<input name="payment_method" value="<?php echo htmlspecialchars($row['payment_method']); ?>" type="text"></label>
            <div style="display:flex;gap:8px"><button class="btn" type="submit">Save</button><a class="btn" href="admin.php">Cancel</a></div>
        </form>
    <?php endif; else: ?>

    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Trip</th><th>Age</th><th>Payment</th><th>Registered</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="9" class="muted">No registrations yet.</td></tr>
            <?php else: foreach($users as $u): ?>
                <tr>
                    <td class="small"><?php echo $u['id']; ?></td>
                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                    <td><a href="mailto:<?php echo htmlspecialchars($u['email']); ?>"><?php echo htmlspecialchars($u['email']); ?></a></td>
                    <td><?php echo htmlspecialchars($u['country_code'] . ' ' . $u['local_phone']); ?></td>
                    <td><?php echo htmlspecialchars($u['trip']); ?></td>
                    <td><?php echo htmlspecialchars($u['age']); ?></td>
                    <td><?php echo htmlspecialchars($u['payment_method']); ?></td>
                    <td class="small muted"><?php echo htmlspecialchars($u['registration_date']); ?></td>
                    <td class="actions">
                        <a class="btn" href="admin.php?edit=<?php echo $u['id']; ?>">Edit</a>
                        <a class="btn danger" href="admin.php?action=delete&id=<?php echo $u['id']; ?>" onclick="return confirm('Delete this registration?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
    </div>

    <?php endif; ?>

</body>
</html>
