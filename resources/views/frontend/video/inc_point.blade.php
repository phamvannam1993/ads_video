

<style>
    .point-modal {
        background-image: url({{asset('/theme/bg-d.png')}});
    }
</style>
<div class="row">
    <div class="col-6">
        <div class="point-modal">
            <div class="point-modal-title">Điểm kiến thức</div>
            <div class="point-modal-content table-pointer-number point_knowledge">
                @if(Auth::user())
                    {{Auth::user()->point_knowledge}}
                @else
                    0
                @endif
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="point-modal">
            <div class="point-modal-title ">Điểm tập trung</div>
            <div class="point-modal-content table-pointer-number point_deepview">
                @if(Auth::user())
                    {{Auth::user()->point_deepview}}
                @else
                    0
                @endif
            </div>
        </div>
    </div>
</div>
