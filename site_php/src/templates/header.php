<header id="header">
    <div class="header__logo">
        <img src="/assets/img/logo.png" alt="logo site"/>
    </div>
    <div class="header__nav__container">
        <nav class="hidden" id="header__nav">
            <a href="/">Acceuil</a>
            <?php if (isset($is_student) && $is_student) :?>
                <a href="/profile">Profil</a>
            <?php else : ?>
                <a href="/feed">Feed</a>
                <a href="/swipe">Swipe</a>
                <a href="/favoris">Favoris</a>
            <?php endif; ?>
        </nav>
        <ion-icon name="menu-outline" id="navBurger"></ion-icon>
    </div>
</header>