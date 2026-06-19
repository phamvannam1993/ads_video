<div class="func-sm-mod mb-3" id="{{$val['id']}}" data-id="{{$val['id']}}" data-icon_hover="{{$val['icon-hover']}}" data-icon="{{$val['icon']}}">
    <a href="{{asset($val['url'])}}" target="{{$val['target']}}">
        <div class=" text-center justify-content-center func-mod-flex">
            <div class="text-center ">
                <div class="func-sm-icon text-center">
                    <img src="{{asset('theme/'.$val['icon'])}}" class="img_{{$val['id']}}">
                </div>
            </div>
            <div class="text-center">
                <div class="func-sm-mod-name mt-1 text-center">
                    <?php echo html_entity_decode($val['name']) ?>
                </div>
            </div>
        </div>
    </a>
</div>
