<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th width="5%" class="text-center">#</th>
            <th scope="col">Tên slide</th>
            <th scope="col">Ngày</th>
            <th scope="col">Tải xuống</th>
            <th scope="col">Id</th>
         </tr>
    </thead>
    <tbody>
        @foreach($slide_list as $key => $slide_r)
            <tr>
                <th scope="row" class="text-center">{{$key+1}}</th>
                <td><img src="{{asset('theme/pdf-icon.svg')}}" height="20px"> {{$slide_r->title}}</td>
                <td>
                    <?php
                        $date = date_create($slide_r -> created_at);
                        echo date_format($date,'d/m/Y').'<br />';
                        echo date_format($date,'H:i:s');
                    ?>
                </td>
                <td>
                    @if($slide_r->name)
                        <a target="_blank" href="{{asset('media/'.$slide_r->user_id.'/file/slide/'.$slide_r->name)}}">
                        Tải slide
                        </a>
                    @else 
                       Đang cập nhật
                    @endif
                </td>
                <td>{{$slide_r->id}}</td>
            </tr>
        @endforeach
    </tbody>
</table>