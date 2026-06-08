{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-default.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroDefaultWidget } from '/js/page-builder/widgets/hero-default.js';

  window.initHeroDefault = (element, settings) => {
    new HeroDefaultWidget(element, settings);
  };
</script>
@endpush
