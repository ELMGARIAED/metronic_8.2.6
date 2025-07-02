<!--begin::Image Modal-->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="width: 100%;height: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">{{admin('File Preview')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center" style="min-height: 400px;">
                <img id="modal-image" src="" alt="" style="display: none; max-width: 100%; max-height: 100%;">
                <video id="modal-video" controls style="display: none; max-width: 100%; max-height: 100%;"></video>
            </div>
        </div>
    </div>
</div>
<!--end::Image Modal-->
