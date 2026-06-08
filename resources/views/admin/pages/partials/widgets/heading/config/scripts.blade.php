{{-- Widget JavaScript: resources/js/page-builder/widgets/heading.js --}}
@push('widget-scripts')
<script type="module">
  import { HeadingWidget } from '/js/page-builder/widgets/heading.js';

  window.initHeading = (element, settings) => {
    new HeadingWidget(element, settings);
  };
</script>
@endpush
