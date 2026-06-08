{{-- Widget JavaScript: resources/js/page-builder/widgets/columns.js --}}
@push('widget-scripts')
<script type="module">
  import { ColumnsWidget } from '/js/page-builder/widgets/columns.js';

  window.initColumns = (element, settings) => {
    new ColumnsWidget(element, settings);
  };
</script>
@endpush
