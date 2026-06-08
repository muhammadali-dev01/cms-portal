{{-- Widget JavaScript: resources/js/page-builder/widgets/post-loop.js --}}
@push('widget-scripts')
<script type="module">
  import { PostLoopWidget } from '/js/page-builder/widgets/post-loop.js';

  window.initPostLoop = (element, settings) => {
    new PostLoopWidget(element, settings);
  };
</script>
@endpush
