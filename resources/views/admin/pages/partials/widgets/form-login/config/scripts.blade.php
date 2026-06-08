{{-- Widget JavaScript: resources/js/page-builder/widgets/form-login.js --}}
@push('widget-scripts')
<script type="module">
  import { FormLoginWidget } from '/js/page-builder/widgets/form-login.js';

  window.initFormLogin = (element, settings) => {
    new FormLoginWidget(element, settings);
  };
</script>
@endpush
