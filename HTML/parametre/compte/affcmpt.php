<table class="table mb-0">
    <thead class="table-info">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nom</th>
            <th scope="col">Prénom</th>
            <th scope="col">Email</th>
        </tr>
    </thead>
    <tbody>
    <?php 
        include_once('../connection.php');
        $stmt = $conn->prepare("SELECT id_cmpt, nom, prenom, email FROM compte");
        $stmt->execute();
        $cmpts = $stmt->fetchAll();
        foreach($cmpts as $cmpt) 
        {  
    ?>
        <tr>
            <th scope="row"><?php echo $cmpt['id_cmpt'];?></th>
            <td><?php echo $cmpt['nom'];?></td>
            <td><?php echo $cmpt['prenom'];?></td>
            <td><?php echo $cmpt['email'];?></td>
        </tr>
    <?php } ?> 
    </tbody>
</table>