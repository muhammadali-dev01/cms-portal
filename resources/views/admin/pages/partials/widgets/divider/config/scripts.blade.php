{{-- Widget JavaScript: resources/js/page-builder/widgets/divider.js --}}
@push('widget-scripts')
<script type="module">
  import { DividerWidget } from '/js/page-builder/widgets/divider.js';

  window.initDivider = (element, settings) => {
    new DividerWidget(element, settings);
  };
</script>
@endpush
