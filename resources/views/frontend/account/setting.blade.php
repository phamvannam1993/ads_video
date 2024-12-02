<style>
    @media only screen and (max-width: 426px) {
        .button-custome-line {
            font-size: 12px;
        }
        .button-custome-line {
             padding: 5px 5px;
        }
    }
</style>
<form action="{{asset('tai-khoan')}}" method="POST" enctype="multipart/form-data" class="form-setting">
    @csrf
    <div class="form-group mb-4 row">
        <label>Ảnh hồ sơ</label>
        <div class="col-auto" style="padding-right: 5px">
            @if(Auth::user()->img)
                <img height="80px" width="80px" src="{{asset('media/'.Auth::user()->id.'/img/avatar/'.Auth::user()->img)}}" id="blah"  class="style-blah"  />
            @else
                <img height="80px" width="80px" src="{{asset('theme/account-img.svg')}}" id="blah" class="style-blah" />
            @endif


            <input type="file" id="file_img" name="img" style="display:none" onchange="changeFile();">
        </div>
        <div class="col" style="padding-left: 5px">
            <div class="">
                <div class="avatar-file">Chưa có file</div>
            <div>Kích cỡ ảnh tối đa là 1MB</div>
            </div>
        </div>

        <div class="col text-end">
            <div class="">
                <span class="button-custome-line pointer " onclick="thisFileUpload();">CHỌN TẬP TIN</span>
            </div>
        </div>
        <script>
            function thisFileUpload() {
                document.getElementById("file_img").click();
            };

            file_img.onchange = evt => {
                const [file] = file_img.files
                if (file) {
                    blah.src = URL.createObjectURL(file);
                    $('#blah').css('border-radius','100px');
                    $('.avatar-file').html('1 tải ảnh đang upload');
                }
            }


        </script>
    </div>
    <hr style="border: 2px solid #616161; margin-top: 10px">
    <div class="form-group row mb-4">
        <div class="col-md-2">
            <label>Họ và tên</label>
        </div>
        <div class="col-md-10">
            <input type="text" class="form-control rounded-pill" name="name" value="{{Auth::user()->name}}">
        </div>
    </div>
    <div class="form-group row mb-4">
        <div class="col-md-2">
            <label>Số điện thoại </label>
        </div>
        <div class="col-md-10">
            <input type="text" class="form-control rounded-pill" name="tel" value="{{Auth::user()->tel}}">
        </div>
    </div>
    <div class="form-group row mb-4">
        <div class="col-md-2">
            <label>Giới tính </label>
        </div>
        <div class="col-md-4">
            <select name="sex" class="form-select rounded-pill">
                <option value="nam" @if(Auth::user()->sex == 'nam') selected @endif>Nam</option>
                <option value="nu" @if(Auth::user()->sex == 'nu') selected @endif>Nữ</option>
            </select>
        </div>
        <div class="col-md-2 text-end">
            <label>Ngày sinh </label>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control rounded-pill" name="zalo_account" value="{{Auth::user()->zalo_account}}">
        </div>
    </div>
    <div class="form-group row mb-4">
        <div class="col-md-2">
            <label>Mã số zoom </label>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control rounded-pill" name="zoom_id" value="{{Auth::user()->zoom_id}}">
        </div>
        <div class="col-md-2">
            <label>Nhóm zalo </label>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control rounded-pill" name="birthday" value="{{Auth::user()->birthday}}">
        </div>
    </div>

    <div class="form-group row mb-4">
        <div class="col-md-2">
            <label>Tài khoản zalo </label>
        </div>
        <div class="col-md-10">
            <input type="text" class="form-control rounded-pill" name="zalo_account" value="{{Auth::user()->zalo_account}}">
        </div>
    </div>

</form>
