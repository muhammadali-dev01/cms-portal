{{-- Widget JavaScript: resources/js/page-builder/widgets/features-stats.js --}}
@push('widget-scripts')
<script type="module">
  import { FeaturesStatsWidget } from '/js/page-builder/widgets/features-stats.js';

  window.initFeaturesStats = (element, settings) => {
    new FeaturesStatsWidget(element, settings);
  };
</script>
@endpush
