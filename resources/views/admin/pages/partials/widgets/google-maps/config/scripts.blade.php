{{-- Widget JavaScript: resources/js/page-builder/widgets/google-maps.js --}}
@push('widget-scripts')
<script type="module">
  import { GoogleMapsWidget } from '/js/page-builder/widgets/google-maps.js';

  window.initGoogleMaps = (element, settings) => {
    new GoogleMapsWidget(element, settings);
  };
</script>
@endpush
