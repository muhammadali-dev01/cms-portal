{{-- Widget JavaScript: resources/js/page-builder/widgets/lottie.js --}}
@push('widget-scripts')
<script type="module">
  import { LottieWidget } from '/js/page-builder/widgets/lottie.js';

  window.initLottie = (element, settings) => {
    new LottieWidget(element, settings);
  };
</script>
@endpush
