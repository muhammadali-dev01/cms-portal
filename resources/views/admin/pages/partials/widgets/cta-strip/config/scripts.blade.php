{{-- Widget JavaScript: resources/js/page-builder/widgets/cta-strip.js --}}
@push('widget-scripts')
<script type="module">
  import { CtaStripWidget } from '/js/page-builder/widgets/cta-strip.js';

  window.initCtaStrip = (element, settings) => {
    new CtaStripWidget(element, settings);
  };
</script>
@endpush
