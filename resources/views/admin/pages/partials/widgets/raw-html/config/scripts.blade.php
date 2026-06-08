{{-- Widget JavaScript: resources/js/page-builder/widgets/raw-html.js --}}
@push('widget-scripts')
<script type="module">
  import { RawHtmlWidget } from '/js/page-builder/widgets/raw-html.js';

  window.initRawHtml = (element, settings) => {
    new RawHtmlWidget(element, settings);
  };
</script>
@endpush
