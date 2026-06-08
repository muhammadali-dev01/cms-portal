{{-- Widget JavaScript: resources/js/page-builder/widgets/search-form.js --}}
@push('widget-scripts')
<script type="module">
  import { SearchFormWidget } from '/js/page-builder/widgets/search-form.js';

  window.initSearchForm = (element, settings) => {
    new SearchFormWidget(element, settings);
  };
</script>
@endpush
