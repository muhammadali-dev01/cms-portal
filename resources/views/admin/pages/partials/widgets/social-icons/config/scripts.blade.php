{{-- Widget JavaScript: resources/js/page-builder/widgets/social-icons.js --}}
@push('widget-scripts')
<script type="module">
  import { SocialIconsWidget } from '/js/page-builder/widgets/social-icons.js';

  window.initSocialIcons = (element, settings) => {
    new SocialIconsWidget(element, settings);
  };
</script>
@endpush
