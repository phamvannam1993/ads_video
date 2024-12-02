

function cachtinh(formula,unit,result_type){

    $('.vari').each(function(){
        var val = $(this).val();
        var des = $(this).data('name');
        // kiem tra
        var check = checkVal(val, des);
        if(check == false){
           return false;
        }
        var acr = $(this).data('acr');
        formula = formula.replaceAll(acr,val);
    })

    formula = formula.replace(/[a-z]/gi, '') ;






    // neu tinh luy thua
    if(result_type == 'tinh_luy_thua'){
        var formula_luy_thua = formula.split('__');
        console.log(formula_luy_thua);
        var result = Math.pow(formula_luy_thua[0], formula_luy_thua[1])
    }
   //tinh binh thuong
    else{
        var result = eval(formula);
    }

    // kieu ket qua sau khi tinh
    if(result_type == 'can_bac_2'){
        result = Math.sqrt(result);
    }
    if(result_type == 'can_bac_2_nhan_2'){
        result = Math.sqrt(result)*2;
    }
    if(result_type == 'can_bac_2_nhan_4'){
        result = Math.sqrt(result)*4;
    }


    if(result_type == 'phep_chia_co_du'){
        // tinh phan du
        var formula_du = formula.replace('/', '%');
        var result_du = eval(formula_du);
        result = Math.floor(result) + ' dư '+result_du;
        var gan_bang = '';
    }else{
        // check so duoc lam trong
        var result_string = result.toString();
        var result_check_round = result_string.split('.');
        //neu la so phan phan
        if( result_check_round.length == 2){
            // neu chieu dai so phan phan lon 2 hien thi ket qua gan ban
            if(result_check_round[1].length >= 2){
                var gan_bang = '~';
            }else{
                var gan_bang = '';
            }
        }else{
            var gan_bang = '';
        }

        //  làm tron
        result = Math.round((result + Number.EPSILON) * 100) / 100;
    }


    result = result.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ');

    $('.result').html(gan_bang+' '+result);

    var unit_val = $('.unit_'+unit).val();
    $('.result_unit').html(unit_val);
}




function checkVal(val, des){
    if(val == ''){
       alert('Bạn chưa nhập "'+ des + '"'); return false;
    }

    var is_number =  jQuery.isNumeric(val);
    if(is_number == true){
        val = val.replace(/[a-z]/gi, '') ;
        if(val > 10000000000000){
            return alert('Bạn nhập số quá lớn'); return false;
        }
        if(val < -10000000000000){
            return alert('Bạn nhập số quá nhỏ'); return false;
        }
        if(val.length >15){
            return alert('Bạn nhập số quá dài'); return false;
        }

        val = val.replace(/[^0-9\.,-]/g,'');
        var val_split = val.split(',');
        // chuyens ang dau  .
        if(val_split.length <= 2) {
            val = val.replaceAll(",",".");
        }else{
            return alert('Bạn nhập sai'); return false;
        }
        var val_split_tru = val.split('-');
        if(val_split_tru.length > 2) {
            return alert('Bạn nhập sai'); return false;
        }

    }else{
        return alert('Bạn chỉ được nhập số'); return false;
    }
    return true;

}
