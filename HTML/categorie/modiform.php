<?php
$id_cat=$_GET['id']; 
$stmt = $conn->prepare("SELECT * FROM categorie WHERE id_cat=".$id_cat);
$stmt->execute();
$cats = $stmt->fetchAll();
foreach($cats as $cat) 
{ 
?>
    
    
    <form action="./categorie/modifcat.php" method="post">
        <div class="container container--max--xl">
            <div class="py-5">
                <div class="row g-4 align-items-center">
                    <div class="col">
                        <nav class="mb-2" aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-sa-simple">
                                <li class="breadcrumb-item"><a href="index.php">Tableaux de bord</a></li>
                                <li class="breadcrumb-item"><a href="app-categories-list.php">Modifier Categorie</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Modifier Categorie</li>
                            </ol>
                        </nav>
                        <h1 class="h3 m-0">Modifier une categorie</h1>
                    </div>
                    <div class="col-auto d-flex">
                        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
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
                                    <label for="form-category/name" class="form-label">Label</label>
                                    <input type="text" value="<?php echo $cat['id_cat']; ?>" hidden name="id_cat"/>
                                    <input type="text" class="form-control" name="label" placeholder="Entrer un label..." value="<?php echo $cat['label']; ?>" />
                                </div>
                                <div class="mb-4">
                                    <label for="form-category/slug" class="form-label">Slug</label>
                                    <div class="input-group input-group--sa-slug">
                                        <span class="input-group-text" id="form-category/slug-addon">https://souq.ma/categorie/</span>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="slug"
                                            aria-describedby="form-category/slug-addon form-category/slug-help"
                                            placeholder="slug"
                                        />
                                    </div>
                                    <div id="form-category/slug-help" class="form-text">
                                        Pas plus de 255 caractères.
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" rows="8" name="description"><?php echo $cat['description']; ?></textarea>
                                </div>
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
                                        <?php echo $retVal = ($cat['visibilite']=="Publié") ? "checked" : "" ; ?>/>
                                        <span class="form-check-label">Publié</span>
                                    </label>
                                    <label class="form-check">
                                        <input type="radio" class="form-check-input" name="visibilite" onclick="document.getElementById('d').disabled = false;" value="Programmé"
                                        <?php echo $retVal = ($cat['visibilite']=="Programmé") ? "checked" : "" ; ?>/>
                                        <span class="form-check-label">Programmé</span>
                                    </label>
                                    <label class="form-check mb-0">
                                        <input type="radio" class="form-check-input" name="visibilite" onclick="document.getElementById('d').disabled = true;" value="Privé"
                                        <?php echo $retVal = ($cat['visibilite']=="Privé") ? "checked" : "" ; ?>/>
                                        <span class="form-check-label">Privé</span>
                                    </label>
                                </div>
                                <div>
                                    <label for="form-category/seo-title" class="form-label">Date de publication</label>
                                    <input
                                        id="d"
                                        type="text"
                                        class="form-control datepicker-here"
                                        name="date"
                                        data-auto-close="true"
                                        data-language="fr"
                                        <?php echo $retVal = ($cat['visibilite']=="Programmé") ? "" : "disabled" ; ?>
                                        value="<?php echo $cat['date_pub']; ?>"
                                    />
                                    <div class="form-text">La catégorie ne sera pas visible avant la date spécifiée.</div>
                                </div>
                            </div>
                        </div>
                        <div class="card w-100 mt-5">
                            <div class="card-body p-5">
                                <div class="mb-5"><h2 class="mb-0 fs-exact-18">Catégorie Parentale</h2></div>
                                <select class="sa-select2 form-select" name="catpar">
                                    <?php if ($cat['cat_parent']==null) {?>
                                        <option selected value="0">Aucune</option>
                                    <?php remplir("select * from categorie");
                                    } else {
                                        remplir2("select * from categorie",$cat['cat_parent']);
                                    }
                                    
                                    ?>
                                </select>
                                <div class="form-text">Sélectionnez une catégorie qui sera le parent de la catégorie actuelle.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
<?php } ?>