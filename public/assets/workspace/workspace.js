'use strict';

const feedback = document.querySelector('.feedback');
const message = text => { feedback.textContent = text; };
const node = (tag, text) => {
    const element = document.createElement(tag);
    if (text != null) element.textContent = text;
    return element;
};
function button(text, action) {
    const element = node('button', text);
    element.type = 'button';
    element.onclick = action;
    return element;
}
async function post(url, body) {
    const headers = {Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content};
    if (!(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }
    const response = await fetch(url, {method:'POST',headers,body});
    const data = await response.json().catch(() => ({}));
    if (!response.ok) throw Error(data.errors ? Object.values(data.errors).flat().join('\n') : data.message || 'Unable to save. Reload and try again.');
    return data;
}
document.querySelectorAll('[data-open]').forEach(b => b.onclick = () => document.getElementById(b.dataset.open).showModal());
document.querySelectorAll('[data-close]').forEach(b => b.onclick = () => b.closest('dialog').close());
const search = document.querySelector('[data-search]');
if (search) search.oninput = () => document.querySelectorAll('.choices a').forEach(a => a.hidden = !a.textContent.toLowerCase().includes(search.value.toLowerCase()));
const order = document.querySelector('[data-order]');
if (order) order.onclick = async event => {
    const b = event.target.closest('button');
    if (!b) return;
    const row = b.closest('li');
    if (row) {
        const previous = row.previousElementSibling, next = row.nextElementSibling;
        if (b.dataset.step === '-1' && previous) previous.before(row);
        if (b.dataset.step === '1' && next) next.after(row);
        message('Order edited. Save a draft to preview.');
        return;
    }
    b.disabled = true;
    try {
        const data = await post(order.dataset.url, {action:b.dataset.orderAction,revision:Number(order.dataset.revision),ids:Array.from(order.querySelectorAll('li'), l => Number(l.dataset.id))});
        order.dataset.revision = data.revision;
        if (b.dataset.orderAction === 'publish') location.reload();
        else message('Order draft saved.');
    } catch (error) { message(error.message); } finally { b.disabled = false; }
};

const editor = document.getElementById('editor');
if (editor) initEditor(editor, window.workspaceData);
function initEditor(root, data) {
    const {kind,base,collection,storage} = root.dataset;
    let id = root.dataset.id, revision = Number(root.dataset.revision), manualSlug = id !== 'new', dirty = false, pending = 0;
    let tab = location.hash === '#detail' && kind !== 'image' && kind !== 'page' ? 'detail' : 'listing';
    const form = document.getElementById('listing'), blocks = document.getElementById('sections');
    const frame = document.querySelector('iframe'), previewState = document.getElementById('preview-state');
    const listingTicketFields = {};
    const detailTicketFields = {};
    const templates = {hero:'Hero',story:'Story',facts:'Key figures',gallery:'Photo gallery',programme:'Programme or edition list',links:'Next steps'};
    const endpoint = action => base+'/'+kind+'/'+id+'/'+action;
    const changed = () => {dirty = true; previewState.textContent = 'Unsaved changes. Save a draft to update the preview.';};
    data.sections ??= [];
    data.sizes ??= [];
    data.content ??= {};
    data.position ??= 0;
    data.gallery_position ??= 0;
    data.gallery = Boolean(data.gallery);
    function field(parent, text, object, key, options={}) {
        const label = node('label', text);
        const element = node(options.options ? 'select' : options.long ? 'textarea' : 'input');
        if (options.options) for (const [value,name] of options.options) element.add(new Option(name,value));
        else if (!options.long) element.type = options.type || 'text';
        element.value = options.display ?? object[key] ?? '';
        if (options.inputMode) element.inputMode = options.inputMode;
        if (element.type === 'checkbox') element.checked = Boolean(object[key]);
        if (options.disabled) element.disabled = true;
        element.oninput = () => {
            const value = element.type === 'checkbox' ? element.checked : element.type === 'number' ? Number(element.value) : element.value;
            object[key] = options.parse ? options.parse(value) : value;
            changed();
            options.change?.(object[key]);
        };
        label.append(element); parent.append(label);
        return element;
    }
    async function upload(file) {
        const payload = new FormData();
        payload.append('photo',file);
        return (await post(base+'/upload',payload)).path;
    }
    function photoInput(parent, labelText, multiple, onFiles) {
        const label = node('label',labelText), input = node('input');
        input.type='file'; input.multiple=multiple; input.accept='image/jpeg,image/png,image/webp';
        input.onchange = async () => {
            pending++; input.disabled = true;
            try {
                for (const file of input.files) { onFiles(await upload(file)); changed(); }
                message('Uploaded. Save the draft to preview.');
            } catch (error) {message(error.message);}
            finally { pending--; input.disabled=false; input.value=''; }
        };
        label.append(input); parent.append(label);
    }
    const imageUrl = path => path.startsWith('editorial/workspace/') ? base+'/media/'+path.split('/').pop() : storage+'/'+path;
    function imageField(parent, obj, key='image', labelText='Upload image') {
        const box = node('div');
        const img = node('img'); img.alt='Selected image';
        const refresh = () => { img.hidden = !obj[key]; if(obj[key]) img.src=imageUrl(obj[key]); };
        refresh(); box.append(img);
        photoInput(box, labelText, false, path => {obj[key]=path; refresh();});
        box.append(button('Clear image', () => {obj[key]=null; refresh(); changed();})); parent.append(box);
    }
    function url() {
        document.getElementById('url-display').textContent = kind === 'image'
            ? 'Fixed image placement'
            : kind === 'page'
                ? (root.dataset.slug === 'home' ? '/' : '/'+root.dataset.slug)
                : root.dataset.fixed === '1'
                    ? '/sibocfest'
                    : (kind==='product'?'/shop/products/':'/performances/')+(data.slug||'…');
    }
    function listEditor(parent, headingText, rows, fields, emptyItem, addLabel = 'Add item') {
        const box = node('details'); box.className = 'block'; box.open = true;
        box.append(node('summary', headingText));
        const listWrap = node('div');
        function renderRows() {
            listWrap.replaceChildren();
            rows.forEach((row, idx) => {
                const item = node('div'); item.className = 'block';
                for (const [labelText, key, opts] of fields) {
                    field(item, labelText, row, key, opts || {});
                }
                controls(item, rows, idx, renderRows, false);
                listWrap.append(item);
            });
            listWrap.append(button(addLabel, () => { rows.push(structuredClone(emptyItem)); changed(); renderRows(); }));
        }
        renderRows();
        box.append(listWrap);
        parent.append(box);
    }

    function ticketField(parent, label, key, inputs, otherInputs) {
        inputs[key] = field(parent, label, data, key, {change: value => {
            if (otherInputs[key]) otherInputs[key].value = value;
        }});
    }

    function ticketButtons(parent, inputs, otherInputs) {
        ticketField(parent, 'Primary button label', 'primary_cta_label', inputs, otherInputs);
        ticketField(parent, 'Primary button URL', 'primary_cta_url', inputs, otherInputs);
        ticketField(parent, 'Secondary button label', 'secondary_cta_label', inputs, otherInputs);
        ticketField(parent, 'Secondary button URL', 'secondary_cta_url', inputs, otherInputs);
    }

    if (kind === 'image') {
        imageField(form,data); field(form,'Image description',data,'alt');
    } else if (kind === 'page') {
        const slugName = root.dataset.slug;
        field(form,'Page title',data,'title');
        field(form,'Meta title (60 chars max)',data,'meta_title');
        field(form,'Meta description (155 chars max)',data,'meta_description',{long:true});
        imageField(form,data,'og_image','Social share image (OG, 1200 px)');
        data.content ??= {};
        if (slugName === 'home') {
            data.content.stats ??= [];
            data.content.recent_performances ??= [];
            listEditor(form, 'Homepage stats', data.content.stats, [['Label','label'], ['Value','value']], {label:'',value:''});
            listEditor(form, 'Recent performances table', data.content.recent_performances, [['Performance','performance'], ['Client / type','client'], ['Line-up','lineup'], ['Year','year']], {performance:'',client:'',lineup:'',year:''});
        } else if (slugName === 'programmes') {
            data.content.labs ??= [];
            field(form,'Christmas line (Every December)',data.content,'christmas_line',{long:true});
            listEditor(form, 'Lab cards', data.content.labs, [['Name','name'], ['Subtitle','subtitle'], ['Rehearsals','rehearsals',{long:true}], ['Fee','fee'], ['Third row label','third_label'], ['Third row value','third_value',{long:true}], ['Who can join','who_can_join',{long:true}]], {name:'',subtitle:'',rehearsals:'',fee:'',third_label:'Instrument',third_value:'',who_can_join:''});
        } else if (slugName === 'policies') {
            data.content.sections ??= [];
            field(form,'Eyebrow label',data.content,'eyebrow');
            field(form,'Closing legal line',data.content,'closing_line',{long:true});
            listEditor(form, 'Terms of engagement sections', data.content.sections, [['Heading','heading'], ['Body','body',{long:true}]], {heading:'',body:''});
        } else if (slugName === 'the-band-lab-japan') {
            data.content.timeline ??= [];
            field(form,'Syncable URL',data.content,'syncable_url');
            field(form,'Instagram URL',data.content,'instagram_url');
            field(form,'For members note',data.content,'members_note',{long:true});
            listEditor(form, 'Timeline rows', data.content.timeline, [['Date / location','date'], ['Description','text',{long:true}]], {date:'',text:''});
        } else if (slugName === 'book-us') {
            data.content.testimonials ??= [];
            listEditor(form, 'Client testimonials', data.content.testimonials, [['Quote','quote',{long:true}], ['Name','name'], ['Role / organisation','role']], {quote:'',name:'',role:''});
        }
    } else {
        field(form,kind==='product'?'Product name':'Title',data,'title',{change:value=>{
            if (!manualSlug) {
                data.slug=value.normalize('NFKD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
                slug.value=data.slug;url();
            }
        }});
        const slug = field(form,'URL slug',data,'slug',{disabled:root.dataset.fixed==='1',change:()=>{manualSlug=true;url();}});
        imageField(form,data);
        field(form,'Subtitle',data,'subtitle'); field(form,'Description',data,'description',{long:true});
        if (kind==='product') {
            const price=field(form,'Price (RM)',data,'price_cents',{type:'number',display:((data.price_cents??0)/100).toFixed(2),parse:value=>Math.round(value*100)});
            price.step='.01';price.min='0';data.price_cents??=0;
            field(form,'Cover image description',data,'alt');
            field(form,'Category',data,'category');field(form,'Badge',data,'badge');
            field(form,'Sizes (comma separated)',data,'sizes',{display:data.sizes.join(', '),parse:value=>value.split(',').map(s=>s.trim()).filter(Boolean)});
        } else {
            field(form,'Cover image alt text',data,'image_alt');
            field(form,'Supporting description',data,'sub_description',{long:true});
            ticketField(form, 'Display price', 'price', listingTicketFields, detailTicketFields);
            field(form,'Notice under title',data,'notice');
            ticketButtons(form, listingTicketFields, detailTicketFields);
            field(form,'Custom link URL (optional)',data,'custom_url');
            field(form,'Include in Home Gallery',data,'gallery',{type:'checkbox'});
            field(form,'Gallery position',data,'gallery_position',{type:'number'});
            field(form,'Concert listing',data,'listing',{options:[['','Unlisted'],['upcoming','Upcoming'],['past','Past concerts']]});
            field(form,'Category',data,'category',{options:['','Production','Community','Client events','Festival','Exchange'].map(v=>[v,v||'Choose category'])});
            field(form,'Page layout',data,'template',{options:[['concert','Concert'],['festival','Festival']]});

            const seoBox = node('details'); seoBox.className = 'block';
            seoBox.append(node('summary', 'SEO & Event Schema'));
            field(seoBox,'Meta title (60 chars max)',data,'meta_title');
            field(seoBox,'Meta description (155 chars max)',data,'meta_description',{long:true});
            field(seoBox,'Event start date (ISO-8601, e.g. 2026-12-18T19:30:00+08:00)',data,'start_date');
            field(seoBox,'Event end date (optional)',data,'end_date');
            field(seoBox,'Door time (optional)',data,'door_time');
            field(seoBox,'Venue name',data,'venue_name');
            field(seoBox,'Venue address',data,'venue_address');
            field(seoBox,'Organizer name (if client event)',data,'organizer_name');
            field(seoBox,'Organizer URL (optional)',data,'organizer_url');
            field(seoBox,'Schema type',data,'schema_type',{options:[['','MusicEvent (default)'],['MusicEvent','MusicEvent'],['TheaterEvent','TheaterEvent']]});
            field(seoBox,'Free admission event',data,'is_accessible_for_free',{type:'checkbox'});
            form.append(seoBox);
        }
        field(form,'Listing position',data,'position',{type:'number'});
    }
    url();
    function controls(parent, list, index, render, duplicate=false, removable=true, label='item') {
        const tools=node('div'); tools.className='actions';
        const move = step => {
            const j=index+step;if(j<0||j>=list.length)return;
            [list[index],list[j]]=[list[j],list[index]];changed();render(step);
        };
        const up = button('↑', () => move(-1));
        const down = button('↓', () => move(1));
        up.setAttribute('aria-label', `Move ${label} up`);
        down.setAttribute('aria-label', `Move ${label} down`);
        tools.append(up, down);
        if(duplicate)tools.append(button('Duplicate',()=>{list.splice(index+1,0,structuredClone(list[index]));changed();render();}));
        if (removable) tools.append(button('Remove',()=>{list.splice(index,1);changed();render();}));
        parent.append(tools);
    }

    function ticketBarFields(box, section) {
        const pricing = node('div');
        const showPricing = () => {
            pricing.replaceChildren();
            delete detailTicketFields.price;
            if (section.price_mode === 'single') {
                ticketField(pricing, 'Display price', 'price', detailTicketFields, listingTicketFields);
                pricing.append(node('small', 'Enter RM98, From RM98, or a label such as Free admission.'));
            } else if (section.price_mode === 'categories') {
                data.ticket_offers ??= [];
                listEditor(pricing, 'Price categories', data.ticket_offers, [
                    ['Category name', 'name'], ['Price (RM)', 'price', {inputMode: 'decimal'}],
                ], {name: '', price: ''}, 'Add price category');
            }
        };
        field(box, 'Price display', section, 'price_mode', {
            options: [['single', 'Single price'], ['categories', 'Price categories'], ['none', 'No price']],
            change: showPricing,
        });
        showPricing();
        box.append(pricing, node('p', 'Button labels and URLs are shared with the Listing card. Leave a URL empty to hide that button.'));
        ticketButtons(box, detailTicketFields, listingTicketFields);
    }
    function galleryFields(box,section){
        section.photos??=[];
        photoInput(box,'Add gallery images',true,path=>{section.photos.push({image:path,alt:'',caption:''});renderBlocks();});
        section.photos.forEach((photo,j)=>{
            const line=node('div'), img=node('img');img.src=imageUrl(photo.image);img.alt=photo.alt||'';line.append(img);
            field(line,'Caption',photo,'caption');field(line,'Image description',photo,'alt');
            controls(line,section.photos,j,renderBlocks);box.append(line);
        });
    }

    const copyLabels = {
        'acg-concert-0':['Breadcrumb','Subtitle','Title','Description'],
        'acg-concert-1':['First label','First value','Second label','Second value','Third label','Third value','Fourth label','Fourth value'],
        'acg-concert-2':['Marker','Title','Introduction','Description'],
        'acg-concert-4':['Marker','Title','First date and venue','First event','First description','Second date and venue','Second event','Second description','Third date and venue','Third event','Third description'],
        'acg-concert-5':['First subtitle','First title','First button','Second subtitle','Second title','Second button','Third subtitle','Third title','Third button'],
        'sibocfest-0':['Subtitle','Title','Description'],
        'sibocfest-1':['Subtitle','First value','First label','Second value','Second label','Third value','Third label','Fourth value','Fourth label'],
        'sibocfest-2':['Marker','Title','Introduction','Description','Supporting text'],
        'sibocfest-3':['Marker','Title','First edition','First description','Second edition','Second description','Third edition','Third description'],
        'sibocfest-4':['Marker','Title','Description'],
    };
    function renderBlocks() {
        if (!blocks) return;
        const ticketBarOpen = blocks.querySelector('.ticket-bar-editor')?.open ?? false;
        blocks.replaceChildren();
        data.sections.forEach((section,index)=>{
            const box=node('details');box.className='block';box.open=true;
            if (section.type === 'ticket-bar') {
                box.classList.add('ticket-bar-editor');
                box.open = ticketBarOpen;
                box.append(node('summary', 'Ticket bar'));
                controls(box, data.sections, index, step => {
                    renderBlocks();
                    const direction = step < 0 ? 'up' : 'down';
                    blocks.querySelector(`.ticket-bar-editor [aria-label="Move ticket bar ${direction}"]`).focus();
                }, false, false, 'ticket bar');
                ticketBarFields(box, section);
                blocks.append(box);
                return;
            }
            const heading=node('summary', (index+1)+'. '+(section.heading || templates[section.type] || 'Section'));
            box.append(heading);
            field(box,section.type==='original'?'Editor section label':'Section title',section,'heading',{change:v=>heading.textContent=(index+1)+'. '+v});
            if(section.type==='original') {
                for(const [i,part] of (section.copy||[]).entries()) field(box,copyLabels[section.layout]?.[i] || 'Paragraph '+(i+1),part,'text',{long:true});
                if(['acg-concert-0','sibocfest-0'].includes(section.layout)){
                    imageField(box,section);field(box,'Hero image description',section,'alt');
                }
                if(section.layout==='acg-concert-3'){
                    box.append(node('p','Add a custom photo gallery to replace the five fixed image placements.'));
                    galleryFields(box,section);
                }
                if(section.layout==='sibocfest-0' || section.layout==='acg-concert-5'){
                    const festival=section.layout==='sibocfest-0';
                    section.links ??= festival ? [
                        {label:'[ Register interest for 2028 ]',url:'/sibocfest#register'},
                        {label:'[ With The Band Lab Japan ]',url:'/the-band-lab-japan'}
                    ] : ['/shop','/programmes#join','/book-us#enquiry'].map((url,i)=>({label:section.copy[i*3+2]?.text||'Details',url}));
                    section.links.forEach((link,i)=>{
                        if(festival)field(box,'Button '+(i+1)+' label',link,'label');
                        field(box,'Button '+(i+1)+' destination',link,'url');
                    });
                }
                if(section.layout==='sibocfest-4')box.append(node('p','Includes the festival registration form.'));
            } else {
                field(box,'Subtitle',section,'subtitle');field(box,'Description',section,'body',{long:true});
                if(['hero','photo','story'].includes(section.type)){
                    imageField(box,section);field(box,'Image caption',section,'caption');field(box,'Image description',section,'alt');
                }
                if(section.type==='gallery')galleryFields(box,section);
                if(['programme','facts','links'].includes(section.type)){
                    const links=section.type==='links', rows=links?(section.links??=[]):(section.facts??=[]);
                    rows.forEach((row,j)=>{
                        const line=node('div');field(line,links?'Button label':'Label',row,'label');
                        field(line,links?'Destination URL':'Value or description',row,links?'url':'value');
                        controls(line,rows,j,renderBlocks);box.append(line);
                    });
                    box.append(button(links?'Add button':'Add row',()=>{rows.push(links?{label:'',url:''}:{label:'',value:''});changed();renderBlocks();}));
                }
            }
            controls(box,data.sections,index,renderBlocks,true);blocks.append(box);
        });
        const addBtn = document.getElementById('add-section');
        if (addBtn) addBtn.textContent = data.sections.some(section => section.type !== 'ticket-bar') ? 'Add section' : 'Add first section';
    }
    const picker=document.getElementById('templates');
    if (picker) {
        for(const [type,label] of Object.entries(templates)){
            const b=button(label,()=>{data.sections.push({type,heading:label});changed();renderBlocks();picker.close();blocks.lastElementChild.scrollIntoView({block:'nearest'});});
            const mini=node('span');mini.className='mini '+type;mini.setAttribute('aria-hidden','true');
            mini.append(node('i'),node('i'),node('i'));b.prepend(mini);document.getElementById('template-grid').append(b);
        }
        document.getElementById('add-section').onclick=()=>picker.showModal();
    }
    renderBlocks();
    function refreshPreview() {
        if(id==='new'){frame.hidden=true;return;}
        const preview=new URL(endpoint('preview'),location.origin);
        preview.searchParams.set('surface',tab);preview.searchParams.set('collection',collection);
        preview.searchParams.set('revision',revision);
        if(kind==='image')preview.hash='placement-'+root.dataset.slot;
        else if(tab==='listing' && kind!=='page')preview.hash=collection==='gallery'?'photo-gallery':collection;
        frame.hidden=false;frame.src=preview;
        const a=document.getElementById('open-preview');a.hidden=false;a.href=preview;
        if(!dirty)previewState.textContent='Preview of the latest saved version.';
    }
    function tabs(next) {
        tab=next; document.querySelectorAll('[data-tab]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.tab===tab)));
        document.getElementById('listing').hidden=tab!=='listing';document.getElementById('detail').hidden=tab!=='detail';
        refreshPreview();
    }
    document.querySelectorAll('[data-tab]').forEach(b=>b.onclick=()=>tabs(b.dataset.tab));
    tabs(tab);
    function resize(){
        const width=document.getElementById('width').value==='mobile'?390:1100;
        const scale=Math.min(1,frame.parentElement.clientWidth/width);
        frame.style.width=width+'px';frame.style.height=(640/scale)+'px';frame.style.transform='scale('+scale+')';
        frame.parentElement.style.height=frame.hidden?'0':'640px';frame.parentElement.style.overflow='hidden';
    }
    frame.onload=resize; new ResizeObserver(resize).observe(frame.parentElement);document.getElementById('width').onchange=resize;
    async function save(action) {
        if(pending){message('Wait for the image uploads to finish.');return;}
        const buttons=[document.getElementById('save-draft'),document.getElementById('publish')];
        buttons.forEach(b=>b.disabled=true);
        const isNew=id==='new';
        try {
            const response=await post(endpoint('save'),{...data,revision,action});
            id=response.id;revision=response.revision;dirty=false;
            if(isNew && kind!=='image' && kind!=='page')tab='detail';
            history.replaceState(null,'',endpoint('edit')+'?collection='+collection+'#'+tab);
            if(kind!=='image')root.querySelector('h1').textContent=data.title;
            message(action==='publish'?'Published to the website.':'Draft saved.');tabs(tab);
        } catch(error){message(error.message);}finally{buttons.forEach(b=>b.disabled=false);}
    }
    document.getElementById('save-draft').onclick=()=>save('draft');document.getElementById('publish').onclick=()=>save('publish');
    window.addEventListener('beforeunload',e=>{if(dirty){e.preventDefault();e.returnValue='';}});
}
