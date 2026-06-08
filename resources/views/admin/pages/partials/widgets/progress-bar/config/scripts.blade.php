{{-- Widget JavaScript: resources/js/page-builder/widgets/progress-bar.js --}}
@push('widget-scripts')
<script type="module">
  import { ProgressBarWidget } from '/js/page-builder/widgets/progress-bar.js';

  window.initProgressBar = (element, settings) => {
    new ProgressBarWidget(element, settings);
  };
</script>
@endpush
