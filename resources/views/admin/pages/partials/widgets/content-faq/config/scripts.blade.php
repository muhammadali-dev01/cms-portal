{{-- Widget JavaScript: resources/js/page-builder/widgets/content-faq.js --}}
@push('widget-scripts')
<script type="module">
  import { ContentFaqWidget } from '/js/page-builder/widgets/content-faq.js';

  window.initContentFaq = (element, settings) => {
    new ContentFaqWidget(element, settings);
  };
</script>
@endpush
