{{-- Widget JavaScript: resources/js/page-builder/widgets/logo-cloud.js --}}
@push('widget-scripts')
<script type="module">
  import { LogoCloudWidget } from '/js/page-builder/widgets/logo-cloud.js';

  window.initLogoCloud = (element, settings) => {
    new LogoCloudWidget(element, settings);
  };
</script>
@endpush
