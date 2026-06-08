{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-split.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroSplitWidget } from '/js/page-builder/widgets/hero-split.js';

  window.initHeroSplit = (element, settings) => {
    new HeroSplitWidget(element, settings);
  };
</script>
@endpush
