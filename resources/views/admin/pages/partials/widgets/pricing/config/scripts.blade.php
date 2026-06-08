{{-- Widget JavaScript: resources/js/page-builder/widgets/pricing.js --}}
@push('widget-scripts')
<script type="module">
  import { PricingWidget } from '/js/page-builder/widgets/pricing.js';

  window.initPricing = (element, settings) => {
    new PricingWidget(element, settings);
  };
</script>
@endpush
