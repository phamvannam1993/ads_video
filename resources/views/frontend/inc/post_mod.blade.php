<div class="row mb-3">
    <div class="col-md-12 col-4">
        <div class="img-post">
            <a href="{{asset('video/'.$val->id.'.html')}}">
                @if($val->img)
                    <img src="{{asset('images/video/'.$val->user_id.'/'.$val->img)}}" class="w-100">
                @else
                    <img src="{{asset('images/logo.png')}}" class="w-100">
                @endif
            </a>
        </div>
    </div>
    <div class="col-md-12 col-8">
        <div class="">
            <h5>
                <a href="{{asset('video/'.$val->id.'.html')}}">
                    {{$val->title}}
                </a>
            </h5>
        </div>
        {{-- mo ta  --}}
        <div class="">{{$val->des}}</div>
    </div>
</div>
