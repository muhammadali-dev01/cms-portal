{{-- Widget JavaScript: resources/js/page-builder/widgets/countdown.js --}}
@push('widget-scripts')
<script type="module">
  import { CountdownWidget } from '/js/page-builder/widgets/countdown.js';

  window.initCountdown = (element, settings) => {
    new CountdownWidget(element, settings);
  };
</script>
@endpush
