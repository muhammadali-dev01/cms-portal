{{-- Widget JavaScript: resources/js/page-builder/widgets/icon-list.js --}}
@push('widget-scripts')
<script type="module">
  import { IconListWidget } from '/js/page-builder/widgets/icon-list.js';

  window.initIconList = (element, settings) => {
    new IconListWidget(element, settings);
  };
</script>
@endpush
