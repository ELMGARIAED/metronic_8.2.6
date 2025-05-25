@php
    $mediaType = $media->media_type;
    $mediaUrl = $media->media_url;
@endphp

<div class="border p-2 rounded" style="max-height: 400px;">
    @if($mediaType === 'image')
        <img src="{{ $mediaUrl }}" alt="Attachment" class="img-fluid"
             onclick="showMediaInModal('{{ $mediaUrl }}')" style="object-fit: contain; max-height: 400px;" />
    @elseif($mediaType === 'video')
        <video src="{{ $mediaUrl }}" controls class="w-100"
               onclick="showMediaInModal('{{ $mediaUrl }}')" style="max-height: 400px; object-fit: contain;"></video>
    @elseif($mediaType === 'audio')
        <audio src="{{ $mediaUrl }}" controls class="w-100"></audio>
    @endif
</div>
