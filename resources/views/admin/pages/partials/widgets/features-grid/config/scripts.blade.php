{{-- Widget JavaScript: resources/js/page-builder/widgets/features-grid.js --}}
@push('widget-scripts')
<script type="module">
  import { FeaturesGridWidget } from '/js/page-builder/widgets/features-grid.js';

  window.initFeaturesGrid = (element, settings) => {
    new FeaturesGridWidget(element, settings);
  };
</script>
@endpush
