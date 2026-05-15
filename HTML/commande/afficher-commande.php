<?php
include_once '../connection.php';

$stmt = $conn->prepare("SELECT distinct cmd.id_cmnd, payement, nom, prenom, date, total, count(p.id_panier) from commande cmd, client cl, panier p where cmd.id_clt=cl.id_clt and cmd.id_cmnd=p.id_cmnd group by cmd.id_cmnd asc ");
$stmt -> execute();
$r = $stmt->fetchAll();

foreach($r as $row){

?>

<tr>
                                            <td><input type="checkbox" class="form-check-input m-0 fs-exact-16 d-block" aria-label="..." /></td>
                                            <td><a href="app-order.php?id=<?php echo $row['id_cmnd'];?>" class="text-reset"><?php echo $row['id_cmnd'];?></a></td>
                                            <td><?php echo $row['date'];?></td>
                                            <td><a href="app-customer.php" class="text-reset"><?php echo $row['nom']." ".$row['prenom'];?></a></td><td>
                                                <div class="d-flex fs-6"><div class="badge badge-sa-info"><?php echo $row['payement'];?></div></div>
                                            </td>
                                            <td>
                                                <div class="d-flex fs-6"><div class="badge badge-sa-success">Expédié</div></div>
                                            </td>
                                            <td><?php echo $row[6];?></td>
                                            <td>
                                                <div class="sa-price">
                                                    <span class="sa-price__integer"><?php echo $row['total'];?></span>
                                                    <span class="sa-price__decimal">MAD</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-sa-muted btn-sm"
                                                        type="button"
                                                        id="order-context-menu-3"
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
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="order-context-menu-0">
                                                        <li><a class="dropdown-item" href="app-order.php?id=<?php echo $row['id_cmnd'];?>">Details</a></li>
                                                        <li><hr class="dropdown-divider" /></li>
                                                        <form method="post" action="action-commande.php">
                                                        <input type="hidden" name="idcmd" value="<?php echo $row['id_cmnd']; ?>">
                                                        <li><button class="dropdown-item text-danger" type="submit" name="btn-sup">Supprimer</button></li>
                                                        </form>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
<?php };?>


