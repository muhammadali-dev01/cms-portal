{{-- Widget JavaScript: resources/js/page-builder/widgets/card-testimonial.js --}}
@push('widget-scripts')
<script type="module">
  import { CardTestimonialWidget } from '/js/page-builder/widgets/card-testimonial.js';

  window.initCardTestimonial = (element, settings) => {
    new CardTestimonialWidget(element, settings);
  };
</script>
@endpush
