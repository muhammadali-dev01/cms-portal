{{-- Widget JavaScript: resources/js/page-builder/widgets/my-widget.js --}}
@push('widget-scripts')
<script type="module">
  import { MyWidgetWidget } from '/js/page-builder/widgets/my-widget.js';

  window.initMyWidget = (element, settings) => {
    new MyWidgetWidget(element, settings);
  };
</script>
@endpush
