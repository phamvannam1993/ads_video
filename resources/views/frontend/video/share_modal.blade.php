<div class="modal fade" id="share_Modal" tabindex="-1" aria-labelledby="share_ModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chia sẻ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>
                <div class="modal-body">
                    <div class=" p-4">
                        <!-- <div class="fb-share-button" data-href="{{asset('')}}" data-layout="" data-size="">
                            <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fqcv.consangtao.vn%2F&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Chia sẻ</a>
                        </div> -->
                        <div class="my-3 text-center cursor">
                            <div class="row">
                                <!-- <div class="col-6">
                                    <div><img src="{{asset('theme/social/zalo.svg')}}" style="height: 60px"></div>
                                    <div>Zalo</div>
                                </div> -->
                                <div class="col-6">
                                    <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2F{{asset('')}}%2F&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">
                                        <div><img src="{{asset('theme/social/fb.svg')}}" style="height: 60px"></div>
                                        <div>Facebook</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div>
                            <!-- sao chep  -->
                            <div class="input-group mb-3">
                            <input type="text" class="form-control" id="myInputLInk" value="{{asset('')}}" style="border-radius: 30px 0px 0px 30px">
                                <span class="input-group-text btn-primary" id="copy_link" onclick="copyLink()">Sao chép liên kết</span>
                            </div>
                            <script>
                                function copyLink() {
                                    // Get the text field
                                    var copyText = document.getElementById("myInputLInk");

                                    // Select the text field
                                    copyText.select();
                                    copyText.setSelectionRange(0, 99999); // For mobile devices

                                    // Copy the text inside the text field
                                    navigator.clipboard.writeText(copyText.value);

                                    // Alert the copied text
                                    alert("Bạn đã sao chép thành công" + copyText.value);
                                    }
                            </script>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>