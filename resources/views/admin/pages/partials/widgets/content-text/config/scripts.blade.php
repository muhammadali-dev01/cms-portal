{{-- Widget JavaScript: resources/js/page-builder/widgets/content-text.js --}}
@push('widget-scripts')
<script type="module">
  import { ContentTextWidget } from '/js/page-builder/widgets/content-text.js';

  window.initContentText = (element, settings) => {
    new ContentTextWidget(element, settings);
  };
</script>
@endpush
