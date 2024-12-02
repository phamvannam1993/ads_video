@extends('frontend.index')
@section('content')
    <div class="main" >
        <div class="container">
            <div class="row">

                <div class="col-md-9">
                    <div>
                        <h2>Bài viết mới</h2>

                    </div>
                    <div class="post_new mt-3">

                        <div class="row">
                            @foreach($list as $val)
                               <div class="col-md-4">
                                @include('frontend/inc/group_mod')
                               </div>
                            @endforeach
                        </div>

                    </div>
                </div>
                <div class="col-md-3">

                    <div class="sidebar" >
                        @include('frontend/sidebar')
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection('content')
