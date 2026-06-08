{{-- Widget JavaScript: resources/js/page-builder/widgets/spacer.js --}}
@push('widget-scripts')
<script type="module">
  import { SpacerWidget } from '/js/page-builder/widgets/spacer.js';

  window.initSpacer = (element, settings) => {
    new SpacerWidget(element, settings);
  };
</script>
@endpush
