<?php
$widgetRenders['heading'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const tag = s.tag || 'h2';
  return `<${tag} ${id} class="w-full ${cls}" style="${wrapStyle};text-align:${s.alignment || 'left'};color:${s.color || 'var(--theme-color-text, #1e293b)'};font-size:${s.fontSize || 36}px;font-weight:${s.fontWeight || 700};font-family:var(--theme-font-heading, Inter, sans-serif);">
    ${s.text || 'Heading'}
  </${tag}>`;
}
JSFN;
