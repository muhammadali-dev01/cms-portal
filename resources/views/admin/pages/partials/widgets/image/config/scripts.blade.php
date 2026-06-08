{{-- Widget JavaScript: resources/js/page-builder/widgets/image.js --}}
@push('widget-scripts')
<script type="module">
  import { ImageWidget } from '/js/page-builder/widgets/image.js';

  window.initImage = (element, settings) => {
    new ImageWidget(element, settings);
  };
</script>
@endpush
