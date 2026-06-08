{{-- Widget JavaScript: resources/js/page-builder/widgets/team-member.js --}}
@push('widget-scripts')
<script type="module">
  import { TeamMemberWidget } from '/js/page-builder/widgets/team-member.js';

  window.initTeamMember = (element, settings) => {
    new TeamMemberWidget(element, settings);
  };
</script>
@endpush
