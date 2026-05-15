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
          url: "./categorie/suppcat.php",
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
        $(".supp").removeAttr("disabled");
    }else{
        $(".supp").attr("disabled", "disabled");
    }
};
function chek(){
    checked = $('input[type="checkbox"]').is(':checked');
    if (!checked) {
        $(".supp").attr("disabled", "disabled");
    } else {
        $(".supp").removeAttr("disabled");
    }

}; 