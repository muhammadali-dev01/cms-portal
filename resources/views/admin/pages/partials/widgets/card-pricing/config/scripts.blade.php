{{-- Widget JavaScript: resources/js/page-builder/widgets/card-pricing.js --}}
@push('widget-scripts')
<script type="module">
  import { CardPricingWidget } from '/js/page-builder/widgets/card-pricing.js';

  window.initCardPricing = (element, settings) => {
    new CardPricingWidget(element, settings);
  };
</script>
@endpush
