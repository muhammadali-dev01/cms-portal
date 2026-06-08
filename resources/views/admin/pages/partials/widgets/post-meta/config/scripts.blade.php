{{-- Widget JavaScript: resources/js/page-builder/widgets/post-meta.js --}}
@push('widget-scripts')
<script type="module">
  import { PostMetaWidget } from '/js/page-builder/widgets/post-meta.js';

  window.initPostMeta = (element, settings) => {
    new PostMetaWidget(element, settings);
  };
</script>
@endpush
