{{-- Widget JavaScript: resources/js/page-builder/widgets/circle-progress.js --}}
@push('widget-scripts')
<script type="module">
  import { CircleProgressWidget } from '/js/page-builder/widgets/circle-progress.js';

  window.initCircleProgress = (element, settings) => {
    new CircleProgressWidget(element, settings);
  };
</script>
@endpush
