{{-- Widget JavaScript: resources/js/page-builder/widgets/hero-form.js --}}
@push('widget-scripts')
<script type="module">
  import { HeroFormWidget } from '/js/page-builder/widgets/hero-form.js';

  window.initHeroForm = (element, settings) => {
    new HeroFormWidget(element, settings);
  };
</script>
@endpush
