{{-- Widget-Specific JavaScript --}}
@push('widget-scripts')
<script type="module">
  import { AccordionWidget } from '/js/page-builder/widgets/accordion.js';
  
  // Register global initializer
  window.initAccordion = (element, settings) => {
    new AccordionWidget(element, settings);
  };
</script>
@endpush
