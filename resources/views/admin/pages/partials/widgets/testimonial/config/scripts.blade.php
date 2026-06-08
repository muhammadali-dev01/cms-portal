{{-- Widget JavaScript: resources/js/page-builder/widgets/testimonial.js --}}
@push('widget-scripts')
<script type="module">
  import { TestimonialWidget } from '/js/page-builder/widgets/testimonial.js';

  window.initTestimonial = (element, settings) => {
    new TestimonialWidget(element, settings);
  };
</script>
@endpush
