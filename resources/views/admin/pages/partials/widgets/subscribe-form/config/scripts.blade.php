{{-- Widget JavaScript: resources/js/page-builder/widgets/subscribe-form.js --}}
@push('widget-scripts')
<script type="module">
  import { SubscribeFormWidget } from '/js/page-builder/widgets/subscribe-form.js';

  window.initSubscribeForm = (element, settings) => {
    new SubscribeFormWidget(element, settings);
  };
</script>
@endpush
