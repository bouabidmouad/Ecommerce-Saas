$(".pay").change(function() {
    var etat;
    if(this.checked) {
        etat=1;
    }else{
        etat=0;
    }
    var type=this.value;

    $.ajax({
    url: "./parametre/typepayment/typepayment.php",
    type: "POST",
    data: {
    etat: etat,
    type: type
    },
    success: function(result){
    }
    });
    checkboxes = document.getElementsByClassName('pay');
    var c=0, id=0;
        for(var i=0, n=checkboxes.length;i<n;i++) {
            if(checkboxes[i].checked ==true){
                c++;
                id=i+1;
            }
        }
        if (c==1) {
            $("#"+id).attr("disabled", "disabled");
        } else {
            for(var j=1;j<4;j++) {
            $("#"+j).removeAttr("disabled");
            }
        }
    
});
$(document).ready(function () {
    checkboxes = document.getElementsByClassName('pay');
    var c=0, id=0;
        for(var i=0, n=checkboxes.length;i<n;i++) {
            if(checkboxes[i].checked ==true){
                c++;
                id=i+1;
            }
        }
        if (c==1) {
            $("#"+id).attr("disabled", "disabled");
        } else {
            for(var j=1;j<4;j++) {
            $("#"+j).removeAttr("disabled");
            }
        }
});