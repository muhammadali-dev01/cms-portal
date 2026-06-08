<?php
$widgetRenders['media-video'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const pad=s.ratio==='4/3'?'75%':s.ratio==='1/1'?'100%':'56.25%';
  return `<div ${id} class="${cls}" style="${wrapStyle};border-radius:${s.borderRadius||12}px;overflow:hidden;"><div style="position:relative;padding-bottom:${pad};height:0;overflow:hidden;"><iframe src="${s.url||''}${s.autoplay?'?autoplay=1':''}${s.muted?'&mute=1':''}" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe></div></div>`;
}
JSFN;
