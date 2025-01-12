

<div class="row">
    <div class="col-6" style="padding-right: 3px">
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
    <div class="col-6" style="padding-left: 3px">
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
