{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-minimal.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroMinimalWidget } from '/js/page-builder/widgets/hero-minimal.js';

  window.initHeroMinimal = (element, settings) => {
    new HeroMinimalWidget(element, settings);
  };
</script>
@endpush
