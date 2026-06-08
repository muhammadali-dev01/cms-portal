{{-- Widget JavaScript: resources/js/page-builder/widgets/paragraph.js --}}
@push('widget-scripts')
<script type="module">
  import { ParagraphWidget } from '/js/page-builder/widgets/paragraph.js';

  window.initParagraph = (element, settings) => {
    new ParagraphWidget(element, settings);
  };
</script>
@endpush
