   <div class="col-md-12">
     <!-- thong bao thanh cong -->
     @if(session('alert'))
       <div class="alert alert-success rounded-pill">
         {{session('alert')}}
       </div>
     @endif
     @if(session('alert_error'))
       <div class="alert alert-danger  rounded-pill">
         {{session('alert_error')}}
       </div>
     @endif
     <!-- thong bao loi -->
     @if(count($errors) > 0)
        <div class="alert alert-danger  rounded-pill">
           @foreach($errors -> all () as $errors_r)
              {{$errors_r}} <br>
           @endforeach
        </div>
     @endif
   </div>
<script>
  $(".alert").fadeTo(5000, 500).slideUp(500, function(){
    $(".alert").slideUp(500);
});
</script>