{{-- Widget JavaScript: resources/js/page-builder/widgets/media-video.js --}}
@push('widget-scripts')
<script type="module">
  import { MediaVideoWidget } from '/js/page-builder/widgets/media-video.js';

  window.initMediaVideo = (element, settings) => {
    new MediaVideoWidget(element, settings);
  };
</script>
@endpush
