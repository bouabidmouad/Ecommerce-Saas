<?php

include_once '../connection.php';


$stmt = $conn -> prepare("select cl.id_clt, nom, prenom, email, date_inscription, pays, SUM(total) from client cl, commande com where cl.id_clt=com.id_clt group by cl.id_clt");
$stmt->execute();
$r = $stmt->fetchAll();

foreach($r as $row) {
    

?>
                                        <tr>
                                            <td><input type="checkbox" class="form-check-input m-0 fs-exact-16 d-block" aria-label="..." /></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="app-customer.php?id=<?php echo $row['0'];?>" class="me-4">
                                                        <div class="sa-symbol sa-symbol--shape--rounded sa-symbol--size--lg">
                                                        <div class="sa-symbol sa-symbol--shape--circle"><div class="sa-symbol__text" style="background-color: rgb(107, 100, 100);">
                                                        <?php echo strtoupper(substr($row['1'], 0, 1)).strtoupper(substr($row['2'], 0, 1));?></div></div>
                                                        </div>
                                                    </a>
                                                    <div>
                                                        <a class="text-reset" href="app-customer.php?id=<?php echo $row['0'];?>"><?php echo $row['1'] ." ". $row['2']; ?></a>
                                                        <div class="text-muted mt-n1"><?php echo $row['3']; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-nowrap"><?php echo $row['4']; ?></td>
                                            <td><?php echo $row['5']; ?></td>
                                            <td>Défaut</td>                                           
                                            <td>
                                                <div class="sa-price">
                                                    <span class="sa-price__integer"><?php echo $row['6']." MAD"; ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-sa-muted btn-sm"
                                                        type="button"
                                                        id="customer-context-menu-0"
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

                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="customer-context-menu-0">
                                                    
                                                    <form action="Client/action-client.php" method="post">
                                                        <input type="hidden" name="idclient" value="<?php echo $row['0']; ?>">
                                                        <li><a class="dropdown-item" href="app-customer.php?id=<?php echo $row['0'];?>">Details</a></li>
                                                        <li><hr class="dropdown-divider" /></li>
                                                        <li><button class="dropdown-item text-danger" type="submit" name="btn-sup">Supprimer</button></li>
                                                    </ul>
                                                    
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        
     