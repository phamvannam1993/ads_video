 
<div class="modal fade" id="slide_new" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered  modal-lg">

        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalCenterTitle"> Thêm mới slide </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{asset('admin/slide')}}" method="POST">
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <div>
                    <div class="form-group">
                        <label class="font-weight-bold"> Tên silde</label>
                        {{F_input_basic('text',$value = old('name'),'name','','form-control','','')}}
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold"> Loại slide ( url dành cho function kiểu dáng)</label>
                        {{F_input_basic('text',$value = old('type'),'type','','form-control','','')}}
                    </div>
                 
                    <div class="form-group">
                        <label class="font-weight-bold"> Mô tả</label>
                        {{F_input_textarea('','des','','form-control','','')}}
                    </div>
                </div>
                <div class="modal-footer">
                     <button type="submit" class="btn btn-sm btn-primary">Thêm mới</button>
                </div>
                </form>
            </div> <!-- dong the modal -body -->
        </div>
    </div>
</div>


 