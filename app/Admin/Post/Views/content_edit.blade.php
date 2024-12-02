
    <div class="form-group">
        <label class="font-weight-bold"><i class="fas fa-edit"></i> Nội dung</label>
        <textarea class="form-control" id="content_edit" rows="3" name="content">{{$post->content}}</textarea>

        {{ F_tinymce('content_edit')}}

    </div>

