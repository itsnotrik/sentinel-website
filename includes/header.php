<!-- Header -->
<?php
    $isSubdir = strpos($_SERVER['SCRIPT_NAME'], '/team page/') !== false;
    $BASE = $isSubdir ? '../' : '';
?>
<header>
    <!-- Navigation Menu (Left) -->
    <nav class="main-nav">
        <ul>
            <li><a href="<?= $BASE ?>index.php">HOME</a></li>
            <li class="nav-item dropdown">
                <a href="#" class="nav-link">TEAM <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <?php $path = $_SERVER['SCRIPT_NAME']; ?>
                    <li><a href="<?= $BASE ?>team page/management.php" class="<?= strpos($path,'management.php')!==false?'active':'' ?>">Management Team</a></li>
                    <li><a href="<?= $BASE ?>team page/core-team.php" class="<?= strpos($path,'core-team.php')!==false?'active':'' ?>">Core Team</a></li>
                </ul>
            </li>
            <li><a href="<?= $BASE ?>about us.php">ABOUT US</a></li>
            <li><a href="<?= $BASE ?>portfolio.php">PORTFOLIO</a></li>
            <li><a href="<?= $BASE ?>events.php">EVENTS</a></li>
            <li><a href="<?= $BASE ?>careers.php">CAREERS</a></li>
            <li><a href="<?= $BASE ?>contact.php">CONTACT</a></li>
        </ul>
    </nav>

    <!-- Logo (Center) -->
    <div class="logo">
        <img src="<?= $BASE ?>assets/images/logo.png" alt="Logo">
    </div>

    <!-- Contact Info and Social Icons (Right) -->
    <div class="contact-info">
        <p>1757 Nicanor Garcia St., San Miguel Village, Brgy. Poblation, Makati City</p>
        <p>+(632) 8896-4169</p>
        <p>services@sentinelphils.com</p>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>
</header>
