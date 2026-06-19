<?php

//hien thi input 
function F_input_basic($type,$value,$name,$id,$class,$att,$place){
   echo '<input type="'.$type.'" value="'.$value.'" name="'.$name.'" '.(($id != '')? 'id="'.$id.'"':'').' class="'.$class.'" placeholder="'.$place.'"  '.$att.'>';
}

// hien thi textarea 
function F_input_textarea($value,$name,$id,$class,$att,$place){
   echo '<textarea  name="'.$name.'" id="'.$id.'" class="'.$class.'" placeholder="'.$place.'"  '.$att.'>'.$value.'</textarea>';
}
   
 
// form upload anh
function F_input_image($value,$name,$id,$folder){
   ?>
      <div id="img-current<?php echo $id ?>">

        <div class="button-del" id="button-del-<?php echo $id ?>">
            <i class="fa fa-times-circle"></i>
        </div>

         <?php if($value != " "){ ?>
            <img width="138px" id="img-preview<?php echo $id ?>" src="<?php echo $folder.'/'.$value ?>"/>
         <?php } ?>
      </div>
      <div class="">
         <input type="file" name="<?php echo $name ?>" id="file_img<?php echo $id ?>" value="<?php echo $value ?>">
         <input type="hidden" name="del_img" id="del_img_<?php echo $id ?>">
      </div>
      <script>
         function readURL<?php echo $id ?>(input) {
            if (input.files && input.files[0]) {
               var reader = new FileReader();
               reader.onload = function(e) {
                  $('#img-preview<?php echo $id ?>').attr('src', e.target.result);
               }
               reader.readAsDataURL(input.files[0]);
            }
         }
         var meta_val = '<?php echo $value ?>';
         if(meta_val == ''){
            $('#img-current<?php echo $id ?>').css('display','none');
            $('#button-del-<?php echo $id ?>').css('display','none');
         }
         $("#file_img<?php echo $id ?>").change(function() {
            readURL<?php echo $id ?>(this);
            $('#button-del-<?php echo $id ?>').css('display','block');
            $('#img-current<?php echo $id ?>').css('display','unset');
         });
         // js xoa anh va chen value on vao input delimg
         $("#button-del-<?php echo $id ?>").click(function(){
            // anh div hinh anh
            $('#img-current<?php echo $id ?>').css('display','none');
            $('#del_img_<?php echo $id ?>').attr('value','del_img');
         });
      </script>
   <?php
}


