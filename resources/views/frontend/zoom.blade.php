@extends('frontend.index')
@section('content')
<div class="main bg-wave-top bg-blue-nhat pt-2" style="background-image: url('{{asset("theme/bg-wave-top.svg")}}')">
    <div class="container-fluid">
        @include('frontend/inc/course_func_sm')
    </div>
    <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="attendance_list box-page">
                        <div class="title-main">
                            <h2><img src="{{asset('theme/c-list.svg')}}" height="40px" /> Vào Zoom</h2>
                        </div>
                        <hr>

                         <?php echo html_entity_decode($message) ?>
                    </div>
                </div>

                </div>
            </div>
        </div>


    </div>
@endsection('content')
