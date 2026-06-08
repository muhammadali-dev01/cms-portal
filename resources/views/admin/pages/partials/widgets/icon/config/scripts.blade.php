{{-- Widget JavaScript: resources/js/page-builder/widgets/icon.js --}}
@push('widget-scripts')
<script type="module">
  import { IconWidget } from '/js/page-builder/widgets/icon.js';

  window.initIcon = (element, settings) => {
    new IconWidget(element, settings);
  };
</script>
@endpush
