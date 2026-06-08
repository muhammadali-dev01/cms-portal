{{-- Widget JavaScript: resources/js/page-builder/widgets/section.js --}}
@push('widget-scripts')
<script type="module">
  import { SectionWidget } from '/js/page-builder/widgets/section.js';

  window.initSection = (element, settings) => {
    new SectionWidget(element, settings);
  };
</script>
@endpush
