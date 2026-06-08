{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-centered.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroCenteredWidget } from '/js/page-builder/widgets/hero-centered.js';

  window.initHeroCentered = (element, settings) => {
    new HeroCenteredWidget(element, settings);
  };
</script>
@endpush
