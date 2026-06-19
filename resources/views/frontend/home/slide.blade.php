<div id="bannerHomeIndicators" class="carousel slide">
    <div class="carousel-indicators">
        @foreach($slide_top as $key_d => $val)
            <button type="button" data-bs-target="#bannerHomeIndicators" data-bs-slide-to="{{$key_d}}" class="@if($key_d == 0) active @endif" aria-current="true" aria-label="Slide {{$key_d+1}}"></button>
        @endforeach

    </div>
    <div class="carousel-inner">
        @foreach($slide_top as $key_i => $val)
            <div class="carousel-item @if($key_i == 0) active @endif">
                <img src="{{asset('theme/slide/'.$val->img)}}" class=" w-100 slide-desktop">
                <img src="{{asset('theme/slide/'.$val->img_m)}}" class="w-100 slide-mobile">
             </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerHomeIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerHomeIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
</div>
