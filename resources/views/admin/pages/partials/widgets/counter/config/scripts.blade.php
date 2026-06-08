@push('widget-scripts')
<script type="module">
  import { CounterWidget } from '/js/page-builder/widgets/counter.js';
  
  window.initCounter = (element, settings) => {
    new CounterWidget(element, settings);
  };
</script>
@endpush
