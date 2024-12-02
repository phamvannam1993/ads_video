<?php

//hien thi o bang danh sach menu
function FF_nav_multi_level($menu, $parent = 0,$sub=0){
   if(isset($menu)){
      foreach ($menu as $key => $val){
         $id_nav = $val->id;
         if($parent == $val->parent_id){
            $f_child = App\Model\M_menu::where('parent_id',$val->id)->get();
?>
            <li id="<?php echo $val->id_li ?>" class="<?php if($val -> parent_id > 0){echo 'dropdown-item';}else{echo 'nav-item';} echo $val-> class_li; if(count($f_child) > 0){echo ' dropdown';}?>">
               <?php  if($val-> icon != ''){echo $val-> icon;}  ?>
               <a href="<?php echo asset($val->url) ?>" id="<?php if(count($f_child) > 0){echo 'dropdown'.$val->id;} ?>" class="nav-link <?php echo $val-> class_a;if(count($f_child) > 0){echo 'dropdown-toggle';} ?>" <?php if(count($f_child) > 0){echo 'data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"';} echo $val->attri; ?> >
                  <span class="menu-text"><?php echo $val-> name; ?></span>
               </a>
               <?php
                  if(count($f_child) > 0){
                  ?>
                     <ul class="dropdown-menu" aria-labelledby="<?php if(count($f_child) > 0){echo 'dropdown'.$val->id;} ?>">
                        <?php echo FF_nav_multi_level($menu, $id_nav,$sub++) ?>
                     </ul>
                  <?php
                  }
               ?>
            </li>
<?php
         }
      }//end if parent
   }//end foreach data
}//end

function FF_nav($menu, $parent = 0,$sub=0){
    if(isset($menu)){
       foreach ($menu as $key => $val){
          $id_nav = $val->id;
          if($parent == $val->parent_id){
             $f_child = App\Model\M_menu::where('parent_id',$val->id)->get();
 ?>
             <li class="nav-item mx-2">

                <a href="<?php echo asset($val->url) ?>"   class="nav-link" >
                <?php  if($val-> icon != ''){echo $val-> icon;}  ?> <?php echo $val-> name; ?>
                </a>

             </li>
 <?php
          }
       }//end if parent
    }//end foreach data
 }//end
function FF_nav_scroller($menu, $parent = 0,$sub=0){
    if(isset($menu)){
       foreach ($menu as $key => $val){
          $id_nav = $val->id;
          if($parent == $val->parent_id){
  ?>
        <a class="py-2 text-white me-4" href="<?php echo asset($val->url) ?>">
                <?php  if($val-> icon != ''){echo $val-> icon;}  ?> <?php echo $val-> name; ?>
        </a>

 <?php
          }
       }//end if parent
    }//end foreach data
 }//end
