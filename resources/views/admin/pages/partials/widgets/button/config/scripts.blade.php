{{-- Widget JavaScript: resources/js/page-builder/widgets/button.js --}}
@push('widget-scripts')
<script type="module">
  import { ButtonWidget } from '/js/page-builder/widgets/button.js';

  window.initButton = (element, settings) => {
    new ButtonWidget(element, settings);
  };
</script>
@endpush
