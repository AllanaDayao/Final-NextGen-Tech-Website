<header class="site-header">
    <div class="container">
        <!-- logo links to the home page --> <a href="index.php" class="logo"><strong>NextGen
                <span>Tech</span></strong></a>

        <!-- three-line menu button, only visible on small screens -->
        <button type="button" class="menu-btn" onclick="toggleMenu()" aria-label="Menu">&#9776;</button>

        <nav id="main-nav">
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li class="has-dropdown"> <a href="shop.php">Shop</a>
                    <ul class="dropdown">
                        <li><a href="shop.php?category=phones">Phones</a></li>
                        <li><a href="shop.php?category=tablets">Tablets</a></li>
                        <li><a href="shop.php?category=laptops">Laptops</a></li>
                    </ul>
                </li>
                <li><a href="repairs.php">Repairs</a></li>
                <li><a href="contacts.php">Contact</a></li>
                <li><a href="about.php">About</a></li>
                <!-- profile icon: account.php sends logged-out visitors to the login page -->
                <li><a href="account.php" title="My account" aria-label="My account">&#128100;</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
    // opens or closes the menu on small screens
    function toggleMenu() {
        var nav = document.getElementById("main-nav");
        if (nav.className == "open") {
            nav.className = "";
        } else {
            nav.className = "open";
        }
    }
</script>
