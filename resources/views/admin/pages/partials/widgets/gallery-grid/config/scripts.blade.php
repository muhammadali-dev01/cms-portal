@push('widget-scripts')
<script type="module">
  import { GalleryGridWidget } from '/js/page-builder/widgets/gallery-grid.js';
  
  window.initGalleryGrid = (element, settings) => {
    new GalleryGridWidget(element, settings);
  };
</script>
@endpush
