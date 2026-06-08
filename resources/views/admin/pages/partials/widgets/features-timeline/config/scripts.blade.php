{{-- Widget JavaScript: resources/js/page-builder/widgets/features-timeline.js --}}
@push('widget-scripts')
<script type="module">
  import { FeaturesTimelineWidget } from '/js/page-builder/widgets/features-timeline.js';

  window.initFeaturesTimeline = (element, settings) => {
    new FeaturesTimelineWidget(element, settings);
  };
</script>
@endpush
