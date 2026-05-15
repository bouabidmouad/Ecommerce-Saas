<?php

include_once '../connection.php';

$stmt = $conn->prepare("select * from coupon");
$stmt->execute();
$result = $stmt->fetchAll();?>

                                    <tbody>
                                  <?php  foreach ($result as $r){ ?>
                                        <tr>
                                            <td><input type="checkbox" class="form-check-input m-0 fs-exact-16 d-block" aria-label="..." /></td>
                                            <td><a href="app-coupon.php?id=<?php echo $r['id_coupon']; ?>" class="text-reset"><?php echo $r['code'];?></a></td>
                                            <td><?php echo $r['type'];?></td>
                                            <td><?php echo $r['remise'];
                                             if($r['type']=="Montant fixé"){
                                                 echo " MAD";
                                             }elseif($r['type']=="Pourcentage"){
                                                echo " %";
                                             };?>
                                             </td>
                                            <td>
                                            <?php
                                             if($r['statut']==1){
                                                ?><div class="d-flex fs-16"><div class="badge badge-sa-pill badge-sa-success">Activé</div></div><?php
                                             }else{
                                                ?><div class="d-flex fs-16"><div class="badge badge-sa-pill badge-sa-primary">Désactivé</div></div><?php
                                             }?>

                                            </td>
                                            <td><?php echo $r['date_debut'];?></td>
                                            <td><?php echo $r['date_fin'];?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-sa-muted btn-sm"
                                                        type="button"
                                                        id="coupon-context-menu-0"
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

                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="coupon-context-menu-0">
                                                    <form action="coupon/action-coupon.php" method="post">

                                                        <input type="hidden" name="id" value="<?php echo $r['id_coupon']; ?>"/>
                                                        <li><a class="dropdown-item" name="btn-modifier" href="app-coupon.php?id=<?php echo $r['id_coupon']; ?>">Modifier</a></li>
                                                        <li><hr class="dropdown-divider" /></li>
                                                        <li><button name="btn-sup" type="submit" class="dropdown-item text-danger">Supprimer</button></li>
                                                    </ul>
                                            </form>
                                                </div>
                                            </td>
                                        </tr>
                                
                                    <?php };?>


                                    </tbody>
