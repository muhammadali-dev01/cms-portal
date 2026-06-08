/**
 * TeamMember Widget - Isolated JavaScript
 * File: resources/js/page-builder/widgets/team-member.js
 *
 * Edit ONLY this file to change team-member behavior.
 */

export class TeamMemberWidget {
  constructor(element, settings) {
    this.element = element;
    this.settings = settings;
    this.init();
  }

  init() {
    // Add team-member-specific behavior here
  }

  destroy() {
    // Remove event listeners / cleanup
  }

  update(newSettings) {
    this.settings = { ...this.settings, ...newSettings };
  }
}

window.initTeamMember = function (element, settings) {
  return new TeamMemberWidget(element, settings);
};
