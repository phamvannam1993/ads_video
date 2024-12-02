<?php

function F_textInput($id,$val, $feild, $width,  $height){
    ?>
        <span class="">
            <span id="<?php echo $feild; ?>_feild" ><?php echo $val ?></span>
            <input type="hidden" id="input_<?php echo $feild; ?>_feild" value="<?php echo $val ?>">
            <br>
            <button  data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>" type="button"  class="btn btn-vsm btn-primary" data-bs-toggle="modal" data-bs-target="#text-question"><i class="fa fa-edit"></i></button>
        </span>

    <?php
}

function F_imageInput($id, $val, $feild, $url, $width,  $height){
    ?>
        <span class="">
            <img id="<?php echo $feild; ?>_feild" src="<?php echo $url ?>" width="<?php echo $width ?>" height="<?php echo $height ?>">
            <input type="hidden" id="input_<?php echo $feild; ?>_feild" value="<?php echo $val ?>">

            <button data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>"  data-image="<?php echo $url; ?>"  type="button"  class="btn btn-vsm btn-primary" data-bs-toggle="modal" data-bs-target="#image-question"> <i class="fa fa-edit"></i> </button>
            <button data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>"  data-type="img" data-image="<?php echo $url; ?>"  type="button"  class="btn btn-vsm btn-danger" data-bs-toggle="modal" data-bs-target="#delete-question"> <i class="fa fa-trash"></i></button>
        </span>

    <?php
}

function F_videoInput($id,$val, $feild,$url, $width,  $height){
    ?>
        <div class="">


            <video  id="<?php echo $feild; ?>_feild" width="<?php echo $width ?>" height="<?php echo $height ?>">
                <source   src="<?php echo $url ?>" >
                    Your browser does not support HTML5 video.
            </video>

            <input type="hidden" id="input_<?php echo $feild; ?>_feild" value="<?php echo $val ?>">

            <button data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>"  data-image="<?php echo $url; ?>"  type="button"  class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#video-question"> <i class="fa fa-edit"></i></button>
            <button data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>" data-type="video"  data-image="<?php echo $url; ?>"  type="button"  class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#delete-question"> <i class="fa fa-trash"></i></button>
        </div>

    <?php
}
function F_audioInput($id,$val, $feild,$url){
    ?>
        <div class="">


            <audio  controls id="<?php echo $feild; ?>_feild" >
                <source  src="<?php echo $url ?>" >
                    Your browser does not support HTML5 video.

            </audio>

            <input type="hidden" id="input_<?php echo $feild; ?>_feild" value="<?php echo $val ?>">

            <button data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>"  data-image="<?php echo $url; ?>"  type="button"  class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#audio-question"> <i class="fa fa-edit"></i></button>
            <button data-id="<?php echo $id; ?>" data-feild="<?php echo $feild; ?>" data-type="audio"  data-image="<?php echo $url; ?>"  type="button"  class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#delete-question"> <i class="fa fa-trash"></i></button>
        </div>

    <?php
}

function F_coordinates_item($value_style,$heading, $feild){
    ?>

        <div class="col-md-12">
            <label for=""><?php echo $heading ?></label>
            <div class="row">
                <div class="col-md-3">
                    <div class="input-group mb-3">
                        <span class="input-group-text btn-coor"  data-target="<?php echo $feild ?>" data-style="top">Top</span>
                        <input type="number" class="form-control" name="<?php echo $feild ?>_style[top]" value="<?php if(isset($value_style['top'])){echo  $value_style['top'];} ?>" id="<?php echo $feild ?>_style_top">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group mb-3">
                    <span class="input-group-text btn-coor"  data-target="<?php echo $feild ?>" data-style="left">Left</span>
                        <input type="number" class="form-control" name="<?php echo $feild ?>_style[left]" value="<?php if(isset($value_style['left'])){echo $value_style['left'];} ?>" id="<?php echo $feild ?>_style_left">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group mb-3">
                    <span class="input-group-text btn-coor" data-target="<?php echo $feild ?>" data-style="width">Rộng</span>
                        <input type="number" class="form-control" name="<?php echo $feild ?>_style[width]" value="<?php if(isset($value_style['width'])){echo  $value_style['width'];} ?>" id="<?php echo $feild ?>_style_width">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group mb-3">
                    <span class="input-group-text btn-coor"  data-target="<?php echo $feild ?>" data-style="height">Cao</span>
                        <input type="number" class="form-control" name="<?php echo $feild ?>_style[height]" value="<?php if(isset($value_style['height'])){echo  $value_style['height'];} ?>" id="<?php echo $feild ?>_style_height">
                    </div>
                </div>


            </div>
        </div>

    <?php
}
function F_coordinates_answer($count, $answer_style, $type, $heading){
    ?>
        <div class="col-md-12">
            <label for=""><?php echo $heading.' '.$count ?></label>
            <div class="row">
                <div class="col-md-3">
                    <div class="input-group mb-3">
                        <span class="input-group-text btn-coor" data-target="<?php echo $type; ?>_<?php echo $count; ?>" data-style="top">Top</span>
                        <input type="number" class="form-control" value="<?php echo $answer_style['top']; ?>" name="<?php echo $type.'_'.$count.'_style[top]' ?>" id="<?php echo $type; ?>_<?php echo $count; ?>_style_top">

                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group mb-3">
                    <span class="input-group-text  btn-coor" data-target="<?php echo $type; ?>_<?php echo $count; ?>" data-style="left">Left</span>
                        <input type="number" class="form-control" value="<?php echo $answer_style['left']; ?>" name="<?php echo $type.'_'.$count.'_style[left]' ?>" id="<?php echo $type; ?>_<?php echo $count; ?>_style_left">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group mb-3">
                    <span class="input-group-text  btn-coor" data-target="<?php echo $type; ?>_<?php echo $count; ?>" data-style="width">Rộng</span>
                        <input type="number" class="form-control" value="<?php echo $answer_style['width']; ?>" name="<?php echo $type.'_'.$count.'_style[width]' ?>" id="<?php echo $type; ?>_<?php echo $count; ?>_style_width">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group mb-3">
                    <span class="input-group-text  btn-coor" data-target="<?php echo $type; ?>_<?php echo $count; ?>" data-style="height">Cao</span>
                        <input type="number" class="form-control" value="<?php echo $answer_style['height']; ?>" name="<?php echo $type.'_'.$count.'_style[height]' ?>" id="<?php echo $type; ?>_<?php echo $count; ?>_style_height">
                    </div>
                </div>
            </div>
        </div>
    <?php
}



// form upload  video
function F_input_video_editor($name, $id){
    ?>
        <div class="form-group mb-3">
            <label class="fw-bold">Tải video</label>
            <input type="file" class="form-control"  name="<?php echo $name ?>" id="file_video_<?php echo $id ?>"  maxlength="500">
        </div>
        <div class="form-group mb-3">
                <video  id="video_here" width="100%" controls>
                <source src="" >
                    Your browser does not support HTML5 video.
            </video>
        </div>
        <script>
            $("#file_video_<?php echo $id ?>").change (function(){
                let file = event.target.files[0];
                let blobURL = URL.createObjectURL(file);
                document.querySelector("video").src = blobURL;
            });

        </script>
    <?php
}

function F_input_audio_editor($name, $id){
    ?>
        <div class="form-group mb-3">
            <label class="fw-bold">Tải audio</label>
            <input type="file" class="form-control"  name="<?php echo $name ?>" id="file_audio_<?php echo $id ?>"  maxlength="500">
        </div>
        <div class="form-group mb-3">
             <audio id="audio_here" controls>
                <source src="" >
                Your browser does not support the audio tag.
            </audio>
        </div>
        <script>
            $("#file_audio_<?php echo $id ?>").change (function(){
                let file = event.target.files[0];
                let blobURL = URL.createObjectURL(file);
                console.log(blobURL);
                document.querySelector("audio").src = blobURL;
            });

        </script>
    <?php
}

// form upload anh
function F_input_image_editor($name,$id){
    ?>
       <div id="img_current_<?php echo $id ?>">
            <img width="138px" id="img_preview_<?php echo $id ?>" src=""/>
       </div>
       <div class="">
          <input type="file" name="<?php echo $name ?>" id="file_img_<?php echo $id ?>" >
        </div>
       <script>
          function readURL<?php echo $id ?>(input) {
             if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                   $('#img_preview_<?php echo $id ?>').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
             }
          }



          $("#file_img_<?php echo $id ?>").change(function() {
             readURL<?php echo $id ?>(this);
             $('#img_current_<?php echo $id ?>').css('display','unset');
          });

       </script>
    <?php
 }
 function F_template_type_name($name){
    if($name == 'select'){
        echo 'Chọn câu đúng';
    }elseif($name == 'connect'){
        echo 'Nối câu';
    }elseif($name == 'sort'){
        echo 'Sắp xếp';
    }elseif($name == 'input'){
        echo 'Điền';
    }elseif($name == 'drag'){
        echo 'Kéo thả';
    }elseif($name == 'esay'){
        echo 'Tự luận';
    }else{
        echo 'Loại khác';
    }

 }
