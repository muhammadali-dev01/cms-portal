@push('widget-scripts')
<script type="module">
  import { FormAdvancedWidget } from '/js/page-builder/widgets/form-advanced.js';
  
  window.initFormAdvanced = (element, settings) => {
    new FormAdvancedWidget(element, settings);
  };
</script>
@endpush
