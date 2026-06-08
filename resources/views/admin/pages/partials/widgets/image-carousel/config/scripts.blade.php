@push('widget-scripts')
<script type="module">
  import { ImageCarouselWidget } from '/js/page-builder/widgets/image-carousel.js';
  
  window.initImageCarousel = (element, settings) => {
    new ImageCarouselWidget(element, settings);
  };
</script>
@endpush
