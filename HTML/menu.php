<div class="dropdown sa-toolbar__item">
    <button
        class="sa-toolbar-user"
        type="button"
        id="dropdownMenuButton"
        data-bs-toggle="dropdown"
        data-bs-offset="0,1"
        aria-expanded="false"
    >
        <span class="sa-toolbar-user__avatar sa-symbol sa-symbol--shape--rounded">
            <div class="sa-symbol sa-symbol--shape--rounded sa-symbol--size--md">
            <div class="sa-symbol sa-symbol--shape--circle"><div class="sa-symbol__text" style="background-color: rgb(107, 100, 100);">
            <?php echo strtoupper(substr($_SESSION['nom'], 0, 1));?></div></div>
            </div>
        </span>
        <span class="sa-toolbar-user__info">
            <span class="sa-toolbar-user__title"><?php echo $_SESSION['nom'] ; ?></span>
            <span class="sa-toolbar-user__subtitle"><?php echo $_SESSION['email'] ; ?></span>
        </span>
    </button>
    <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
        <li><a class="dropdown-item" href="./deconnexion/deconnexion.php">Déconnexion</a></li>
    </ul>
</div>