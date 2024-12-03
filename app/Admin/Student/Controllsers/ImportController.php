<?php namespace App\Admin\Student\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use App\Model\User;
use App\Model\M_user_course;
use App\Model\M_status;
use Auth;
use App\Imports\XxxImport;

class ImportController extends Controller
{

    public function get_import(Request $request){
        $course_id = $request->course_id;
        return view('Student::import/import', ['course_id' => $course_id, 'title' => 'Nhập học sinh']);
    }
    public function post_upload_excel(Request $request){
        $excel_file = $request -> file('file');
        $course_id = $request->course_id;
        $exten = $excel_file -> getClientOriginalExtension();
        if($exten != 'xlsx' && $exten != 'XLSX' && $exten != 'xls' && $exten != 'csv' && $exten != 'CSV') {
        return redirect()->back() -> with('alert','Lỗi, Bạn chỉ được chọn file ảnh có đuôi là xlsx, xls (phân biệt viết hoa và viết thường)');
        }
        $excel = 'import_user.'.$exten;
        $i=1;

        $excel_file->move('excel_user/',$excel);
        return redirect('admin/student/read_excel?file='.$excel.'&course_id='.$course_id)->with('alert','Bạn đã tải file lên thành công, vui lòng kiểm tra lại dữ liệu sau đố bấm Lưu kết quả');

    }


    public function read_excel(Request $request){
        $address = public_path('excel_user/'.$request->file);
        $rowsData = Excel::toArray(new XxxImport,  $address);
        $rowsData = $rowsData[0];
        $count  = count($rowsData);
        $course_id = $request->course_id;

        if($rowsData){
            if($count > 0){
                foreach($rowsData as $key => $val){
                    if($key > 0){
                        $ho_ten = $val[1];
                        $sdt = $val[2];
                        $email = $val[3];
                        $password = $val[4];
                        $code =  $val[5];

                        if($val[2] != null){
                            $user_check = User::where('email', $sdt)->first();
                                $user = new User;
                                $user -> email = $sdt;
                                $user -> email_2 = $email;
                                $user -> password = bcrypt($password);
                                $user -> user_type_id = 5;
                                $user -> name = $ho_ten;
                                $user -> tel = $sdt;
                                $user -> status = 'on';
                                $user -> code = $code;
                                $user -> save();

                                $user_course = new M_user_course;
                                $user_course -> user_id = $user->id;
                                $user_course -> course_id = $course_id;
                                $user_course -> type = 'course';
                                $user_course -> save();

                        }
                    }
                }
            }
        }

        return redirect('admin/student?course_id='.$course_id)->with('alert','Import thành công');
    }


}
