{{-- Widget JavaScript: resources/js/page-builder/widgets/card-profile.js --}}
@push('widget-scripts')
<script type="module">
  import { CardProfileWidget } from '/js/page-builder/widgets/card-profile.js';

  window.initCardProfile = (element, settings) => {
    new CardProfileWidget(element, settings);
  };
</script>
@endpush
