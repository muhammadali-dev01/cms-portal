{{-- Widget JavaScript: resources/js/page-builder/widgets/process-steps.js --}}
@push('widget-scripts')
<script type="module">
  import { ProcessStepsWidget } from '/js/page-builder/widgets/process-steps.js';

  window.initProcessSteps = (element, settings) => {
    new ProcessStepsWidget(element, settings);
  };
</script>
@endpush
