$(document).ready(function () {

    $("#supp1").click(function () {
        var id = [];
    
        $('input[type="checkbox"]').each(function (i) {
          checked = this.checked;
          if (checked) {
            id[i] = $(this).val();
          }
        });
        
        $.ajax({
          url: "./produit/supprod.php",
          method: "POST",
          data: { id: id },
          success: function () {
            console.log('hello');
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
                $(".supp").removeAttr("disabled");
            }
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
function ExportToExcel(type, fn, dl) {
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
    var yyyy = today.getFullYear();

    today ='('+ mm + '_' + dd + '_' + yyyy+')';
    var elt = document.getElementById('table');
    var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
    return dl ?
        XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
        XLSX.writeFile(wb, fn || ('Produit'+today+'.' + (type || 'xlsx')));
}; 