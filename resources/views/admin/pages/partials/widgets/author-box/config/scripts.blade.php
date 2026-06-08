{{-- Widget JavaScript: resources/js/page-builder/widgets/author-box.js --}}
@push('widget-scripts')
<script type="module">
  import { AuthorBoxWidget } from '/js/page-builder/widgets/author-box.js';

  window.initAuthorBox = (element, settings) => {
    new AuthorBoxWidget(element, settings);
  };
</script>
@endpush
