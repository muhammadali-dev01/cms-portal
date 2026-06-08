{{-- Widget JavaScript: resources/js/page-builder/widgets/grid.js --}}
@push('widget-scripts')
<script type="module">
  import { GridWidget } from '/js/page-builder/widgets/grid.js';

  window.initGrid = (element, settings) => {
    new GridWidget(element, settings);
  };
</script>
@endpush
