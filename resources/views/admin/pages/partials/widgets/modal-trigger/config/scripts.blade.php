{{-- Widget JavaScript: resources/js/page-builder/widgets/modal-trigger.js --}}
@push('widget-scripts')
<script type="module">
  import { ModalTriggerWidget } from '/js/page-builder/widgets/modal-trigger.js';

  window.initModalTrigger = (element, settings) => {
    new ModalTriggerWidget(element, settings);
  };
</script>
@endpush
