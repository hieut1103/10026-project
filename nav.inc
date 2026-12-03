<header>
    <nav class="nav-bar">
        <span class="logo">
            <a href="index.php">
                <img src="images/logo.png" alt="company logo">
            </a>
        </span>

        <!-- Mobile hamburger menu -->
        <input type="checkbox" id="menu-checkbox">
        <label for="menu-checkbox" class="menu-toggle">&#9776;</label>

        <ul class="nav-links">
            <li><a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Home</a></li>
            <li><a href="jobs.php" class="<?= $activePage === 'jobs' ? 'active' : '' ?>">Career</a></li>
            <li><a href="about.php" class="<?= $activePage === 'about' ? 'active' : '' ?>">About</a></li>
            <li><a href="contact.php" class="<?= $activePage === 'contact' ? 'active' : '' ?>">Contact</a></li>
        </ul>

        <!-- Search stays visible outside the hamburger menu -->
        <form action="search.php" method="GET" id="search-box" novalidate>
            <input
                type="search"
                id="search-text"
                name="q"
                placeholder="Search for a position"
                value="<?= isset($_GET['q']) ? e((string)$_GET['q']) : '' ?>"
            >
            <button id="search-button" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <button class="apply-button">
            <a href="apply.php">Apply now</a>
        </button>
    </nav>
</header>
