{{-- Widget JavaScript: resources/js/page-builder/widgets/breadcrumbs.js --}}
@push('widget-scripts')
<script type="module">
  import { BreadcrumbsWidget } from '/js/page-builder/widgets/breadcrumbs.js';

  window.initBreadcrumbs = (element, settings) => {
    new BreadcrumbsWidget(element, settings);
  };
</script>
@endpush
