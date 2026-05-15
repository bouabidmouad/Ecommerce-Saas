<?php 
    include_once('../connection.php');
    $a=1;
    $stmt = $conn->prepare("SELECT * FROM produit p, categorie c WHERE p.id_cat=c.id_cat");
    $stmt->execute();
    $prods = $stmt->fetchAll();
    foreach($prods as $prod) 
    {   
        $qte=$prod['qte'];
        if ($qte==0) {
            $txt='<div class="badge badge-sa-danger">Non Disponible</div>';
        } else {
            $txt='<div class="badge badge-sa-success">'.$qte.' Disponible</div>'; }
    ?>
    <tr>
    <td><input type="checkbox" class="form-check-input m-0 fs-exact-16 d-block chk" aria-label="..." onclick="chek()" value="<?php echo $prod['id_prod'];?>"/></td>
    <td>
        <div class="d-flex align-items-center">
            <a href="app-product.php" class="me-4">
                <div class="sa-symbol sa-symbol--shape--rounded sa-symbol--size--lg">
                    <img src="../Store/images/produit/<?php echo $prod['image1'];?>" width="40" height="40" alt="" />
                </div>
            </a>
            <div>
                <a href="app-product.php?id=<?php echo $prod['id_prod'];?>" class="text-reset"><?php echo $prod['nom'];?></a>
                <div class="sa-meta mt-0">
                    <ul class="sa-meta__list">
                        <li class="sa-meta__item">
                            ID:
                            <span title="Click to copy product ID" class="st-copy"><?php echo $prod['id_prod'];?></span>
                        </li>
                        <li class="sa-meta__item">
                            SKU:
                            <span title="Click to copy product SKU" class="st-copy"><?php echo $prod['sku'];?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </td>
    <td><a href="app-category.php?id=<?php echo $prod['id_cat'];?>" class="text-reset"><?php echo $prod['label'];?></a></td>
    <td><?php echo $txt;?></td>
    <td>
        <div class="sa-price">
            <span class="sa-price__integer"><?php echo $prod['prix'];?></span>
            <span class="sa-price__symbol">MAD</span>
        </div>
    </td>
    <td>
        <div class="dropdown">
            <button
                class="btn btn-sa-muted btn-sm"
                type="button"
                id="product-context-menu-0"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                aria-label="More"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="3" height="13" fill="currentColor">
                    <path
                        d="M1.5,8C0.7,8,0,7.3,0,6.5S0.7,5,1.5,5S3,5.7,3,6.5S2.3,8,1.5,8z M1.5,3C0.7,3,0,2.3,0,1.5S0.7,0,1.5,0 S3,0.7,3,1.5S2.3,3,1.5,3z M1.5,10C2.3,10,3,10.7,3,11.5S2.3,13,1.5,13S0,12.3,0,11.5S0.7,10,1.5,10z"
                    ></path>
                </svg>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="product-context-menu-0">
                <li><a class="dropdown-item" href="app-product.php?id=<?php echo $prod['id_prod'];?>">Modifier</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                    <form action="./produit/supprod.php" method="post">
                    <input type="text" value="<?php echo $prod['id_prod']; ?>" hidden name="id_prod"/>
                    <button class="dropdown-item text-danger" type="submit" name="supp">Supprimer</button>
                    </form>
                </li>
            </ul>
        </div>
    </td>
    </tr>
<?php } ?> 