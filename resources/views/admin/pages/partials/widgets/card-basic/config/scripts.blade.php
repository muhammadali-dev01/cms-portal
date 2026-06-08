{{-- Widget JavaScript: resources/js/page-builder/widgets/card-basic.js --}}
@push('widget-scripts')
<script type="module">
  import { CardBasicWidget } from '/js/page-builder/widgets/card-basic.js';

  window.initCardBasic = (element, settings) => {
    new CardBasicWidget(element, settings);
  };
</script>
@endpush
