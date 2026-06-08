{{-- Widget JavaScript: resources/js/page-builder/widgets/content-quote.js --}}
@push('widget-scripts')
<script type="module">
  import { ContentQuoteWidget } from '/js/page-builder/widgets/content-quote.js';

  window.initContentQuote = (element, settings) => {
    new ContentQuoteWidget(element, settings);
  };
</script>
@endpush
