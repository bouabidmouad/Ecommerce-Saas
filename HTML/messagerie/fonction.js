$(document).ready(function () {

    $("#supp").click(function () {
        var id = [];

        $('input[type="checkbox"]').each(function (i) {
        checked = this.checked;
        if (checked) {
            id[i] = $(this).val();
        }
        });
        
        $.ajax({
        url: "./messagerie/suppmsg.php",
        method: "POST",
        data: { id: id },
        success: function () {
            location.reload();
        },
        });
    });

});
function tog(source) {
    checkboxes = document.getElementsByClassName('chk');
    for(var i=0, n=checkboxes.length;i<n;i++) {
        checkboxes[i].checked = source.checked;
    }
    if(source.checked==true){
        if(checkboxes.length > 0){
            $("#supp").removeAttr("disabled");
        }
    }else{
        //document.getElementsBySelector(".supp")[0].setAttribute("disabled","disabled");
        $("#supp").attr("disabled", "disabled");
    }
};
function chek(){
    checked = $('input[type="checkbox"]').is(':checked');
    if (!checked) {
        $("#supp").attr("disabled", "disabled");
    } else {
        $("#supp").removeAttr("disabled");
    }

};