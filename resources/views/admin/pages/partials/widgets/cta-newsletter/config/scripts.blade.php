{{-- Widget JavaScript: resources/js/page-builder/widgets/cta-newsletter.js --}}
@push('widget-scripts')
<script type="module">
  import { CtaNewsletterWidget } from '/js/page-builder/widgets/cta-newsletter.js';

  window.initCtaNewsletter = (element, settings) => {
    new CtaNewsletterWidget(element, settings);
  };
</script>
@endpush
