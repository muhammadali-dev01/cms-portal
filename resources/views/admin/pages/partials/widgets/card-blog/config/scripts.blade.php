{{-- Widget JavaScript: resources/js/page-builder/widgets/card-blog.js --}}
@push('widget-scripts')
<script type="module">
  import { CardBlogWidget } from '/js/page-builder/widgets/card-blog.js';

  window.initCardBlog = (element, settings) => {
    new CardBlogWidget(element, settings);
  };
</script>
@endpush
