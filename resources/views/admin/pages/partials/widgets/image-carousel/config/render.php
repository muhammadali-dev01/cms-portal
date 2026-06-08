<?php
$widgetRenders['image-carousel'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const itemsHtml = (s.images||[]).map((img, idx) => `
    <div data-carousel-item style="min-width:100%;">
      <img src="${img}" style="width:100%;display:block;aspect-ratio:16/7;object-fit:cover;">
    </div>
  `).join('');
  
  return `<div ${id} class="${cls}" style="${wrapStyle};position:relative;overflow:hidden;border-radius:${s.borderRadius||8}px;" data-carousel-widget="true">
    <div data-carousel-track style="display:flex;overflow:hidden;scroll-behavior:smooth;">
      ${itemsHtml}
    </div>
    <button data-carousel-prev style="position:absolute;left:12px;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.5);color:#fff;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;font-size:18px;">&#8249;</button>
    <button data-carousel-next style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.5);color:#fff;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;font-size:18px;">&#8250;</button>
  </div>`;
}
JSFN;
