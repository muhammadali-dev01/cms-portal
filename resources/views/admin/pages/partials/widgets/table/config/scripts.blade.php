{{-- Widget JavaScript: resources/js/page-builder/widgets/table.js --}}
@push('widget-scripts')
<script type="module">
  import { TableWidget } from '/js/page-builder/widgets/table.js';

  window.initTable = (element, settings) => {
    new TableWidget(element, settings);
  };
</script>
@endpush
