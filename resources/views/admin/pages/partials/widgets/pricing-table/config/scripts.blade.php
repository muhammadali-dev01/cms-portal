{{-- Widget JavaScript: resources/js/page-builder/widgets/pricing-table.js --}}
@push('widget-scripts')
<script type="module">
  import { PricingTableWidget } from '/js/page-builder/widgets/pricing-table.js';

  window.initPricingTable = (element, settings) => {
    new PricingTableWidget(element, settings);
  };
</script>
@endpush
