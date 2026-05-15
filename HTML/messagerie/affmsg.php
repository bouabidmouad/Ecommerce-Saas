<?php 
    include_once('../connection.php');
    $a=1;
    $stmt = $conn->prepare("SELECT * FROM messagerie");
    $stmt->execute();
    $msgs = $stmt->fetchAll();
    foreach($msgs as $msg) 
    {   
        $nom=strtoupper($msg['nom_exp'][0]);
        $prenom=strtoupper($msg['prenom_exp'][0]);
        $mois = array(1 => "Janv", 2 => "Fév", 3 => "Mar", 4 => "Avr", 5 => "Mai", 6 => "Jun", 7 => "Jul", 8 => "Août", 9 => "Sep", 10 => "Oct", 11 => "Nov", 12 => "Dec");
        $d=explode("-",$msg['date']);
        $date=$d[2]." ".$mois[intval($d[1])];
        $r=rand(0,255);
        $g=rand(0,255);
        $b=rand(0,255);   
?>
<div class="sa-inbox-list__item <?php echo($msg['vu']=="1") ? "sa-inbox-list__item--unread" : "" ; ?>">
    <label class="sa-inbox-list__checkbox">
        <input type="checkbox" class="form-check-input m-0 d-block chk" aria-label="..." onclick="chek()" value="<?php echo $msg['id_message'];?>"/>
    </label>
    <div class="sa-inbox-list__author">
        <div class="sa-symbol sa-symbol--shape--circle"><div class="sa-symbol__text" style="background-color: rgb(<?php echo $r.",".$g.",".$b;?>); color:#00171F;"><b><?php echo $nom.$prenom;?></b></div></div>
        <?php echo $msg['nom_exp']." ".$msg['prenom_exp'];?>
    </div>
    <div class="sa-inbox-list__summary">
        <div class="sa-inbox-list__badges"><span class="badge badge-sa-danger">Support</span></div>
        <div class="sa-inbox-list__content">
            <span class="sa-inbox-list__subject">
                <a href="app-inbox-conversation.php?id=<?php echo $msg['id_message'];?>"><?php echo $msg['objet'];?></a>
            </span>
            –
            <span class="sa-inbox-list__title">
                <?php echo $msg['message'];?>
            </span>
        </div>
    </div>
    <div class="sa-inbox-list__date"><?php echo $date;?></div>
</div>
<?php } ?>