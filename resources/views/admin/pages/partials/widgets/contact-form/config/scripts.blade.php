{{-- Widget JavaScript: resources/js/page-builder/widgets/contact-form.js --}}
@push('widget-scripts')
<script type="module">
  import { ContactFormWidget } from '/js/page-builder/widgets/contact-form.js';

  window.initContactForm = (element, settings) => {
    new ContactFormWidget(element, settings);
  };
</script>
@endpush
