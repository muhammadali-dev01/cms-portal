{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-video.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroVideoWidget } from '/js/page-builder/widgets/hero-video.js';

  window.initHeroVideo = (element, settings) => {
    new HeroVideoWidget(element, settings);
  };
</script>
@endpush
