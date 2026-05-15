<?php 
    $id_prod=$_GET['id']; 
    $stmt = $conn->prepare("SELECT * FROM produit  WHERE id_prod=".$id_prod);
    $stmt->execute();
    $prods = $stmt->fetchAll();
    foreach($prods as $prod) 
    {   
?>       
        
        
        
        
        
        
        <form action="./produit/modifproduit.php" method="post" enctype="multipart/form-data">
            <div class="py-5">
                <div class="row g-4 align-items-center">
                    <div class="col">
                        <nav class="mb-2" aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sa-simple">
                                <li class="breadcrumb-item"><a href="index.php">Tableaux de bord</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Modifier Produit</li>
                            </ol>
                        </nav>
                        <h1 class="h3 m-0">Modifier Produit</h1>
                    </div>
                    <div class="col-auto d-flex">
                        <button type="submit" class="btn btn-primary" name="modifier">Modifier</button>
                    </div>
                </div>
            </div>
            <div class="sa-entity-layout" data-sa-container-query='{"920":"sa-entity-layout--size--md","1100":"sa-entity-layout--size--lg"}'>
                <div class="sa-entity-layout__body">
                    <div class="sa-entity-layout__main">
                        <div class="card">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Informations générales</h2></div>
                                <div class="mb-4">
                                    <label for="form-product/name" class="form-label">Nom</label>
                                    <input type="text" name="id_prod" hidden value="<?php echo $prod['id_prod'];?>">
                                    <input type="text" class="form-control" name="nom" required value="<?php echo $prod['nom'];?>"/>
                                </div>
                                <div class="mb-4">
                                    <label for="form-product/description" class="form-label">Description</label>
                                    <textarea name="description" class=" form-control" rows="8" required><?php echo $prod['description'];?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-5">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Tarification</h2></div>
                                <div class="row g-4">
                                    <div class="col">
                                        <label for="form-product/price" class="form-label">Prix (MAD)</label>
                                        <input type="number" class="form-control" name="prix" required min="0" step="0.1" value="<?php echo $prod['prix'];?>"/>
                                    </div>
                                    <div class="col">
                                        <label for="form-product/old-price" class="form-label">Comparer au prix</label>
                                        <input type="number" class="form-control" name="comp_prix" min="0" step="0.1" value="<?php echo $prod['comp_prix'];?>"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-5">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Inventaire</h2></div>
                                <div class="mb-4">
                                    <label for="form-product/sku" class="form-label">SKU</label>
                                    <input type="text" class="form-control" name="sku" required value="<?php echo $prod['sku'];?>"/>
                                </div>
                                <div>
                                    <label for="form-product/quantity" class="form-label">Quantité en stock</label>
                                    <input type="number" class="form-control" name="qte" min="0" required value="<?php echo $prod['qte'];?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-5">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Images</h2></div>
                            </div>
                            <div class="mt-n5">
                                <div class="sa-divider"></div>
                                <div class="table-responsive">
                                    <table class="sa-table">
                                        <thead>
                                            <tr>
                                                <th class="min-w-10x">Image <span class="form-text">(Taille recommandée: 1200 x 1485)</span></th>
                                                <th class="w-min">Ordre</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input type="file" class="form-control form-control-sm" name="img1" /></td>
                                                <td><input type="number" class="form-control form-control-sm w-4x" value="1"  disabled/></td>
                                            </tr>
                                            <tr>
                                                <td><input type="file" class="form-control form-control-sm" name="img2" /></td>
                                                <td><input type="number" class="form-control form-control-sm w-4x" value="2"  disabled/></td>
                                            </tr>
                                            <tr>
                                                <td><input type="file" class="form-control form-control-sm" name="img3" /></td>
                                                <td><input type="number" class="form-control form-control-sm w-4x" value="3"  disabled/></td>
                                            </tr>
                                            <tr>
                                                <td><input type="file" class="form-control form-control-sm" name="img4" /></td>
                                                <td><input type="number" class="form-control form-control-sm w-4x" value="4"  disabled/></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="sa-divider"></div>
                            </div>
                        </div>
                    </div>
                    <div class="sa-entity-layout__sidebar">
                        <div class="card w-100">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Visibilité</h2></div>
                                <div class="mb-4">
                                    <label class="form-check">
                                        <input type="radio" class="form-check-input" name="visibilite" onclick="document.getElementById('d').disabled = true;" value="Publié"
                                        <?php echo $retVal = ($prod['visibilite']=="Publié") ? "checked" : "" ; ?>/>
                                        <span class="form-check-label">Publié</span>
                                    </label>
                                    <label class="form-check">
                                        <input type="radio" class="form-check-input" name="visibilite" onclick="document.getElementById('d').disabled = false;" value="Programmé"
                                        <?php echo $retVal = ($prod['visibilite']=="Programmé") ? "checked" : "" ; ?>/>
                                        <span class="form-check-label">Programmé</span>
                                    </label>
                                    <label class="form-check mb-0">
                                        <input type="radio" class="form-check-input" name="visibilite" onclick="document.getElementById('d').disabled = true;" value="Privé"
                                        <?php echo $retVal = ($prod['visibilite']=="Privé") ? "checked" : "" ; ?>/>
                                        <span class="form-check-label">Privé</span>
                                    </label>
                                </div>
                                <div>
                                    <label for="form-product/seo-title" class="form-label">Date de publication</label>
                                    <input
                                        type="text"
                                        class="form-control datepicker-here"
                                        id="d"
                                        name="date"
                                        data-auto-close="true"
                                        data-language="fr"
                                        <?php echo $retVal = ($prod['visibilite']=="Programmé") ? "" : "disabled" ; ?>
                                        value="<?php echo $prod['date_pub']; ?>"
                                    />
                                </div>
                            </div>
                        </div>
                        <div class="card w-100 mt-5">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Catégories</h2></div>
                                <select class="sa-select2 form-select" name="id_cat">
                                <option selected disabled>Choisissez une catégorie</option>
                                    <?php remplir2("SELECT * FROM categorie",$prod['id_cat']); ?>
                                </select>
                                <div class="mt-4 mb-n2"><a href="./app-category.php">Ajouter une nouvelle catégorie</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

<?php } ?>        