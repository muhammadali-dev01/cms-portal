{{-- Widget JavaScript: resources/js/page-builder/widgets/alert-box.js --}}
@push('widget-scripts')
<script type="module">
  import { AlertBoxWidget } from '/js/page-builder/widgets/alert-box.js';

  window.initAlertBox = (element, settings) => {
    new AlertBoxWidget(element, settings);
  };
</script>
@endpush
