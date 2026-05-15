<?php 
    include_once('../connection.php');
    $a=1;
    $stmt = $conn->prepare("SELECT * FROM categorie");
    $stmt->execute();
    $cats = $stmt->fetchAll();
    foreach($cats as $cat) 
    {  $c=$conn->prepare("SELECT * FROM produit WHERE id_cat=".$cat['id_cat']);
        $c->execute();
?>
    <tr>
        <td><input type="checkbox" class="form-check-input m-0 fs-exact-16 d-block chk" aria-label="..." onclick="chek()" value="<?php echo $cat['id_cat']; ?>"/></td>
        <td><a href="./app-category.php?id=<?php echo $cat['id_cat'];?>" class="text-reset"><?php echo $cat['label']; ?></a></td>
        <td><?php echo $c->rowCount(); ?></td>
        <td><?php if ($cat['visibilite']=="Publié") {?>
            <div class="badge badge-sa-success"><?php echo $cat['visibilite']; ?></div>
            <?php }elseif ( $cat['visibilite']=="Programmé") {
                $date=date_create($cat['date_pub']);?> 
            <div class="badge badge-sa-primary"><?php echo date_format($date, 'd-m-Y'); ?></div>
            
            <?php }elseif ($cat['visibilite']=="Privé") {?>
            <div class="badge badge-sa-secondary"><?php echo $cat['visibilite']; ?></div>
            <?php } ?>      
        </td>
        <td>
            <div class="dropdown">
                <button
                    class="btn btn-sa-muted btn-sm"
                    type="button"
                    id="category-context-menu-0"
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
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="category-context-menu-0">
                    <li><a class="dropdown-item" href="./app-category.php?id=<?php echo $cat['id_cat'];?>">Modifier</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <form action="./categorie/suppcat.php" method="post">
                        <input type="text" value="<?php echo $cat['id_cat']; ?>" hidden name="id_cat"/>
                        <button class="dropdown-item text-danger" type="submit" name="supp">Supprimer</button>
                        </form>
                    </li>
                </ul>
            </div>
        </td>
    </tr>
<?php } ?> 