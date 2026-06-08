{{-- Widget JavaScript: resources/js/page-builder/widgets/before-after.js --}}
@push('widget-scripts')
<script type="module">
  import { BeforeAfterWidget } from '/js/page-builder/widgets/before-after.js';

  window.initBeforeAfter = (element, settings) => {
    new BeforeAfterWidget(element, settings);
  };
</script>
@endpush
