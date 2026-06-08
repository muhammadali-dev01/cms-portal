{{-- Widget JavaScript: resources/js/page-builder/widgets/card-product.js --}}
@push('widget-scripts')
<script type="module">
  import { CardProductWidget } from '/js/page-builder/widgets/card-product.js';

  window.initCardProduct = (element, settings) => {
    new CardProductWidget(element, settings);
  };
</script>
@endpush
