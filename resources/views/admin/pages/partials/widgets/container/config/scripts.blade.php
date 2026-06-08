{{-- Widget JavaScript: resources/js/page-builder/widgets/container.js --}}
@push('widget-scripts')
<script type="module">
  import { ContainerWidget } from '/js/page-builder/widgets/container.js';

  window.initContainer = (element, settings) => {
    new ContainerWidget(element, settings);
  };
</script>
@endpush
