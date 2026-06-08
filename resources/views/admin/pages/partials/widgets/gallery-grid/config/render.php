<?php
$widgetRenders['gallery-grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const itemsHtml = (s.images||[]).map((img, idx) => `
    <div style="break-inside:avoid;margin-bottom:${s.gap||12}px;border-radius:${s.borderRadius||10}px;overflow:hidden;cursor:${s.lightbox?'pointer':'default'};">
      <img 
        data-gallery-item 
        src="${img}" 
        alt="Gallery image"
        style="width:100%;display:block;transition:transform 0.3s;" 
        onmouseover="this.style.transform='scale(1.04)'" 
        onmouseout="this.style.transform=''">
    </div>
  `).join('');

  const lightboxHtml = s.lightbox ? `
    <div id="lightbox-${comp.id}" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999;align-items:center;justify-content:center;">
      <button data-lightbox-close style="position:absolute;top:20px;right:20px;background:none;border:none;color:#fff;font-size:28px;cursor:pointer;">✕</button>
      <img data-lightbox-image style="max-width:90vw;max-height:90vh;border-radius:8px;">
      <button data-lightbox-prev style="position:absolute;left:20px;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.2);color:#fff;border:none;width:48px;height:48px;border-radius:50%;font-size:24px;cursor:pointer;">‹</button>
      <button data-lightbox-next style="position:absolute;right:20px;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.2);color:#fff;border:none;width:48px;height:48px;border-radius:50%;font-size:24px;cursor:pointer;">›</button>
      <div data-lightbox-counter style="position:absolute;bottom:20px;color:#fff;font-size:14px;"></div>
    </div>
  ` : '';

  return `<div ${id} class="${cls}" style="${wrapStyle};columns:${s.columns||3};gap:${s.gap||12}px;" data-gallery-container="true" data-gallery-widget="true">
    ${itemsHtml}
    ${lightboxHtml}
  </div>`;
}
JSFN;
