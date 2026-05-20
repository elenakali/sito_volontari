<header>

    <h1>Centro Volontariato Adozione Scimmie</h1>

    <nav>

        <a href="index.php">Home</a>

        <a href="register.php">Registrati</a>

        <a href="login.php">Login</a>

        <a href="monkeys.php">Scimmie</a>

        <a href="donazioni.php">Donazioni</a>

        <?php if(isset($_SESSION['user'])): ?>

            <a href="dashboard.php">Dashboard</a>

            <a href="logout.php">Logout</a>

        <?php endif; ?>

    </nav>

</header>