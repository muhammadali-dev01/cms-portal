{{-- Widget JavaScript: resources/js/page-builder/widgets/card-overlay.js --}}
@push('widget-scripts')
<script type="module">
  import { CardOverlayWidget } from '/js/page-builder/widgets/card-overlay.js';

  window.initCardOverlay = (element, settings) => {
    new CardOverlayWidget(element, settings);
  };
</script>
@endpush
