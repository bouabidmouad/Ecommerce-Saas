
    <table id="table" hidden>
        <thead>
            <th>id produit</th>
            <th>nom</th>
            <th>description</th>
            <th>prix</th>
            <th>Comparer au prix</th>
            <th>sku</th>
            <th>quantite</th>
            <th>visibilite</th>
            <th>date de publication</th>
            <th>categorie</th>
        </thead>
        <tbody>
            <?php
            require_once "../connection.php";
            $sql = "SELECT * FROM produit p, categorie c WHERE p.id_cat=c.id_cat";
            $stm = $conn -> prepare($sql);
            $stm->execute();
            $list = $stm->fetchAll();
            foreach($list as $n){ ?>
            <tr>
                <td><?php echo $n['id_prod']; ?></td>
                <td><?php echo $n['nom']; ?></td>
                <td><?php echo $n['description']; ?></td>
                <td><?php echo $n['prix']; ?></td>
                <td><?php echo $n['comp_prix']; ?></td>
                <td><?php echo $n['sku']; ?></td>
                <td><?php echo $n['qte']; ?></td>
                <td><?php echo $n['visibilite']; ?></td>
                <td><?php echo $n['date_pub']; ?></td>
                <td><?php echo $n['label']; ?></td>
            </tr>
            <?php }
            ?>
        </tbody>
    </table>