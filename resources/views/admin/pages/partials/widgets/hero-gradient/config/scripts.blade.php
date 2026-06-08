{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-gradient.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroGradientWidget } from '/js/page-builder/widgets/hero-gradient.js';

  window.initHeroGradient = (element, settings) => {
    new HeroGradientWidget(element, settings);
  };
</script>
@endpush
