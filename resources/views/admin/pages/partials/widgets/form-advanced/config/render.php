<?php
$widgetRenders['form-advanced'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const fieldsHtml = (s.fields||[]).map(f => {
    const isRequired = f.required ? 'required' : '';
    const requiredStar = f.required ? '*' : '';
    const labelHtml = `<label style="font-size:13px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">${f.label}${requiredStar}</label>`;

    if(f.type === 'textarea') {
      return `
        <div data-field-wrapper>
          ${labelHtml}
          <textarea 
            rows="4" 
            name="${f.label.toLowerCase().replace(/\s+/g, '_')}"
            placeholder="${f.label}..." 
            ${isRequired}
            data-field-name="${f.label}"
            style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;resize:none;box-sizing:border-box;">
          </textarea>
          <div data-field-error style="display:none;font-size:12px;color:#dc2626;margin-top:4px;"></div>
        </div>
      `;
    }

    if(f.type === 'select') {
      return `
        <div data-field-wrapper>
          ${labelHtml}
          <select 
            name="${f.label.toLowerCase().replace(/\s+/g, '_')}"
            ${isRequired}
            data-field-name="${f.label}"
            style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;">
            <option value="">Select ${f.label}</option>
            ${(f.options||[]).map(o => `<option value="${o}">${o}</option>`).join('')}
          </select>
          <div data-field-error style="display:none;font-size:12px;color:#dc2626;margin-top:4px;"></div>
        </div>
      `;
    }

    if(f.type === 'checkbox') {
      return `
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;">
          <input 
            type="checkbox" 
            name="${f.label.toLowerCase().replace(/\s+/g, '_')}"
            data-field-name="${f.label}">
          ${f.label}
        </label>
      `;
    }

    return `
      <div data-field-wrapper>
        ${labelHtml}
        <input 
          type="${f.type||'text'}" 
          name="${f.label.toLowerCase().replace(/\s+/g, '_')}"
          placeholder="${f.label}..." 
          ${isRequired}
          data-field-name="${f.label}"
          style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;box-sizing:border-box;">
        <div data-field-error style="display:none;font-size:12px;color:#dc2626;margin-top:4px;"></div>
      </div>
    `;
  }).join('');

  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:32px;" data-form-widget="true">
    ${s.title ? `<h3 style="font-weight:700;font-size:22px;margin:0 0 20px;">${s.title}</h3>` : ''}
    <div data-form-success style="display:none;padding:12px;background:#dcfce7;color:#16a34a;border-radius:8px;margin-bottom:16px;font-weight:600;">
      ${s.successMsg||'Submitted!'}
    </div>
    <form style="display:flex;flex-direction:column;gap:14px;">
      ${fieldsHtml}
      <button type="submit" style="padding:12px;background:#0ea5e9;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;">
        ${s.submitText||'Submit'}
      </button>
    </form>
  </div>`;
}
JSFN;
