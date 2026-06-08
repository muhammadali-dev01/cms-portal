{{-- Widget JavaScript: resources/js/page-builder/widgets/video.js --}}
@push('widget-scripts')
<script type="module">
  import { VideoWidget } from '/js/page-builder/widgets/video.js';

  window.initVideo = (element, settings) => {
    new VideoWidget(element, settings);
  };
</script>
@endpush
