<div class="func-mod mb-3" id="{{$val['id']}}" data-id="{{$val['id']}}" data-icon_hover="{{$val['icon-hover']}}" data-icon="{{$val['icon']}}">
    <a href="{{asset($val['url'])}}" target="{{$val['target']}}">
        <div class="func-flex">
            <div class="" style="padding-right: 1px">
                <div class="func-icon">
                    <img src="{{asset('theme/'.$val['icon'])}}" class="img_{{$val['id']}}">
                </div>
            </div>
            <div class="" style="padding-left: 1px">
                <div class="func-mod-name">
                    {{$val['name']}}
                </div>
            </div>
        </div>
    </a>
</div>
