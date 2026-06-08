@push('widget-scripts')
<script type="module">
  import { TabsWidget } from '/js/page-builder/widgets/tabs.js';
  
  window.initTabs = (element, settings) => {
    new TabsWidget(element, settings);
  };
</script>
@endpush
