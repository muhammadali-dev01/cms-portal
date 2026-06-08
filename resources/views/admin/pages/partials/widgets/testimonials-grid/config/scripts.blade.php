@push('widget-scripts')
<script type="module">
  import { TestimonialsGridWidget } from '/js/page-builder/widgets/testimonials-grid.js';
  
  window.initTestimonialsGrid = (element, settings) => {
    new TestimonialsGridWidget(element, settings);
  };
</script>
@endpush
