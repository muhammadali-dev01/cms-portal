{{-- Widget JavaScript: resources/js/page-builder/widgets/custom-field.js --}}
@push('widget-scripts')
<script type="module">
  import { CustomFieldWidget } from '/js/page-builder/widgets/custom-field.js';

  window.initCustomField = (element, settings) => {
    new CustomFieldWidget(element, settings);
  };
</script>
@endpush
