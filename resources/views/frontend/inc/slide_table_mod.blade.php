<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">Tên</th>
            <th scope="col">Ngày</th>
            <th scope="col">Tải</th>
          </tr>
    </thead>
    <tbody>
        @foreach($slide_list as $key => $slide_r)
            <tr>
                 <td><img src="{{asset('theme/pdf-icon.svg')}}" height="20px"> {{$slide_r->title}}</td>
                <td>
                    <?php
                        $date = date_create($slide_r -> created_at);
                        echo date_format($date,'d/m/Y');
                        // echo date_format($date,'H:i:s');
                    ?>
                </td>
                <td>
                    @if($slide_r->name)
                        <a target="_blank" href="{{asset('media/'.$slide_r->user_id.'/file/slide/'.$slide_r->name)}}">
                        <img src="{{asset('theme/fun-download.svg')}}" height="20px">
                        </a>
                    @else 
                       Đang cập nhật
                    @endif
                </td>
             </tr>
        @endforeach
    </tbody>
</table>