<script>
    function showMediaInModal(mediaSrc) {
        const image = document.getElementById('modal-image');
        const video = document.getElementById('modal-video');

        image.style.display = 'none';
        video.style.display = 'none';

        let ext = mediaSrc.split('.').pop().split('?')[0].toLowerCase();
        const imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
        const videoTypes = ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv'];

        if (imageTypes.includes(ext)) {
            image.src = mediaSrc;
            image.style.display = 'block';
        } else if (videoTypes.includes(ext)) {
            video.src = mediaSrc;
            video.style.display = 'block';
        }

        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }
</script>
